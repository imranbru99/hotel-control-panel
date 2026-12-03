<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelControlPanelDiary extends Model
{
    protected $table = 'b0581_diary';

    protected $fillable = ['entry_title', 'location_name', 'witness_name', 'attachment_ref', 'minutes_spent', 'public_flag'];

    protected $casts = ['public_flag' => 'boolean'];
}
