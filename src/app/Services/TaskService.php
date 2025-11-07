<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepositoryInterface;
use App\Events\TaskCreated;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;

class TaskService
{
    /**
     * Create a new TaskService instance.
     */
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    /**
     * Get tasks for a project with filters.
     *
     * @param int $projectId
     * @param array $filters
     * @return Collection
     */
    public function getTasksByProject(int $projectId, array $filters = []): Collection
    {
        return $this->taskRepository->getTasksByProject($projectId, $filters);
    }

    /**
     * Get a single task by ID.
     *
     * @param int $id
     * @return Task|null
     */
    public function getTaskById(int $id): ?Task
    {
        return $this->taskRepository->findById($id);
    }

    /**
     * Create a new task.
     *
     * @param array $data
     * @param UploadedFile|null $attachment
     * @return Task
     */
    public function createTask(array $data, ?UploadedFile $attachment = null): Task
    {
        $task = $this->taskRepository->create($data);

        // Handle file attachment
        if ($attachment) {
            $task->addMedia($attachment)
                ->toMediaCollection('attachments');
        }

        // Dispatch event for email notification
        event(new TaskCreated($task));

        return $task->fresh(['project', 'assignee', 'media']);
    }

    /**
     * Update an existing task.
     *
     * @param Task $task
     * @param array $data
     * @param UploadedFile|null $attachment
     * @return Task
     */
    public function updateTask(Task $task, array $data, ?UploadedFile $attachment = null): Task
    {
        $task = $this->taskRepository->update($task, $data);

        // Handle file attachment
        if ($attachment) {
            // Clear existing attachments
            $task->clearMediaCollection('attachments');
            
            // Add new attachment
            $task->addMedia($attachment)
                ->toMediaCollection('attachments');
        }

        return $task->fresh(['project', 'assignee', 'media']);
    }

    /**
     * Delete a task.
     *
     * @param Task $task
     * @return bool
     */
    public function deleteTask(Task $task): bool
    {
        return $this->taskRepository->delete($task);
    }
}
