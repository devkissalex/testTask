<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Mail\TaskCreatedMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendTaskCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TaskCreated $event): void
    {
        $task = $event->task->load(['assignee', 'project']);

        // Send email to the assignee if exists
        if ($task->assignee && $task->assignee->email) {
            Mail::to($task->assignee->email)
                ->send(new TaskCreatedMail($task));
        }

        // Also send to project owner
        if ($task->project->user && $task->project->user->email) {
            Mail::to($task->project->user->email)
                ->send(new TaskCreatedMail($task));
        }
    }
}
