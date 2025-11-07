<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    /**
     * Get all tasks for a project with optional filters.
     *
     * @param int $projectId
     * @param array $filters
     * @return Collection
     */
    public function getTasksByProject(int $projectId, array $filters = []): Collection
    {
        $query = Task::where('project_id', $projectId)
            ->with(['assignee', 'media']);

        // Filter by status
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by assignee
        if (isset($filters['assignee_id'])) {
            $query->where('assignee_id', $filters['assignee_id']);
        }

        // Filter by completion date
        if (isset($filters['completion_date'])) {
            $query->whereDate('completion_date', $filters['completion_date']);
        }

        // Filter by completion date range
        if (isset($filters['completion_date_from'])) {
            $query->whereDate('completion_date', '>=', $filters['completion_date_from']);
        }

        if (isset($filters['completion_date_to'])) {
            $query->whereDate('completion_date', '<=', $filters['completion_date_to']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Find a task by ID.
     *
     * @param int $id
     * @return Task|null
     */
    public function findById(int $id): ?Task
    {
        return Task::with(['project', 'assignee', 'media'])->find($id);
    }

    /**
     * Create a new task.
     *
     * @param array $data
     * @return Task
     */
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    /**
     * Update a task.
     *
     * @param Task $task
     * @param array $data
     * @return Task
     */
    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh(['project', 'assignee', 'media']);
    }

    /**
     * Delete a task.
     *
     * @param Task $task
     * @return bool
     */
    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
