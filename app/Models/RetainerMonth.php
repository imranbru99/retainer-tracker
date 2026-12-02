<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetainerMonth extends Model
{
    protected $table = 'retainer_months';

    protected $fillable = ['client', 'month', 'used', 'left'];

    protected $casts = ['used' => 'decimal:2', 'left' => 'decimal:2'];
}
