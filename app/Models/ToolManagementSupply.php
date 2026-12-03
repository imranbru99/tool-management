<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolManagementSupply extends Model
{
    protected $table = 'b0203_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['quality_ok' => 'boolean'];
}
