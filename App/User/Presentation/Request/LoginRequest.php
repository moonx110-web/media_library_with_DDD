<?php

namespace App\User\Presentation\Request;

class LoginRequest
{
    public function all(): array
    {
        return $_POST;
    }

    public function rules(): array
    {
        return [
            'username_or_email' => 'required',
            'password' => 'required|min:6'
        ];
    }
}
