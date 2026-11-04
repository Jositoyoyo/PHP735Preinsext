<?php

namespace Tests\Shared\Unit\Deploy;

use DateTimeImmutable;
use DateTimeZone;
use PHPUnit\Framework\TestCase;
use Preinsext\Support\Deploy\DeploymentVersionGenerator;

require_once dirname(__DIR__, 6) . '/.support/deploy/DeploymentVersionGenerator.php';

class DeploymentVersionGeneratorTest extends TestCase
{
    public function testGeneratesJsonUsingTheMadridCalendarDateAndUnicode(): void
    {
        $date = new DateTimeImmutable('2026-08-25 22:30:00', new DateTimeZone('UTC'));
        $json = DeploymentVersionGenerator::fromDateTime(
            $date,
            'Europe/Madrid',
            str_repeat('a', 40),
            'Añade versión / detalle',
            [
                'created' => ['zeta.php', 'área/nuevo.php'],
                'modified' => ['src/Foo.php'],
                'deleted' => [],
            ]
        );

        $metadata = json_decode($json, true);

        self::assertSame('20260826', $metadata['version']);
        self::assertSame('Añade versión / detalle', $metadata['commit']['message']);
        self::assertSame(['zeta.php', 'área/nuevo.php'], $metadata['commit']['files']['created']);
        self::assertStringContainsString('Añade versión / detalle', $json);
        self::assertStringNotContainsString('\\u', $json);
        self::assertStringContainsString('/ detalle', $json);
    }

    public function testDeploymentsOnTheSameMadridDayHaveTheSameVersion(): void
    {
        $morning = new DateTimeImmutable('2026-08-26 00:01:00', new DateTimeZone('Europe/Madrid'));
        $evening = new DateTimeImmutable('2026-08-26 23:59:00', new DateTimeZone('Europe/Madrid'));

        $first = json_decode(DeploymentVersionGenerator::fromDateTime(
            $morning,
            'Europe/Madrid',
            str_repeat('b', 40),
            'Commit',
            []
        ), true);
        $second = json_decode(DeploymentVersionGenerator::fromDateTime(
            $evening,
            'Europe/Madrid',
            str_repeat('b', 40),
            'Commit',
            []
        ), true);

        self::assertSame('20260826', $first['version']);
        self::assertSame($first['version'], $second['version']);
    }

    public function testClassifiesRootChangesAndAllSupportedStatuses(): void
    {
        $files = DeploymentVersionGenerator::parseNameStatus(implode("\n", [
            "A\troot-created.php",
            "M\tsrc/modified.php",
            "T\tsrc/type-changed.php",
            "D\tdeleted.php",
            "R100\told-name.php\tnew-name.php",
            "C100\tsource.php\tcopied.php",
            "A\troot-created.php",
        ]));

        self::assertSame(['copied.php', 'new-name.php', 'root-created.php'], $files['created']);
        self::assertSame(['src/modified.php', 'src/type-changed.php'], $files['modified']);
        self::assertSame(['deleted.php', 'old-name.php'], $files['deleted']);
    }

    public function testIgnoresMalformedNameStatusLines(): void
    {
        self::assertSame(
            ['created' => [], 'modified' => [], 'deleted' => []],
            DeploymentVersionGenerator::parseNameStatus("invalid\n")
        );
    }
}
