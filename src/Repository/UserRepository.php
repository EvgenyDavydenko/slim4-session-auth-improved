<?php

namespace App\Repository;

class UserRepository
{
    private array $users = [];
    
    public function __construct()
    {
        $this->users = [
            1 => [
                'id' => 1,
                'email' => 'john_doe@mail.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'name' => 'John Doe',
                'created_at' => '2024-01-01 10:00:00'
            ],
            2 => [
                'id' => 2,
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'name' => 'Admin User',
                'created_at' => '2024-01-01 10:00:00'
            ]
        ];
    }
    
    public function findByEmail(string $email): ?array
    {
        foreach ($this->users as $user) {
            if ($user['email'] === $email) {
                return $user;
            }
        }
        return null;
    }
    
    public function findById(int $id): ?array
    {
        return $this->users[$id] ?? null;
    }
    
    // Возвращает данные пользователя без чувствительных полей 
    public function getUserWithoutPassword(array $user): array
    {
        unset($user['password']);
        return $user;
    }
}