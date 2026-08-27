<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\Admin\AuditLogController;
use App\Http\Controllers\Api\V1\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Api\V1\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\V1\Admin\LedgerController;
use App\Http\Controllers\Api\V1\Admin\MerchantController as AdminMerchantController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Api\V1\Admin\RefundController as AdminRefundController;
use App\Http\Controllers\Api\V1\Admin\RiskAssessmentController;
use App\Http\Controllers\Api\V1\Admin\WebhookController;
use App\Http\Controllers\Api\V1\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\MeController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V1\Auth\TwoFactorController;
use App\Http\Controllers\Api\V1\Auth\VerifyEmailController;
use App\Http\Controllers\Api\V1\Checkout\CatalogController;
use App\Http\Controllers\Api\V1\Checkout\OrderController as CheckoutOrderController;
use App\Http\Controllers\Api\V1\Checkout\SimulateController;
use App\Http\Controllers\Api\V1\Customer\AssistantController;
use App\Http\Controllers\Api\V1\Customer\DashboardController;
use App\Http\Controllers\Api\V1\Customer\InstallmentController;
use App\Http\Controllers\Api\V1\Customer\NotificationController;
use App\Http\Controllers\Api\V1\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Api\V1\Customer\PaymentController;
use App\Http\Controllers\Api\V1\Customer\PaymentMethodController;
use App\Http\Controllers\Api\V1\Customer\ProfileController;
use App\Http\Controllers\Api\V1\Customer\PushSubscriptionController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Api\V1\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Api\V1\Merchant\PaymentController as MerchantPaymentController;
use App\Http\Controllers\Api\V1\Merchant\ProductController;
use App\Http\Controllers\Api\V1\Merchant\RefundController as MerchantRefundController;
use App\Http\Controllers\Api\V1\Merchant\ReportController as MerchantReportController;
use App\Http\Controllers\Api\V1\Merchant\UserController as MerchantUserController;
use App\Http\Controllers\Api\V1\Webhooks\PaymentProviderWebhookController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class);

    Route::prefix('auth')->middleware('throttle:auth')->group(function (): void {
        Route::post('/register', RegisterController::class);
        Route::post('/login', LoginController::class);
        Route::post('/two-factor', TwoFactorController::class);
        Route::post('/verify-email', VerifyEmailController::class);
        Route::post('/forgot-password', ForgotPasswordController::class);
        Route::post('/reset-password', ResetPasswordController::class);
    });

    Route::prefix('auth')->middleware('auth:sanctum')->group(function (): void {
        Route::post('/logout', LogoutController::class);
        Route::get('/me', MeController::class);
    });

    Route::middleware(['auth:sanctum', 'abilities:role:customer'])->group(function (): void {
        Route::prefix('checkout')->group(function (): void {
            Route::get('/catalog', CatalogController::class);
            Route::get('/simulate', SimulateController::class);
            Route::post('/orders', [CheckoutOrderController::class, 'store']);
            Route::post('/orders/{uuid}/submit', [CheckoutOrderController::class, 'submit']);
            Route::post('/orders/{uuid}/cancel', [CheckoutOrderController::class, 'cancel']);
            Route::post('/orders/{uuid}/confirm', [CheckoutOrderController::class, 'confirm']);
        });

        Route::prefix('customer')->group(function (): void {
            Route::get('/dashboard', DashboardController::class);
            Route::get('/profile', [ProfileController::class, 'show']);
            Route::put('/profile', [ProfileController::class, 'update']);

            Route::get('/orders', [CustomerOrderController::class, 'index']);
            Route::get('/orders/{uuid}', [CustomerOrderController::class, 'show']);
            Route::get('/installments', [InstallmentController::class, 'index']);
            Route::post('/installments/{uuid}/pay', [InstallmentController::class, 'pay'])
                ->middleware('throttle:payments');

            Route::get('/payments', [PaymentController::class, 'index']);
            Route::get('/payments/{uuid}/receipt', [PaymentController::class, 'receipt']);

            Route::get('/payment-methods', [PaymentMethodController::class, 'index']);
            Route::post('/payment-methods', [PaymentMethodController::class, 'store']);
            Route::delete('/payment-methods/{uuid}', [PaymentMethodController::class, 'destroy']);
            Route::put('/payment-methods/{uuid}/default', [PaymentMethodController::class, 'setDefault']);

            Route::get('/notifications', [NotificationController::class, 'index']);
            Route::put('/notifications/{uuid}/read', [NotificationController::class, 'markRead']);

            Route::get('/push/vapid-public-key', [PushSubscriptionController::class, 'vapidKey']);
            Route::post('/push/subscriptions', [PushSubscriptionController::class, 'store']);
            Route::delete('/push/subscriptions', [PushSubscriptionController::class, 'destroy']);

            Route::post('/assistant', AssistantController::class)->middleware('throttle:assistant');
        });
    });

    Route::middleware(['auth:sanctum', 'abilities:role:merchant_user'])->prefix('merchant')->group(function (): void {
        Route::get('/dashboard', MerchantDashboardController::class);

        Route::get('/products', [ProductController::class, 'index']);
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{uuid}', [ProductController::class, 'update']);
        Route::delete('/products/{uuid}', [ProductController::class, 'destroy']);

        Route::get('/orders', [MerchantOrderController::class, 'index']);
        Route::get('/orders/{uuid}', [MerchantOrderController::class, 'show']);

        Route::get('/payments', [MerchantPaymentController::class, 'index']);

        Route::get('/refunds', [MerchantRefundController::class, 'index']);
        Route::post('/refunds', [MerchantRefundController::class, 'store']);

        Route::get('/reports/sales', [MerchantReportController::class, 'sales']);

        Route::get('/users', [MerchantUserController::class, 'index']);
        Route::post('/users', [MerchantUserController::class, 'store']);
        Route::delete('/users/{uuid}', [MerchantUserController::class, 'destroy']);
    });

    // Webhooks de providers: sem auth de utilizador — validação por assinatura HMAC.
    Route::post('/webhooks/payment-provider', PaymentProviderWebhookController::class)
        ->middleware('throttle:webhooks');

    Route::middleware(['auth:sanctum', 'abilities:role:admin'])->prefix('admin')->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class);

        Route::get('/customers', [AdminCustomerController::class, 'index']);
        Route::get('/customers/{uuid}', [AdminCustomerController::class, 'show']);
        Route::put('/customers/{uuid}', [AdminCustomerController::class, 'update']);

        Route::get('/merchants', [AdminMerchantController::class, 'index']);
        Route::post('/merchants', [AdminMerchantController::class, 'store']);
        Route::get('/merchants/{uuid}', [AdminMerchantController::class, 'show']);
        Route::put('/merchants/{uuid}', [AdminMerchantController::class, 'update']);

        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::get('/orders/{uuid}', [AdminOrderController::class, 'show']);
        Route::post('/orders/{uuid}/approve', [AdminOrderController::class, 'approve']);
        Route::post('/orders/{uuid}/decline', [AdminOrderController::class, 'decline']);

        Route::get('/payments', [AdminPaymentController::class, 'index']);
        Route::get('/payments/{uuid}', [AdminPaymentController::class, 'show']);

        Route::get('/refunds', [AdminRefundController::class, 'index']);
        Route::post('/refunds', [AdminRefundController::class, 'store']);

        Route::get('/risk-assessments', RiskAssessmentController::class);

        Route::get('/webhooks', [WebhookController::class, 'index']);
        Route::post('/webhooks/{id}/reprocess', [WebhookController::class, 'reprocess']);

        Route::get('/ledger/accounts', [LedgerController::class, 'accounts']);
        Route::get('/ledger/accounts/{uuid}/entries', [LedgerController::class, 'entries']);
        Route::get('/ledger/reconciliation', [LedgerController::class, 'reconciliation']);

        Route::get('/audit-logs', [AuditLogController::class, 'index']);
    });
});
