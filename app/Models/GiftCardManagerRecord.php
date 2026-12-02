<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardManagerRecord extends Model
{
    protected $table = 'b0024_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'shelf_price', 'opened_on', 'source_name'];

    protected $casts = ['shelf_price' => 'decimal:2', 'opened_on' => 'date'];
}
