@extends('admin.template.main')

@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Riwayat Transaksi</h1>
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
                            <form action="" method="get">
                                <div class="mb-3 row">
                                    <label for="tahun" class="col-auto col-form-label">Tahun</label>
                                    <div class="col-auto">
                                        <select class="form-select" id="tahun" name="year">
                                            @foreach ($years as $year)
                                                @if ($year->Tahun == $currentYear)
                                                    <option value="{{ $year->Tahun }}" selected>{{ $year->Tahun }}
                                                    </option>
                                                @else
                                                    <option value="{{ $year->Tahun }}">{{ $year->Tahun }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <label for="bulan" class="col-auto col-form-label">Bulan</label>
                                    <div class="col-auto">
                                        <select class="form-select" id="bulan" name="month">
                                            @for ($i = 1; $i <= 12; $i++)
                                                @if ($i == $currentMonth)
                                                    <option value="{{ $i }}" selected>
                                                        {{ $i }}</option>
                                                @else
                                                    <option value="{{ $i }}">{{ $i }}</option>
                                                @endif
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" id="btn-filter" class="btn btn-primary">Filter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3">Transaksi Berjalan (Priority Service)</h4>
                            <table id="tbl-transaksi-priority" class="table datatable nowrap" style="width: 100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Nama Member</th>
                                        <th>Status</th>
                                        <th>Biaya Service</th>
                                        <th>Total Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ongoingPriorityTransactions as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ date('d F Y', strtotime($item->created_at)) }}</td>
                                            <td>{{ $item->member->name }}</td>
                                            <td>
                                                @if ($item->status_id == 3)
                                                    <span class="text-success">Selesai</span>
                                                @else
                                                    <select name="" id="status" data-id="{{ $item->id }}"
                                                        data-val="{{ $item->status_id }}" class="select-status">
                                                        @foreach ($status as $s)
                                                            @if ($item->status_id == $s->id)
                                                                <option selected value="{{ $s->id }}">
                                                                    {{ $s->name }}</option>
                                                            @else
                                                                <option value="{{ $s->id }}">{{ $s->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            <td>{{ $item->getFormattedServiceCost() }}</td>
                                            <td>{{ $item->getFormattedTotal() }}</td>
                                            <td>
                                                <a href="#" class="badge text-bg-info btn-detail" data-bs-toggle="modal"
                                                    data-bs-target="#transactionDetailModal"
                                                    data-id="{{ $item->id }}">Detail</a>
                                                <a href="{{ route('admin.transactions.print.index', ['transaction' => $item->id]) }}"
                                                    class="badge text-bg-primary" target="_blank">Cetak</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3">Transaksi Berjalan</h4>
                            <table id="tbl-transaksi-belum" class="table datatable nowrap" style="width: 100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Nama Member</th>
                                        <th>Status</th>
                                        <th>Biaya Service</th>
                                        <th>Total Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ongoingTransactions as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ date('d F Y', strtotime($item->created_at)) }}</td>
                                            <td>{{ $item->member->name }}</td>
                                            <td>
                                                @if ($item->status_id == 3)
                                                    <span class="text-success">Selesai</span>
                                                @else
                                                    <select name="" id="status" data-id="{{ $item->id }}"
                                                        data-val="{{ $item->status_id }}" class="select-status">
                                                        @foreach ($status as $s)
                                                            @if ($item->status_id == $s->id)
                                                                <option selected value="{{ $s->id }}">
                                                                    {{ $s->name }}</option>
                                                            @else
                                                                <option value="{{ $s->id }}">{{ $s->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            <td>{{ $item->getFormattedServiceCost() }}</td>
                                            <td>{{ $item->getFormattedTotal() }}</td>
                                            <td>
                                                <a href="#" class="badge text-bg-info btn-detail" data-bs-toggle="modal"
                                                    data-bs-target="#transactionDetailModal"
                                                    data-id="{{ $item->id }}">Detail</a>
                                                <a href="{{ route('admin.transactions.print.index', ['transaction' => $item->id]) }}"
                                                    class="badge text-bg-primary" target="_blank">Cetak</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="mb-3">Transaksi Selesai</h4>
                            <table id="tbl-transaksi-selesai" class="table datatable nowrap" style="width: 100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Nama Member</th>
                                        <th>Status</th>
                                        <th>Biaya Service</th>
                                        <th>Total Harga</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($finishedTransactions as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ date('d F Y', strtotime($item->created_at)) }}</td>
                                            <td>{{ $item->member->name }}</td>
                                            <td>
                                                @if ($item->status_id == 3)
                                                    <span class="text-success">Selesai</span>
                                                @else
                                                    <select name="" id="status" data-id="{{ $item->id }}"
                                                        data-val="{{ $item->status_id }}" class="select-status">
                                                        @foreach ($status as $s)
                                                            @if ($item->status_id == $s->id)
                                                                <option selected value="{{ $s->id }}">
                                                                    {{ $s->name }}</option>
                                                            @else
                                                                <option value="{{ $s->id }}">{{ $s->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                            <td>{{ $item->getFormattedServiceCost() }}</td>
                                            <td>{{ $item->getFormattedTotal() }}</td>
                                            <td>
                                                <a href="#" class="badge text-bg-info btn-detail" data-bs-toggle="modal"
                                                    data-bs-target="#transactionDetailModal"
                                                    data-id="{{ $item->id }}">Detail</a>
                                                <a href="{{ route('admin.transactions.print.index', ['transaction' => $item->id]) }}"
                                                    class="badge text-bg-primary" target="_blank">Cetak</a>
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
    <x-admin.modals.transaction-detail-modal />
@endsection
