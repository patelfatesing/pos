@extends('layouts.backend.layouts')

@section('page-content')
<link href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet" />
<style>
    .select2-container { width: 100% !important; }
    .select2-container--open { z-index: 99999 !important; }

    .select2-container .select2-selection--multiple {
        min-height: 38px !important;
        height: auto !important;
        border: 1px solid #ced4da !important;
        border-radius: 6px !important;
        padding: 2px 8px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .select2-container--open .select2-selection--multiple,
    .select2-container--focus .select2-selection--multiple {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
        outline: none !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 5px !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        min-height: 32px !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        display: inline-flex !important;
        align-items: center !important;
        background-color: #eff6ff !important;
        border: 1px solid #bfdbfe !important;
        color: #1e40af !important;
        border-radius: 5px !important;
        padding: 2px 8px 2px 6px !important;
        margin: 0 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        line-height: 1.8 !important;
        transition: all 0.15s ease;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
        background-color: #dbeafe !important;
        border-color: #93c5fd !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        border: none !important;
        background: transparent !important;
        color: #64748b !important;
        font-size: 20px !important;
        font-weight: bold !important;
        padding: 0 4px 0 0 !important;
        margin: 0 4px 0 0 !important;
        border-right: 1px solid #bfdbfe !important;
        line-height: 1 !important;
        position: static !important;
        cursor: pointer !important;
        transition: color 0.15s ease;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #0f172a !important;
        background: transparent !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__clear {
        color: #94a3b8 !important;
        font-size: 16px !important;
        margin-right: 4px !important;
        margin-top: 0 !important;
        line-height: 1 !important;
        font-weight: normal !important;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__clear:hover {
        color: #334155 !important;
    }

    .select2-container--default .select2-search--inline {
        display: flex !important;
        align-items: center !important;
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1 !important;
    }

    .select2-container--default .select2-search--inline .select2-search__field {
        margin: 0 !important;
        padding: 0 !important;
        height: 28px !important;
        line-height: 28px !important;
        font-size: 13px !important;
        color: #334155 !important;
        vertical-align: middle !important;
    }

    .select2-dropdown {
        z-index: 99999 !important;
        background-color: #fff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.1) !important;
        margin-top: 4px !important;
        overflow: hidden !important;
    }

    .select2-results, .select2-results__options, .select2-search--dropdown { background-color: #fff !important; }

    .select2-results__option {
        font-size: 13px !important;
        padding: 4px 10px !important;
        line-height: 1.8 !important;
        color: #334155 !important;
    }

    .select2-results__option .select2-custom-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        cursor: pointer;
    }

    .select2-results__option .select2-custom-checkbox::before {
        content: "";
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 3px;
        background-color: #fff;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .select2-results__option.is-checked .select2-custom-checkbox::before {
        background-color: #2563eb;
        border-color: #2563eb;
        content: "✓";
        color: #fff;
        font-size: 10px;
        font-weight: bold;
        line-height: 11px;
        text-align: center;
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
                                                <i class="ri-file-text-line"></i><span>Final Select</span>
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

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label>Categories</label>
                                                        <select id="sub_category_ids" name="subcategory_id[]"
                                                            class="form-control" multiple>
                                                            <option value="all" {{ collect(old('subcategory_id', session('demand_orders.step1.subcategory_id', [])))->contains('all') ? 'selected' : '' }}>
                                                                All Categories
                                                            </option>
                                                            @foreach ($subCategories as $subCategory)
                                                                <option value="{{ $subCategory->id }}"
                                                                    {{ collect(old('subcategory_id', session('demand_orders.step1.subcategory_id', [])))->contains($subCategory->id) ? 'selected' : '' }}>
                                                                    {{ $subCategory->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('subcategory_id')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="avg_sales">Average Sale</label>
                                                        <select name="avg_sales" id="avg_sales" class="form-control">
                                                            <option value="">-- Select Average Sale --</option>
                                                            <option value="7" {{ old('avg_sales') === '7' ? 'selected' : '' }}>Last week</option>
                                                            <option value="14" {{ old('avg_sales') === '14' ? 'selected' : '' }}>Last 2 week</option>
                                                            <option value="21" {{ old('avg_sales') === '21' ? 'selected' : '' }}>Last 3 week</option>
                                                            <option value="30" {{ old('avg_sales') === '30' ? 'selected' : '' }}>Last 1 Month</option>
                                                            <option value="0" {{ old('avg_sales') === '0' ? 'selected' : '' }}>Free Selection</option>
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
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script>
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

        let srNo = 1;

        // Auto-calculate amount on qty/rate change
        $('#qty, #rate').on('input', function() {
            updateAmount();
        });

        function updateAmount() {
            const rate = parseFloat($('#rate').val()) || 0;
            const qty = parseInt($('#qty').val()) || 0;
            $('#amount').val((rate * qty).toFixed(2));
        }

        // Remove row
        $(document).on('click', '.remove', function() {
            $(this).closest('tr').remove();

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

            const qty = parseFloat($row.find('input[name*="[qnt]"]').val()) || 0;
            const rate = parseFloat($row.find('input[name*="[rate]"]').val()) || 0;

            const amount = (qty * rate).toFixed(2);
            $row.find('input[name*="[amount]"]').val(amount);
            const newQty = parseFloat($input.val()) || 0;
            $input.data('prev', newQty);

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

        function calculation(total, excise_fee, composition_vat, surcharge_on_ca, tcs, aed_to_be_paid, total_amount) {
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

        const $subCatSelect = $('#sub_category_ids');

        if ($subCatSelect.length && $.fn.select2) {
            function formatOption(option) {
                if (!option.id) return option.text;
                return $('<span class="select2-custom-checkbox"></span>').text(option.text);
            }

            $subCatSelect.select2({
                placeholder: 'Select Sub Categories',
                allowClear: true,
                closeOnSelect: false,
                width: '100%',
                templateResult: formatOption
            });

            function getAllRealValues() {
                let vals = [];
                $subCatSelect.find('option').each(function() {
                    const val = String($(this).val());
                    if (val !== 'all' && val !== '') {
                        vals.push(val);
                    }
                });
                return vals;
            }

            function getOptionValueByText(text) {
                let foundVal = null;
                $subCatSelect.find('option').each(function() {
                    if ($(this).text().trim() === text.trim()) {
                        foundVal = String($(this).val());
                    }
                });
                return foundVal;
            }

            function syncCheckboxes() {
                const selectedVals = ($subCatSelect.val() || []).map(String).filter(v => v !== 'all');
                const allRealValues = getAllRealValues();
                const isAllSelected = allRealValues.length > 0 && selectedVals.length === allRealValues.length;

                $('.select2-results__option').each(function() {
                    const text = $(this).text().trim();
                    const val = getOptionValueByText(text);

                    if (val === 'all') {
                        $(this).toggleClass('is-checked', isAllSelected);
                        $(this).attr('aria-selected', isAllSelected ? 'true' : 'false');
                    } else if (val !== null) {
                        const isSelected = selectedVals.includes(val);
                        $(this).toggleClass('is-checked', isSelected);
                        $(this).attr('aria-selected', isSelected ? 'true' : 'false');
                    }
                });
            }

            $(document).on('mouseup', '.select2-results__option', function(e) {
                const text = $(this).text().trim();
                const val = getOptionValueByText(text);

                if (val === 'all') {
                    e.preventDefault();
                    e.stopPropagation();

                    const allValues = getAllRealValues();
                    const currentVals = ($subCatSelect.val() || []).map(String).filter(v => v !== 'all');

                    if (currentVals.length === allValues.length) {
                        $subCatSelect.val([]).trigger('change');
                    } else {
                        $subCatSelect.val(allValues).trigger('change');
                    }

                    setTimeout(syncCheckboxes, 10);
                }
            });

            $subCatSelect.on('change', function() {
                const vals = ($subCatSelect.val() || []).map(String);
                if (vals.includes('all')) {
                    const cleaned = vals.filter(v => v !== 'all');
                    $subCatSelect.val(cleaned).trigger('change.select2');
                }
                setTimeout(syncCheckboxes, 10);
            });

            $subCatSelect.on('select2:open select2:select select2:unselect', function() {
                setTimeout(syncCheckboxes, 10);
            });
        }
    });
</script>