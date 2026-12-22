<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'priority', 'status'])]
class Ticket extends Model
{
    public function activities(): HasMany
    {
        return $this->hasMany(TicketActivity::class);
    }
}
