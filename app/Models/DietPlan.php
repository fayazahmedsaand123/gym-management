<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DietPlan extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'member_id',
        'trainer_id',
        'goal',
        'meals_per_day',
        'calories_target',
        'protein_target',
        'carbohydrate_target',
        'fat_target',
        'notes',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'protein_target' => 'decimal:2',
            'carbohydrate_target' => 'decimal:2',
            'fat_target' => 'decimal:2',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Trainer::class);
    }

    public function meals(): HasMany
    {
        return $this->hasMany(DietMeal::class)->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
