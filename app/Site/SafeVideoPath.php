<?php

namespace App\Site;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/* The address that plays videos only gives files of the public storage. The files of EduEx stay as they are. */
class SafeVideoPath
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('api/video/stream') && ! $this->isSafe($request->query('path'))) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return $next($request);
    }

    private function isSafe(mixed $path): bool
    {
        if (! is_string($path) || str_contains($path, "\0")) {
            return false;
        }
        // The same changes FileController makes, then the real place of the file
        $clean = str_replace('storage/', '', $path);
        $clean = str_starts_with($clean, '/') ? substr($clean, 1) : $clean;
        $root = realpath(storage_path('app/public'));
        $file = realpath(storage_path('app/public/'.$clean));

        return $root && $file && is_file($file) && str_starts_with($file, $root.DIRECTORY_SEPARATOR);
    }
}
