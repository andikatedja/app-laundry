@extends('admin.template.main')

@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Saran atau Komplain</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h5>Daftar Saran atau Komplain</h5>
                            <div class="row">
                                <div class="col-sm-6">

                                    <table class="table">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Nama</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($complaints as $complaint)
                                                <tr class="bg-warning">
                                                    <td>{{ $complaint->user->name }}</td>
                                                    <td><button href="#" class="badge text-bg-info lihat-isi"
                                                            data-id="{{ $complaint->id }}">Lihat isi
                                                            komplain</button></td>
                                                </tr>
                                            @endforeach
                                            @foreach ($suggestions as $suggestion)
                                                <tr>
                                                    <td>{{ $suggestion->user->name }}</td>
                                                    <td><button href="#" class="badge text-bg-info lihat-isi"
                                                            data-id="{{ $suggestion->id }}">Lihat isi
                                                            saran</button></td>
                                                </tr>
                                            @endforeach
                                            <hr>
                                            <tr class="text-center">
                                                <td>Jumlah</td>
                                                <td>{{ $count }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-sm-6">
                                    <div class="mb-3">
                                        <label for="isi-aduan" class="form-label">Isi Aduan</label>
                                        <textarea class="form-control" id="isi-aduan" rows="3" disabled></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="balas" class="form-label">Balas</label>
                                        <textarea class="form-control" id="balas" rows="3" disabled></textarea>
                                    </div>
                                    <button id="btn-kirim-balasan" class="btn btn-primary" data-id="">Kirim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </div>
@endsection
