<?php

namespace Backoffice\Infrastructure\Security;

use Backoffice\Application\Abstractions\Security\PasswordHasherInterface;

class NativePasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plainPassword): string
    {
        return hash('sha256', $plainPassword);
    }

    public function verify(string $plainPassword, string $storedPasswordHash): bool
    {
        if ($plainPassword === '' || $storedPasswordHash === '') {
            return false;
        }

        return hash_equals($storedPasswordHash, $this->hash($plainPassword));
    }
}
