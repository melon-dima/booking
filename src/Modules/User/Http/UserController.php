<?php

namespace Src\Modules\User\Http;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Src\Modules\User\Actions\CreateUserAction;
use Src\Modules\User\Actions\DeleteUserAction;
use Src\Modules\User\Actions\GetUserAction;
use Src\Modules\User\Actions\ListUsersAction;
use Src\Modules\User\Actions\UpdateUserAction;

class UserController extends Controller
{
    public function index(Request $request, ListUsersAction $action): JsonResponse
    {
        $page = max(1, (int) $request->integer('page', 1));
        $perPage = max(1, min(100, (int) $request->integer('per_page', 15)));

        $users = $action->execute($page, $perPage);

        return response()->json($users);
    }

    public function show(int $id, GetUserAction $action): JsonResponse
    {
        $user = $action->execute($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($user);
    }

    public function store(Request $request, CreateUserAction $action): JsonResponse
    {
        $user = $action->execute($request->all());

        return response()->json($user, 201);
    }

    public function update(Request $request, int $id, UpdateUserAction $action): JsonResponse
    {
        $user = $action->execute($id, $request->all());
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($user);
    }

    public function destroy(int $id, DeleteUserAction $action): JsonResponse|Response
    {
        $deleted = $action->execute($id);
        if (!$deleted) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->noContent();
    }
}
