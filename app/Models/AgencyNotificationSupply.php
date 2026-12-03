<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyNotificationSupply extends Model
{
    protected $table = 'b0664_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'next_delivery', 'contract_until', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date'];
}
