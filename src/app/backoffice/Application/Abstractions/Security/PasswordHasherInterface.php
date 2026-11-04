<?php

namespace Backoffice\Application\Abstractions\Security;

interface PasswordHasherInterface
{
    public function hash(string $plainPassword): string;

    public function verify(string $plainPassword, string $storedPasswordHash): bool;
}
