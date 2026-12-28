<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('nilais')]
#[Fillable(['id_mahasiswa', 'kode_mk', 'nama_mk', 'sks', 'grade'])]
class Nilai extends Model
{
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
}
