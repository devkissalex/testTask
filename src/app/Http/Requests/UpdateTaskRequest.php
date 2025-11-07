<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:planned,in_progress,done',
            'completion_date' => 'nullable|date',
            'assignee_id' => 'nullable|exists:users,id',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'title is required.',
            'status.required' => 'status is required.',
            'status.in' => 'planned, in_progress, done',
            'assignee_id.exists' => 'The selected assignee does not exist.',
            'attachment.mimes' => 'Invalid attachment file type',
            'attachment.max' => 'The attachment may not be greater than 10MB.',
        ];
    }
}
