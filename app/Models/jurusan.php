<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;
    protected $table = 'tbl_jurusan';
    // Primary key
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_jurusan'
    ];

    public function prodi() 
    { 
    return $this->hasMany(Prodi::class, 'jurusan_id'); 
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'jurusan_id');
    }
}