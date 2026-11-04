<?php

namespace Preinsext\Support\Deploy;

use RuntimeException;

final class DeploymentTagPolicy
{
    const ACTION_CREATE = 'create';
    const ACTION_REUSE = 'reuse';

    /**
     * @return string[]
     */
    public static function availableDailyTags(string $remoteTagOutput): array
    {
        $tags = [];
        $lines = preg_split('/\r\n|\r|\n/', trim($remoteTagOutput));

        foreach ($lines === false ? [] : $lines as $line) {
            if ($line === '') {
                continue;
            }

            $parts = preg_split('/\s+/', trim($line));
            if (!is_array($parts) || count($parts) < 2) {
                continue;
            }

            $ref = $parts[1];
            if (strpos($ref, 'refs/tags/') !== 0) {
                continue;
            }

            $tag = substr($ref, strlen('refs/tags/'));
            if (substr($tag, -3) === '^{}') {
                $tag = substr($tag, 0, -3);
            }

            if (preg_match('/^\d{8}$/D', $tag) === 1) {
                $tags[$tag] = true;
            }
        }

        $available = array_map('strval', array_keys($tags));
        rsort($available, SORT_STRING);

        return $available;
    }

    public static function remoteTagCommitHash(string $remoteTagOutput, string $tag): ?string
    {
        if (preg_match('/^\d{8}$/D', $tag) !== 1) {
            return null;
        }

        $directHash = null;
        $peeledHash = null;
        $lines = preg_split('/\r\n|\r|\n/', trim($remoteTagOutput));
        foreach ($lines === false ? [] : $lines as $line) {
            $parts = preg_split('/\s+/', trim($line));
            if (!is_array($parts) || count($parts) < 2) {
                continue;
            }

            if ($parts[1] === 'refs/tags/' . $tag) {
                $directHash = $parts[0];
            } elseif ($parts[1] === 'refs/tags/' . $tag . '^{}') {
                $peeledHash = $parts[0];
            }
        }

        return $peeledHash !== null ? $peeledHash : $directHash;
    }

    public static function action(string $version, string $headHash, ?string $existingTagHash): string
    {
        if (!preg_match('/^\d{8}$/D', $version)) {
            throw new RuntimeException('La version no es valida para crear un tag: ' . $version);
        }

        $headHash = trim($headHash);
        if ($headHash === '') {
            throw new RuntimeException('No se pudo determinar el commit HEAD para el tag.');
        }

        if ($existingTagHash === null || trim($existingTagHash) === '') {
            return self::ACTION_CREATE;
        }

        if (trim($existingTagHash) === $headHash) {
            return self::ACTION_REUSE;
        }

        throw new RuntimeException(
            sprintf('El tag %s ya existe y apunta a un commit distinto de HEAD.', $version)
        );
    }
}
