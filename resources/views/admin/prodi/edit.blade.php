@extends('layouts.admin')

@section('content')

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Form Edit Data Prodi</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">DATA PRODI</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form Edit Data Prodi</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <div class="dropdown">
                    <a class="btn btn-secondary" href="{{url('/admin/prodi')}}">
                        KEMBALI
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Default Basic Forms Start -->
    <div class="pd-20 card-box mb-30">

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}    
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="clearfix">
            <div class="pull-left">
                <h4 class="text-blue h4">FORM EDIT DATA PRODI</h4>
                <p class="mb-30">Isi data prodi dibawah ini</p>
            </div>
        </div>

        <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">NAMA PRODI</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Nama Prodi" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" name="nama_prodi">
                </div>
            </div>

                        <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">JURUSAN</label>
                <div class="col-sm-12 col-md-10">
                    <select name="jurusan_id" class="custom-select col-12">
                        <option value="">-- Pilih Jurusan --</option>

                        @foreach($jurusan as $data)
                            <option value="{{ $data->id }}" {{ old('jurusan_id') == $data->id ? 'selected' : '' }}>

                                {{ $data->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-rounded">
                Update Prodi
            </button>
        </form>
        
</div>
@endsection