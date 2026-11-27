<?php

namespace App\Support;

/**
 * Mock authentication (mirrors school/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. The suggested demo account
 * (secretaria@escola.com / demo123) is shown on the login screen and maps to
 * "Renata Souza"; other logins derive a display name from the email handle —
 * just like the React store.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'secretaria@escola.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,school:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Usuário';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Usuário';
        $name = $isDemo ? 'Renata Souza' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Secretaria',
            'school' => 'Colégio Horizonte',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Secretaria',
            'school' => '',
        ];
    }
}
