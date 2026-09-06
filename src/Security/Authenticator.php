<?php

namespace App\Security;

use App\Entity\User;
use App\Repository\UserRepository;

class Authenticator
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function attempt(string $identifier, string $plainPassword): bool
    {
        $user = $this->userRepository->findByEmailOrUsername($identifier);
        if (!$user || !password_verify($plainPassword, $user->getPassword())) {
            return false;
        }
        $this->startSession($user);
        return true;
    }

    private function startSession(User $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']       = $user->getId();
        $_SESSION['user_name']     = $user->getName();
        $_SESSION['user_surname']  = $user->getSurname();
        $_SESSION['user_email']    = $user->getEmail();
        $_SESSION['user_role']     = $user->getRole();
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        $id = $_SESSION['user_id'] ?? null;
        if ($id === null) {
            return false;
        }

        $role = (new UserRepository())->findRoleById($id);
        $_SESSION['user_role'] = $role;

        return $role === 'admin';
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function name(): ?string
    {
        return $_SESSION['user_name'] ?? null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user_role'] ?? null;
    }
}
