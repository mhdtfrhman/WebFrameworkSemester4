@extends('layouts.admin')

@section('content')
<!-- Responsive tables Start -->
<div class="min-height-200px">
        <div class="page-header">
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="title">
                        <h4>TABEL PRODI</h4>
                    </div>
                    <nav aria-label="breadcrumb" role="navigation">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">DATA PRODI</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6 col-sm-12 text-right">
                    
                </div>
            </div>
        </div>
    <!-- Responsive tables Start -->
    <div class="pd-20 card-box mb-30">
        <div class="clearfix mb-20">
            <div class="pull-left">
                <h4 class="text-blue h4">DATA PRODI</h4>
            </div>
            <div class="dropdown pull-right">
                    <a class="btn btn-secondary" href="{{url('/admin/prodi/create')}}">
                        TAMBAH DATA PRODI
                    </a>
                </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr class="text-center">
                        <th scope="col">PRODI</th>
                        <th scope="col">JURUSAN</th>
                        <th scope="col">AKSI</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($prodi as $index => $data)
                    <tr>

                        <td>
                            {{$data->nama_prodi}}
                        </td>

                        <td>
                            {{$data->jurusan->nama_jurusan ?? '-'}}

                        </td>

                    
                        <td>
                            <div class="btn-list">
								<a href="{{route('prodi.edit', $data->id)}}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('prodi.destroy', $data->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')"
                                        title="Hapus">
                                        <i class="fa fa-trash"></i>
                                        </button>
                                        </form>
							</div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
            </div>
        </div>
    </div>
</div>
@endsection