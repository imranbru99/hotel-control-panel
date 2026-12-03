<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelControlPanelCash extends Model
{
    protected $table = 'b0581_cash';

    protected $fillable = ['money_title', 'due_on', 'method_name', 'reference_code', 'receipt_sent', 'money_note'];

    protected $casts = ['due_on' => 'date', 'receipt_sent' => 'boolean'];
}
