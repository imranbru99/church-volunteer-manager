<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServeShift extends Model
{
    protected $table = 'serve_shifts';

    protected $fillable = ['volunteer', 'serves_on', 'ministry', 'confirmed', 'slot', 'backup', 'note'];

    protected $casts = ['serves_on' => 'date', 'confirmed' => 'boolean'];
}
