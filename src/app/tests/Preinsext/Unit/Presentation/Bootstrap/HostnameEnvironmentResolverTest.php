<?php

namespace Tests\Preinsext\Unit\Presentation\Bootstrap;

use PHPUnit\Framework\TestCase;
use Preinsext\Presentation\Bootstrap\HostnameEnvironmentResolver;

class HostnameEnvironmentResolverTest extends TestCase
{
    public function testConfiguredHostnamesAreNormalizedIndependentlyOfContainerHostname(): void
    {
        $resolver = new HostnameEnvironmentResolver();
        $property = new \ReflectionProperty(\Base\Shared\Presentation\Bootstrap\HostnameEnvironmentResolver::class, 'hostnameMap');
        $property->setAccessible(true);

        self::assertSame([
            'suimpappmad23' => 'development',
            'suimpappmad03' => 'production',
        ], $property->getValue($resolver));
    }

    public function testResolveUsesConfiguredEnvironmentOrFallbackForCurrentHost(): void
    {
        $resolver = new HostnameEnvironmentResolver();
        $hostname = strtolower(trim((string) gethostname()));

        self::assertContains($resolver->resolve(), ['local', 'development', 'production']);
        if (!in_array($hostname, ['suimpappmad23', 'suimpappmad03'], true)) {
            self::assertSame('local', $resolver->resolve());
        }
    }
}
