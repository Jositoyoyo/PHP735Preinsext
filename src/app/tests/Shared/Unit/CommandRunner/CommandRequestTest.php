<?php

namespace Tests\Shared\Unit\CommandRunner;

use Base\Shared\Contract\CommandRunner\CommandRequest;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class CommandRequestTest extends TestCase
{
    public function testTimeoutIsOptional(): void
    {
        $request = CommandRequest::fromParts(['php', 'console-app.php']);

        self::assertNull($request->getTimeout());
    }

    public function testTimeoutCanBeConfiguredPerRequest(): void
    {
        $request = CommandRequest::fromParts(['php', 'console-app.php'], 120.0);

        self::assertSame(120.0, $request->getTimeout());
    }

    public function testRejectsNegativeTimeout(): void
    {
        $this->expectException(InvalidArgumentException::class);

        CommandRequest::fromParts(['php', 'console-app.php'], -1.0);
    }
}
