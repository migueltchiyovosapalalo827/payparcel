<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Risk\Enums\RiskDecision;
use App\Domain\Risk\Enums\RiskLevel;
use App\Domain\Risk\Models\RiskAssessment;
use App\Http\Controllers\Controller;
use App\Http\Resources\RiskAssessmentResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class RiskAssessmentController extends Controller
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'level' => ['sometimes', Rule::enum(RiskLevel::class)],
            'decision' => ['sometimes', Rule::enum(RiskDecision::class)],
        ]);

        $assessments = RiskAssessment::query()
            ->with(['order', 'customer'])
            ->when($request->filled('level'), fn ($query) => $query->where('level', $request->string('level')->toString()))
            ->when($request->filled('decision'), fn ($query) => $query->where('decision', $request->string('decision')->toString()))
            ->latest('id')
            ->paginate(min((int) $request->integer('per_page', 25), 100));

        return RiskAssessmentResource::collection($assessments);
    }
}
