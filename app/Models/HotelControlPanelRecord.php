<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelControlPanelRecord extends Model
{
    protected $table = 'b0581_record';

    protected $fillable = ['folio_no', 'room_code', 'checked_in', 'channel_name', 'approved_flag', 'sequence_no'];

    protected $casts = ['checked_in' => 'boolean', 'approved_flag' => 'boolean'];
}
