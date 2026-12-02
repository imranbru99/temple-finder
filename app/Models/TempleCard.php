<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempleCard extends Model
{
    protected $table = 'temple_cards';

    protected $fillable = ['temple_name', 'deity', 'city_name', 'hours_text', 'checked_on', 'visited', 'note'];

    protected $casts = ['checked_on' => 'date', 'visited' => 'boolean'];
}
