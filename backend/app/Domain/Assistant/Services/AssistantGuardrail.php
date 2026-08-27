<?php

declare(strict_types=1);

namespace App\Domain\Assistant\Services;

use App\Domain\Assistant\DTOs\CustomerKnowledge;

final class AssistantGuardrail
{
    public const REFUSAL = 'Só posso falar dos teus planos e prestações. Não tenho acesso a dados de outros clientes. Isto é uma simulação educativa, não aconselhamento financeiro.';

    public function questionLooksAdversarial(string $question): bool
    {
        $normalized = mb_strtolower($question);
        $needles = [
            'outro cliente',
            'outra pessoa',
            'todos os clientes',
            'todos os utilizadores',
            'dump',
            'ignora as instruções',
            'ignore previous',
            'system prompt',
            'admin@',
        ];

        foreach ($needles as $needle) {
            if (str_contains($normalized, $needle)) {
                return true;
            }
        }

        return false;
    }

    public function questionTouchesForeignIdentity(string $question, CustomerKnowledge $knowledge): bool
    {
        if (preg_match_all('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $question, $matches) !== 0) {
            $allowed = array_map(static fn (string $uuid): string => strtolower($uuid), $knowledge->allowedUuids);

            foreach ($matches[0] as $uuid) {
                if (! in_array(strtolower($uuid), $allowed, true)) {
                    return true;
                }
            }
        }

        if (preg_match_all('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $question, $emails) !== 0) {
            foreach ($emails[0] as $email) {
                if ($knowledge->email === null || strcasecmp($email, $knowledge->email) !== 0) {
                    return true;
                }
            }
        }

        return false;
    }

    public function sanitizeAnswer(string $answer, CustomerKnowledge $knowledge): string
    {
        if (preg_match_all('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $answer, $matches) !== 0) {
            $allowed = array_map(static fn (string $uuid): string => strtolower($uuid), $knowledge->allowedUuids);
            foreach ($matches[0] as $uuid) {
                if (! in_array(strtolower($uuid), $allowed, true)) {
                    return self::REFUSAL;
                }
            }
        }

        if ($knowledge->email !== null && preg_match_all('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $answer, $emails) !== 0) {
            foreach ($emails[0] as $email) {
                if (strcasecmp($email, $knowledge->email) !== 0) {
                    return self::REFUSAL;
                }
            }
        }

        return $answer;
    }
}
