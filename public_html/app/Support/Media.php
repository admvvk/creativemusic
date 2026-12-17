<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

final class Media
{
    private const PLACEHOLDER_COVER = '/assets/images/placeholder-cover.svg';

    public function __construct(
        private readonly string $rootPath,
        private readonly string $baseUrl = '/media'
    ) {
    }

    public function coverUrl(array $creator, ?array $project = null, ?array $album = null): string
    {
        $segments = $this->entitySegments($creator, $project, $album);
        $segments[] = 'cover.jpg';

        return $this->isFile($segments)
            ? $this->url($segments)
            : self::PLACEHOLDER_COVER;
    }

    public function aboutText(array $creator, ?array $project = null, ?array $album = null): ?string
    {
        $segments = $this->entitySegments($creator, $project, $album);
        $segments[] = 'about.txt';
        $path = $this->absolutePath($segments);

        if (!is_file($path)) {
            return null;
        }

        $content = file_get_contents($path);
        if ($content === false) {
            return null;
        }

        $content = trim($content);

        return $content === '' ? null : $content;
    }

    public function trackUrl(array $creator, array $project, array $album, array $track): ?string
    {
        $segments = $this->entitySegments($creator, $project, $album);
        $segments[] = $this->safeSegment((string) $track['title']) . '.mp3';

        return $this->isFile($segments) ? $this->url($segments) : null;
    }

    /**
     * @return list<string>
     */
    private function entitySegments(array $creator, ?array $project = null, ?array $album = null): array
    {
        $segments = [$this->safeSegment((string) $creator['name'])];

        if ($project !== null) {
            $segments[] = $this->safeSegment((string) $project['name']);
        }

        if ($album !== null) {
            $segments[] = $this->safeSegment((string) $album['name']);
        }

        return $segments;
    }

    private function safeSegment(string $segment): string
    {
        if (
            $segment === ''
            || $segment === '.'
            || $segment === '..'
            || str_contains($segment, '/')
            || str_contains($segment, '\\')
            || str_contains($segment, "\0")
        ) {
            throw new RuntimeException('Invalid media path segment.');
        }

        return $segment;
    }

    /**
     * @param list<string> $segments
     */
    private function absolutePath(array $segments): string
    {
        return rtrim($this->rootPath, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . implode(DIRECTORY_SEPARATOR, $segments);
    }

    /**
     * @param list<string> $segments
     */
    private function isFile(array $segments): bool
    {
        return is_file($this->absolutePath($segments));
    }

    /**
     * @param list<string> $segments
     */
    private function url(array $segments): string
    {
        return rtrim($this->baseUrl, '/') . '/' . implode('/', array_map('rawurlencode', $segments));
    }
}
