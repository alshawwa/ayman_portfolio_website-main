<?php

namespace App\Http\Requests;

use App\Enums\RequestType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    protected $errorBag = 'contact';

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'required_without:phone', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'required_without:email', 'string', 'max:40', 'regex:/^[\d\s+()-]+$/'],
            'request_type' => ['required', Rule::enum(RequestType::class)],
            'body' => ['required', 'string', 'max:3000'],
            'work_id' => ['nullable', 'integer', 'exists:works,id'],
            'website' => ['prohibited'], // honeypot, hidden from humans
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#contact';
    }

    public function attributes(): array
    {
        return __('site.contact.fields');
    }
}
