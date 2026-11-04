<?php

namespace Tests\Backoffice\Unit\Application\Service\Recibo;

use Backoffice\Application\Service\Recibo\SolicitudReciboEligibility;
use PHPUnit\Framework\TestCase;

class SolicitudReciboEligibilityTest extends TestCase
{
    /** @dataProvider excludedStates */
    public function testExcludesVerifiedStates(string $state): void
    {
        self::assertFalse((new SolicitudReciboEligibility())->isEligible($state));
    }

    public function excludedStates(): array
    {
        return [['B'], ['P'], ['D']];
    }

    public function testAllowsOtherStableCodes(): void
    {
        self::assertTrue((new SolicitudReciboEligibility())->isEligible('A'));
    }
}
