<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    protected $fillable = ['kategori', 'judul', 'keterangan', 'tahun', 'status'];
}