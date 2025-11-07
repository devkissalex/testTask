<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'project' => [
                'id' => $this->project->id,
                'name' => $this->project->name,
            ],
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'completion_date' => $this->completion_date?->format('Y-m-d'),
            'assignee' => $this->assignee ? [
                'id' => $this->assignee->id,
                'name' => $this->assignee->name,
                'email' => $this->assignee->email,
            ] : null,
            'attachment' => $this->getFirstMedia('attachments') ? [
                'url' => $this->getFirstMedia('attachments')->getUrl(),
                'name' => $this->getFirstMedia('attachments')->file_name,
                'size' => $this->getFirstMedia('attachments')->size,
                'mime_type' => $this->getFirstMedia('attachments')->mime_type,
            ] : null,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
