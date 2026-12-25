<?php

namespace App\Models;

use App\Enums\Role;
use App\Models\Concerns\ProfilePicture;
use App\Models\Contracts\UploadedFilesInterface;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property Role $role
 */
#[Fillable([
    'name',
    'email',
    'password',
    'gender',
    'address',
    'phone_number',
    'profile_picture',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements UploadedFilesInterface
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, ProfilePicture;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    /**
     * Transaction relation
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'member_id');
    }

    /**
     * Vouchers relation
     */
    public function vouchers(): HasMany
    {
        return $this->hasMany(UserVoucher::class);
    }

    /**
     * Complaint suggestions relation
     */
    public function complaint_suggestions(): HasMany
    {
        return $this->hasMany(ComplaintSuggestion::class);
    }

    /**
     * Return column name for storing file name
     */
    public function fileColumn(): string
    {
        return 'profile_picture';
    }

    /**
     * File path for storing and getting uploaded file
     */
    public function getFilePath(): string
    {
        return 'images';
    }

    /**
     * Get storage name
     */
    public function getStorageName(): string
    {
        return 'public';
    }

    /**
     * Mutator for getting file asset path
     */
    public function getFileAsset(): ?string
    {
        if (! $this->hasFile() || $this->isDefaultFileName()) {
            return asset('img/profile/'.$this->getDefaultFileName());
        }

        return $this->getFileStorage()->url($this->getFullFilePath());
    }
}
