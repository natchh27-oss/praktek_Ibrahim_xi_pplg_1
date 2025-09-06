<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Struk Pesanan #{{ $order->id }}</title>
    <style>
        body {
            width: 80mm;
            font-family: monospace, monospace;
            font-size: 12px;
            margin: 0;
            padding: 5px 10px;
        }
        h2, p {
            text-align: center;
            margin: 0 0 8px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        th, td {
            padding: 2px 0;
            text-align: left;
        }
        th.qty, td.qty {
            width: 15%;
            text-align: center;
        }
        th.price, td.price, th.subtotal, td.subtotal {
            width: 25%;
            text-align: right;
        }
        tfoot tr th {
            border-top: 1px dashed #000;
            padding-top: 6px;
            font-weight: bold;
        }
        .thankyou {
            margin-top: 12px;
            font-size: 11px;
            text-align: center;
        }
        hr {
            border: none;
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
    </style>
</head>
<body>
    <h2>Recoll Coffee</h2>
    <p>ID Pesanan: {{ $order->id }}</p>
    <p>Nama: {{ $order->customer_name }}</p>
    <p>Meja: {{ $order->table_number }}</p>
    <p>Tanggal: {{ $order->created_at->format('d-m-Y H:i') }}</p>
    <hr>
    <table>
        <thead>
            <tr>
                <th>Menu</th>
                <th class="qty">Qty</th>
                <th class="price">Harga</th>
                <th class="subtotal">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->orderItems as $item)
            <tr>
                <td>{{ $item->menu->name }}</td>
                <td class="qty">{{ $item->quantity }}</td>
                <td class="price">Rp {{ number_format($item->menu->price,0,',','.') }}</td>
                <td class="subtotal">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total</th>
                <th>Rp {{ number_format($order->total_price,0,',','.') }}</th>
            </tr>
        </tfoot>
    </table>
    <hr>
    <div class="thankyou">
        Terima kasih sudah berkunjung!<br>
        Recoll Coffee ☕
    </div>
</body>
</html>
