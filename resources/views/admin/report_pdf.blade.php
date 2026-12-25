<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
        }

        header {
            text-align: center;
        }

        footer {
            color: #6c757d;
            font-size: 0.875em;
            text-align: right;
        }
    </style>
</head>

<body>

    <header class="text-center">
        <div class="row">
            <div class="col-4">
                <h1>{{config('app.name')}}</h1>
            </div>
            <div class="col-4">
                <h3>Laporan Transaksi Bulan {{$monthInput}} Tahun {{$yearInput}}</h3>
            </div>
            <div class="col-4">
            </div>
        </div>
    </header>
    <hr>
    <main>
        <p>Banyak transaksi: {{$transactionsCount}} transaksi</p>
        <p>Total pendapatan: Rp {{ number_format($revenue, 0, ',', '.') }}</p>
    </main>
    <hr>
    <footer class="text-end">
        <span class="text-muted small text-end">Dicetak pada {{date('d M Y')}}</span>
    </footer>

</body>

</html>
