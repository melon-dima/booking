<?php

namespace Src\Modules\Specialist\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Src\Modules\Specialist\Actions\SpecialistAction;

class SpecialistController extends Controller
{
    public function index(Request $request, SpecialistAction $action): JsonResponse
    {
        $page = max(1, (int) $request->integer('page', 1));
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        return response()->json($action->paginate($page, $perPage));
    }

    public function show(int $id, SpecialistAction $action): JsonResponse
    {
        $specialist = $action->getById($id);
        if (!$specialist) {
            return response()->json(['message' => 'Specialist not found'], 404);
        }

        return response()->json($specialist);
    }

    public function store(Request $request, SpecialistAction $action): JsonResponse
    {
        return response()->json($action->create($request->all()), 201);
    }

    public function update(Request $request, int $id, SpecialistAction $action): JsonResponse
    {
        $specialist = $action->update($id, $request->all());
        if (!$specialist) {
            return response()->json(['message' => 'Specialist not found'], 404);
        }

        return response()->json($specialist);
    }

    public function destroy(int $id, SpecialistAction $action): JsonResponse|Response
    {
        if (!$action->delete($id)) {
            return response()->json(['message' => 'Specialist not found'], 404);
        }

        return response()->noContent();
    }
}
