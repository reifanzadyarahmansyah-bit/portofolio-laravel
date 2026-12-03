<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    protected $fillable = ['judul_header', 'subjudul_header', 'deskripsi', 'foto', 'hobi'];
}
