<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CreateFileSymlink extends Command
{
    protected $signature = 'storage:link-files';
    protected $description = 'Create a symbolic link for files directory';

    public function handle()
    {
        try {
            Storage::disk('private')->makeDirectory('files');
            $target = storage_path('app/private/files');
            $link = public_path('storage/files');

            if (file_exists($link)) {
                return $this->error('The "public/storage/files" directory already exists.');
            }

            if (windows_os()) {
                exec("mklink /D \"$link\" \"$target\"");
            } else {
                symlink($target, $link);
            }

            $this->info('The [public/storage/files] directory has been linked.');
            return true;

        } catch (\Exception $e) {
            $this->error('Error creating symlink: ' . $e->getMessage());
            return false;
        }
    }
}