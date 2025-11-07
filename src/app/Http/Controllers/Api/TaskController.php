<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        private TaskService $taskService
    ) {}

    /**
     * Display a listing of tasks for a specific project.
     *
     * @param Request $request
     * @param int $projectId
     * @return AnonymousResourceCollection
     */
    public function index(Request $request, int $projectId): AnonymousResourceCollection
    {
        Project::findOrFail($projectId);

        $filters = $request->only(['status', 'assignee_id', 'completion_date', 'completion_date_from', 'completion_date_to']);

        $tasks = $this->taskService->getTasksByProject($projectId, $filters);

        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created task in storage.
     *
     * @param StoreTaskRequest $request
     * @param int $projectId
     * @return JsonResponse
     */
    public function store(StoreTaskRequest $request, int $projectId): JsonResponse
    {
        Project::findOrFail($projectId);

        $data = $request->validated();
        $data['project_id'] = $projectId;

        $attachment = $request->hasFile('attachment') ? $request->file('attachment') : null;

        $task = $this->taskService->createTask($data, $attachment);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified task.
     *
     * @param int $id
     * @return TaskResource|JsonResponse
     */
    public function show(int $id): TaskResource|JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }

        return new TaskResource($task);
    }

    /**
     * Update the specified task in storage.
     *
     * @param UpdateTaskRequest $request
     * @param int $id
     * @return TaskResource|JsonResponse
     */
    public function update(UpdateTaskRequest $request, int $id): TaskResource|JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }

        $data = $request->validated();
        $attachment = $request->hasFile('attachment') ? $request->file('attachment') : null;

        $task = $this->taskService->updateTask($task, $data, $attachment);

        return new TaskResource($task);
    }

    /**
     * Remove the specified task from storage.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $task = $this->taskService->getTaskById($id);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found',
            ], 404);
        }

        $this->taskService->deleteTask($task);

        return response()->json([
            'message' => 'Task deleted successfully',
        ], 200);
    }
}
