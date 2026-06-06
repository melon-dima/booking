<?php

namespace Src\Modules\Business\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Src\Modules\Business\Actions\BusinessAction;

class BusinessController extends Controller
{
    public function index(Request $request, BusinessAction $action): JsonResponse
    {
        $page = max(1, (int) $request->integer('page', 1));
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        return response()->json($action->paginate($page, $perPage));
    }

    public function show(int $id, BusinessAction $action): JsonResponse
    {
        $business = $action->getById($id);
        if (!$business) {
            return response()->json(['message' => 'Business not found'], 404);
        }

        return response()->json($business);
    }

    public function store(Request $request, BusinessAction $action): JsonResponse
    {
        return response()->json($action->create($request->all()), 201);
    }

    public function update(Request $request, int $id, BusinessAction $action): JsonResponse
    {
        $business = $action->update($id, $request->all());
        if (!$business) {
            return response()->json(['message' => 'Business not found'], 404);
        }

        return response()->json($business);
    }

    public function destroy(int $id, BusinessAction $action): JsonResponse|Response
    {
        if (!$action->delete($id)) {
            return response()->json(['message' => 'Business not found'], 404);
        }

        return response()->noContent();
    }
}
