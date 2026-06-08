<?php

namespace App\User\Presentation\Request;

class RegisterUserRequest
{
    public function all(): array
    {
        return $_POST ?? [];
    }

    public function rules(): array
    {
        return [
            'username' => 'required|min:3',
            'email'    => 'required|email',
            'password' => 'required|min:6'
        ];
    }
}
