<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Admin\Actions\CreateMerchant;
use App\Domain\Admin\Actions\UpdateMerchant;
use App\Domain\Merchants\Enums\MerchantStatus;
use App\Domain\Merchants\Models\Merchant;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\MerchantResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class MerchantController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['sometimes', Rule::enum(MerchantStatus::class)],
        ]);

        $merchants = Merchant::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return MerchantResource::collection($merchants);
    }

    public function show(string $uuid): MerchantResource
    {
        $merchant = Merchant::query()->where('uuid', $uuid)->firstOrFail();

        return new MerchantResource($merchant);
    }

    public function store(Request $request, CreateMerchant $createMerchant): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'legal_name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:255', 'unique:merchants,email'],
            'tax_number' => ['required', 'string', 'max:32', 'unique:merchants,tax_number'],
            'admin_name' => ['required', 'string', 'max:150'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['required', 'string', Password::min(8)],
        ]);

        $merchant = $createMerchant->handle([
            'name' => (string) $validated['name'],
            'legal_name' => (string) $validated['legal_name'],
            'email' => (string) $validated['email'],
            'tax_number' => (string) $validated['tax_number'],
            'admin_name' => (string) $validated['admin_name'],
            'admin_email' => (string) $validated['admin_email'],
            'admin_password' => (string) $validated['admin_password'],
        ]);

        return (new MerchantResource($merchant))->response()->setStatusCode(201);
    }

    public function update(Request $request, string $uuid, UpdateMerchant $updateMerchant): MerchantResource
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:150'],
            'legal_name' => ['sometimes', 'string', 'max:200'],
            'status' => ['sometimes', Rule::enum(MerchantStatus::class)],
        ]);

        $merchant = Merchant::query()->where('uuid', $uuid)->firstOrFail();

        $data = [];

        if (array_key_exists('name', $validated)) {
            $data['name'] = (string) $validated['name'];
        }
        if (array_key_exists('legal_name', $validated)) {
            $data['legal_name'] = (string) $validated['legal_name'];
        }
        if (array_key_exists('status', $validated)) {
            $status = $validated['status'];
            $data['status'] = $status instanceof MerchantStatus
                ? $status
                : MerchantStatus::from((string) $status);
        }

        return new MerchantResource(
            $updateMerchant->handle(
                $merchant,
                $data,
                $this->currentUser($request),
                $request->ip(),
                $request->userAgent(),
            ),
        );
    }
}
