@extends('admin.template.main')

@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Kelola Voucher</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <x-alert />
                    <div class="card">
                        <div class="card-body">
                            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addVoucherModal">Tambah
                                Voucher</button>
                            <h3>Daftar Voucher</h3>
                            <table id="tbl-members" class="table datatable nowrap" style="width: 100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Voucher</th>
                                        <th>Poin Diperlukan</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($vouchers as $voucher)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $voucher->name }}</td>
                                            <td>{{ $voucher->point_need }}</td>
                                            <td>{{ $voucher->description }}</td>
                                            <td>
                                                @if ($voucher->active_status != 0)
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input aktif-check" checked
                                                            value="{{ $voucher->id }}">
                                                        <label class="form-check-label">Aktif</label>
                                                    </div>
                                                @else
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input aktif-check"
                                                            value="{{ $voucher->id }}">
                                                        <label class="form-check-label">Aktif</label>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </div>
@endsection

@section('modals')
    <x-admin.modals.add-voucher-modal />
@endsection
