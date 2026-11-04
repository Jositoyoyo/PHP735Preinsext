<?php

namespace Backoffice\Infrastructure\Security;

use Backoffice\Application\Abstractions\Security\PasswordGeneratorInterface;

class RandomPasswordGenerator implements PasswordGeneratorInterface
{
    public function generate(int $length): string
    {
        $length = max(12, $length);
        $password = bin2hex(random_bytes((int) ceil($length / 2)));

        return substr($password, 0, $length);
    }
}
