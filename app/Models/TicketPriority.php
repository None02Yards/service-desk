<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketPriority extends Model
{
    protected $fillable = ['key', 'label', 'level'];

    protected function casts(): array
    {
        return ['level' => 'integer'];
    }
}
