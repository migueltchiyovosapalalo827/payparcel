<?php

declare(strict_types=1);

use App\Domain\Risk\DTOs\RiskSignals;
use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Enums\RiskLevel;
use App\Domain\Risk\Services\RuleBasedRiskEngine;

function signals(
    int $overdue = 0,
    int $active = 0,
    int $requested = 60000,
    ?int $average = null,
    int $age = 400,
    int $success = 0,
    int $velocity = 0,
    int $mediumLimit = 150000,
): RiskSignals {
    return new RiskSignals($overdue, $active, $requested, $average, $age, $success, $velocity, $mediumLimit);
}

it('matches the documented factor examples', function () {
    $engine = new RuleBasedRiskEngine;

    expect($engine->score(signals(overdue: 2))->factors[0]->contribution)->toBe(30)
        ->and($engine->score(signals(active: 3))->factors[1]->contribution)->toBe(15)
        ->and($engine->score(signals(requested: 90000, average: 30000))->factors[2]->contribution)->toBe(15)
        ->and($engine->score(signals(age: 10))->factors[3]->contribution)->toBe(12)
        ->and($engine->score(signals(success: 5))->factors[4]->contribution)->toBe(-8);
});

it('approves a low-risk first purchase', function () {
    $score = (new RuleBasedRiskEngine)->score(signals(age: 400, requested: 40000));

    expect($score->score)->toBe(0)
        ->and($score->level)->toBe(RiskLevel::Low)
        ->and($score->decision)->toBe(RiskDecision::Approved)
        ->and($score->fraudFlags)->toBe([]);
});

it('sends medium scores over the value limit to manual review', function () {
    $score = (new RuleBasedRiskEngine)->score(signals(
        overdue: 2,
        age: 10,
        requested: 200000,
        mediumLimit: 150000,
    ));

    expect($score->level)->toBe(RiskLevel::Medium)
        ->and($score->decision)->toBe(RiskDecision::ManualReview);
});

it('declines high scores and flags velocity fraud', function () {
    $score = (new RuleBasedRiskEngine)->score(signals(
        overdue: 3,
        active: 4,
        age: 3,
        velocity: 4,
        requested: 90000,
        average: 30000,
    ));

    expect($score->score)->toBeGreaterThanOrEqual(71)
        ->and($score->level)->toBe(RiskLevel::High)
        ->and($score->decision)->toBe(RiskDecision::Declined)
        ->and($score->fraudFlags)->toContain('purchase_velocity')
        ->and($score->fraudFlags)->toContain('amount_vs_average');
});
