@extends('layouts.backend.layouts')
<style>
    .form-group {
        margin-bottom: 0rem !important;
    }
    .table-center th,
    .table-center td {
        text-align: center !important;
        vertical-align: middle !important;
    }
</style>
@section('page-content')
    <!-- Wrapper Start -->
    <div class="wrapper">

        <div class="content-page">
            <div class="container-fluid add-form-list">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="mb-0">View Demand Product</h4>
                    </div>
                    <div>
                        <a href="{{ route('demand-order.list') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">

                            <div class="card-body">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-center text-center">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>Product Name</th>
                                                    <th>Total Qty</th>
                                                    {{-- <th>Barcode</th> --}}
                                                    <th>MRP</th>
                                                    <th>Cost</th>
                                                    <th>Total Cost</th>
                                                    <th>Delivery Status</th>
                                                    <th>Delivery Quantity</th>
                                                    <th>Created At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $totalQty = 0;
                                                    $totalCost = 0;
                                                @endphp
                                                @forelse ($demandOrderProducts as $key => $product)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $product->product_name }}</td>
                                                        <td>{{ $product->quantity }}</td>
                                                        {{-- <td>{{ $product->barcode }}</td> --}}
                                                        <td>{{ number_format($product->mrp, 2) }}</td>
                                                        <td>{{ number_format($product->rate, 2) }}</td>
                                                        <td>{{ number_format($product->sell_price, 2) }}</td>
                                                        <td>{{ ucfirst($product->delivery_status) }}</td>
                                                        <td>{{ $product->delivery_quantity }}</td>
                                                        <td>{{ $product->created_at }}</td>
                                                    </tr>
                                                    @php
                                                        $totalQty += $product->quantity;
                                                        $totalCost += $product->sell_price;
                                                    @endphp
                                                @empty
                                                    <tr>
                                                        <td colspan="9" class="text-center">No products found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>

                                            @if ($demandOrderProducts->count() > 0)
                                                <tfoot>
                                                    <tr class="font-weight-bold table-light">
                                                        <td colspan="2" class="text-right">Total</td>
                                                        <td>{{ $totalQty }}</td>
                                                        <td colspan="2"></td>
                                                        <td>{{ number_format($totalCost, 2) }}</td>
                                                        <td colspan="3"></td>
                                                    </tr>
                                                </tfoot>
                                            @endif
                                        </table>
                                        @if ($demandOrderProducts->hasPages())
                                            <div class="d-flex justify-content-center mt-3">
                                                {{ $demandOrderProducts->links('pagination::bootstrap-5') }}
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Page end -->
                </div>
            </div>
        </div>
    </div>
    <!-- Wrapper End -->
@endsection