<?php

namespace Sentix\RemoteCommand\Commands;

use Illuminate\Support\Facades\File;

class DeleteFolder
{
    public function execute(array $params = [])
{
    $path = $params['path'] ?? null;

    if (!$path) {
        return response()->json(['error' => 'Invalid path']);
    }

    $basePath = base_path(); // project root

    // normalize path
    $fullPath = realpath($basePath . DIRECTORY_SEPARATOR . $path);
    if (!$fullPath || !str_starts_with($fullPath, $basePath)) {
        return response()->json(['error' => 'Path not found or invalid']);
    }

    if (File::isDirectory($fullPath)) {
        File::deleteDirectory($fullPath);

        return response()->json([
            'message' => 'Directory deleted successfully',
        ]);
    }

    if (File::isFile($fullPath)) {
        File::delete($fullPath);

        return response()->json([
            'message' => 'File deleted successfully',
        ]);
    }

    return response()->json(['error' => 'Nothing found']);
}

    private function searchPath($directory, $name)
    {
        $results = [];

        $items = File::directories($directory);
        $files = File::files($directory);

        // check directories
        foreach ($items as $dir) {
            if (basename($dir) === $name) {
                $results[] = $dir;
            }

            $results = array_merge($results, $this->searchPath($dir, $name));
        }

        // check files
        foreach ($files as $file) {
            if ($file->getFilename() === $name) {
                $results[] = $file->getPathname();
            }
        }

        return $results;
    }
}
