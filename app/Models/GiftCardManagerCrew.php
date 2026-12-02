<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardManagerCrew extends Model
{
    protected $table = 'b0024_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'overtime_ok', 'crew_note', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
