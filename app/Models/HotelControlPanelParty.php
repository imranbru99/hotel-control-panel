<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelControlPanelParty extends Model
{
    protected $table = 'b0581_party';

    protected $fillable = ['guest_name', 'folio_no', 'nights', 'channel_name', 'money_amount', 'approved_flag'];

    protected $casts = ['money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
