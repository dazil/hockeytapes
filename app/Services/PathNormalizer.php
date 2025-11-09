<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PathNormalizer
{
    /**
     * Get the recording path prefix from settings
     */
    public static function getPrefix(): string
    {
        $setting = DB::table('settings')
            ->where('key', 'recording_path_prefix')
            ->first();
        
        return $setting ? $setting->value : '';
    }

    /**
     * Set the recording path prefix in settings
     */
    public static function setPrefix(string $prefix): void
    {
        DB::table('settings')
            ->updateOrInsert(
                ['key' => 'recording_path_prefix'],
                ['value' => $prefix, 'updated_at' => now()]
            );
    }

    /**
     * Normalize a path by removing the prefix
     * Stores paths relative to the prefix (without drive letter/prefix)
     */
    public static function normalizeForStorage(string $path): string
    {
        $prefix = self::getPrefix();
        
        if (empty($prefix)) {
            return self::removeDriveLetter($path);
        }

        // Normalize slashes for comparison
        $normalizedPrefix = self::normalizeSlashes($prefix);
        $normalizedPath = self::normalizeSlashes($path);

        // Remove prefix if it exists
        if (stripos($normalizedPath, $normalizedPrefix) === 0) {
            $relativePath = substr($normalizedPath, strlen($normalizedPrefix));
            // Remove leading slash if present
            return ltrim($relativePath, '/\\');
        }

        // If prefix doesn't match, just remove drive letter
        return self::removeDriveLetter($path);
    }

    /**
     * Get the full path by prepending the prefix
     * Returns the full path for display/use
     */
    public static function getFullPath(string $relativePath): string
    {
        $prefix = self::getPrefix();
        
        if (empty($prefix)) {
            return $relativePath;
        }

        // Normalize slashes
        $normalizedPrefix = rtrim(self::normalizeSlashes($prefix), '/\\');
        $normalizedPath = ltrim(self::normalizeSlashes($relativePath), '/\\');

        // Determine separator based on prefix (Windows uses backslash)
        $separator = (strpos($prefix, '\\') !== false || preg_match('/^[A-Z]:/i', $prefix)) ? '\\' : '/';

        return $normalizedPrefix . $separator . $normalizedPath;
    }

    /**
     * Remove drive letter from Windows paths (e.g., C:\ -> \)
     * Also handles UNC paths
     */
    private static function removeDriveLetter(string $path): string
    {
        // Remove Windows drive letter (C:, D:, etc.)
        $path = preg_replace('/^[A-Z]:/i', '', $path);
        
        // Remove leading slashes/backslashes
        $path = ltrim($path, '/\\');
        
        return $path;
    }

    /**
     * Normalize slashes to forward slashes for comparison
     */
    private static function normalizeSlashes(string $path): string
    {
        return str_replace('\\', '/', $path);
    }

    /**
     * Check if a path is absolute (has drive letter or starts with /)
     */
    public static function isAbsolute(string $path): bool
    {
        // Windows absolute path (drive letter)
        if (preg_match('/^[A-Z]:/i', $path)) {
            return true;
        }
        
        // Unix absolute path
        if (strpos($path, '/') === 0) {
            return true;
        }
        
        // UNC path (Windows network path)
        if (strpos($path, '\\\\') === 0) {
            return true;
        }
        
        return false;
    }
}

