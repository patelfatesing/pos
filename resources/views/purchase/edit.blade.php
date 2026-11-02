@extends('layouts.backend.layouts')
@section('page-content')
@php
    // sub category is not stored on purchase -> take it from the first product
    $firstProductId = optional($purchaseProducts->first())->product_id;
    $selectedSubcategoryId = $firstProductId
        ? \App\Models\Product::where('id', $firstProductId)->value('subcategory_id')
        : null;

    $allProductsJs = $products->map(function ($p) {
        return ['id' => $p->id, 'name' => $p->name];
    })->values();

    // value helper: old() first, then DB value
    $fv = function ($key, $default = '') use ($purchase) {
        return old($key, $purchase->{$key} ?? $default);
    };
    // numeric helper: hide 0 / 0.00 so boxes stay clean
    $nv = function ($key) use ($fv) {
        $v = $fv($key, '');
        return ($v === '' || $v === null || (float) $v == 0) ? '' : (float) $v + 0;
    };

    $dateVal = old('date', $purchase && $purchase->date ? \Carbon\Carbon::parse($purchase->date)->format('Y-m-d') : '');
    $selectedVendor = old('vendor_id', $purchase->vendor_id ?? '');
    $selectedSub = old('subcategories', $selectedSubcategoryId ?? '');

    $rows = old('products');
    if ($rows === null && isset($purchaseProducts)) {
        $rows = $purchaseProducts
            ->map(function ($i) {
                return [
                    'product_id' => $i->product_id,
                    'brand_name' => $i->brand_name,
                    'batch' => $i->batch,
                    'mfg_date' => $i->mfg_date ? \Carbon\Carbon::parse($i->mfg_date)->format('Y-m-d') : '',
                    'mrp' => $i->mrp,
                    'qnt' => $i->qnt,
                    'rate' => $i->rate,
                    'amount' => $i->amount,
                ];
            })
            ->values()
            ->all();
    }
    $rows = $rows ?? [];
@endphp

<style>
    .product-table-wrapper { width: 100%; margin-bottom: 1rem; }
    #product_table { table-layout: fixed; width: 100%; margin-bottom: 0; }
    #product_table th, #product_table td { vertical-align: middle; padding: 0.5rem 0.4rem !important; }
    #product_table thead th { white-space: nowrap; position: relative; z-index: 1; }

    #product_table th:nth-child(1), #product_table td:nth-child(1) { width: 40px; text-align: center; }
    #product_table th:nth-child(2), #product_table td:nth-child(2) { width: auto; overflow: visible; }
    #product_table th:nth-child(3), #product_table td:nth-child(3) { width: 110px; }
    #product_table th:nth-child(4), #product_table td:nth-child(4) { width: 180px; }
    #product_table th:nth-child(5), #product_table td:nth-child(5) { width: 110px; }
    #product_table th:nth-child(6), #product_table td:nth-child(6) { width: 90px; }
    #product_table th:nth-child(7), #product_table td:nth-child(7) { width: 110px; }
    #product_table th:nth-child(8), #product_table td:nth-child(8) { width: 110px; }
    #product_table th:nth-child(9), #product_table td:nth-child(9), #product_table td.action-col { width: 60px; text-align: center; }

    #product_table .form-control { min-width: 0; width: 100%; padding: 0.3rem 0.35rem; font-size: 0.85rem; }
    #product_table .form-control[type="date"] { min-width: 0; padding-right: 0.2rem; }
    #product_table .text-danger { display: block; font-size: 0.75rem; margin-top: 0.2rem; white-space: normal; }

    .ledger-info { font-size: 11px; color: #6c757d; font-style: italic; display: block; margin-top: 2px; }
    #create-ledger-button { padding: 6px 10px; }

    .btn-icon-action {
        width: 32px; height: 32px; padding: 0; border-radius: 50%;
        display: inline-flex !important; align-items: center !important; justify-content: center !important;
        border: none; cursor: pointer; transition: transform .15s, box-shadow .15s, opacity .15s;
        flex-shrink: 0; line-height: 1 !important; vertical-align: middle;
    }
    .btn-icon-action svg { pointer-events: none; display: block !important; flex-shrink: 0; fill: #fff; }
    .btn-icon-action:hover { transform: scale(1.12); box-shadow: 0 2px 8px rgba(0,0,0,.18); opacity: .92; }
    .btn-add-row { background-color: #198754; color: #fff; }
    .btn-remove-row { background-color: #dc3545; color: #fff; }

    #product_table .select2-container { width: 100% !important; }
    #product_table .select2-container .select2-selection--single { height: 38px !important; border: 1px solid #ced4da; border-radius: 4px; }
    #product_table .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important; padding-left: 10px; padding-right: 45px; font-size: 13px !important;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    #product_table .select2-container .select2-selection--single .select2-selection__arrow { height: 36px !important; right: 6px; pointer-events: none; }
    #product_table .select2-container .select2-selection--single .select2-selection__clear {
        position: absolute; right: 28px; top: 50%; transform: translateY(-50%); z-index: 10; cursor: pointer; pointer-events: auto;
    }

    .select2-container--open { z-index: 99999 !important; }
    .select2-dropdown { z-index: 99999 !important; background-color: #fff !important; }
    .select2-results, .select2-results__options, .select2-search--dropdown { background-color: #fff !important; }
    .select2-results__options { overflow-x: hidden; }
    .select2-results__option { font-size: 13px !important; padding: 1px 8px !important; white-space: nowrap; }

    /* table never gets squeezed / cut: if screen is small, wrapper scrolls horizontally */
    .product-table-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; border: 1px solid #e3e6f0; border-radius: 4px; }
    @media (max-width: 767.98px) {
        .card-body form .row > div { margin-bottom: 1rem; }
        .product-table-wrapper::before {
            content: "← Scroll horizontally to view table items →";
            display: block; text-align: center; font-size: 11px; color: #ff9800;
            background-color: #fff3cd; padding: 4px; font-weight: 500; border-bottom: 1px solid #ffeeba;
        }
    }
</style>

@if (session('warehouse_error'))
    <script>
        Swal.fire({ icon: 'error', title: 'Warehouse Closed', text: "{{ session('warehouse_error') }}", confirmButtonColor: '#d33' });
    </script>
@endif

<div class="content-page">
    <div class="container-fluid">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <h4 class="mb-0">Edit Purchase Invoice</h4>
            </div>
            <div class="d-flex align-items-center">
                <a href="{{ route('accounting.ledgers.create', 'purchase') }}" class="btn btn-success mr-3" id="create-ledger-button">
                    <i class="bi bi-plus-lg me-1"></i> Create Ledger
                </a>
                <a href="{{ route('purchase.list') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('purchase.update', $purchase->id) }}" method="POST" id="purchaseForm" enctype="multipart/form-data" novalidate>
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="bill_no" class="form-label">Bill No</label>
                                            <input type="text" class="form-control" id="bill_no" name="bill_no" value="{{ old('bill_no', $purchase->bill_no ?? '') }}">
                                            @error('bill_no') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label for="date" class="form-label">Date</label>
                                            <input type="date" class="form-control" id="date" name="date" value="{{ $dateVal }}" max="{{ now()->toDateString() }}">
                                            @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="vendor_id">Vendor Name</label>
                                                <select name="vendor_id" id="vendor_id" class="form-control">
                                                    <option value="">-- Select Party --</option>
                                                    @foreach ($vendors as $vendor)
                                                        <option value="{{ $vendor->id }}" {{ (string) $selectedVendor === (string) $vendor->id ? 'selected' : '' }}>
                                                            {{ $vendor->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('vendor_id') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="vendor_new_id">Vendor Ledger Name</label>
                                                <select name="vendor_new_id" id="vendor_new_id" class="form-control">
                                                    <option value="">-- Select Ledger Name --</option>
                                                    @foreach ($ledgersAll as $vendor)
                                                        <option value="{{ $vendor->id }}" {{ (string) old('vendor_new_id', $purchase->vendor_new_id ?? '') === (string) $vendor->id ? 'selected' : '' }}>
                                                            {{ $vendor->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('vendor_new_id') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="parchase_ledger">Purchase Ledger</label>
                                                <select name="parchase_ledger" id="parchase_ledger" class="form-control">
                                                    <option value="">-- Select Ledger --</option>
                                                    @foreach ($ledgers as $ven)
                                                        <option value="{{ $ven->id }}" {{ (string) old('parchase_ledger', $purchase->parchase_ledger ?? '') === (string) $ven->id ? 'selected' : '' }}>
                                                            {{ $ven->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('parchase_ledger') <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="subcategories">Sub Category</label>
                                                <select name="subcategories" id="subcategories" class="form-control">
                                                    <option value="">-- Select Sub Category --</option>
                                                    @foreach ($subcategories as $subcat)
                                                        <option value="{{ $subcat->id }}" data-id="{{ $subcat->id }}" {{ (string) $selectedSub === (string) $subcat->id ? 'selected' : '' }}>
                                                            {{ $subcat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <hr style="margin-top: 0px;" />

                                    {{-- PRODUCTS TABLE --}}
                                    <div class="table-responsive mb-3 product-table-wrapper">
                                        <table class="table table-bordered mb-0" id="product_table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="text-center">Sr <br /> No</th>
                                                    <th class="text-center">Product</th>
                                                    <th class="text-center">Batch</th>
                                                    <th class="text-center">MFG Date</th>
                                                    <th class="text-center">MRP Rate</th>
                                                    <th class="text-center">Qty</th>
                                                    <th class="text-center">Cost Price</th>
                                                    <th class="text-center">Amount</th>
                                                    <th class="action-col text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productBody">
                                                @foreach ($rows as $i => $row)
                                                    <tr>
                                                        <td>{{ $i + 1 }}</td>
                                                        <td>
                                                            <select id="product_select_{{ $i }}" name="products[{{ $i }}][product_id]" class="form-control product_select_row">
                                                                <option value="">Select Product</option>
                                                                @if (!empty($row['product_id']) && !$products->contains('id', $row['product_id']))
                                                                    <option value="{{ $row['product_id'] }}" selected>{{ $row['brand_name'] ?? ('#' . $row['product_id']) }}</option>
                                                                @endif
                                                                @foreach ($products as $p)
                                                                    <option value="{{ $p->id }}" {{ (string) ($row['product_id'] ?? '') === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <input type="hidden" name="products[{{ $i }}][brand_name]" value="{{ $row['brand_name'] ?? '' }}" class="brand_name">
                                                            @error("products.$i.product_id") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control" name="products[{{ $i }}][batch]" value="{{ $row['batch'] ?? '' }}">
                                                            @error("products.$i.batch") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td>
                                                            <input type="date" class="form-control" name="products[{{ $i }}][mfg_date]" value="{{ $row['mfg_date'] ?? '' }}">
                                                            @error("products.$i.mfg_date") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td>
                                                            <input type="hidden" name="products[{{ $i }}][mrp]" value="{{ $row['mrp'] ?? '' }}">
                                                            <input type="number" class="form-control mrp" value="{{ $row['mrp'] ?? '' }}" disabled>
                                                            @error("products.$i.mrp") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control qnt" name="products[{{ $i }}][qnt]" value="{{ $row['qnt'] ?? 1 }}">
                                                            @error("products.$i.qnt") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td>
                                                            <input type="number" step="any" class="form-control rate" name="products[{{ $i }}][rate]" value="{{ $row['rate'] ?? '' }}">
                                                            @error("products.$i.rate") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td>
                                                            <input type="number" step="any" class="form-control amount" name="products[{{ $i }}][amount]" value="{{ $row['amount'] ?? '' }}">
                                                            @error("products.$i.amount") <span class="text-danger">{{ $message }}</span> @enderror
                                                        </td>
                                                        <td class="action-col"></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <input type="hidden" name="total" class="total_val" value="{{ $fv('total', '') }}" />

                                    <div class="row">
                                        <div class="offset-lg-8 col-lg-4">
                                            <div class="rounded">
                                                <div class="p-3 d-flex justify-content-end align-items-center gap-2">
                                                    <h4 class="mb-0 mr-2">Sub Total: </h4>
                                                    <input hidden class="total_amt">
                                                    <h3 class="mb-0 text-primary font-weight-700" id="total">₹0.00</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr />

                                    {{-- BOTTOM COLUMNS --}}
                                    <div class="row mt-4 mb-3">

                                        {{-- LEFT: LICENSE LEDGER --}}
                                        <div class="col-lg-4" id="license-ledger-col">
                                            <div class="or-detail rounded" id="license-ledger-box">
                                                <div class="p-3">
                                                    <h5 class="mb-3">Details For License Ledger</h5>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>ITP Value: </label>
                                                                <span id="itp_value"></span>
                                                                <input type="hidden" name="itp_value" id="itp_value_hidden" value="{{ $fv('itp_value', '') }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>AED TO BE PAID</label>
                                                                <input type="number" step="any" class="form-control calc-field" name="aed_to_be_paid" id="aed_to_be_paid" value="{{ $nv('aed_to_be_paid') }}" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Guarantee Fulfilled</label>
                                                                <input type="number" step="any" class="form-control" name="guarantee_fulfilled" id="guarantee_fulfilled" value="{{ $nv('guarantee_fulfilled') }}" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Loading Charges (Including Tax)</label>
                                                                <input type="number" step="any" class="form-control calc-field" name="loading_charges" id="loading_charges" value="{{ $nv('loading_charges') }}" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- MIDDLE: EXCISE FEE (vendor 1) --}}
                                        <div class="col-lg-4 excise-section d-none" id="excise-col">
                                            <div class="or-detail rounded">
                                                <div class="p-3">
                                                    <h5 class="mb-3">Excise Fee</h5>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Permit Fee</label>
                                                                <input type="number" step="any" class="form-control excise-field" name="permit_fee_excise" id="permit_fee_excise" value="{{ $nv('permit_fee_excise') }}" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label>Vend Fee</label>
                                                                <input type="number" step="any" class="form-control excise-field" name="vend_fee_excise" id="vend_fee_excise" value="{{ $nv('vend_fee_excise') }}" />
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label>Composite Fee (For RTDC Shop)</label>
                                                                <input type="number" step="any" class="form-control excise-field" name="composite_fee_excise" id="composite_fee_excise" value="{{ $nv('composite_fee_excise') }}" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center border-top">
                                                    <h6>Total</h6>
                                                    <div>
                                                        <input type="hidden" name="excise_total_amount" class="excise_total_amount" value="{{ $fv('excise_total_amount', '') }}" />
                                                        <h3 class="text-primary font-weight-700" id="excise_total_amount">
                                                            @if ($fv('excise_total_amount', '') !== '' && $fv('excise_total_amount', '') !== null)
                                                                ₹{{ number_format((float) $fv('excise_total_amount', 0), 2) }}
                                                            @endif
                                                        </h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- RIGHT: BILLING DETAILS --}}
                                        <div class="col-lg-4 ml-auto" id="billing-column">
                                            <div class="or-detail rounded">
                                                <div class="p-3">
                                                    <h5 class="mb-3">Billing Details</h5>

                                                    {{-- Vendor 1 --}}
                                                    <div id="vendor-1-fields" class="vendor-fields d-none">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Excise Fee</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="excise_fee" id="excise_fee" value="{{ $nv('excise_fee') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Composition Vat</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="composition_vat" id="composition_vat" value="{{ $nv('composition_vat') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Surcharge On CA</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="surcharge_on_ca" id="surcharge_on_ca" value="{{ $nv('surcharge_on_ca') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>TCS</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="tcs" id="tcs_vendor_1" value="{{ $nv('tcs') }}" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Vendor 2 --}}
                                                    <div id="vendor-2-fields" class="vendor-fields d-none">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>VAT</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="vat" id="vat" value="{{ $nv('vat') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Surcharge On VAT</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="surcharge_on_vat" id="surcharge_on_vat" value="{{ $nv('surcharge_on_vat') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>BLF</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="blf" id="blf" value="{{ $nv('blf') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group">
                                                                    <label>Permit Fee</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="permit_fee" id="permit_fee" value="{{ $nv('permit_fee') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <label>TCS</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="tcs" id="tcs_vendor_2" value="{{ $nv('tcs') }}" />
                                                                </div>
                                                            </div>
                                                            {{-- Only for vendor 2 + sub category 3 --}}
                                                            <div class="col-md-6 excise-duty-80-20 d-none">
                                                                <div class="form-group">
                                                                    <label>Excise Duty 80%</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="excise_duty_80" id="excise_duty_80" value="{{ $nv('excise_duty_80') }}" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 excise-duty-80-20 d-none">
                                                                <div class="form-group">
                                                                    <label>Excise Duty 20%</label>
                                                                    <input type="number" step="any" class="form-control calc-field" name="excise_duty_20" id="excise_duty_20" value="{{ $nv('excise_duty_20') }}" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Other vendors: cash purchase --}}
                                                    <div id="vendor-others-fields" class="vendor-fields d-none">
                                                        <div class="ttl-amt py-2 px-3 d-flex justify-content-between align-items-center border border-danger" style="background-color: #fdf1f7;">
                                                            <div>
                                                                <strong class="d-block">CASH PURCHASE</strong>
                                                                <div class="d-flex align-items-center">
                                                                    <label class="mr-1 mb-0">(-)</label>
                                                                    <input type="number" step="any" class="form-control form-control-sm pur_dis" placeholder="%" name="case_purchase_per" style="width: 80px;" min="0" max="100" value="{{ $nv('case_purchase_per') }}">
                                                                    <span class="ml-1">%</span>
                                                                </div>
                                                            </div>
                                                            <div class="text-right d-flex align-items-center">
                                                                <label class="mr-1 mb-0">(-)</label>
                                                                <input type="number" step="any" name="case_purchase_amt" class="form-control form-control-sm pur_amt text-danger font-weight-bold" placeholder="Amount" style="width: 120px;" min="0" value="{{ $nv('case_purchase_amt') }}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="ttl-amt py-2 px-3 d-flex justify-content-end align-items-center gap-2 border-top">
                                                        <h4 class="mb-0 mr-2">Total Amount: </h4>
                                                        <input type="hidden" name="total_amount" class="total_amount" value="{{ $fv('total_amount', '') }}" />
                                                        <h3 class="mb-0 text-primary font-weight-700" id="total_amount">₹0.00</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-right text-end mt-3">
                                        <button type="submit" class="btn btn-success mr-2">Update Purchase</button>
                                        <a href="{{ route('purchase.list') }}" class="btn btn-danger">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // =====================================================
    //  CONFIG
    // =====================================================
    const ROUTES = {
        productDetails: "{{ url('/vendor/get-product-details') }}",
        subcategoryProducts: "{{ url('/subcategory') }}",
        ledgerBalance: "{{ url('/ledger/balance-by-name') }}",
        productByBarcode: "{{ url('/vendor/get-product-by-barcode') }}"
    };
    let currentProducts = [];
    let discountMode = 'percent';   // 'percent' | 'amount' (which discount box user edited last)
    let ledgerReqId = 0;
    const ALL_PRODUCTS = @json($allProductsJs);

    // input id  =>  ledger label
    const LEDGER_FIELD_MAP = {
        aed_to_be_paid: 'AED TO BE PAID',
        guarantee_fulfilled: 'Guarantee Fulfilled',
        loading_charges: 'Loading Charges',
        permit_fee_excise: 'Permit Fee',
        vend_fee_excise: 'Vend Fee',
        composite_fee_excise: 'Composite Fee',
        excise_fee: 'EXCISE FEE',
        composition_vat: 'COMPOSITION VAT',
        surcharge_on_ca: 'SURCHARGE ON CA',
        tcs_vendor_1: 'TCS',
        tcs_vendor_2: 'TCS',
        vat: 'VAT',
        surcharge_on_vat: 'SURCHARGE ON VAT',
        blf: 'BLF',
        permit_fee: 'Permit Fee',
        excise_duty_80: 'EXCISE DUTY 80%',
        excise_duty_20: 'EXCISE DUTY 20%'
    };

    // these inputs do not post to a "<Vendor> - <Label>" ledger, so only the plain ledger name is checked
    const NO_VENDOR_LEDGER = ['guarantee_fulfilled', 'permit_fee_excise', 'vend_fee_excise', 'composite_fee_excise'];

    const ADD_BTN = '<button type="button" class="btn btn-icon-action btn-add-row add-row" title="Add Product"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/></svg></button>';
    const REMOVE_BTN = '<button type="button" class="btn btn-icon-action btn-remove-row remove-row" title="Remove"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg></button>';

    // =====================================================
    //  HELPERS
    // =====================================================
    function round2(num) {
        return Math.round((parseFloat(num) || 0) * 100) / 100;
    }

    function formatINR(num) {
        return '₹' + round2(num).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function buildProductOptions(products, selectedId) {
        let options = '<option value="">Select Product</option>';
        (products || []).forEach(function (p) {
            const sel = String(selectedId) === String(p.id) ? ' selected' : '';
            options += '<option value="' + p.id + '"' + sel + '>' + $('<div>').text(p.name).html() + '</option>';
        });
        return options;
    }

    // value of an input, but 0 if the input (or its section) is hidden / disabled
    function numVal(selector) {
        const $el = $(selector);
        if (!$el.length || $el.prop('disabled') || $el.closest('.d-none').length) return 0;
        return parseFloat($el.val()) || 0;
    }

    function setCol($el, cls) {
        $el.removeClass(function (i, c) {
            return (c.match(/\bcol-lg-\d+\b/g) || []).join(' ');
        }).addClass(cls);
    }

    // =====================================================
    //  SELECT2
    // =====================================================
    function initProductSelect2(context) {
        context.find('.product_select_row').each(function () {
            const $sel = $(this);
            if ($sel.hasClass('select2-hidden-accessible')) return;

            $sel.select2({
                placeholder: 'Select Product',
                allowClear: true,
                width: '100%',
                dropdownParent: $('body'),
                dropdownAutoWidth: true
            }).on('select2:open', function () {
                const $s = $(this);
                setTimeout(function () {
                    const w = Math.max($s.next('.select2-container').outerWidth() || 0, productDropdownWidth);
                    $('.select2-container--open .select2-dropdown').css({ 'min-width': w + 'px', 'width': 'auto' });
                }, 0);
            }).on('select2:select', function () {
                fillProductDetails($(this));
            }).on('select2:clear', function () {
                clearRowDetails($(this).closest('tr'));
            });
        });
    }

    // longest product name decides product column width
    function measureTextWidth(text, font) {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        ctx.font = font || '14px sans-serif';
        return ctx.measureText(text).width;
    }

    // fixed columns (all except Product): 40+110+180+110+90+110+110+60
    const OTHER_COLS_WIDTH = 810;
    let productDropdownWidth = 0;

    // Product column + dropdown width follow the longest product name
    function applyDynamicProductColumnWidth(products, minPx, maxPx) {
        minPx = minPx || 150;
        maxPx = maxPx || 330;

        const names = (products || []).map(function (p) { return p.name || ''; });

        // already selected products in rows must fit too
        $('#product_table .product_select_row option:selected').each(function () {
            if ($(this).val()) names.push($.trim($(this).text()));
        });

        let maxTextWidth = 0;
        names.forEach(function (n) {
            const w = measureTextWidth(n, '13px sans-serif');
            if (w > maxTextWidth) maxTextWidth = w;
        });

        // column: text + left padding(10) + arrow/clear area(45)
        const colWidth = Math.max(Math.min(Math.ceil(maxTextWidth) + 60, maxPx), minPx);

        $('#product_table th:nth-child(2), #product_table td:nth-child(2)').css({
            'width': colWidth + 'px',
            'min-width': colWidth + 'px',
            'max-width': colWidth + 'px'
        });

        // dropdown list: full longest name (not limited by column max)
        productDropdownWidth = Math.min(Math.ceil(maxTextWidth) + 40, $(window).width() - 40);

        // table keeps real width -> wrapper scrolls when screen is small
        $('#product_table')[0].style.setProperty('min-width', (OTHER_COLS_WIDTH + colWidth) + 'px', 'important');
    }

    // =====================================================
    //  PRODUCT DETAILS
    // =====================================================
    function clearRowDetails($row) {
        $row.find('.brand_name').val('');
        $row.find('input[name*="[batch]"]').val('');
        $row.find('input[name*="[mfg_date]"]').val('');
        $row.find('.mrp').val('');
        $row.find('input[name*="[mrp]"]').val('');
        $row.find('.rate').val('');
        $row.find('.amount').val('');
        calculateProductTotals();
        updateBillingTotal();
    }

    function fillProductDetails($select) {
        const row = $select.closest('tr');
        const product_id = $select.val();
        if (!product_id) return;

        $.ajax({
            url: ROUTES.productDetails + '/' + product_id,
            type: 'GET',
            dataType: 'json',
            success: function (res) {
                let d = (res && (res.data || res.product)) || res || {};
                if (Array.isArray(d)) d = d[0] || {};

                const pick = function () {
                    for (let i = 0; i < arguments.length; i++) {
                        const v = d[arguments[i]];
                        if (v !== undefined && v !== null && v !== '') return v;
                    }
                    return '';
                };

                const name  = pick('name', 'product_name', 'brand_name');
                const batch = pick('batch_no', 'batch', 'batch_number');
                const mfg   = String(pick('mfg_date', 'manufacture_date', 'mfg')).substring(0, 10);
                const mrp   = parseFloat(String(pick('mrp', 'mrp_price', 'mrp_rate')).replace(/,/g, '')) || 0;
                const cost  = parseFloat(String(pick('cost_price', 'purchase_price', 'rate', 'cost')).replace(/,/g, '')) || 0;
                const qty   = parseFloat(row.find('.qnt').val()) || 1;

                row.find('.brand_name').val(name);
                row.find('input[name*="[batch]"]').val(batch);
                row.find('input[name*="[mfg_date]"]').val(mfg);
                row.find('.mrp').val(mrp);
                row.find('input[name*="[mrp]"]').val(mrp);
                row.find('.rate').val(cost);
                row.find('.amount').val(round2(qty * cost).toFixed(2));

                calculateProductTotals();
                updateBillingTotal();
            },
            error: function (xhr) {
                console.error('AJAX error', xhr.status, xhr.responseText);
                alert('Failed to load product details (' + xhr.status + ')');
            }
        });
    }

    // =====================================================
    //  CALCULATIONS
    // =====================================================
    function calculateProductTotals() {
        let total = 0;

        $('#product_table tbody tr').each(function () {
            const $row = $(this);
            const rate = parseFloat($row.find('input[name*="[rate]"]').val()) || 0;
            const qty = parseFloat($row.find('input[name*="[qnt]"]').val()) || 0;
            const amount = round2(rate * qty);
            if ($row.find('.product_select_row').val() || rate || qty > 1) {
                $row.find('input[name*="[amount]"]').val(amount ? amount.toFixed(2) : '');
            }
            total += amount;
        });

        total = round2(total);
        $('#total').text(formatINR(total));
        $('.total_amt').val(total);
        $('.total_val').val(total);

        return total;
    }

    function exciseBoxTotal() {
        return round2(
            (parseFloat($('#permit_fee_excise').val()) || 0) +
            (parseFloat($('#vend_fee_excise').val()) || 0) +
            (parseFloat($('#composite_fee_excise').val()) || 0)
        );
    }

    function updateExciseSection() {
        const totalExcise = exciseBoxTotal();
        $('#excise_total_amount').text(formatINR(totalExcise));
        $('.excise_total_amount').val(totalExcise);

        // push to Billing Details -> EXCISE FEE
        $('#excise_fee').val(totalExcise || '');
        updateBillingTotal();
    }

    function updateBillingTotal() {
        const baseTotal = parseFloat($('.total_amt').val()) || 0;

        // hidden sections return 0 -> never counted
        const charges =
            numVal('#excise_fee') +
            numVal('#composition_vat') +
            numVal('#surcharge_on_ca') +
            numVal('#tcs_vendor_1') +
            numVal('#tcs_vendor_2') +
            numVal('#aed_to_be_paid') +
            numVal('#loading_charges') +
            numVal('#vat') +
            numVal('#surcharge_on_vat') +
            numVal('#blf') +
            numVal('#permit_fee') +
            numVal('#excise_duty_20') +
            numVal('#excise_duty_80');

        const gross = round2(baseTotal + charges);
        let discount = 0;

        // discount only for cash-purchase (other vendors)
        if (!$('#vendor-others-fields').hasClass('d-none')) {
            if (discountMode === 'percent') {
                const pct = parseFloat($('.pur_dis').val()) || 0;
                discount = round2(gross * pct / 100);
                $('.pur_amt').val(discount ? discount : '');
            } else {
                discount = parseFloat($('.pur_amt').val()) || 0;
                const pct = gross > 0 ? (discount / gross) * 100 : 0;
                $('.pur_dis').val(pct ? round2(pct) : '');
            }
        }

        const grandTotal = round2(gross - discount);

        $('#total_amount').text(formatINR(grandTotal));
        $('.total_amount').val(grandTotal);

        $('#itp_value').text(formatINR(grandTotal));
        $('#itp_value_hidden').val(grandTotal);
    }

    // =====================================================
    //  VENDOR / SUBCATEGORY  (show / hide sections)
    // =====================================================
    function filterSubcategoriesByVendor(vendorId, resetInvalid) {
        vendorId = String(vendorId || '');
        const vendor1Subs = ['1', '2'];
        const vendor2Subs = ['3', '4'];

        $('#subcategories option').each(function () {
            const subId = $(this).data('id');
            if (!subId) return;

            let allowed = true;
            if (vendorId === '1') allowed = vendor1Subs.includes(String(subId));
            else if (vendorId === '2') allowed = vendor2Subs.includes(String(subId));

            $(this).prop('disabled', !allowed).toggle(allowed);
        });

        if (resetInvalid && $('#subcategories option:selected').prop('disabled')) {
            $('#subcategories').val('');
        }
    }

    function onVendorChange(vendorId) {
        vendorId = String(vendorId || '');
        const subcatId = String($('#subcategories').val() || '');

        // reset
        $('.vendor-fields').addClass('d-none');
        $('.excise-duty-80-20').addClass('d-none');
        $('#excise-col').addClass('d-none');
        $('#license-ledger-col').removeClass('d-none');
        $('#license-ledger-box').removeClass('d-none');

        if (vendorId === '1') {
            setCol($('#license-ledger-col'), 'col-lg-4');
            setCol($('#excise-col'), 'col-lg-4');
            setCol($('#billing-column'), 'col-lg-4');
            $('#excise-col').removeClass('d-none');
            $('#vendor-1-fields').removeClass('d-none');

        } else if (vendorId === '2') {
            setCol($('#license-ledger-col'), 'col-lg-6');
            setCol($('#billing-column'), 'col-lg-6');
            $('#vendor-2-fields').removeClass('d-none');
            if (subcatId === '3') {
                $('.excise-duty-80-20').removeClass('d-none');
            }

        } else if (vendorId) {
            // other vendors -> cash purchase, full width billing
            $('#license-ledger-col').addClass('d-none');
            setCol($('#billing-column'), 'col-lg-12');
            $('#vendor-others-fields').removeClass('d-none');

        } else {
            // nothing selected
            $('#license-ledger-col').addClass('d-none');
            setCol($('#billing-column'), 'col-lg-4');
        }

        calculateProductTotals();
        updateBillingTotal();
    }

    // =====================================================
    //  LEDGER BALANCE (0.00 Dr / 0.00 Cr under inputs)
    //  1) "<Vendor Name> - <Label>"  (ledger created by purchase voucher)
    //  2) fallback: plain "<Label>"  (old behaviour of this page)
    // =====================================================
    function fetchLedgerBalance(name) {
        return $.ajax({
            url: ROUTES.ledgerBalance,
            type: 'GET',
            dataType: 'json',
            data: { name: name }
        });
    }

    function hasBalance(res) {
        return !!res && (parseFloat(res.balance) || 0) !== 0;
    }

    function showBalance($info, res) {
        const bal = parseFloat(res && res.balance) || 0;
        const type = (res && res.type) ? res.type : 'Dr';
        $info.text(bal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + type);
    }

    function loadLedgerBalances() {
        const reqId = ++ledgerReqId;
        const vendorId = $('#vendor_id').val();
        const vendorName = vendorId ? $.trim($('#vendor_id option:selected').text()) : '';

        Object.keys(LEDGER_FIELD_MAP).forEach(function (id) {
            const $input = $('#' + id);
            if (!$input.length) return;

            if ($input.next('.ledger-info').length === 0) {
                $input.after('<small class="ledger-info"></small>');
            }
            const $info = $input.next('.ledger-info');
            const label = LEDGER_FIELD_MAP[id];

            $info.text('Loading balance...');

            const done = function (res) {
                if (reqId !== ledgerReqId) return;
                showBalance($info, res);
            };
            const failed = function () {
                if (reqId !== ledgerReqId) return;
                $info.text('0.00 Dr');
            };
            const plain = function () {
                return fetchLedgerBalance(label);
            };

            if (vendorName && NO_VENDOR_LEDGER.indexOf(id) === -1) {
                fetchLedgerBalance(vendorName + ' - ' + label)
                    .done(function (res) {
                        if (hasBalance(res)) {
                            done(res);
                            return;
                        }
                        plain()
                            .done(function (res2) { done(hasBalance(res2) ? res2 : res); })
                            .fail(function () { done(res); });
                    })
                    .fail(function () {
                        plain().done(done).fail(failed);
                    });
            } else {
                plain().done(done).fail(failed);
            }
        });
    }

    // =====================================================
    //  SUBCATEGORY PRODUCTS
    // =====================================================
    function loadProductsForSubcategory(subcatId) {
        if (!subcatId) {
            currentProducts = [];
            return;
        }

        $.ajax({
            url: ROUTES.subcategoryProducts + '/' + subcatId + '/products',
            type: 'GET',
            dataType: 'json',
            success: function (products) {
                currentProducts = products || [];
                applyDynamicProductColumnWidth(currentProducts);

                // only rows where product is not selected yet
                $('#product_table tbody tr').each(function () {
                    const $sel = $(this).find('.product_select_row');
                    if (!$sel.val()) {
                        $sel.html(buildProductOptions(currentProducts)).trigger('change.select2');
                    }
                });
            },
            error: function (xhr) {
                console.error('Products load error', xhr.status, xhr.responseText);
                alert('Failed to load products (' + xhr.status + ')');
            }
        });
    }

    // =====================================================
    //  ROWS
    // =====================================================
    function addEmptyRow() {
        const rowIndex = $('#product_table tbody tr').length;

        const row = `
            <tr>
                <td>${rowIndex + 1}</td>
                <td>
                    <select name="products[${rowIndex}][product_id]" id="product_select_${rowIndex}" class="form-control product_select_row">
                        ${buildProductOptions(currentProducts)}
                    </select>
                    <input type="hidden" name="products[${rowIndex}][brand_name]" class="brand_name">
                </td>
                <td><input type="text" name="products[${rowIndex}][batch]" class="form-control"></td>
                <td><input type="date" name="products[${rowIndex}][mfg_date]" class="form-control"></td>
                <td>
                    <input type="hidden" name="products[${rowIndex}][mrp]" class="mrp_hidden">
                    <input type="number" class="form-control mrp" disabled>
                </td>
                <td><input type="number" name="products[${rowIndex}][qnt]" class="form-control qnt" value="1"></td>
                <td><input type="number" step="any" name="products[${rowIndex}][rate]" class="form-control rate"></td>
                <td><input type="number" step="any" name="products[${rowIndex}][amount]" class="form-control amount"></td>
                <td class="action-col"></td>
            </tr>`;

        $('#product_table tbody').append(row);
        initProductSelect2($('#product_table tbody tr:last'));
        refreshButtons();
    }

    // barcode scan (works when an input with id="product_barcode" is on the page)
    function addProductFromBarcode(data) {
        const batch = String(data.batch_no || '');

        // same product + batch already in table -> qty + 1
        let $existing = null;
        $('#product_table tbody tr').each(function () {
            const $r = $(this);
            if (String($r.find('.product_select_row').val()) === String(data.id) &&
                $.trim($r.find('input[name*="[batch]"]').val()) === batch) {
                $existing = $r;
                return false;
            }
        });

        if ($existing) {
            const $q = $existing.find('.qnt');
            $q.val((parseFloat($q.val()) || 0) + 1);
            calculateProductTotals();
            updateBillingTotal();
            return;
        }

        let $row = $('#product_table tbody tr:last');
        if ($row.find('.product_select_row').val()) {
            addEmptyRow();
            $row = $('#product_table tbody tr:last');
        }

        const $sel = $row.find('.product_select_row');
        if ($sel.find('option[value="' + data.id + '"]').length === 0) {
            $sel.append($('<option>').val(data.id).text(data.name));
        }
        $sel.val(String(data.id)).trigger('change.select2');
        fillProductDetails($sel);
    }

    function refreshButtons() {
        const $rows = $('#product_table tbody tr');
        $rows.each(function (index) {
            $(this).find('.action-col').html(index === $rows.length - 1 ? ADD_BTN : REMOVE_BTN);
        });
    }

    function updateSrNo() {
        $('#product_table tbody tr').each(function (index) {
            $(this).find('td:first').text(index + 1);
            $(this).find('.product_select_row').attr('id', 'product_select_' + index);

            $(this).find('input, select').each(function () {
                const name = $(this).attr('name');
                if (name) {
                    $(this).attr('name', name.replace(/products\[\d+\]/, 'products[' + index + ']'));
                }
            });
        });
    }

    $(document).on('click', '.add-row', function () {
        const $sel = $(this).closest('tr').find('.product_select_row');

        if (!$sel.val()) {
            alert('Please select product first');
            if ($sel.hasClass('select2-hidden-accessible')) $sel.select2('open');
            return;
        }
        addEmptyRow();
    });

    $(document).on('click', '.remove-row', function () {
        $(this).closest('tr').remove();
        updateSrNo();

        if ($('#productBody tr').length === 0) {
            addEmptyRow();
        } else {
            refreshButtons();
        }
        calculateProductTotals();
        updateBillingTotal();
    });

    // =====================================================
    //  READY
    // =====================================================
    $(document).ready(function () {

        // Enter should not submit form (but keep Select2 search working)
        $(document).on('keydown', 'input, select', function (e) {
            if (e.key === 'Enter') {
                if ($(e.target).hasClass('select2-search__field')) return;
                e.preventDefault();
                return false;
            }
        });

        // rows rendered by server (edit page / validation error)
        initProductSelect2($('#product_table tbody'));

        if ($('#product_table tbody tr').length === 0) {
            addEmptyRow();
        } else {
            refreshButtons();
        }

        // qty / rate change -> amount
        $(document).on('input', 'input[name*="[qnt]"], input[name*="[rate]"]', function () {
            const $row = $(this).closest('tr');
            const qty = parseFloat($row.find('input[name*="[qnt]"]').val()) || 0;
            const rate = parseFloat($row.find('input[name*="[rate]"]').val()) || 0;
            $row.find('input[name*="[amount]"]').val(round2(qty * rate).toFixed(2));
            calculateProductTotals();
            updateBillingTotal();
        });

        // amount change -> rate
        $(document).on('blur', 'input[name*="[amount]"]', function () {
            const $row = $(this).closest('tr');
            const amount = parseFloat($(this).val()) || 0;
            const qty = parseFloat($row.find('input[name*="[qnt]"]').val()) || 1;
            $row.find('input[name*="[rate]"]').val(qty > 0 ? (amount / qty).toFixed(4) : 0);
            calculateProductTotals();
            updateBillingTotal();
        });

        // billing inputs
        $(document).on('input', '.calc-field', function () {
            updateBillingTotal();
        });

        // excise box
        $(document).on('input', '.excise-field', function () {
            updateExciseSection();
        });

        // discount boxes
        $('.pur_dis').on('input', function () {
            discountMode = 'percent';
            updateBillingTotal();
        });
        $('.pur_amt').on('input', function () {
            discountMode = 'amount';
            updateBillingTotal();
        });

        // vendor change
        $('#vendor_id').on('change', function () {
            const vendorId = $(this).val();
            filterSubcategoriesByVendor(vendorId, true);
            onVendorChange(vendorId);
            loadLedgerBalances();

            // auto select purchase ledger with same id as vendor (old behaviour) - only if such option exists
            const $pl = $('#parchase_ledger');
            if (vendorId && $pl.find('option[value="' + vendorId + '"]').length) {
                $pl.val(vendorId);
            }
        });

        // barcode scan
        $('#product_barcode').on('keydown', function (e) {
            if (e.which !== 13) return;
            e.preventDefault();

            const barcode = $.trim($(this).val());
            if (!barcode) return;

            $.ajax({
                url: ROUTES.productByBarcode + '/' + encodeURIComponent(barcode),
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    if (!data || !data.id) {
                        alert('Product not found for this barcode.');
                        return;
                    }
                    addProductFromBarcode(data);
                    $('#product_barcode').val('').focus();
                },
                error: function () {
                    alert('Invalid barcode or product not found.');
                }
            });
        });

        // subcategory change
        $('#subcategories').on('change', function () {
            onVendorChange($('#vendor_id').val());   // 80/20 box depends on sub category
            loadProductsForSubcategory($(this).val());
        });

        // submit
        $('#purchaseForm').on('submit', function (e) {

            // remove rows without product
            $('#product_table tbody tr').each(function () {
                if (!$(this).find('.product_select_row').val()) {
                    $(this).remove();
                }
            });

            if ($('#product_table tbody tr').length === 0) {
                e.preventDefault();
                alert('Please add at least one product');
                addEmptyRow();
                return false;
            }

            updateSrNo();
            refreshButtons();
            calculateProductTotals();
            updateBillingTotal();

            // excise box total (only matters when box is visible)
            $('.excise_total_amount').val(exciseBoxTotal());

            // hidden sections must not be submitted
            $('.vendor-fields.d-none :input, .excise-duty-80-20.d-none :input, #excise-col.d-none :input, #license-ledger-col.d-none :input, #license-ledger-box.d-none :input')
                .prop('disabled', true);
        });

        // =================================================
        //  INITIAL STATE (create with old input / edit)
        // =================================================
        const initVendor = $('#vendor_id').val();

        discountMode = (parseFloat($('.pur_dis').val()) > 0 || !(parseFloat($('.pur_amt').val()) > 0)) ? 'percent' : 'amount';

        filterSubcategoriesByVendor(initVendor, false);
        onVendorChange(initVendor);
        loadLedgerBalances();

        // excise box total text (do NOT overwrite saved excise_fee)
        if ($('.excise_total_amount').val() === '' || $('.excise_total_amount').val() === null) {
            $('.excise_total_amount').val(exciseBoxTotal());
        }
        if ($('.excise_total_amount').val() !== '') {
            $('#excise_total_amount').text(formatINR($('.excise_total_amount').val()));
        }

        applyDynamicProductColumnWidth([]);   // uses already selected rows; sub category products will refine it

        // load products of the saved sub category for new rows (needed so new rows get this sub category's products)
        const initSub = $('#subcategories').val();
        if (initSub) {
            loadProductsForSubcategory(initSub);
        }
    });
</script>
@endsection