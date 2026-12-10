<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasUlids;
    use SoftDeletes;

    protected $fillable = [
        'public_id', 'ticket_number', 'requester_id', 'assignee_id',
        'team_id', 'category_id', 'status_id', 'priority_id',
        'type', 'source', 'subject', 'description',
        'first_response_due_at', 'resolution_due_at',
    ];

    protected function casts(): array
    {
        return [
            'first_response_due_at' => 'immutable_datetime',
            'resolution_due_at' => 'immutable_datetime',
            'first_responded_at' => 'immutable_datetime',
            'resolved_at' => 'immutable_datetime',
            'closed_at' => 'immutable_datetime',
        ];
    }

    public function requester(): BelongsTo { return $this->belongsTo(User::class, 'requester_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assignee_id'); }
    public function team(): BelongsTo { return $this->belongsTo(Team::class); }
    public function category(): BelongsTo { return $this->belongsTo(TicketCategory::class, 'category_id'); }
    public function status(): BelongsTo { return $this->belongsTo(TicketStatus::class, 'status_id'); }
    public function priority(): BelongsTo { return $this->belongsTo(TicketPriority::class, 'priority_id'); }
    public function comments(): HasMany { return $this->hasMany(TicketComment::class); }
    public function activity(): HasMany { return $this->hasMany(TicketActivityLog::class); }
}
