<?php

namespace Tests\Shared\Unit\Deploy;

use PHPUnit\Framework\TestCase;
use Preinsext\Support\Deploy\DeploymentTagPolicy;
use RuntimeException;

require_once dirname(__DIR__, 6) . '/.support/deploy/DeploymentTagPolicy.php';

class DeploymentTagPolicyTest extends TestCase
{
    public function testListsOnlyDailyTagsAndSortsThemNewestFirst(): void
    {
        $tags = DeploymentTagPolicy::availableDailyTags(implode("\n", [
            str_repeat('a', 40) . "\trefs/tags/release-20261030",
            str_repeat('b', 40) . "\trefs/tags/20261028",
            str_repeat('c', 40) . "\trefs/tags/20261029",
            str_repeat('d', 40) . "\trefs/tags/20261028^{}",
            'malformed remote ref',
        ]));

        self::assertSame(['20261029', '20261028'], $tags);
    }

    public function testReturnsNoDailyTagsWhenRemoteHasNoMatchingRefs(): void
    {
        self::assertSame([], DeploymentTagPolicy::availableDailyTags(
            str_repeat('a', 40) . "\trefs/tags/v1.0.0\n"
        ));
    }

    public function testUsesPeeledCommitForAnnotatedRemoteTagAndDirectCommitForLightweightTag(): void
    {
        $tagObject = str_repeat('a', 40);
        $annotatedCommit = str_repeat('b', 40);
        $lightweightCommit = str_repeat('c', 40);
        $remoteOutput = implode("\n", [
            $tagObject . "\trefs/tags/20261029",
            $annotatedCommit . "\trefs/tags/20261029^{}",
            $lightweightCommit . "\trefs/tags/20261028",
        ]);

        self::assertSame(
            $annotatedCommit,
            DeploymentTagPolicy::remoteTagCommitHash($remoteOutput, '20261029')
        );
        self::assertSame(
            $lightweightCommit,
            DeploymentTagPolicy::remoteTagCommitHash($remoteOutput, '20261028')
        );
        self::assertNull(DeploymentTagPolicy::remoteTagCommitHash($remoteOutput, 'release-20261029'));
    }

    public function testCreatesTagWhenItDoesNotExist(): void
    {
        self::assertSame(
            DeploymentTagPolicy::ACTION_CREATE,
            DeploymentTagPolicy::action('20261029', str_repeat('a', 40), null)
        );
    }

    public function testReusesTagWhenItAlreadyPointsToHead(): void
    {
        $head = str_repeat('b', 40);

        self::assertSame(
            DeploymentTagPolicy::ACTION_REUSE,
            DeploymentTagPolicy::action('20261029', $head, $head)
        );
    }

    public function testRejectsTagThatPointsToAnotherCommit(): void
    {
        $this->expectException(RuntimeException::class);
        DeploymentTagPolicy::action('20261029', str_repeat('a', 40), str_repeat('c', 40));
    }

    public function testRejectsVersionThatIsNotADailyTag(): void
    {
        $this->expectException(RuntimeException::class);
        DeploymentTagPolicy::action('release-20261029', str_repeat('a', 40), null);
    }
}
