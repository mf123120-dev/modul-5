<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tamu extends Model
{
    protected $table ='tamu_';

    protected $fillable =[
        'nama',
        'nokamar',
        'tglin',
        'tglo',
        'statuspembayaran',
    ];
}
