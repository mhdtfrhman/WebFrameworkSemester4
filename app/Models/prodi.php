<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory as FactoriesHasFactory;
use Illuminate\Database\Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; 

class Prodi extends Model
{
    use FactoriesHasFactory;
    protected $table = 'tbl_prodi';
    // Primary key
    protected $primaryKey ='id';

    public $timestamps = false;

    protected $fillable = [
        'nama_prodi',
        'jurusan_id',
    ];

    // relasi ke tabel jurusan
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function getProdi($jurusanId) 
    { 
        $prodi = Prodi::where('jurusan_id', $jurusanId) 
        ->orderBy('nama_prodi') 
        ->get(['id', 'nama_prodi']); 
        return response()->json($prodi); 
    } 

}