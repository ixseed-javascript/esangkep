<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Meeting extends Model
{
    use HasFactory;

    public const TYPE_REGULAR = 'regular';
    public const TYPE_SPECIAL = 'special';
    public const TYPE_COMMUNITY = 'community';
    public const TYPE_SOCIAL = 'social';

    public const STATUS_UPCOMING = 'upcoming';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const VISIBILITY_PUBLISHED = 'published';
    public const VISIBILITY_INTERNAL = 'internal';

    protected $fillable = [
        'title',
        'description',
        'meeting_date',
        'start_time',
        'location',
        'meeting_type',
        'status',
        'visibility',
        'minutes_summary',
        'minutes_points',
        'minutes_conclusions',
        'documentation_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
        ];
    }

    public static function typeLabels(): array
    {
        return [
            self::TYPE_REGULAR => 'Sangkep Rutin',
            self::TYPE_SPECIAL => 'Sangkep Khusus',
            self::TYPE_COMMUNITY => 'Pertemuan Warga',
            self::TYPE_SOCIAL => 'Koordinasi Sosial',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_UPCOMING => 'Akan Datang',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
        ];
    }

    public function typeLabel(): string
    {
        return self::typeLabels()[$this->meeting_type] ?? ucfirst($this->meeting_type);
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? ucfirst($this->status);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function agendas(): HasMany
    {
        return $this->hasMany(MeetingAgenda::class)->orderBy('sort_order');
    }

    public function aspirations(): HasMany
    {
        return $this->hasMany(Aspiration::class);
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class);
    }
}
