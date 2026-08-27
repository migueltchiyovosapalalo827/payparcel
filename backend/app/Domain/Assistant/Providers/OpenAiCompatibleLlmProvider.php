<?php

declare(strict_types=1);

namespace App\Domain\Assistant\Providers;

use App\Domain\Assistant\Contracts\LlmProvider;
use App\Domain\Shared\Exceptions\BusinessRuleException;
use Illuminate\Support\Facades\Http;
use Throwable;

final class OpenAiCompatibleLlmProvider implements LlmProvider
{
    public function complete(string $systemPrompt, string $context, string $question): string
    {
        $baseUrl = rtrim((string) config('payparcel.llm.base_url'), '/');
        $apiKey = (string) config('payparcel.llm.api_key');
        $model = (string) config('payparcel.llm.model');

        try {
            $response = Http::withToken($apiKey)
                ->timeout(20)
                ->acceptJson()
                ->post($baseUrl.'/chat/completions', [
                    'model' => $model,
                    'temperature' => 0.1,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => "Contexto (só deste cliente):\n{$context}\n\nPergunta:\n{$question}"],
                    ],
                ]);
        } catch (Throwable) {
            throw new BusinessRuleException('assistant_unavailable', 'O assistente está indisponível neste momento.', 503);
        }

        if (! $response->successful()) {
            throw new BusinessRuleException('assistant_unavailable', 'O assistente está indisponível neste momento.', 503);
        }

        /** @var mixed $content */
        $content = $response->json('choices.0.message.content');

        if (! is_string($content) || trim($content) === '') {
            throw new BusinessRuleException('assistant_unavailable', 'O assistente não devolveu uma resposta.', 503);
        }

        return trim($content);
    }
}
