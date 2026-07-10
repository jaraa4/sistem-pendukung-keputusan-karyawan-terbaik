<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $fillable = ['nama_kriteria', 'tipe', 'bobot'];

    public function karyawans()
    {
        return $this->belongsToMany(Karyawan::class, 'karyawan_kriteria')
                    ->withPivot('nilai')
                    ->withTimestamps();
    }
}
