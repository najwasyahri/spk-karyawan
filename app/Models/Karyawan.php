<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $fillable = ['nama', 'departemen', 'jabatan', 'foto'];

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'karyawan_id');
    }

    public function getNilaiByKriteria($kriteriaId)
    {
        $p = $this->penilaian->where('kriteria_id', $kriteriaId)->first();
        return $p ? $p->nilai : 0;
    }
}
