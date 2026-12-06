<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Trainer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'trainer_code',
        'full_name',
        'email',
        'phone',
        'specialization',
        'qualification',
        'experience_years',
        'salary',
        'joining_date',
        'photo',
        'working_hours',
        'bio',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'joining_date' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    public function trainingPackages(): HasMany
    {
        return $this->hasMany(TrainingPackage::class);
    }

    public function memberPackages(): HasMany
    {
        return $this->hasMany(MemberTrainingPackage::class);
    }

    public function gymClasses(): HasMany
    {
        return $this->hasMany(GymClass::class);
    }

    public function dietPlans(): HasMany
    {
        return $this->hasMany(DietPlan::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return Str::startsWith($this->photo, ['http://', 'https://'])
            ? $this->photo
            : asset('storage/'.$this->photo);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('full_name', 'like', "%{$term}%")
                ->orWhere('trainer_code', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('specialization', 'like', "%{$term}%");
        });
    }
}
