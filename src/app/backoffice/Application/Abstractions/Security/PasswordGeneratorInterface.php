<?php

namespace Backoffice\Application\Abstractions\Security;

interface PasswordGeneratorInterface
{
    public function generate(int $length): string;
}