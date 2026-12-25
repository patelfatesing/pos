<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demand Order Details</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.2;
            color: #222;
            margin: 20px;
        }

        /* ===== Generated-on line (same as File 1) ===== */
        .generated-on {
            font-size: 12px;
            text-align: right;
            color: #333;
            padding-bottom: 4px;
        }

        /* ===== Top header (same as File 1) ===== */
        .top-header {
            width: 100%;
            border-collapse: collapse;
        }

        .top-header td {
            vertical-align: top;
            padding: 0;
            border: none;
        }

        .shop-name {
            font-size: 23px;
            font-weight: bold;
            text-align: center;
            letter-spacing: 0.5px;
        }

        .shop-sub {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            text-decoration: underline;
            margin-top: 2px;
            margin-bottom: 10px;
        }

        .report-bar {
            background: #bfbfbf;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            padding: 5px 0;
            margin: 6px 0 9px 0;
        }

        /* ===== Tables ===== */
        .header-table, .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .header-table th, .header-table td,
        .product-table th, .product-table td {
            padding: 8px 10px;
            border: 1px solid #999;
            text-align: left;
            font-size: 13px;
        }

        .product-table thead {
            background-color: #f0f0f0;
        }

        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }

        .header-table th {
            width: 25%;
            background-color: #f9f9f9;
        }

        .section-title {
            font-weight: bold;
            margin: 20px 0 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    {{-- ===== Generated-on line ===== --}}
    <div class="generated-on">Generated On {{ now()->format('d-m-Y H:i:s') }}</div>

    {{-- ===== Header (same as File 1) ===== --}}
    <table class="top-header">
        <tr>
            <td style="width:100%; text-align:center;">
                <div class="shop-name">LIQUOR HUB</div>
                @if(!empty($branch_name))
                    <div class="shop-sub">{{ $branch_name }}</div>
                @endif
            </td>
        </tr>
    </table>

    <div class="report-bar">Demand Order Details</div>

    {{-- Shop & Order Info Table --}}
    <table class="header-table">
        <tr>
            <th>Demand Order Date</th>
            <th>{{ \Carbon\Carbon::parse($data['demand_date'])->format('d-m-Y') }}</th>
        </tr>
        <tr>
            <th>Name</th>
            <td>Nag Ji Ram</td>
        </tr>
        <tr>
            <th>Delivery Address</th>
            <td>Shop No. 1 MAHARANA PRATAP CHOUK, RANIWARA (RANIWARA KALLAN/KHURD, JALERA KHURD, MEDA)</td>
        </tr>
        <tr>
            <th>Total Demand products</th>
            <td>
                {{ count($data['products']) }} 
            </td>
        </tr>
    </table>

    {{-- Notes --}}
    @if(!empty($data['notes']))
        <p class="section-title">Notes:</p>
        <p>{{ $data['notes'] }}</p>
    @endif

    {{-- Product Table --}}
    <table class="product-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>MRP</th>
                <th>Quantity</th>
                <th>Cost price</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalAmount = 0; 
                $totalQty = 0;
            @endphp
            @foreach ($data['products'] as $key => $product)
                @if(is_numeric($key))
                    <tr>
                        <td>{{ $key }}</td>
                        <td>{{ $product['brand_name'] }}</td>
                        <td>{{ number_format($product['mrp'], 2) }}</td>
                        <td>{{ $product['qnt'] }}</td>
                        <td>{{ number_format($product['rate'], 2) }}</td>
                        <td>{{ number_format($product['amount'], 2) }}</td>
                    </tr>
                    @php 
                        $totalAmount += $product['amount']; 
                        $totalQty += $product['qnt'];
                    @endphp
                @endif
            @endforeach
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">Total Quantity</td>
                <td>{{ $totalQty }}</td>
                <td style="text-align: right;">Total Amount</td>
                <td>{{ number_format($totalAmount, 2) }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>