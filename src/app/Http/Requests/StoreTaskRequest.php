<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:planned,in_progress,done',
            'completion_date' => 'nullable|date|after_or_equal:today',
            'assignee_id' => 'nullable|exists:users,id',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240', // 10MB max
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
            'status.in' => 'planned, in_progress, done.',
            'completion_date.after_or_equal' => 'today or in the future.',
            'assignee_id.exists' => '',
            'attachment.mimes' => 'pdf, doc, docx, jpg, jpeg, png, zip, и. тд.',
            'attachment.max' => 'The attachment may not be greater than 10MB.',
        ];
    }
}
