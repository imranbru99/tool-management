<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolManagementCash extends Model
{
    protected $table = 'b0203_cash';

    protected $fillable = ['payer_name', 'issued_on', 'reference_code', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
