<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Decision extends Model
{
    use HasFactory;

    public const VISIBILITY_PUBLISHED = 'published';
    public const VISIBILITY_INTERNAL = 'internal';

    protected $fillable = [
        'meeting_id',
        'title',
        'description',
        'decision_date',
        'visibility',
        'responsible_person_id',
        'target_date',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'decision_date' => 'date',
            'target_date' => 'date',
        ];
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function responsiblePerson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_person_id');
    }

    public function actionItems(): HasMany
    {
        return $this->hasMany(ActionItem::class);
    }

    public function getAverageProgressAttribute(): int
    {
        if ($this->relationLoaded('actionItems')) {
            if ($this->actionItems->isEmpty()) {
                return 0;
            }

            return (int) round($this->actionItems->avg('progress_percentage'));
        }

        $count = $this->actionItems()->count();
        if ($count === 0) {
            return 0;
        }

        return (int) round($this->actionItems()->avg('progress_percentage'));
    }

    public function getOverallStatusAttribute(): string
    {
        $items = $this->relationLoaded('actionItems') ? $this->actionItems : $this->actionItems()->get();
        if ($items->isEmpty()) {
            return ActionItem::STATUS_NOT_STARTED;
        }
        if ($items->every(fn ($i) => $i->status === ActionItem::STATUS_COMPLETED)) {
            return ActionItem::STATUS_COMPLETED;
        }
        if ($items->contains(fn ($i) => $i->status === ActionItem::STATUS_DELAYED || $i->is_overdue)) {
            return ActionItem::STATUS_DELAYED;
        }
        if ($items->contains(fn ($i) => $i->progress_percentage > 0 || $i->status === ActionItem::STATUS_IN_PROGRESS)) {
            return ActionItem::STATUS_IN_PROGRESS;
        }

        return ActionItem::STATUS_NOT_STARTED;
    }
}
