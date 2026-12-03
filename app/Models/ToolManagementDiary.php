<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolManagementDiary extends Model
{
    protected $table = 'b0203_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'witness_name', 'cost_impact', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
