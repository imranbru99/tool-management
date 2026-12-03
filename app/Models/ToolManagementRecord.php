<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolManagementRecord extends Model
{
    protected $table = 'b0203_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'owner_name', 'quantity_count', 'tax_amount'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
