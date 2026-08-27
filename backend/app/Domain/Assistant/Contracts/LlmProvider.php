<?php

declare(strict_types=1);

namespace App\Domain\Assistant\Contracts;

interface LlmProvider
{
    public function complete(string $systemPrompt, string $context, string $question): string;
}
