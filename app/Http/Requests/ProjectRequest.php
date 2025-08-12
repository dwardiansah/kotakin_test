<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');
        return [
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
            'meta' => 'nullable|string',
            'status_id' => 'nullable|uuid|exists:statuses,id',
            'attachment' => 'nullable|file|mimes:pdf|mimetypes:application/pdf|min:100|max:500',
        ];
    }
}
