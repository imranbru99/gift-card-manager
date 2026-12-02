<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardManagerDiary extends Model
{
    protected $table = 'b0024_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'location_name', 'minutes_spent', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
