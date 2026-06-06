<?php

namespace Src\Modules\WorkDay\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;
use Src\Modules\WorkDay\Actions\WorkDayAction;

class WorkDayController extends Controller
{
    public function index(Request $request, WorkDayAction $action): JsonResponse
    {
        $page = max(1, (int) $request->integer('page', 1));
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        return response()->json($action->paginate($page, $perPage));
    }

    public function show(int $id, WorkDayAction $action): JsonResponse
    {
        $workDay = $action->getById($id);
        if (!$workDay) {
            return response()->json(['message' => 'Work day not found'], 404);
        }

        return response()->json($workDay);
    }

    public function store(Request $request, WorkDayAction $action): JsonResponse
    {
        try {
            return response()->json($action->create($request->all()), 201);
        } catch (DomainRuleViolation $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    public function update(Request $request, int $id, WorkDayAction $action): JsonResponse
    {
        try {
            $workDay = $action->update($id, $request->all());
        } catch (DomainRuleViolation $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$workDay) {
            return response()->json(['message' => 'Work day not found'], 404);
        }

        return response()->json($workDay);
    }

    public function destroy(int $id, WorkDayAction $action): JsonResponse|Response
    {
        if (!$action->delete($id)) {
            return response()->json(['message' => 'Work day not found'], 404);
        }

        return response()->noContent();
    }
}
