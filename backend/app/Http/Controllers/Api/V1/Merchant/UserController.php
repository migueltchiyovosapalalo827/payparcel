<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Merchant;

use App\Domain\Merchants\Actions\CreateMerchantUser;
use App\Domain\Merchants\Enums\MerchantUserRole;
use App\Domain\Merchants\Models\MerchantUser;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\MerchantUserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    use ResolvesActors;

    public function index(Request $request): AnonymousResourceCollection
    {
        $actor = $this->currentMerchantUser($request);
        $this->authorize('manageUsers', $actor);

        $users = MerchantUser::query()
            ->where('merchant_id', $actor->merchant_id)
            ->with('user')
            ->latest('id')
            ->get();

        return MerchantUserResource::collection($users);
    }

    public function store(Request $request, CreateMerchantUser $createMerchantUser): JsonResponse
    {
        $actor = $this->currentMerchantUser($request);
        $this->authorize('manageUsers', $actor);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(8)],
            'role' => ['required', Rule::enum(MerchantUserRole::class)],
        ]);

        $merchant = $actor->merchant;

        if ($merchant === null) {
            abort(403);
        }

        $created = $createMerchantUser->handle(
            $merchant,
            (string) $validated['name'],
            strtolower((string) $validated['email']),
            (string) $validated['password'],
            MerchantUserRole::from((string) $validated['role']),
        );

        return (new MerchantUserResource($created->load('user')))->response()->setStatusCode(201);
    }

    public function destroy(Request $request, string $uuid): JsonResponse
    {
        $actor = $this->currentMerchantUser($request);
        $this->authorize('manageUsers', $actor);

        $target = MerchantUser::query()
            ->where('merchant_id', $actor->merchant_id)
            ->whereHas('user', fn ($query) => $query->where('uuid', $uuid))
            ->firstOrFail();

        if ($target->id === $actor->id) {
            throw new BusinessRuleException('cannot_remove_self', 'Não podes remover a tua própria conta.');
        }

        $target->delete();

        return response()->json(['data' => ['message' => 'Utilizador removido.']]);
    }
}
