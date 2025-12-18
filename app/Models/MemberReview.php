<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'meeting_id',
        'user_id',
        'current_focus',
        'client_issues',
        'team_issues',
        'assigned_focus',
        'learning_plan',
        'learning_deadline',
        'member_status',
        'tool_suggestions',
    ];

    protected function casts(): array
    {
        return [
            'learning_deadline' => 'date',
        ];
    }

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
