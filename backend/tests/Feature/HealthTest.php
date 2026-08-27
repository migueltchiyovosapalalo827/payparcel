<?php

declare(strict_types=1);

it('reports database health', function () {
    $response = $this->getJson('/api/v1/health');

    $response->assertOk()
        ->assertJsonStructure(['status', 'services' => ['database', 'redis', 'rabbitmq']])
        ->assertJsonPath('services.database', 'ok')
        ->assertJsonPath('services.redis', 'skipped')
        ->assertJsonPath('services.rabbitmq', 'skipped')
        ->assertHeader('X-Correlation-Id');
});

it('echoes an incoming correlation id', function () {
    $this->withHeader('X-Correlation-Id', 'req_test_correlation')
        ->getJson('/api/v1/health')
        ->assertOk()
        ->assertHeader('X-Correlation-Id', 'req_test_correlation');
});
