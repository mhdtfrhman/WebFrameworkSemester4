@extends('layouts.admin')

@section('content')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Form Input Data Jurusan</h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">DATA JURUSAN</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Form Input Data Jurusan</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <div class="dropdown">
                    <a class="btn btn-secondary" href="{{url('/admin/jurusan')}}">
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
                <h4 class="text-blue h4">FORM INPUT DATA JURUSAN</h4>
                <p class="mb-30">Isi data jurusan dibawah ini</p>
            </div>
        </div>

        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf   
            <div class="form-group row">
                <label class="col-sm-12 col-md-2 col-form-label">NAMA JURUSAN</label>
                <div class="col-sm-12 col-md-10">
                    <input class="form-control" type="text" placeholder="Nama Jurusan" value="{{old ('nama_jurusan')}}" name="nama_jurusan">
                </div>
            </div>
            
            <div class="pull-right">
                <button type="submit" class="btn btn-primary btn-rounded">
                    SIMPAN
                </button>
            </div>
        </form>
        <select id="jurusan" name="jurusan_id" class="form-control"> 
            <option value="">-- Pilih Jurusan --</option> 
        
            @foreach ($jurusan as $item) 
                <option value="{{ $item->id }}"> 
                        {{ $item->nama_jurusan }} 
                </option> 
            @endforeach 
        </select> 
        
        <select id="prodi" name="prodi_id" class="form-control"> 
            <option value="">-- Pilih Prodi --</option> 
        </select>
        
</div>


@endsection

<script> 
$(document).ready(function () { 
 
    $('#jurusan').on('change', function () { 
 
        let jurusanId = $(this).val(); 
 
        // Reset dropdown prodi 
        $('#prodi').html('<option value="">Loading...</option>'); 
 
        // Jika jurusan belum dipilih 
        if (jurusanId == '') { 
            $('#prodi').html('<option value="">-- Pilih Prodi --</option>'); 
            return; 
        } 
 
        $.ajax({ 
            url: '/get-prodi/' + jurusanId, 
             type: 'GET', 
            dataType: 'json', 
            success: function (data) { 
 
                let option = '<option value="">-- Pilih Prodi --</option>'; 
 
                $.each(data, function (index, item) { 
                    option += ` 
                        <option value="${item.id}"> 
                            ${item.nama_prodi} 
                        </option> 
                    `; 
                }); 
 
                $('#prodi').html(option); 
            }, 
            error: function () { 
                alert('Gagal mengambil data prodi.'); 
                $('#prodi').html('<option value="">-- Pilih Prodi --</option>'); 
            } 
        }); 
 
    }); 
 
}); 
</script>