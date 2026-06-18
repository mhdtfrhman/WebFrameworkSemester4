@extends('layouts.admin')

@section('content')
<!-- Responsive tables Start -->
<div class="min-height-200px">
        <div class="page-header">
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="title">
                        <h4>TABEL JURUSAN</h4>
                    </div>
                    <nav aria-label="breadcrumb" role="navigation">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Basic Tables</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-6 col-sm-12 text-right">
                    <div class="dropdown">
                        <a class="btn btn-primary dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            January 2018
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#">Export List</a>
                            <a class="dropdown-item" href="#">Policies</a>
                            <a class="dropdown-item" href="#">View Assets</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- Responsive tables Start -->
    <div class="pd-20 card-box mb-30">
        <div class="clearfix mb-20">
            <div class="pull-left">
                <h4 class="text-blue h4">DATA JURUSAN</h4>
            </div>
            <div class="dropdown pull-right">
                    <a class="btn btn-secondary" href="{{url('/admin/jurusan/create')}}">
                        TAMBAH DATA JURUSAN
                    </a>
                </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr class="text-center">
                        <th scope="col">NAMA JURUSAN</th>
                        <th scope="col">AKSI</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($jurusan as $index => $data)
                    <tr>
                        <td>{{$data->nama_jurusan}}</td>
                        <td>
                            <div class="btn-list">
								<a href="{{ route ('jurusan.edit', $data->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('jurusan.destroy', $data->id) }}" method="POST" style="display:inline;">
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
@endsection