<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Audit\Actions\RecordAuditLog;
use App\Domain\Audit\Enums\AuditAction;
use App\Domain\Ledger\Actions\ReconcileLedger;
use App\Domain\Ledger\Models\Account;
use App\Http\Controllers\Concerns\ResolvesActors;
use App\Http\Controllers\Controller;
use App\Http\Resources\AccountResource;
use App\Http\Resources\LedgerEntryResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LedgerController extends Controller
{
    use ResolvesActors;

    public function accounts(Request $request): AnonymousResourceCollection
    {
        $accounts = Account::query()
            ->latest('id')
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return AccountResource::collection($accounts);
    }

    public function entries(Request $request, string $uuid, RecordAuditLog $recordAuditLog): AnonymousResourceCollection
    {
        $account = Account::query()->where('uuid', $uuid)->firstOrFail();

        $recordAuditLog->handle(
            action: AuditAction::LedgerViewed,
            actor: $this->currentUser($request),
            entity: $account,
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        $entries = $account->entries()
            ->with('account')
            ->latest('id')
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return LedgerEntryResource::collection($entries);
    }

    public function reconciliation(Request $request, ReconcileLedger $reconcileLedger, RecordAuditLog $recordAuditLog): JsonResponse
    {
        $recordAuditLog->handle(
            action: AuditAction::LedgerViewed,
            actor: $this->currentUser($request),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
        );

        return response()->json(['data' => $reconcileLedger->handle()]);
    }
}
