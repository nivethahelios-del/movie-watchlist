<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Watchlist extends Model
{
        protected $fillable = ['user_id', 'show_id', 'title', 'image', 'summary', 'status', 'rating'];
}
