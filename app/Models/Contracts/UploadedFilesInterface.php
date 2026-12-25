<?php

namespace App\Models\Contracts;

use App\Exceptions\ProfilePictureException;
use Illuminate\Http\UploadedFile;

interface UploadedFilesInterface
{
    /**
     * Return column name for storing file name
     */
    public function fileColumn(): string;

    /**
     * Check if previous original value is a file
     */
    public function hasPreviousFile(): bool;

    /**
     * Delete previous file
     */
    public function deletePreviousFile(): void;

    /**
     * Save the file
     *
     *
     *
     * @throws ProfilePictureException
     */
    public function saveFile(UploadedFile $file): void;
}
