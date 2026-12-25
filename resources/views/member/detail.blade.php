@extends('member.template.main')

@section('main-content')
    <!-- Content Header (Page header) -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Detail Transaksi</h1>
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
                            <h3>ID Transaksi: {{ $transaction->id }}</h3>
                            <hr>
                            <table id="tbl-detail" class="table datatable nowrap" data-searching="false" data-paging="false" data-info="false" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Barang</th>
                                        <th>Kategori</th>
                                        <th>Servis</th>
                                        <th>Banyak</th>
                                        <th>Harga</th>
                                        <th>Sub Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($transaction->transaction_details as $detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $detail->price_list->item->name }}</td>
                                            <td>{{ $detail->price_list->category->name }}</td>
                                            <td>{{ $detail->price_list->service->name }}</td>
                                            <td>{{ $detail->quantity }}</td>
                                            <td>{{ $detail->getFormattedPrice() }}</td>
                                            <td>{{ $detail->getFormattedSubTotal() }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <hr>
                            <h5>Tipe Servis: {{ $transaction->service_type->name }}</h5>
                            <h5>Biaya Servis: {{ $transaction->getFormattedServiceCost() }}</h5>
                            <h5>Potongan: {{ $transaction->discount }}</h5>
                            <hr>
                            <h4>Total Biaya: {{ $transaction->getFormattedTotal() }}</h4>
                            <h4>Dibayar: {{ $transaction->getFormattedPaymentAmount() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
@endsection
