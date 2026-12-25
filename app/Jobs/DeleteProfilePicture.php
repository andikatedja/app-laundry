<?php

namespace App\Jobs;

use App\Exceptions\ProfilePictureException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class DeleteProfilePicture implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        protected string $filePath,
        protected ?string $disk = null,
    ) {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $deleted = Storage::disk($this->disk ?: config('filesystems.default'))->delete($this->filePath);

        if (! $deleted) {
            throw new ProfilePictureException('Error deleting file', 1);
        }
    }
}
