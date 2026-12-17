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
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.2;
            color: #222;
        }

        /* Generated On */
        .generated-on {
            font-size: 12px;
            text-align: right;
            color: #333;
            padding-bottom: 4px;
        }

        /* Header */
        .top-header {
            width: 100%;
        }

        .top-header td {
            vertical-align: top;
            padding: 0;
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

        /* Report Title */
        .report-bar {
            background: #bfbfbf;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            padding: 5px 0;
            margin: 6px 0 9px 0;
        }

        /* Two Column Layout */
        .two-col {
            display: table;
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 0;
        }

        .col {
            display: table-cell;
            vertical-align: top;
            width: 50%;
            padding: 0 5px 0 0;
        }

        .col + .col {
            padding: 0 0 0 5px;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 3px 6px;
            font-size: 13px;
        }

        th {
            background: #e6e6e6;
            text-align: left;
            font-weight: bold;
        }

        /* Total Row */
        tfoot td {
            font-weight: bold;
            background: #f2f2f2;
            border-top: 1px solid #999;
        }

        .row-label {
            width: 65%;
        }

        .row-amt {
            width: 35%;
            text-align: right;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- Generated On --}}
    <div class="generated-on">
        Generated On {{ now()->format('d-m-Y H:i:s') }}
    </div>

    {{-- Header --}}
    <table class="top-header">
        <tr>
            <td style="width:100%; text-align:center; border:none;">
                <div class="shop-name">LIQUOR HUB</div>

                <div class="shop-sub">
                    {{ $h($header, 'branch', 'All Branches') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Report Title --}}
    <div class="report-bar">
        {{ $h($header, 'title', 'Balance Sheet') }}
        ({{ $h($header, 'period') }})
    </div>

    {{-- Balance Sheet --}}
    <div class="two-col">

        {{-- Liabilities --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">
                            {{ $h($liabilities, 'title', 'Liabilities') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($liabRows as $row)
                        <tr>
                            <td class="row-label">
                                {{ $h($row, 'label') }}
                            </td>

                            <td class="row-amt">
                                {{ $h($row, 'amount', '0.00') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="row-amt">
                            {{ $liabTotal }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Assets --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">
                            {{ $h($assets, 'title', 'Assets') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($assetRows as $row)
                        <tr>
                            <td class="row-label">
                                {{ $h($row, 'label') }}
                            </td>

                            <td class="row-amt">
                                {{ $h($row, 'amount', '0.00') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="row-amt">
                            {{ $assetTotal }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

</body>
</html>
