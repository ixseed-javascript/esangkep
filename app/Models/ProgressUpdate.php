<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'action_item_id',
        'user_id',
        'progress_percentage',
        'description',
        'update_date',
        'attachment_path',
    ];

    protected function casts(): array
    {
        return [
            'update_date' => 'date',
            'progress_percentage' => 'integer',
        ];
    }

    public function actionItem(): BelongsTo
    {
        return $this->belongsTo(ActionItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
