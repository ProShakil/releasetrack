<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DeploymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Authorization is handled by DeploymentPolicy in the controller.
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'module' => ['nullable', 'string', 'max:150'],
            'change_type' => ['required', 'string', Rule::in(['feature', 'bugfix', 'hotfix', 'enhancement', 'maintenance'])],
            'priority' => ['required', 'integer', 'in:1,2,3,4'],
            'description' => ['nullable', 'string'],
            'scheduled_at' => ['nullable', 'date'],
            'rollback_notes' => ['nullable', 'string'],
        ];

        if ($this->isMethod('post')) {
            $rules['project_id'] = ['required', Rule::exists('projects', 'id')->where(fn ($q) => $q->where('status', 1)->whereIn('id', $this->user()->accessibleProjectIds()))];
        }

        return $rules;
    }
}
