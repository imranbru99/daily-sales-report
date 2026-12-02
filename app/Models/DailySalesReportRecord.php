<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesReportRecord extends Model
{
    protected $table = 'b0013_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'quantity_count', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
