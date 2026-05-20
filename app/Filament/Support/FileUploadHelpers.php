<?php

namespace App\Filament\Support;

use Filament\Forms\Components\BaseFileUpload;
use Illuminate\Filesystem\FilesystemAdapter;
use Throwable;

class FileUploadHelpers
{
    public static function fetchFileInformationCondition(): \Closure
    {
        return static function (BaseFileUpload $component): bool {
            $state = $component->getState();

            if (! is_string($state)) {
                return true;
            }

            // If legacy data only stores the filename (without directory), the base
            // FileUpload hydration would drop it when checking for existence.
            // We'll resolve the real path in `getUploadedFileUsing()` instead.
            return str_contains($state, '/');
        };
    }

    public static function getUploadedFileUsing(string $directory): \Closure
    {
        $directory = trim($directory, '/');

        return static function (BaseFileUpload $component, string $file, string | array | null $storedFileNames) use ($directory): ?array {
            /** @var FilesystemAdapter $storage */
            $storage = $component->getDisk();

            $resolvedPath = null;

            foreach (self::candidatePaths($file, $directory) as $candidate) {
                try {
                    if ($storage->exists($candidate)) {
                        $resolvedPath = $candidate;
                        break;
                    }
                } catch (Throwable $exception) {
                    // If existence can't be checked for a given driver, keep going.
                }
            }

            if ($resolvedPath === null) {
                return null;
            }

            $url = null;

            if ($component->getVisibility() === 'private') {
                try {
                    $url = $storage->temporaryUrl($resolvedPath, now()->addMinutes(5));
                } catch (Throwable $exception) {
                    // This driver does not support creating temporary URLs.
                }
            }

            $url ??= $storage->url($resolvedPath);

            $name = basename($resolvedPath);

            if ($component->isMultiple() && is_array($storedFileNames)) {
                $name = $storedFileNames[$resolvedPath]
                    ?? $storedFileNames[$file]
                    ?? $name;
            } elseif (! $component->isMultiple() && is_string($storedFileNames) && filled($storedFileNames)) {
                $name = $storedFileNames;
            }

            $size = 0;
            $type = null;

            try {
                $size = $storage->size($resolvedPath);
                $type = $storage->mimeType($resolvedPath);
            } catch (Throwable $exception) {
                // Best-effort metadata only.
            }

            return [
                'name' => $name,
                'size' => $size,
                'type' => $type,
                'url' => $url,
            ];
        };
    }

    public static function prependDirectoryOnDehydrate(string $directory): \Closure
    {
        $directory = trim($directory, '/');

        return static function (mixed $state) use ($directory): mixed {
            if (blank($state)) {
                return $state;
            }

            if (is_array($state)) {
                return array_map(static fn ($file) => is_string($file) && filled($file) && (! str_contains($file, '/'))
                    ? "{$directory}/{$file}"
                    : $file, $state);
            }

            if (is_string($state) && (! str_contains($state, '/'))) {
                return "{$directory}/{$state}";
            }

            return $state;
        };
    }

    /**
     * @return array<int, string>
     */
    private static function candidatePaths(string $file, string $directory): array
    {
        if (str_contains($file, '/')) {
            return [$file];
        }

        return [
            "{$directory}/{$file}",
            $file,
        ];
    }
}

