<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketStatus extends Model
{
    protected $fillable = ['key', 'label', 'is_terminal', 'sort_order'];

    protected function casts(): array
    {
        return ['is_terminal' => 'boolean', 'sort_order' => 'integer'];
    }
}
