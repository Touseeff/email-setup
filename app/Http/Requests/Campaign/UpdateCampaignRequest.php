<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'template_sequence' => ['required', 'array', 'min:1'],
            'template_sequence.*' => ['required', 'string', 'exists:email_templates,name'],
            'delay_days' => ['required', 'array'],
            'delay_days.*' => ['required', 'integer', 'min:0'],
        ];
    }
}
