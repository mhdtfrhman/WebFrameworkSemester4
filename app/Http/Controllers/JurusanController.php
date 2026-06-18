<?php 
namespace App\Http\Controllers; 
use App\Models\Jurusan; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;
class JurusanController extends Controller 
{ 
    public function index() 
    { 
        $jurusan = Jurusan::all(); 
        return view('admin.jurusan.index', compact('jurusan')); 
    } 
    public function create() 
    { 
        return view('admin.jurusan.create'); 
    } 

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => ['required', 'string', 'min:3', 'max:50'],
        ],
        [
            // Custom pesan error biar lebih user friendly
            'nama_jurusan.required' => 'Nama jurusan wajib diisi',
        ]);

        DB::table('tbl_jurusan')->insert([
            'nama_jurusan' => $request->nama_jurusan,
        ]);
        
        return redirect()->route('jurusan.create')
            ->with('success', 'Data jurusan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_jurusan' => ['required', 'string', 'min:3', 'max:50'],
        ],
        [
            'nama_jurusan.required' => 'Nama jurusan wajib diisi',
        ]);

        DB::table('tbl_jurusan')->where('id', $id)->update([
            'nama_jurusan' => $request->nama_jurusan,
        ]);
        
        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diupdate');
    }
    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();
        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil dihapus');
    }
}