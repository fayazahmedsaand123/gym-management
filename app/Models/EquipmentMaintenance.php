<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EquipmentMaintenance extends Model
{
    use SoftDeletes;

    public const TYPES = [
        'routine' => 'Routine',
        'repair' => 'Repair',
        'inspection' => 'Inspection',
    ];

    protected $table = 'equipment_maintenance';

    protected $fillable = [
        'equipment_id',
        'maintenance_date',
        'type',
        'cost',
        'vendor',
        'description',
        'next_due_date',
        'performed_by',
    ];

    protected function casts(): array
    {
        return [
            'maintenance_date' => 'date',
            'next_due_date' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function scopeDueSoon(Builder $query): Builder
    {
        return $query->whereNotNull('next_due_date')
            ->whereDate('next_due_date', '<=', now()->addDays(7));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('vendor', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhereHas('equipment', function (Builder $query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('equipment_code', 'like', "%{$term}%");
                });
        });
    }
}
