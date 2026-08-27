<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Customer;

use App\Domain\Notifications\Actions\GeneratePaymentReceipt;
use App\Domain\Payments\Enums\PaymentStatus;
use App\Domain\Payments\Models\Payment;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class PaymentController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $customer = $this->currentCustomer($request);

        $payments = Payment::query()
            ->where('customer_id', $customer->id)
            ->with('installment', 'paymentMethod', 'order')
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return PaymentResource::collection($payments);
    }

    public function receipt(Request $request, string $uuid, GeneratePaymentReceipt $generatePaymentReceipt): Response
    {
        $customer = $this->currentCustomer($request);

        $payment = Payment::query()
            ->where('customer_id', $customer->id)
            ->where('uuid', $uuid)
            ->firstOrFail();

        if (! in_array($payment->status, [PaymentStatus::Captured, PaymentStatus::Refunded], true)) {
            throw new BusinessRuleException('receipt_unavailable', 'O recibo só está disponível após a captura.');
        }

        $path = $generatePaymentReceipt->path($payment);
        $html = Storage::disk('local')->exists($path)
            ? (string) Storage::disk('local')->get($path)
            : $generatePaymentReceipt->handle($payment);

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }
}
