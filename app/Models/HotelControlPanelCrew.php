<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelControlPanelCrew extends Model
{
    protected $table = 'b0581_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hired_on', 'hours_week', 'crew_note', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
