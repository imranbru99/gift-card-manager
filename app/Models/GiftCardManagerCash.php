<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardManagerCash extends Model
{
    protected $table = 'b0024_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'chase_on', 'receipt_sent', 'approved_flag'];

    protected $casts = ['net_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
