<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DietMeal extends Model
{
    protected $fillable = [
        'diet_plan_id',
        'meal_name',
        'meal_time',
        'description',
        'calories',
        'protein',
        'carbohydrate',
        'fat',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'protein' => 'decimal:2',
            'carbohydrate' => 'decimal:2',
            'fat' => 'decimal:2',
        ];
    }

    public function dietPlan(): BelongsTo
    {
        return $this->belongsTo(DietPlan::class);
    }
}
