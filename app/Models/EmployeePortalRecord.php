<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePortalRecord extends Model
{
    protected $table = 'b0968_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'reference_code', 'window_end', 'tax_amount'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
