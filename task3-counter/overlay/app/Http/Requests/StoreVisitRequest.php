<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url'            => ['nullable', 'string', 'max:2048'],
            'referrer'       => ['nullable', 'string', 'max:2048'],
            'client_ip'      => ['nullable', 'string', 'max:45'],
            'client_city'    => ['nullable', 'string', 'max:120'],
            'client_country' => ['nullable', 'string', 'max:100'],
            'client_device'  => ['nullable', 'string', 'max:20'],
            'client_browser' => ['nullable', 'string', 'max:50'],
            'client_os'      => ['nullable', 'string', 'max:50'],
        ];
    }
}
