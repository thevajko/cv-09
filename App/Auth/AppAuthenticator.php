<?php

namespace App\Auth;

use Framework\Auth\DummyUser;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class AppAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        if ($username !== '' && $username === trim($username) && mb_strlen($username) <= 200 && $username === $password) {
            return new DummyUser($username);
        }

        return null;
    }
}
