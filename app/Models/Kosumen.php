<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kosumen extends Model
{
    protected $table = "kosumens";
    protected $fillable = ["nama","jenis_kelamin","alamat","no_hp"];
}
