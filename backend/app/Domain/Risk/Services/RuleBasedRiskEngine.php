<?php

declare(strict_types=1);

namespace App\Domain\Risk\Services;

use App\Domain\Risk\DTOs\RiskFactor;
use App\Domain\Risk\DTOs\RiskScore;
use App\Domain\Risk\DTOs\RiskSignals;
use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Enums\RiskLevel;

final class RuleBasedRiskEngine
{
    public function score(RiskSignals $signals): RiskScore
    {
        $factors = [
            $this->overdueFactor($signals->overdueInstallments),
            $this->activePlansFactor($signals->activePlans),
            $this->amountVsAverageFactor($signals->requestedAmount, $signals->historicalAverage),
            $this->accountAgeFactor($signals->accountAgeDays),
            $this->successfulPurchasesFactor($signals->successfulPurchases),
            $this->velocityFactor($signals->submissionsLast24h),
        ];

        $raw = array_sum(array_map(static fn (RiskFactor $factor): int => $factor->contribution, $factors));
        $score = max(0, min(100, $raw));
        $level = RiskLevel::fromScore($score);

        $fraudFlags = [];
        foreach ($factors as $factor) {
            if ($factor->fraudFlag) {
                $fraudFlags[] = $factor->code;
            }
        }

        $decision = match ($level) {
            RiskLevel::High => RiskDecision::Declined,
            RiskLevel::Low => RiskDecision::Approved,
            RiskLevel::Medium => $signals->requestedAmount > $signals->mediumMaxAutoApproveCents
                ? RiskDecision::ManualReview
                : RiskDecision::Approved,
        };

        return new RiskScore($score, $level, $decision, $factors, $fraudFlags);
    }

    private function overdueFactor(int $count): RiskFactor
    {
        $contribution = min(35, $count * 15);

        return new RiskFactor(
            code: 'overdue_installments',
            label: 'Prestações em atraso',
            weight: 35,
            contribution: $contribution,
            input: $count,
        );
    }

    private function activePlansFactor(int $count): RiskFactor
    {
        $contribution = min(20, $count * 5);

        return new RiskFactor(
            code: 'active_plans',
            label: 'Planos activos',
            weight: 20,
            contribution: $contribution,
            input: $count,
        );
    }

    private function amountVsAverageFactor(int $requested, ?int $average): RiskFactor
    {
        $ratio = ($average !== null && $average > 0) ? $requested / $average : 0.0;
        $contribution = $ratio > 1.0 ? min(20, (int) round(7.5 * ($ratio - 1))) : 0;
        $anomalous = $ratio >= 3.0;

        return new RiskFactor(
            code: 'amount_vs_average',
            label: 'Valor pedido vs histórico médio',
            weight: 20,
            contribution: $contribution,
            input: round($ratio, 2),
            fraudFlag: $anomalous,
        );
    }

    private function accountAgeFactor(int $days): RiskFactor
    {
        $contribution = match (true) {
            $days < 7 => 15,
            $days < 30 => 12,
            $days < 90 => 6,
            default => 0,
        };

        return new RiskFactor(
            code: 'account_age',
            label: 'Antiguidade da conta',
            weight: 15,
            contribution: $contribution,
            input: $days,
        );
    }

    private function successfulPurchasesFactor(int $count): RiskFactor
    {
        $contribution = -min(10, (int) round($count * 1.6));

        return new RiskFactor(
            code: 'successful_purchases',
            label: 'Compras concluídas com sucesso',
            weight: -10,
            contribution: $contribution,
            input: $count,
        );
    }

    private function velocityFactor(int $count): RiskFactor
    {
        $flagged = $count >= 3;
        $contribution = $flagged ? min(20, $count * 5) : 0;

        return new RiskFactor(
            code: 'purchase_velocity',
            label: 'Velocidade de compras (24h)',
            weight: 20,
            contribution: $contribution,
            input: $count,
            fraudFlag: $flagged,
        );
    }
}
