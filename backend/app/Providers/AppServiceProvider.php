<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Assistant\Contracts\LlmProvider;
use App\Domain\Assistant\Providers\OpenAiCompatibleLlmProvider;
use App\Domain\Assistant\Providers\SimulatorLlmProvider;
use App\Domain\Ledger\Listeners\RecordPaymentCapturedInLedgerListener;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Notifications\Contracts\PushSender;
use App\Domain\Notifications\Listeners\DispatchPaymentCapturedSideEffects;
use App\Domain\Notifications\Listeners\DispatchPaymentFailedSideEffects;
use App\Domain\Notifications\Listeners\DispatchRefundCompletedSideEffects;
use App\Domain\Notifications\Push\NullPushSender;
use App\Domain\Notifications\Push\WebPushSender;
use App\Domain\Payments\Events\PaymentCaptured;
use App\Domain\Payments\Events\PaymentFailed;
use App\Domain\Payments\Providers\FakePaymentProvider;
use App\Domain\Payments\Providers\PaymentProviderInterface;
use App\Domain\Refunds\Events\RefundCompleted;
use App\Policies\MerchantUserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PaymentProviderInterface::class, function (): PaymentProviderInterface {
            /** @var string $secret */
            $secret = config('payparcel.webhook_secret');

            return new FakePaymentProvider($secret);
        });

        $this->app->singleton(PushSender::class, function (): PushSender {
            $public = (string) config('payparcel.vapid.public_key');
            $private = (string) config('payparcel.vapid.private_key');

            if ($public === '' || $private === '' || $this->app->environment('testing')) {
                return new NullPushSender;
            }

            return new WebPushSender;
        });

        $this->app->singleton(LlmProvider::class, function (): LlmProvider {
            $driver = (string) config('payparcel.llm.driver');
            $key = (string) config('payparcel.llm.api_key');

            if ($driver === 'openai' && $key !== '' && ! $this->app->environment('testing')) {
                return new OpenAiCompatibleLlmProvider;
            }

            return new SimulatorLlmProvider;
        });
    }

    public function boot(): void
    {
        Gate::policy(MerchantUser::class, MerchantUserPolicy::class);

        Event::listen(PaymentCaptured::class, RecordPaymentCapturedInLedgerListener::class);
        Event::listen(PaymentCaptured::class, DispatchPaymentCapturedSideEffects::class);
        Event::listen(PaymentFailed::class, DispatchPaymentFailedSideEffects::class);
        Event::listen(RefundCompleted::class, DispatchRefundCompletedSideEffects::class);
        $this->configureRateLimiting();
    }

    private function configureRateLimiting(): void
    {
        RateLimiter::for('auth', function (Request $request) {
            $email = mb_strtolower($request->string('email')->toString());

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(
                $request->user()?->getAuthIdentifier() ?? $request->ip(),
            );
        });

        RateLimiter::for('webhooks', function (Request $request) {
            return Limit::perMinute(300)->by((string) $request->ip());
        });

        RateLimiter::for('payments', function (Request $request) {
            return Limit::perMinute(3)->by(
                (string) ($request->user()?->getAuthIdentifier() ?? $request->ip()),
            );
        });

        RateLimiter::for('assistant', function (Request $request) {
            return Limit::perMinute(10)->by(
                (string) ($request->user()?->getAuthIdentifier() ?? $request->ip()),
            );
        });
    }
}
