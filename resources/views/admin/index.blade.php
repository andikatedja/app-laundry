@extends('admin.template.main')

@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Dashboard Admin</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-6">
                    <!-- small box -->
                    <div class="small-box text-bg-primary">
                        <div class="inner">
                            <p>Jumlah Member</p>

                            <h3>{{ $membersCount }}</h3>
                        </div>
                        <i class="small-box-icon fa-solid fa-users"></i>
                        <a href="{{ route('admin.members.index') }}" class="small-box-footer">Lihat member <i
                                class="fa-solid fa-circle-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-6">
                    <!-- small box -->
                    <div class="small-box text-bg-info">
                        <div class="inner">
                            <p>Jumlah Transaksi</p>

                            <h3>{{ $transactionsCount }}</h3>
                        </div>
                        <i class="small-box-icon fa-solid fa-bag-shopping"></i>
                        <a href="{{ route('admin.transactions.index') }}" class="small-box-footer">Lihat transaksi <i
                                class="fa-solid fa-circle-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="mb-3">Transaksi Berjalan (Priority Service): </h3>
                            <table class="table">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($priorityTransactions as $transaction)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ date('d F Y', strtotime($transaction->created_at)) }}</td>
                                            <td>
                                                @if ($transaction->status_id != '3')
                                                    <span class="text-warning">{{ $transaction->status->name }}</span>
                                                @else
                                                    <span class="text-success">{{ $transaction->status->name }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h3 class="mb-3">Transaksi Berjalan: </h3>
                            <table class="table">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentTransactions as $transaction)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ date('d F Y', strtotime($transaction->created_at)) }}</td>
                                            <td>
                                                @if ($transaction->status_id != '3')
                                                    <span class="text-warning">{{ $transaction->status->name }}</span>
                                                @else
                                                    <span class="text-success">{{ $transaction->status->name }}</span>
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
