<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCardManagerSupply extends Model
{
    protected $table = 'b0024_supply';

    protected $fillable = ['supplier_name', 'item_name', 'preferred', 'contract_until', 'warehouse_name', 'supply_note'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
