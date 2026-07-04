<?php

namespace App\Support;

use Illuminate\Filesystem\Filesystem as BaseFilesystem;

class Filesystem extends BaseFilesystem
{
    public function replace($path, $content, $mode = null)
    {
        clearstatcache(true, $path);

        $path = realpath($path) ?: $path;
        $tempPath = tempnam(dirname($path), basename($path));

        if ($tempPath === false) {
            file_put_contents($path, $content, LOCK_EX);
            return;
        }

        file_put_contents($tempPath, $content);

        if ($mode) {
            chmod($tempPath, $mode);
        } else {
            chmod($tempPath, 0777 - umask());
        }

        if (@rename($tempPath, $path)) {
            return;
        }

        @unlink($tempPath);
        file_put_contents($path, $content, LOCK_EX);

        if ($mode) {
            chmod($path, $mode);
        }
    }
}
