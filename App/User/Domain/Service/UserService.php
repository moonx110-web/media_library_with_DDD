<?php

namespace App\User\Domain\Service;

use App\User\Domain\Repository\UserInterface;
use App\Exception\NotFoundException;
use App\User\Domain\Entity\User;
use App\User\Application\DTO\UserDTO;
use App\User\Application\DTO\UserMapper;
use App\User\Application\DTO\ResponseDTO;
use App\Exception\AuthenticationException;

class UserService
{
    private UserInterface $repo;

    public function __construct(UserInterface $repo)
    {
        $this->repo = $repo;
    }
    public function authenticate(
        string $usernameOrEmail,
        string $password
    ): ?UserDTO {

        $user = $this->findUserByUsernameOrEmail($usernameOrEmail);

        /**
         * SECURITY FIX:
         * Do NOT reveal whether user exists or not
         */
        if (
            !$user ||
            !password_verify($password, $user->getPassword())
        ) {
            throw new AuthenticationException("Invalid credentials", []);
        }

        return UserMapper::toDTO($user);
    }
    public function register(array $data): ResponseDTO
    {
        $username = trim($data['username']);
        $email    = trim($data['email']);
        $password = $data['password'];
        $role     = $data['role'] ?? 'user'; // Add role support

        // check duplicate
        if ($this->repo->findByUsername($username)) {
            return new ResponseDTO(false, 'Username already exists', ['username' => 'taken']);
        }

        if ($this->repo->findByEmail($email)) {
            return new ResponseDTO(false, 'Email already exists', ['email' => 'taken']);
        }

        // create user with role
        $this->repo->create([
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => $role  // Add role here
        ]);

        return new ResponseDTO(true, 'Registration successful');
    }
    public function getByUsernameOrEmail(
        string $usernameOrEmail
    ): ?UserDTO {
        $user = $this->findUserByUsernameOrEmail($usernameOrEmail);

        return $user instanceof User
            ? UserMapper::toDTO($user)
            : null;
    }

    private function validateUniqueUser(
        string $username,
        string $email
    ): ResponseDTO {
        $errors = [];

        if ($this->repo->findByUsername($username) !== null) {
            $errors['username'] = 'Username is already taken.';
        }

        if ($this->repo->findByEmail($email) !== null) {
            $errors['email'] = 'Email is already registered.';
        }

        if (!empty($errors)) {
            return new ResponseDTO(
                false,
                'Validation failed.',
                $errors
            );
        }

        return new ResponseDTO(
            true,
            'User is valid.'
        );
    }

    private function findUserByUsernameOrEmail(string $usernameOrEmail): ?User
    {

        $user = $this->repo
            ->findByUsername($usernameOrEmail);

        if ($user === null) {

            $user = $this->repo
                ->findByEmail($usernameOrEmail);
        }

        return $user instanceof User ? $user : null;
    }
}
