<?php
namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdiController extends Controller
{
    public function index()
    {
        // ambil data prodi beserta nama jurusannya
         $prodi = Prodi::with('jurusan')->get();

        return view('admin.prodi.index', compact('prodi'));
    }

    public function create()
    {
        // ambil data jurusan untuk dropdown
         $jurusan = Jurusan::all();
        
        return view('admin.prodi.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_prodi' => ['required', 'string', 'max:50'],
            'jurusan_id' => 'required',
        ],
        [
            'nama_prodi.required' => 'Nama prodi wajib diisi',
            'jurusan_id.required' => 'Jurusan wajib dipilih',
        ]);

        // Simpan data prodi ke database
        $prodi = new Prodi();

        $prodi->nama_prodi = $validated['nama_prodi'];
        $prodi->jurusan_id = $validated['jurusan_id'];

        $prodi->save();
        // Atau bisa langsung pakai DB facade
        DB::table('tbl_prodi')->insert([
            'nama_prodi' => $validated['nama_prodi'],
            'jurusan_id' => $validated['jurusan_id'],
        ]);

        return redirect()->route('prodi.create')
            ->with('success', 'Data prodi berhasil ditambahkan');
    }

    function edit ($id)
    {
        $prodi = Prodi::findOrFail($id);

        // ambil data jurusan untuk dropdown
        $jurusan = Jurusan::all();
        return view('admin.prodi.edit', compact('prodi', 'jurusan')); 
    }

    public function update(Request $request, $id)
    {
        $prodi = Prodi::findOrFail($id);

         $validated = $request->validate([
            'nama_prodi' => ['required', 'string', 'max:50'],
            'jurusan_id' => 'required',
        ],
        [
            'nama_prodi.required' => 'Nama prodi wajib diisi',
            'jurusan_id.required' => 'Jurusan wajib dipilih',
        ]);     
        
        //update data
        $prodi->nama_prodi = $validated['nama_prodi'];
        $prodi->jurusan_id = $validated['jurusan_id'];

        $prodi->save();
        
        return redirect()->route('prodi.index')
            ->with('success', 'Data prodi berhasil diupdate');
    }

    public function destroy($id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->delete();
        return redirect()->route('prodi.index')
            ->with('success', 'Data prodi berhasil dihapus');
    }
}