<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Admin\Actions\GetAdminDashboard;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(GetAdminDashboard $getAdminDashboard): JsonResponse
    {
        return response()->json(['data' => $getAdminDashboard->handle()]);
    }
}
