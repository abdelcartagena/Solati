<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;
//MODELS
use App\Models\Task;
//SERVICES
use App\Services\TaskService;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService) {}

    public function index(): JsonResponse
    {
        try {

            $tasks = $this->taskService->getTasks(auth()->id());

            return response()->json([
                'message' => 'Listado de tareas',
                'data' => $tasks
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al obtener tareas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        try {

            $task = $this->taskService
                ->createTask([
                    ...$request->validated(),
                    'user_id' => auth()->id()
                ]);

            return response()->json([
                'message' => 'Tarea creada',
                'data' => $task
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al crear tarea',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {

            $task = Task::where('user_id', auth()->id())->find($id);

            if (!$task) {
                return response()->json([
                    'message' => 'Tarea no encontrada'
                ], 404);
            }

            return response()->json([
                'data' => $task
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al consultar tarea',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(UpdateTaskRequest $request, int $id): JsonResponse
    {
        try {

            $task = Task::where('user_id', auth()->id())->find($id);

            if (!$task) {
                return response()->json([
                    'message' => 'Tarea no encontrada'
                ], 404);
            }

            $updatedTask = $this->taskService
                ->updateTask(
                    $id,
                    $request->validated()
                );

            return response()->json([
                'message' => 'Tarea actualizada',
                'data' => $updatedTask
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al actualizar tarea',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {

            $task = Task::where(
                'user_id',
                auth()->id()
            )->find($id);

            if (!$task) {
                return response()->json([
                    'message' => 'Tarea no encontrada'
                ], 404);
            }

            $this->taskService
                ->deleteTask($id);

            return response()->json([
                'message' => 'Tarea eliminada'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Error al eliminar tarea',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}