<?php

namespace Tests\Backoffice\Unit\Domain\Entity;

use Backoffice\Domain\Entity\Administrador\Administrador;
use PHPUnit\Framework\TestCase;

class AdministradorTest extends TestCase
{
    /**
     * @dataProvider allowedEmailDomainProvider
     */
    public function testAllowedEmailDomain(string $email, bool $expected): void
    {
        self::assertSame($expected, Administrador::isAllowedEmailDomain($email));
    }

    public function allowedEmailDomainProvider(): array
    {
        return [
            'root domain' => ['admin@uimp.es', true],
            'subdomain' => ['admin@sede.uimp.es', true],
            'uppercase domain' => ['admin@UIMP.ES', true],
            'external domain' => ['admin@example.com', false],
            'false positive suffix' => ['admin@fakeuimp.es', false],
            'false positive prefix' => ['admin@uimp.es.example.com', false],
        ];
    }
}
