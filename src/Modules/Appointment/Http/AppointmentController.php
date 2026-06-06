<?php

namespace Src\Modules\Appointment\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Src\Modules\Appointment\Actions\AppointmentAction;
use Src\Modules\Shared\Domain\Exceptions\DomainRuleViolation;

class AppointmentController extends Controller
{
    public function index(Request $request, AppointmentAction $action): JsonResponse
    {
        $page = max(1, (int) $request->integer('page', 1));
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        return response()->json($action->paginate($page, $perPage));
    }

    public function show(int $id, AppointmentAction $action): JsonResponse
    {
        $appointment = $action->getById($id);
        if (!$appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        return response()->json($appointment);
    }

    public function store(Request $request, AppointmentAction $action): JsonResponse
    {
        try {
            return response()->json($action->create($request->all()), 201);
        } catch (DomainRuleViolation $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    public function update(Request $request, int $id, AppointmentAction $action): JsonResponse
    {
        try {
            $appointment = $action->update($id, $request->all());
        } catch (DomainRuleViolation $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$appointment) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        return response()->json($appointment);
    }

    public function destroy(int $id, AppointmentAction $action): JsonResponse|Response
    {
        if (!$action->delete($id)) {
            return response()->json(['message' => 'Appointment not found'], 404);
        }

        return response()->noContent();
    }
}
