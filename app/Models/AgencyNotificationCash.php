<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyNotificationCash extends Model
{
    protected $table = 'b0664_cash';

    protected $fillable = ['payer_name', 'issued_on', 'paid_amount', 'method_name', 'chase_on', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
