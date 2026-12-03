<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePortalCash extends Model
{
    protected $table = 'b0968_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'paid_amount', 'money_state', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
