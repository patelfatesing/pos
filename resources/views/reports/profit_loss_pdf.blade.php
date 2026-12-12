@php
    $header = $payload['header'] ?? [];
    $trading = $payload['trading'] ?? [];
    $pl = $payload['pl'] ?? [];
    $extras = $payload['extras'] ?? [];

    $trDrRows = $trading['dr']['rows'] ?? [];
    $trCrRows = $trading['cr']['rows'] ?? [];

    $tradingTotal = $trading['table_total'] ?? '0.00';
    $plTotal = $pl['table_total'] ?? '0.00';

    // Helper
    $h = fn($arr, $key, $default = '') => $arr[$key] ?? $default;
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Profit & Loss</title>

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

        /* Section Title */
        .section-title {
            font-weight: bold;
            margin: 14px 0 6px;
            font-size: 13px;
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

        /* Main Tables */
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

        /* Nested Table */
        .nested {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 11px;
        }

        .nested th,
        .nested td {
            border: 1px dashed #ddd;
            padding: 3px 6px;
            font-size: 11px;
        }

        .nested th {
            background: #fafafa;
        }

        /* Totals */
        .totals {
            margin-top: 9px;
        }

        .tag {
            display: inline-block;
            padding: 2px 6px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: #fafafa;
            font-size: 11px;
            margin-right: 6px;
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
        {{ $h($header, 'title', 'Profit & Loss') }}
    </div>

    {{-- Trading Account --}}
    <div class="section-title">
        Trading Account
    </div>

    <div class="two-col">

        {{-- Trading Debit --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">
                            {{ $h($trading['dr'] ?? [], 'title', 'Trading Account (Dr)') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($trDrRows as $row)
                        <tr>
                            <td class="row-label">
                                {{ $h($row, 'label') }}

                                @if (!empty($row['children']))
                                    <table class="nested">
                                        <thead>
                                            <tr>
                                                <th>Ledger</th>
                                                <th style="width:80px; text-align:right;">
                                                    Bills
                                                </th>
                                                <th style="width:120px; text-align:right;">
                                                    Amount
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($row['children'] as $child)
                                                <tr>
                                                    <td>
                                                        {{ $h($child, 'label', '—') }}
                                                    </td>

                                                    <td style="text-align:right;">
                                                        {{ $h($child, 'bills', 0) }}
                                                    </td>

                                                    <td style="text-align:right;">
                                                        {{ $h($child, 'amount', '0.00') }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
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
                        <td class="row-amt">{{ $tradingTotal }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Trading Credit --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">
                            {{ $h($trading['cr'] ?? [], 'title', 'Trading Account (Cr)') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($trCrRows as $row)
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
                        <td class="row-amt">{{ $tradingTotal }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- Profit & Loss --}}
    <div class="section-title" style="margin-top:14px;">
        Profit & Loss
    </div>

    <div class="two-col">

        {{-- P&L Debit --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">
                            {{ $h($pl['dr'] ?? [], 'title', 'Profit & Loss (Dr)') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pl['dr']['rows'] ?? [] as $row)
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
                        <td class="row-amt">{{ $plTotal }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- P&L Credit --}}
        <div class="col">
            <table>
                <thead>
                    <tr>
                        <th colspan="2">
                            {{ $h($pl['cr'] ?? [], 'title', 'Profit & Loss (Cr)') }}
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pl['cr']['rows'] ?? [] as $row)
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
                        <td class="row-amt">{{ $plTotal }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    {{-- Extras --}}
    <div class="totals">

        @if (!empty($extras['gross_profit']) && $extras['gross_profit'] !== '0.00')
            <span class="tag">
                Gross Profit: {{ $extras['gross_profit'] }}
            </span>
        @endif

        @if (!empty($extras['gross_loss']) && $extras['gross_loss'] !== '0.00')
            <span class="tag">
                Gross Loss: {{ $extras['gross_loss'] }}
            </span>
        @endif

        @if (!empty($extras['nett_profit']) && $extras['nett_profit'] !== '0.00')
            <span class="tag">
                Nett Profit: {{ $extras['nett_profit'] }}
            </span>
        @endif

        @if (!empty($extras['nett_loss']) && $extras['nett_loss'] !== '0.00')
            <span class="tag">
                Nett Loss: {{ $extras['nett_loss'] }}
            </span>
        @endif

    </div>

</body>
</html>