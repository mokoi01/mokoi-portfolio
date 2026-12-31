<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * Localized validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('messages.validation.required'),
            'email' => __('messages.validation.email'),
            'string' => __('messages.validation.string'),
            'min.string' => __('messages.validation.min'),
            'max.string' => __('messages.validation.max'),
            'website.max' => __('messages.validation.honeypot'),
        ];
    }

    /**
     * Localized attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('ui.contact.name'),
            'email' => __('ui.contact.email'),
            'subject' => __('ui.contact.subject'),
            'message' => __('ui.contact.message'),
        ];
    }
}
