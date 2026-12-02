<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardManagerParty extends Model
{
    protected $table = 'b0024_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'last_visit_on', 'condition_note'];

    protected $casts = ['last_visit_on' => 'date'];
}
