@extends('layouts.backend.datatable_layouts')

@section('styles')
    <style>
        #scrollToTop {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            text-align: center;
            line-height: 42px;
            color: #007bff;
            z-index: 1000;
            transition: background 0.3s, color 0.3s;
            text-decoration: none;
            display: none;
        }
        #scrollToTop:hover {
            background: #007bff;
            color: white;
        }
    </style>
@endsection

@section('page-content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Wrapper Start -->
    <div class="content-page">
        <div class="container-fluid">
            <!-- Modern LiquorHub Page Header -->
            <section class="lh-page">
                <!-- <div class="lh-crumb"><a href="{{ route('inventories.list') }}">Inventory</a> &nbsp;/&nbsp; Products</div> -->
                <div class="lh-page-row">
                    <h1>Products <span id="lhProductCount">{{ count($data ?? []) }} items</span></h1>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <!-- <button type="button" class="lh-btn" onclick="window.location.reload();" title="Refresh">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button> -->
                        @if (auth()->user()->role_id == 1 || canCreate(auth()->user()->role_id, 'product-import'))
                            <a href="{{ route('products.import') }}" class="lh-btn">
                                <i class="bi bi-upload"></i> Import
                            </a>
                        @endif
                        <button type="button" class="lh-btn" id="lhExportBtn" onclick="if(window.exportDataTable){window.exportDataTable();}else{$('.buttons-excel, .buttons-csv').first().trigger('click');}">
                            <i class="bi bi-download"></i> Export
                        </button>
                        @if (auth()->user()->role_id == 1 || canCreate(auth()->user()->role_id, 'product-create'))
                            <a href="{{ route('products.create') }}" class="lh-btn lh-btn-primary">
                                <i class="bi bi-plus-lg"></i> New Product
                            </a>
                        @endif
                        <div style="min-width: 170px;">
                            <select name="subCategorySearch" id="subCategorySearch" class="form-control" style="height: 36px; border-radius: 8px; font-size: 13.5px;">
                                <option value="">All Subcategories</option>
                                @foreach ($subcategories as $id => $name)
                                    <option value="{{ $name->id }}">{{ $name->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Table -->
            <div class="row">
                <div class="col-12">

                    <div class="table-responsive rounded">
                        <table class="table table-striped table-bordered nowrap" id="products_table">
                            <thead class="bg-white">
                                <tr class="ligth ligth-data">
                                    <th>Sr <br/> No</th> <!-- Added this line -->
                                    <th>
                                        <b>N</b>ame
                                    </th>
                                    <th>Category</th>
                                    {{-- <th>Pack Size</th>
                                        <th>Brand</th> --}}
                                    <th>MRP</th>
                                    <th>Sale <br/>Price</th>
                                    <th>Cost <br/>Price</th>
                                    <th>Status</th>
                                    <th data-type="date" data-format="YYYY/DD/MM">Created Date</th>
                                    <th data-type="date" data-format="YYYY/DD/MM">Updated Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @php
        // Calculate tomorrow's date
$minDate = \Carbon\Carbon::today()->addDay()->format('Y-m-d');
    @endphp

    <div class="modal fade bd-example-modal-lg" id="priceChangeModal" tabindex="-1" role="dialog"
        aria-labelledby="priceChangeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="priceUpdateForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="priceChangeModalLabel">Product Price Change</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <input type="hidden" name="product_id" id="product_id" value="">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Old Price </label>
                                    <input type="text" class="form-control" disabled id="old_price">
                                    <input type="hidden" name="old_price" id="old_price_hidden">
                                    <span class="text-danger" id="old_price_error"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>New Price</label>
                                    <input type="text" name="new_price" class="form-control" id="new_price">
                                    <span class="text-danger" id="new_price_error"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Price Apply Date</label>
                                    <input type="date" name="changed_at" min="{{ $minDate }}" class="form-control"
                                        id="changed_at">
                                    <span class="text-danger" id="changed_at_error"></span>
                                </div>
                            </div>
                        </div>

                        <span class="mt-2 badge badge-pill border border-secondary text-secondary">
                            {{ __('messages.change_date_msg') }}
                        </span>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Product Modal -->
    <div class="modal fade bd-example-modal-lg" id="productViewModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Product Details</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>×</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <strong>Name:</strong>
                            <div id="view_name" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Category:</strong>
                            <div id="view_category" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Subcategory:</strong>
                            <div id="view_subcategory" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Pack Size:</strong>
                            <div id="view_size" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Barcode:</strong>
                            <div id="view_barcode" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>MRP:</strong>
                            <div id="view_mrp" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Sell Price:</strong>
                            <div id="view_sell_price" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Cost Price:</strong>
                            <div id="view_cost_price" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Discount Price:</strong>
                            <div id="view_discount_price" class="text-muted"></div>
                        </div>


                        <div class="col-md-6 mb-3">
                            <strong>Status:</strong>
                            <div id="view_status" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Created At:</strong>
                            <div id="view_created_at" class="text-muted"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Updated At:</strong>
                            <div id="view_updated_at" class="text-muted"></div>
                        </div>

                    </div>
                </div>

                {{-- <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div> --}}

            </div>
        </div>
    </div>
    <!-- Wrapper End-->

    <script>
        var pdfLogo = "";
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var table = $('#products_table').DataTable({
                pageLength: 10,
                responsive: true,
                processing: true,
                ordering: true,
                bLengthChange: true,
                serverSide: true,
                language: {
                    search: "",
                    lengthMenu: "_MENU_"
                },
                ajax: {
                    url: '{{ url('products/get-data') }}', // FIXED
                    type: "POST",
                    data: function(d) {
                        d.sub_category_id = $('#subCategorySearch').val();
                    }
                },
                dom: "<'row dt_height'\
                                <'col-md-12 d-flex justify-content-end align-items-center'B f l>\
                                    >\
                                    t\
                                    <'row mt-2'\
                                        <'col-md-6'i>\
                                        <'col-md-6 d-flex justify-content-end'p>\
                                    >",
                columns: [{
                        data: null,
                        name: 'sr_no',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'sub_category',
                        orderable: false
                    },
                    {
                        data: 'mrp',
                        orderable: false
                    },
                    {
                        data: 'sell_price',
                        orderable: false
                    },
                    {
                        data: 'cost_price',
                        orderable: false
                    },
                    {
                        data: 'is_active',
                        orderable: false
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: 'updated_at'
                    },
                    {
                        data: 'action',
                        orderable: false
                    }
                ],

                columnDefs: [{
                        width: "5%",
                        targets: 0
                    },
                    {
                        width: "10%",
                        targets: 1
                    },
                    {
                        width: "15%",
                        targets: 2
                    },
                    {
                        width: "10%",
                        targets: 3
                    },
                    {
                        width: "10%",
                        targets: 4
                    },
                    {
                        width: "10%",
                        targets: 5
                    },
                    {
                        width: "10%",
                        targets: 6
                    },
                    {
                        width: "10%",
                        targets: 7
                    },
                    {
                        width: "10%",
                        targets: 8
                    }
                ],

                order: [
                    [7, 'asc']
                ], // Order by updated_at
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],

                buttons: [{
                    extend: 'collection',
                    text: '<i class="fa fa-download"></i>',
                    className: 'btn btn-info btn-sm',
                    autoClose: true,
                    buttons: [{
                            extend: 'excelHtml5',
                            text: '<i class="fa fa-file-excel-o"></i> Excel',
                            title: 'Product List',
                            filename: 'product_list',
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<i class="fa fa-file-pdf-o"></i> PDF',
                            filename: 'product_list',
                            orientation: 'landscape',
                            pageSize: 'A4',

                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7]
                            },

                            customize: function(doc) {

                                // REMOVE default title
                                doc.content.splice(0, 1);

                                doc.styles.tableHeader.alignment = 'center';

                                var tableBody = doc.content[0].table.body;

                                for (var i = 1; i < tableBody.length; i++) {
                                    tableBody[i][3].alignment = 'center';
                                    tableBody[i][4].alignment = 'center';
                                    tableBody[i][5].alignment = 'center';
                                }

                                // HEADER
                                doc.content.unshift({

                                    margin: [0, 0, 0, 12],

                                    columns: [

                                        {
                                            width: '33%',
                                            columns: [{
                                                    image: pdfLogo,
                                                    width: 30
                                                },
                                                {
                                                    text: 'LiquorHub',
                                                    fontSize: 11,
                                                    bold: true,
                                                    margin: [5, 8, 0, 0]
                                                }
                                            ]
                                        },

                                        {
                                            width: '34%',
                                            text: 'Product List',
                                            alignment: 'center',
                                            fontSize: 16,
                                            bold: true,
                                            margin: [0, 8, 0, 0]
                                        },

                                        {
                                            width: '33%',
                                            text: 'Generated: ' + new Date()
                                                .toLocaleString(),
                                            alignment: 'right',
                                            fontSize: 9,
                                            margin: [0, 8, 0, 0]
                                        }

                                    ]
                                });

                                doc.styles.tableHeader.fontSize = 10;
                                doc.defaultStyle.fontSize = 9;
                            }
                        }
                    ]
                }]
            });

            // Filter reload
            $('#subCategorySearch').on('change', function() {
                table.ajax.reload(null, false);
            });

            // Scroll to top
            $(window).scroll(function() {
                if ($(this).scrollTop() > 200) {
                    $('#scrollToTop').fadeIn();
                } else {
                    $('#scrollToTop').fadeOut();
                }
            });
            $('#scrollToTop').click(function(e) {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 'slow');
            });

            // Fix dropdown clipping in responsive table
            $('.table-responsive').on('shown.bs.dropdown', function(e) {
                var $menu = $(e.target).find('.dropdown-menu');
                $('body').append($menu.detach());
                $menu.css({
                    'display': 'block',
                    'top': $(e.target).find('[data-toggle="dropdown"]').offset().top + $(e.target).find('[data-toggle="dropdown"]').outerHeight(),
                    'left': $(e.target).find('[data-toggle="dropdown"]').offset().left - ($menu.outerWidth() - $(e.target).find('[data-toggle="dropdown"]').outerWidth())
                });
            });

            $('.table-responsive').on('hide.bs.dropdown', function(e) {
                var $menu = $('body > .dropdown-menu:last-child');
                $(e.target).append($menu.detach().css({
                    'display': '',
                    'top': '',
                    'left': ''
                }));
            });

        });

        $('#priceUpdateForm').on('submit', function(e) {
            e.preventDefault();

            // Clear previous validation errors
            $('#old_price_error').text('');
            $('#new_price_error').text('');
            $('#changed_at_error').text('');

            let formData = {
                _token: $('input[name="_token"]').val(),
                product_id: $('#product_id').val(),
                old_price: $('#old_price').val(),
                new_price: $('#new_price').val(),
                changed_at: $('#changed_at').val()
            };

            $.ajax({
                type: "POST",
                url: "{{ route('products.updatePrice') }}", // Adjust to match your route name
                data: formData,
                success: function(response) {
                    // Show success message
                    alert(response.message); // or use toastr.success()

                    // Close and reset modal
                    $('#priceChangeModal').modal('hide');
                    $('#priceUpdateForm')[0].reset();

                    // Reload DataTable
                    $('#products_table').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        if (errors.old_price) {
                            $('#old_price_error').text(errors.old_price[0]);
                        }
                        if (errors.new_price) {
                            $('#new_price_error').text(errors.new_price[0]);
                        }
                        if (errors.changed_at) {
                            $('#changed_at_error').text(errors.changed_at[0]);
                        }
                    } else {
                        alert("An unexpected error occurred.");
                    }
                }
            });
        });

        function delete_product(id) {

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "post", // "method" also works
                        url: "{{ url('products/delete') }}", // Ensure correct Laravel URL
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id
                        },
                        success: function(response) {
                            if (response.status === 'error') {
                                // If the response contains error status, show the message in Swal
                                Swal.fire("Error!", response.message, "error");
                            } else {
                                // If deletion is successful, show success message
                                Swal.fire("Deleted!", "The product has been deleted.", "success").then(
                                    () => {
                                        $('#products_table').DataTable().ajax.reload(null,
                                            false); // ✅ Only reload DataTable
                                    });
                            }
                        },
                        error: function(xhr, status, error) {
                            // Handle any other errors that happen during the AJAX request (network issues, etc.)
                            Swal.fire("Error!", "Something went wrong. Please try again later.",
                                "error");
                        }
                    });
                }
            });

        }

        function product_price_change(id, sell_price) {

            $('#old_price_hidden').val(sell_price);
            $('#old_price').val(sell_price);
            $('#product_id').val(id);
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                var myModal = new bootstrap.Modal(document.getElementById('priceChangeModal'));
                myModal.show();
            } else {
                // For Bootstrap 4 (with jQuery)
                $('#priceChangeModal').modal('show');
            }
            // $('#priceChangeModal').modal('show');
        }

        function statusChange(id, newStatus) {
            Swal.fire({
                title: "Are you sure?",
                text: "Do you want to change the status?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, change it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "{{ url('products/status-change') }}", // Update this to your route
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id,
                            status: newStatus
                        },
                        success: function(response) {
                            Swal.fire("Success!", "Status has been changed.", "success").then(() => {
                                $('#products_table').DataTable().ajax.reload(null,
                                    false); // ✅ Only reload DataTable
                            });
                        },
                        error: function(xhr) {
                            Swal.fire("Error!", "Something went wrong.", "error");
                        }
                    });
                }
            });
        }

        function viewProduct(id) {

            $.ajax({
                url: "/products/view/" + id,
                type: "GET",
                success: function(product) {

                    $("#view_name").text(product.name);
                    $("#view_category").text(product.category ? product.category.name : '-');
                    $("#view_subcategory").text(product.subcategory ? product.subcategory.name : '-');
                    $("#view_size").text(product.size ?? '-');
                    $("#view_barcode").text(product.barcode ?? '-');
                    $("#view_mrp").text(product.mrp);
                    $("#view_sell_price").text(product.sell_price);
                    $("#view_cost_price").text(product.cost_price);
                    $("#view_discount_price").text(product.discount_price ?? '-');
                    $("#view_description").text(product.description ?? '-');
                    $("#view_status").text(product.is_active == 'yes' ? "Active" : "Inactive");
                    $("#view_created_at").text(formatDate(product.created_at));
                    $("#view_updated_at").text(formatDate(product.updated_at));

                    new bootstrap.Modal(document.getElementById('productViewModal')).show();


                }
            });

        }

        function formatDate(dateString) {
            let date = new Date(dateString);

            let day = String(date.getDate()).padStart(2, '0');
            let month = String(date.getMonth() + 1).padStart(2, '0');
            let year = date.getFullYear();

            let hours = date.getHours();
            let minutes = String(date.getMinutes()).padStart(2, '0');
            let ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12;

            return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
        }

        function getBase64Image(url, callback) {
            var img = new Image();
            img.crossOrigin = "Anonymous";

            img.onload = function() {
                var canvas = document.createElement("canvas");
                canvas.width = this.width;
                canvas.height = this.height;

                var ctx = canvas.getContext("2d");
                ctx.drawImage(this, 0, 0);

                var dataURL = canvas.toDataURL("image/png");
                callback(dataURL);
            };

            img.src = url;
        }

        getBase64Image("https://liquorhub.in/assets/images/logo.png", function(base64) {
            pdfLogo = base64;
        });
        </script>
        <a href="#" id="scrollToTop"><i class="fa fa-arrow-up"></i></a>
        @endsection
