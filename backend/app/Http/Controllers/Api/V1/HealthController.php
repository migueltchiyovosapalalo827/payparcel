<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $services = [
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'rabbitmq' => $this->checkRabbitMq(),
        ];

        $healthy = ! in_array('error', $services, true);

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'services' => $services,
        ], $healthy ? 200 : 503);
    }

    private function checkDatabase(): string
    {
        try {
            DB::select('select 1');

            return 'ok';
        } catch (Throwable) {
            return 'error';
        }
    }

    private function checkRedis(): string
    {
        if (! $this->usesRedis()) {
            return 'skipped';
        }

        try {
            Redis::connection()->command('ping');

            return 'ok';
        } catch (Throwable) {
            return 'error';
        }
    }

    private function checkRabbitMq(): string
    {
        if ((string) config('queue.default') !== 'rabbitmq') {
            return 'skipped';
        }

        try {
            /** @var array{host?: string, port?: int} $host */
            $host = config('queue.connections.rabbitmq.hosts.0', []);
            $hostname = (string) ($host['host'] ?? '127.0.0.1');
            $port = (int) ($host['port'] ?? 5672);

            $socket = @stream_socket_client(
                sprintf('tcp://%s:%d', $hostname, $port),
                $errno,
                $errstr,
                1.0,
            );

            if ($socket === false) {
                return 'error';
            }

            fclose($socket);

            return 'ok';
        } catch (Throwable) {
            return 'error';
        }
    }

    private function usesRedis(): bool
    {
        return in_array((string) config('cache.default'), ['redis'], true)
            || (string) config('session.driver') === 'redis';
    }
}
