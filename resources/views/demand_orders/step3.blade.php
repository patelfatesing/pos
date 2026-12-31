@extends('layouts.backend.layouts')

@section('page-content')
<link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet" />
<style>
    .select2-container { width: 100% !important; }
    .select2-container .select2-selection--single { height: 38px !important; border: 1px solid #ced4da; border-radius: 4px; }
    .select2-container .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important; padding-left: 10px; padding-right: 45px; font-size: 13px !important;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .select2-container .select2-selection--single .select2-selection__arrow { height: 36px !important; right: 6px; pointer-events: none; }
    .select2-container .select2-selection--single .select2-selection__clear {
        position: absolute; right: 28px; top: 50%; transform: translateY(-50%); z-index: 10; cursor: pointer; pointer-events: auto;
    }
    .select2-container--open { z-index: 99999 !important; }
    .select2-dropdown { z-index: 99999 !important; background-color: #fff !important; }
    .select2-results, .select2-results__options, .select2-search--dropdown { background-color: #fff !important; }
    .select2-results__option { font-size: 13px !important; padding: 1px 8px !important; white-space: nowrap; }
    #product_table tbody input.form-control {
        text-align: center !important;
    }
</style>

    <!-- Wrapper Start -->
    <div class="wrapper">

        <div class="content-page">
            <div class="container-fluid add-form-list">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="mb-0">Create Demand Order</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 col-lg-12">
                        <div class="iq-card">

                            <div class="iq-card-body">
                                <form action="{{ route('demand-order.step3') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="demand_date" value="{{ @$demand_date }}">
                                    <ul id="top-tab-list" class="p-0">
                                        <li id="account">
                                            <a href="javascript:void();">
                                                <i class="ri-lock-unlock-line"></i><span>Search Details</span>
                                            </a>
                                        </li>
                                        <li id="personal">
                                            <a href="javascript:void();">
                                                <i class="ri-user-fill"></i><span>Prediction</span>
                                            </a>
                                        </li>
                                        <li class="active" id="payment">
                                            <a href="javascript:void();">
                                                <i class="ri-file-text-line"></i><span>Final Select</span>
                                            </a>
                                        </li>
                                        <li id="confirm">
                                            <a href="javascript:void();">
                                                <i class="ri-check-fill"></i><span>Finish</span>
                                            </a>
                                        </li>
                                    </ul>

                                    <fieldset>
                                        <div class="form-card text-left">
                                            <div class="row">
                                                <div class="col-7">
                                                    <h3 class="mb-3">Final Select:</h3>
                                                </div>
                                                <div class="col-5">
                                                    <h2 class="steps">Step 3 - 4</h2>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="product_select">Product</label>
                                                        <select name="product_select" id="product_select" class="form-control">
                                                            <option value="">Select Product</option>
                                                            @foreach ($products as $product)
                                                                <option value="{{ $product['id'] }}">
                                                                    {{ $product['name'] }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('product_select')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="notes" class="form-label">Notes</label>
                                                        <textarea name="notes" class="form-control"></textarea>

                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="table-responsive mb-3">
                                                <table class="table table-bordered" id="product_table">
                                                    <thead class="table-light">
                                                        <tr class="text-center">
                                                            <th>Sr No</th>
                                                            <th style="min-width: 220px; width: 35%;">Product Name</th>
                                                            <th>MRP Rate</th>
                                                            <th>Qty</th>
                                                            <th>Cost price</th>
                                                            <th>Amount</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $srNo = 0;
                                                        @endphp
                                                        @foreach ($selectedProducts as $item)
                                                            @php

                                                                $product = $item['product_details'];
                                                                $srNo++;
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $srNo }}</td>
                                                                <input type="hidden"
                                                                    name="products[{{ @$srNo }}][product_id]"
                                                                    value="{{ $item['product_id'] }}">
                                                                <input type="hidden"
                                                                    name="products[{{ $srNo }}][size]"
                                                                    class="form-control"
                                                                    value="{{ $product['size'] ?? '' }}">

                                                                <td style="min-width: 300px; width: 50%;">
                                                                    <input type="text"
                                                                        name="products[{{ @$srNo }}][brand_name]"
                                                                        class="form-control"
                                                                        value="{{ $product['name'] ?? '' }}" readonly>
                                                                </td>
                                                                <td>
                                                                    <input type="number" step="0.01"
                                                                        name="products[{{ $srNo }}][mrp]"
                                                                        class="form-control"
                                                                        value="{{ $product['mrp'] ?? '' }}">
                                                                </td>
                                                                <td>
                                                                    <input type="number"
                                                                        name="products[{{ $srNo }}][qnt]"
                                                                        class="form-control"
                                                                        value="{{ $item['order_qty'] ?? 1 }}"
                                                                        min="1"
                                                                        data-prev="{{ $item['order_qty'] ?? 1 }}">
                                                                </td>
                                                                <td>
                                                                    <input type="number" step="0.01"
                                                                        name="products[{{ $srNo }}][rate]"
                                                                        class="form-control"
                                                                        value="{{ $product['cost_price'] ?? '' }}">
                                                                </td>
                                                                <td>
                                                                    <input type="number" step="0.01"
                                                                        name="products[{{ $srNo }}][amount]"
                                                                        class="form-control"
                                                                        value="{{ $product['amount'] ?? '' }}" readonly>
                                                                </td>
                                                                <td>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger remove">Remove</button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <button type="submit"
                                            class="btn btn-success next action-button float-right">Submit</button>
                                        <a href="{{ route('demand-order.step2') }}"
                                            class="btn btn-dark previous action-button-previous float-right mr-3">Previous</a>
                                    </fieldset>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Wrapper End -->
@endsection

<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        if ($('#product_select').length && $.fn.select2) {
            $('#product_select').select2({
                placeholder: 'Select Product',
                allowClear: true,
                width: '100%'
            });
        }

        let srNo = 1;

        // Pre-fill product fields on select
        $('#product_select').change(function() {
            const product_id = $(this).val();
            if (!product_id) {
                resetFields();
                return;
            }
            $.ajax({
                url: "{{ url('/vendor/get-product-details/') }}/" + product_id,
                type: "GET",
                dataType: "json",
                success: function(data) {
                    console.log(data);
                    $('#batch').val(data.batch_no);
                    $('#mfg_date').val(data.mfg_date);
                    $('#mrp').val(data.cost_price);
                    $('#rate').val(data.sell_price);
                    $('#qty').val(1);
                    updateAmount();
                    addProduct(data);

                    $('#product_select').select2('close');
                    $('#product_select').val(null).trigger('change.select2');

                },
                error: function() {
                    alert('Failed to fetch subcategories. Please try again.');
                }
            });
            if (!data) return;
        });

        // Auto-calculate amount on qty/rate change
        $('#qty, #rate').on('input', function() {
            updateAmount();
        });

        function updateAmount() {

            const rate = parseFloat($('#rate').val()) || 0;
            const qty = parseInt($('#qty').val()) || 0;
            const get_total = (rate * qty);
            $('#amount').val((rate * qty).toFixed(2));
        }

        // Add product row
        function addProduct(data) {
            const brand = data.id;
            const brandVal = data.name;
            const batch = data.batch_no;
            const mfg = data.mfg_date;
            const mrp = data.cost_price;
            const rate = data.sell_price;
            const qty = 1;
            const amount = rate * qty;

            let existingRow = null;

            // Check if product already exists in the table
            $('#product_table tbody tr').each(function() {
                const rowBrand = $(this).find('input[name*="[brand_name]"]').val();
                const rowBatch = $(this).find('input[name*="[batch]"]').val();

                if (rowBrand === brandVal && rowBatch === batch) {
                    existingRow = $(this);
                    return false; // break loop
                }
            });

            if (existingRow) {
                // Update quantity and amount
                const qtyInput = existingRow.find('input[name*="[qnt]"]');
                const rateInput = existingRow.find('input[name*="[rate]"]');
                const amountInput = existingRow.find('input[name*="[amount]"]');

                let existingQty = parseInt(qtyInput.val()) || 0;
                const newQty = existingQty + qty;
                const newAmount = (newQty * rate).toFixed(2);

                qtyInput.val(newQty);
                amountInput.val(newAmount);
                qtyInput.data('prev', newQty); // update previous value

                updateTotal();
            } else {
                const tableBody = document.querySelector("#product_table tbody");
                const srNo1 = tableBody.rows.length + 1;
                // New row
                const row = `
                <tr>
                    <td>${srNo1}</td>
                    <input type="hidden" name="products[${srNo1}][product_id]" value="${brand}">
                    <td><input type="text" name="products[${srNo1}][brand_name]" class="form-control" value="${brandVal}" readonly></td>
                    <td><input type="number" step="0.01" name="products[${srNo1}][mrp]" class="form-control" value="${mrp}"></td>
                    <td><input type="number" name="products[${srNo1}][qnt]" class="form-control" value="${qty}" min="1" data-prev="${qty}"></td>
                    <td><input type="number" step="0.01" name="products[${srNo1}][rate]" class="form-control" value="${rate}"></td>
                    <td><input type="number" step="0.01" name="products[${srNo1}][amount]" class="form-control" value="${amount}" readonly></td>
                    <td><button type="button" class="btn btn-sm btn-danger remove">Remove</button></td>
                </tr>
                `;

                $('#product_table tbody').append(row);
                srNo++;
                updateTotal();
            }

            resetFields();
        }

        // Remove row
        $(document).on('click', '.remove', function() {
            $(this).closest('tr').remove();

            // Recalculate total after row removal
            let newTotal = 0;
            $('input[name*="[amount]"]').each(function() {
                newTotal += parseFloat($(this).val()) || 0;
            });

            $('#total').text(newTotal.toFixed(2));
            $('#total_amount').text(newTotal.toFixed(2));

            $('.total_val').val(newTotal.toFixed(2));
            $('.total_amount').val(newTotal.toFixed(2));
        });

        function resetFields() {
            $('#product_select').val('');
            $('#batch').val('');
            $('#mfg_date').val('');
            $('#mrp').val('');
            $('#qty').val(1);
            $('#rate').val('');
            $('#amount').val('');
        }

        $(document).on('input', 'input[name*="[qnt]"], input[name*="[rate]"]', function() {
            const $input = $(this);
            const $row = $(this).closest('tr');

            let am = parseFloat($row.find('input[name*="[amount]"]').val()) || 0;
            const qty = parseFloat($row.find('input[name*="[qnt]"]').val()) || 0;
            const rate = parseFloat($row.find('input[name*="[rate]"]').val()) || 0;

            const amount = (qty * rate).toFixed(2);
            $row.find('input[name*="[amount]"]').val(amount);
            const prevQty = parseFloat($input.data('prev')) || 0;
            const newQty = parseFloat($input.val()) || 0;

            const amountInput = $row.find('input[name*="[amount]"]');

            // const newAmount = (newQty * rate).toFixed(2);
            // amountInput.val(newAmount);

            // Compare
            if (newQty > prevQty) {
                // console.log(`Quantity increas
                // ed from ${prevQty} to ${newQty}`);
            } else if (newQty < prevQty) {
                // console.log(`Quantity decreased from ${prevQty} to ${newQty}`);
            } else {
                // console.log(`Quantity unchanged`);
            }

            // Update the prev value
            $input.data('prev', newQty);

            // Recalculate total
            let total = 0;
            $('input[name*="[amount]"]').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('#total').text(total.toFixed(2));
            $('#total_amount').text(total.toFixed(2));

            calculation(total, '', '', '', '', '', '');
        });

        $('#excise_fee, #composition_vat, #surcharge_on_ca, #tcs, #aed_to_be_paid').on('input', function() {
            updateBillingTotal();
        });

        function updateBillingTotal() {
            const baseTotal = parseFloat($('#total').text()) || 0;

            const excise = parseFloat($('#excise_fee').val()) || 0;
            const compVat = parseFloat($('#composition_vat').val()) || 0;
            const surcharge = parseFloat($('#surcharge_on_ca').val()) || 0;
            const tcs = parseFloat($('#tcs').val()) || 0;
            const aed = parseFloat($('#aed_to_be_paid').val()) || 0;

            const grandTotal = baseTotal + excise + compVat + surcharge + tcs + aed;

            $('#total_amount').text(grandTotal.toFixed(2));
            $('.total_amount').text(grandTotal.toFixed(2));
        }

        function calculation(total, excise_fee, composition_vat, surcharge_on_ca, tcs, aed_to_be_paid,
            total_amount) {

            $('#total').text((total).toFixed(2));
            $("#total_amount").text('Rs. ' + total_amount);

            $('.total_val').val((total).toFixed(2));
            $(".total_amount").val('Rs. ' + total_amount);
        }

        function updateTotal() {
            let total = 0;
            $('input[name*="[amount]"]').each(function() {
                total += parseFloat($(this).val()) || 0;
            });
            $('#total').text(total.toFixed(2));
            $('#total_amount').text(total.toFixed(2));

            $('.total_val').val(total.toFixed(2));
            $('.total_amount').val(total.toFixed(2));
        }
    });
</script>
