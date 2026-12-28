<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('mahasiswa')]
#[Fillable(['nim', 'nama', 'prodi'])]
class Mahasiswa extends Model
{
    public function ktm()
    {
        return $this->hasOne(Ktm::class, 'id_mahasiswa');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'id_mahasiswa');
    }
}
