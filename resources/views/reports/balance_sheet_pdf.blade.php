@php
    $header = $payload['header'] ?? [];
    $liabilities = $payload['liabilities'] ?? [];
    $assets = $payload['assets'] ?? [];

    $liabRows = $liabilities['rows'] ?? [];
    $assetRows = $assets['rows'] ?? [];

    $liabTotal = $liabilities['total'] ?? '0.00';
    $assetTotal = $assets['total'] ?? '0.00';

    $h = fn($arr, $key, $default = '') => $arr[$key] ?? $default;
@endphp
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Balance Sheet</title>
    <style>
        @page {
            margin: 18mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111;
        }

        .generated-on {
            font-size: 12px;
            text-align: right;
            color: #333;
            padding-bottom: 4px;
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

        .two-col {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .col {
            display: table-cell;
            vertical-align: top;
            width: 50%;
            padding-right: 10px;
        }

        .col+.col {
            padding-right: 0;
            padding-left: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px 8px;
        }

        th {
            background: #f3f3f3;
            text-align: left;
            font-weight: 700;
        }

        tfoot td {
            font-weight: 700;
        }

        .row-label {
            width: 65%;
        }

        .row-amt {
            width: 35%;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="generated-on">Generated On {{ now()->format('d-m-Y H:i:s') }}</div>

    <div class="shop-name">LIQUOR HUB</div>
    <div class="shop-sub">{{ $h($header, 'branch', 'All Branches') }}</div>

    <div class="report-bar">{{ $h($header, 'title', 'Balance Sheet') }} ({{ $h($header, 'period') }})</div>

    <div class="two-col">
        {{-- Liabilities --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">{{ $h($liabilities, 'title', 'Liabilities') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($liabRows as $row)
                        <tr>
                            <td class="row-label">{{ $h($row, 'label') }}</td>
                            <td class="row-amt">{{ $h($row, 'amount', '0.00') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="row-amt">{{ $liabTotal }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Assets --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">{{ $h($assets, 'title', 'Assets') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($assetRows as $row)
                        <tr>
                            <td class="row-label">{{ $h($row, 'label') }}</td>
                            <td class="row-amt">{{ $h($row, 'amount', '0.00') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="row-amt">{{ $assetTotal }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>

</html>
