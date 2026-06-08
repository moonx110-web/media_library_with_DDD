<?php

namespace App\User\Presentation\Controller;

use App\User\Domain\Service\UserService;
use App\User\Presentation\Request\LoginRequest;
use App\User\Presentation\Request\RegisterUserRequest;
use App\User\Presentation\Validate\Validator;

class AuthController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function login(LoginRequest $loginRequest, Validator $validator): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $loginRequest->all();

            try {
                $validator->validate($data, $loginRequest->rules());

                $userDTO = $this->userService->authenticate(
                    $data['username_or_email'],
                    $data['password']
                );

                // DEBUG: Check what we got
                error_log("=== LOGIN DEBUG ===");
                error_log("User ID: " . ($userDTO->id ?? 'null'));
                error_log("Username: " . ($userDTO->username ?? 'null'));
                error_log("Email: " . ($userDTO->email ?? 'null'));
                error_log("Role: " . ($userDTO->role ?? 'null'));

                // Store in session
                $_SESSION['user'] = $userDTO->toArray();

                error_log("Session stored: " . print_r($_SESSION['user'], true));

                $_SESSION['success_message'] = 'Login successful!';

                // Redirect based on role
                if ($userDTO->role === 'admin') {
                    header('Location: ' . BASE_URL . '/Public/index.php?page=admin-dashboard');
                } else {
                    header('Location: ' . BASE_URL . '/Public/index.php?page=home');
                }
                exit;
            } catch (\App\Exception\ValidationException $e) {
                $errors = json_decode($e->getMessage(), true);
                error_log("Validation Error: " . $e->getMessage());
            } catch (\App\Exception\AuthenticationException $e) {
                $errors['error_message'] = $e->getMessage();
                error_log("Authentication Error: " . $e->getMessage());
            }
        }

        require BASE_PATH . '/view/login.php';
    }

    public function register(RegisterUserRequest $request, Validator $validator): void
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {
                // ✅ SAFE INPUT
                $data = $request->all();

                // ✅ VALIDATE
                $validator->validate($data, $request->rules());

                // ✅ REGISTER USER
                $response = $this->userService->register($data);

                if (!$response->success) {
                    $errors = $response->data ?? [];
                    require BASE_PATH . '/view/register.php';
                    return;
                }

                $_SESSION['success_message'] = $response->message;

                header('Location: ' . BASE_URL . '/Public/index.php?page=login');
                exit;
            } catch (\App\Exception\ValidationException $e) {
                $errors = json_decode($e->getMessage(), true);
            } catch (\Throwable $e) {
                // 🔥 IMPORTANT: catch ALL errors (this prevents 500 blank page)
                $errors['error'] = $e->getMessage();
            }
        }

        require BASE_PATH . '/view/register.php';
    }
    public function logout(): void
    {
        session_unset();
        session_destroy();

        header('Location: ' . BASE_URL . '/Public/index.php?page=index');
        exit;
    }
}
