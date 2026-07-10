<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = ['name', 'periode'];

    public function kriterias()
    {
        return $this->belongsToMany(Kriteria::class, 'karyawan_kriteria')
                    ->withPivot('nilai')
                    ->withTimestamps();
    }
}
