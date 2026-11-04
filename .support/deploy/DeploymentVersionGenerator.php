<?php

namespace Preinsext\Support\Deploy;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use RuntimeException;

final class DeploymentVersionGenerator
{
    public static function now(
        string $timezone,
        string $commitHash,
        string $commitMessage,
        array $files
    ): string {
        return self::fromDateTime(
            new DateTimeImmutable('now'),
            $timezone,
            $commitHash,
            $commitMessage,
            $files
        );
    }

    public static function fromDateTime(
        DateTimeInterface $date,
        string $timezone,
        string $commitHash,
        string $commitMessage,
        array $files
    ): string {
        $targetTimezone = new DateTimeZone($timezone);
        $localizedDate = new DateTimeImmutable('@' . $date->getTimestamp());
        $metadata = [
            'version' => $localizedDate->setTimezone($targetTimezone)->format('Ymd'),
            'commit' => [
                'hash' => trim($commitHash),
                'message' => trim($commitMessage),
                'files' => self::normalizeFiles($files),
            ],
        ];

        $json = json_encode(
            $metadata,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        if ($json === false) {
            throw new RuntimeException('No se ha podido generar el JSON de version: ' . json_last_error_msg());
        }

        return $json . "\n";
    }

    public static function parseNameStatus(string $output): array
    {
        $files = self::emptyFiles();
        $lines = preg_split('/\r\n|\r|\n/', trim($output));

        foreach ($lines === false ? [] : $lines as $line) {
            if ($line === '') {
                continue;
            }

            $parts = explode("\t", $line);
            $status = array_shift($parts);

            if (!is_string($status) || $status === '' || $parts === []) {
                continue;
            }

            $kind = $status[0];

            if ($kind === 'A') {
                $files['created'][] = $parts[0];
            } elseif ($kind === 'D') {
                $files['deleted'][] = $parts[0];
            } elseif ($kind === 'R' && count($parts) >= 2) {
                $files['deleted'][] = $parts[0];
                $files['created'][] = $parts[1];
            } elseif ($kind === 'C' && count($parts) >= 2) {
                $files['created'][] = $parts[1];
            } else {
                $files['modified'][] = $parts[0];
            }
        }

        return self::normalizeFiles($files);
    }

    private static function normalizeFiles(array $files): array
    {
        $normalized = self::emptyFiles();

        foreach (array_keys($normalized) as $type) {
            $paths = isset($files[$type]) && is_array($files[$type]) ? $files[$type] : [];
            $paths = array_filter(array_map('strval', $paths), static function (string $path): bool {
                return $path !== '';
            });
            $paths = array_values(array_unique($paths));
            sort($paths, SORT_STRING);
            $normalized[$type] = $paths;
        }

        return $normalized;
    }

    private static function emptyFiles(): array
    {
        return [
            'created' => [],
            'modified' => [],
            'deleted' => [],
        ];
    }
}
