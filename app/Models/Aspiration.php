<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aspiration extends Model
{
    use HasFactory;

    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_COMPLETED = 'completed';

    public const VISIBILITY_PUBLIC = 'public';
    public const VISIBILITY_PRIVATE = 'private';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'attachment_path',
        'visibility',
        'status',
        'admin_feedback',
        'meeting_id',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_SUBMITTED => 'Diajukan',
            self::STATUS_UNDER_REVIEW => 'Sedang Ditinjau',
            self::STATUS_ACCEPTED => 'Diterima',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_SCHEDULED => 'Dijadwalkan Sangkep',
            self::STATUS_COMPLETED => 'Selesai',
        ];
    }

    public static function transitionMap(): array
    {
        return [
            self::STATUS_SUBMITTED => [self::STATUS_UNDER_REVIEW, self::STATUS_ACCEPTED, self::STATUS_REJECTED],
            self::STATUS_UNDER_REVIEW => [self::STATUS_ACCEPTED, self::STATUS_REJECTED, self::STATUS_SCHEDULED],
            self::STATUS_ACCEPTED => [self::STATUS_SCHEDULED, self::STATUS_COMPLETED],
            self::STATUS_SCHEDULED => [self::STATUS_COMPLETED],
            self::STATUS_REJECTED => [],
            self::STATUS_COMPLETED => [],
        ];
    }

    public function allowedTransitions(): array
    {
        return self::transitionMap()[$this->status] ?? [];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        if ($newStatus === $this->status) {
            return true;
        }

        return in_array($newStatus, $this->allowedTransitions(), true);
    }

    public function isEditableByOwner(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst($this->status);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AspirationCategory::class, 'category_id');
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(MeetingAgenda::class);
    }
}
