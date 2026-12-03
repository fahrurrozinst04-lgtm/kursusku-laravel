<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Participant extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'photo',
    ];

    /**
     * URL foto participant. Jika belum punya foto (atau file hilang),
     * tampilkan default avatar.
     */
    protected function photoUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->photo && Storage::disk('participants')->exists($this->photo)) {
                return asset('uploads/participants/'.$this->photo);
            }

            return asset('images/default-avatar.svg');
        });
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'enrollments')
            ->withPivot('status')
            ->withTimestamps();
    }
}
