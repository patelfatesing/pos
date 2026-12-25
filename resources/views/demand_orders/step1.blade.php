@extends('layouts.backend.layouts')

@section('page-content')
    <!-- Wrapper Start -->
    <div class="wrapper">

        <div class="content-page">
            <div class="container-fluid add-form-list">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between mb-3">
                    <div>
                        <h4 class="mb-0">Create Demand Order</h4>
                    </div>
                    <a href="{{ route('demand-order.list') }}" class="btn btn-secondary">Back</a>

                </div>
                <div class="row">
                    <div class="col-sm-12 col-lg-12">
                        <div class="iq-card">

                            <div class="iq-card-body">
                                <form action="{{ route('demand-order.step1') }}" method="POST">
                                    @csrf
                                    <ul id="top-tab-list" class="p-0">
                                        <li class="active" id="account">
                                            <a href="javascript:void();">
                                                <i class="ri-lock-unlock-line"></i><span>Search Details</span>
                                            </a>
                                        </li>
                                        <li id="personal">
                                            <a href="javascript:void();">
                                                <i class="ri-user-fill"></i><span>Prediction</span>
                                            </a>
                                        </li>
                                        <li id="payment">
                                            <a href="javascript:void();">
                                                <i class="ri-file-text-line	"></i><span>Final Select</span>
                                            </a>
                                        </li>
                                        <li id="confirm">
                                            <a href="javascript:void();">
                                                <i class="ri-check-fill"></i><span>Finish</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <!-- fieldsets -->
                                    <fieldset>
                                        <div class="form-card text-left">
                                            <div class="row">
                                                <div class="col-7">
                                                    <h3 class="mb-3">Search Details:</h3>
                                                </div>
                                                <div class="col-5">
                                                    <h2 class="steps">Step 1 - 4</h2>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label for="vendor_id">Vendor Name</label>
                                                    <select name="vendor_id" id="vendor_id" class="form-control">
                                                        <option value="">-- Select Party --</option>
                                                        @foreach ($vendors as $vendor)
                                                            <option value="{{ $vendor->id }}"
                                                                {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                                                {{ $vendor->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    @error('vendor_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Category *</label>
                                                        <select name="category_id" id="category_id"
                                                            class="selectpicker form-control" data-style="py-0">
                                                            <option value="">All Categories</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('category_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Sub Category *</label>
                                                        <select id="sub_category_ids" name="subcategory_id"
                                                            class="form-control" data-style="py-0">
                                                            <option value="">All Sub Categories</option>
                                                            @if (old('subcategory_id'))
                                                                <option value="{{ old('subcategory_id') }}" selected>
                                                                    {{ old('subcategory_id') }}</option>
                                                            @endif
                                                        </select>
                                                        @error('subcategory_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                @php
                                                    $today = date('Y-m-d');
                                                    $maxDate = date('Y-m-d', strtotime('+3 months'));
                                                @endphp
                                                
                                                <div class="col-md-4">
                                                    <label for="purchase_date" class="form-label">Date</label>
                                                    <input type="date" class="form-control" id="purchase_date"
                                                        name="purchase_date" min="{{ $today }}" required value="{{ old('purchase_date') }}">
                                                    @error('purchase_date')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="shipping_date" class="form-label">Shipping Date</label>
                                                        <input type="date" id="shipping_date" name="shipping_date"
                                                            class="form-control" min="{{ $today }}"
                                                            max="{{ $maxDate }}" value="{{ old('shipping_date') }}">
                                                        @error('shipping_date')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                {{-- <div class="col-md-4"></div> --}}
                                                {{-- <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="notes" class="form-label">Notes</label>
                                                        <textarea name="notes" class="form-control"></textarea>

                                                    </div>
                                                </div> --}}
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="avg_sales">Average Sale</label>
                                                        <select name="avg_sales"  id="avg_sales" class="form-control">
                                                            <option value="">-- Select Average Sale --</option>
                                                            <option value="7" {{ old('avg_sales') == 7 ? 'selected' : '' }}>Last week</option>
                                                            <option value="14" {{ old('avg_sales') == 14 ? 'selected' : '' }}>Last 2 week</option>
                                                            <option value="21" {{ old('avg_sales') == 21 ? 'selected' : '' }}>Last 3 week</option>
                                                            <option value="30" {{ old('avg_sales') == 30 ? 'selected' : '' }}>Last 1 Month</option>
                                                            <option value="0" {{ old('avg_sales') == 0 ? 'selected' : '' }}>Free Selection</option>
                                                            {{-- This will trigger date inputs --}}

                                                        </select>

                                                        @error('avg_sales')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-4 custom-date-range d-none">
                                                    <div class="form-group">
                                                        <label for="start_date">Start Date</label>
                                                        <input type="date" name="start_date" id="start_date"
                                                            class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 custom-date-range d-none">
                                                    <div class="form-group">
                                                        <label for="end_date">End Date</label>
                                                        <input type="date" name="end_date" id="end_date"
                                                            class="form-control">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-success float-right">Next</button>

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
<script>
    $(document).ready(function() {
        $(document).ready(function() {
            $('#avg_sales').on('change', function() {
                if ($(this).val() === '0') {
                    $('.custom-date-range').removeClass('d-none');
                    $('.custom-date-range input').prop('disabled', false);
                } else {
                    $('.custom-date-range').addClass('d-none');
                    $('.custom-date-range input').prop('disabled', true);
                }
            });

            // Initial check (in case of old value retained on edit)
            if ($('#avg_sales').val() !== '0') {
                $('.custom-date-range input').prop('disabled', true);
            }
        });
    });
    $(document).ready(function() {

        let srNo = 1;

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
            $('#avg_sales').val('');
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
<script>
    $(document).ready(function() {
        $('#category_id').on('change', function() {

            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: "{{ url('/products/subcategory') }}/" + categoryId,
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        $('#sub_category_ids').empty();
                        $('#sub_category_ids').append(
                            '<option value="" disabled selected>Select Sub Category</option>'
                        );
                        $.each(data, function(key, value) {
                            $("#fate").text(value.name);
                            $('#sub_category_ids').append('<option value="' + value
                                .id + '">' + value.name + '</option>');
                        });
                    },
                    error: function() {
                        alert('Failed to fetch subcategories. Please try again.');
                    }
                });
            } else {
                $('#sub_category_ids').empty();
                $('#sub_category_ids').append(
                    '<option value="" disabled selected>Select Sub Category</option>');
            }
        });

    });
</script>
