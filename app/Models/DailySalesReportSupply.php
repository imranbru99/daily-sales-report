<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesReportSupply extends Model
{
    protected $table = 'b0013_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'preferred', 'quality_ok', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
