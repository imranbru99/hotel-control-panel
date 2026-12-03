<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelControlPanelSupply extends Model
{
    protected $table = 'b0581_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'next_delivery', 'contact_name', 'warehouse_name', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
