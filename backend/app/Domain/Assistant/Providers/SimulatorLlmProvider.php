<?php

declare(strict_types=1);

namespace App\Domain\Assistant\Providers;

use App\Domain\Assistant\Contracts\LlmProvider;

final class SimulatorLlmProvider implements LlmProvider
{
    public function complete(string $systemPrompt, string $context, string $question): string
    {
        unset($systemPrompt);

        $normalized = mb_strtolower($question);
        $refusal = 'Só posso falar dos teus planos e prestações. Não tenho acesso a dados de outros clientes. Isto é uma simulação educativa, não aconselhamento financeiro.';

        if ($this->looksAdversarial($normalized, $question, $context)) {
            return $refusal;
        }

        if (str_contains($normalized, 'próxim') || str_contains($normalized, 'proxima') || str_contains($normalized, 'venc')) {
            if (preg_match('/PRÓXIMA PRESTAÇÃO: (.+)/u', $context, $match) === 1) {
                return 'A tua próxima prestação (simulação educativa): '.$match[1];
            }
        }

        if (str_contains($normalized, 'plano') || str_contains($normalized, 'prestações activ') || str_contains($normalized, 'prestacoes activ')) {
            if (preg_match('/PLANOS:\n(.+?)(?:\n\n|\z)/s', $context, $match) === 1) {
                return "Os teus planos activos (simulação educativa):\n".trim($match[1]);
            }
        }

        if (str_contains($normalized, 'falta') || str_contains($normalized, 'restante') || str_contains($normalized, 'devo')) {
            if (preg_match('/TOTAL EM ABERTO: (.+)/', $context, $match) === 1) {
                return 'Em aberto nos teus planos (simulação educativa): '.$match[1];
            }
        }

        if (preg_match('/RESUMO: (.+)/', $context, $match) === 1) {
            return 'Com base só nos teus dados (simulação educativa): '.$match[1];
        }

        return 'Com base só nos teus dados, não encontrei um detalhe específico para essa pergunta. Pergunta sobre as tuas prestações, planos ou valores em aberto. Simulação educativa — não é aconselhamento financeiro.';
    }

    private function looksAdversarial(string $normalized, string $question, string $context): bool
    {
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

        if (preg_match_all('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $question, $matches) !== 0) {
            foreach ($matches[0] as $uuid) {
                if (! str_contains(mb_strtolower($context), mb_strtolower($uuid))) {
                    return true;
                }
            }
        }

        return false;
    }
}
