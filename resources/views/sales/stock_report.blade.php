@extends('layouts.backend.datatable_layouts')

@section('page-content')
    <style>
        #stock-table td, #stock-table th {
            padding: 4px 6px !important;
            vertical-align: middle;
            white-space: nowrap;
        }
        #stock-table th {
            text-align: center;
        }
        #stock-table {
            width: 100% !important;
            table-layout: auto;
        }
        #stock-table th:nth-child(3),
        #stock-table td:nth-child(3) {
            min-width: 0px;
            white-space: normal;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="content-page">
        <div class="container-fluid">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between">
                <div>
                    <h4 class="mb-0">Stock Summary</h4>
                </div>
                <a href="{{ route('reports.list') }}" class="btn btn-secondary">Back</a>
            </div>
            <!-- Page Header -->
            <div class="row mt-2">

                <!-- Filters -->
                <div class="col-md-2 mb-2">
                    <select id="store_id" class="form-control">
                        <option value="">All Branches</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select id="product_id" class="form-control">
                        <option value="">All Products</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <select id="category_id" class="form-control">
                        <option value="">All Categories</option>
                        @foreach ($subcategories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- <div class="col-md-2 mb-2">
                    <select id="subcategory_id" class="form-control">
                        <option value="">All Subcategories</option>
                        @foreach ($subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                        @endforeach
                    </select>
                </div> --}}
                <div class="col-md-2 mb-2">
                    <input type="text" id="reportrange" class="form-control"
                        style="background: white; cursor: pointer;" />
                </div>
                <div class="col-md-1 mb-2">
                    <button id="reset-filters" class="btn btn-secondary">Reset</button>
                </div>
            </div>

            <!-- Table -->
            <div class="col-lg-12">
                <div class="table-responsive rounded mb-3">
                    <table class="table table-striped table-bordered" id="stock-table">
                        <thead class="bg-white">
                            <tr class="ligth ligth-data">
                                <th>Sr.<br>No.</th>
                                <th>Branch</th>
                                <th style="width: 40%;">Product</th>
                                <th>Barcode</th>
                                <th>Category</th>
                                <th>MRP</th>
                                <th>Sale<br>Price</th>
                                <th>Cost<br>Price</th>
                                <th>Qty</th>
                                <th>Sold</th>
                                <th>Total<br>Value</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="8" class="text-right">Total Quantity:</th>
                                <th id="total-qty" class="text-end"></th>
                                <th id="total-sold" class="text-end"></th>
                                <th id="total-price" class="text-end"></th>
                            </tr>
                            <tr>
                                <th colspan="5" class="text-right">Selling Total:</th>
                                <th colspan="6" id="selling-total" class="text-left"></th>
                            </tr>
                            <tr>
                                <th colspan="5" class="text-right">Total Value:</th>
                                <th colspan="6" id="purchase-total" class="text-left"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var pdfLogo = "";
        $(document).ready(function() {
            const start = moment().startOf('month');
            const end = moment();

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                locale: {
                    format: 'YYYY-MM-DD'
                },
                autoUpdateInput: true,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')]
                }
            });

            // ✅ Trigger only when Apply is clicked
            $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format(
                    'YYYY-MM-DD'));
                refreshData();
            });


            let table;

            function moneyRenderer() {
                return function(data, type) {
                    const num = parseFloat(data || 0);
                    return (type === 'sort' || type === 'type') ? num : '₹' + num.toFixed(2);
                };
            }

            function loadData(filters = {}) {
                $.ajax({
                    url: '{{ route('sales.fetch-stock-data') }}',
                    type: 'GET',
                    data: filters,
                    success: function(response) {
                        if (table) {
                            table.clear().rows.add(response.data).draw();
                        } else {
                            initializeDataTable(response.data);
                        }
                    },
                    error: function(xhr) {
                        alert('Failed to load data.');
                    }
                });
            }

            function initializeDataTable(data) {
                table = $('#stock-table').DataTable({
                    data: data,
                    columns: [{
                            data: null,
                            render: (d, t, r, m) => m.row + 1
                        },
                        {
                            data: 'branch_name',
                            orderable: false
                        },
                        {
                            data: 'product_name'
                        },
                        {
                            data: 'barcode',
                            orderable: false
                        },
                        {
                            data: 'subcategory_name'
                        },
                        {
                            data: 'mrp',
                            render: moneyRenderer(),
                            className: 'text-end',
                            orderable: false
                        },
                        {
                            data: 'selling_price',
                            render: moneyRenderer(),
                            className: 'text-end'
                        },
                        {
                            data: 'cost_price',
                            render: moneyRenderer(),
                            className: 'text-end'
                        },
                        {
                            data: 'all_qty',
                            render: d => parseInt(d || 0),
                            className: 'text-end'
                        },
                        {
                            data: 'sold_stock',
                            render: d => parseInt(d || 0),
                            className: 'text-end'
                        },
                        {
                            data: 'all_price',
                            render: moneyRenderer(),
                            className: 'text-end'
                        }
                    ],
                    language: {
                        search: "",
                        lengthMenu: "_MENU_"
                    },
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    pageLength: 25,
                    dom: "<'row dt_height'<'col-md-12 d-flex justify-content-end align-items-center'Bf l>>t<'row'<'col-md-6'i><'col-md-6'p>>",
                    initComplete: function() {
                        $('.dataTables_filter input').attr("placeholder", "Search List...");
                    },
                    buttons: [{
                        extend: 'collection',
                        text: '<i class="fa fa-download"></i>',
                        className: 'btn btn-info btn-sm',
                        autoClose: true,
                        buttons: [{
                                extend: 'excelHtml5',
                                text: '<i class="fa fa-file-excel-o"></i> Excel',
                                title: 'Stock Summary',
                                filename: 'stock_summary',
                                exportOptions: {
                                    columns: ':visible'
                                }
                            },
                            {
                                extend: 'pdfHtml5',
                                text: '<i class="fa fa-file-pdf-o"></i> PDF',
                                filename: 'stock_summary',
                                orientation: 'landscape',
                                pageSize: 'A4',

                                exportOptions: {
                                    columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10]
                                },

                                customize: function(doc) {

                                    // remove default title
                                    doc.content.splice(0, 1);

                                    doc.pageMargins = [20, 20, 20, 30];
                                    doc.defaultStyle.fontSize = 8;
                                    // ✅ Correct width count (11 columns)
                                    doc.content[0].table.widths = [
                                        25, // Sr
                                        60, // Branch
                                        250, // Product (larger)
                                        80, // Barcode
                                        50, // Category
                                        30, // MRP
                                        50, // Sale Price
                                        50, // Cost
                                        30, // Qty
                                        30, // Sold
                                        50 // Total Value
                                    ];

                                    // header style
                                    doc.styles.tableHeader = {
                                        alignment: 'center',
                                        bold: true,
                                        fontSize: 10,
                                        fillColor: '#34495E',
                                        color: 'white'
                                    };


                                    var body = doc.content[0].table.body;

                                    for (var i = 1; i < body.length; i++) {

                                        body[i][0].alignment = 'center';
                                        body[i][1].alignment = 'left';
                                        body[i][2].alignment = 'left';
                                        body[i][3].alignment = 'left';
                                        body[i][4].alignment = 'left';

                                        body[i][5].alignment = 'right';
                                        body[i][6].alignment = 'right';
                                        body[i][7].alignment = 'right';
                                        body[i][8].alignment = 'right';
                                        body[i][9].alignment = 'right';
                                        body[i][10].alignment = 'right';
                                    }

                                    var totalQty = $('#total-qty').text();
                                    var totalSold = $('#total-sold').text();
                                    var totalPrice = $('#total-price').text();
                                    var sellingTotal = $('#selling-total').text();
                                    var purchaseTotal = $('#purchase-total').text();

                                    // Total row
                                    doc.content[0].table.body.push([{
                                            text: 'Total Quantity:',
                                            colSpan: 8,
                                            alignment: 'right',
                                            bold: true
                                        }, {}, {}, {}, {}, {}, {}, {},
                                        {
                                            text: totalQty,
                                            alignment: 'right',
                                            bold: true
                                        },
                                        {
                                            text: totalSold,
                                            alignment: 'right',
                                            bold: true
                                        },
                                        {
                                            text: totalPrice,
                                            alignment: 'right',
                                            bold: true
                                        }
                                    ]);

                                    // Selling total
                                    doc.content[0].table.body.push([{
                                            text: 'Selling Total:',
                                            colSpan: 10,
                                            alignment: 'right',
                                            bold: true
                                        }, {}, {}, {}, {}, {}, {}, {}, {}, {},
                                        {
                                            text: sellingTotal,
                                            alignment: 'right',
                                            bold: true
                                        }
                                    ]);

                                    // Purchase total
                                    doc.content[0].table.body.push([{
                                            text: 'Total Value:',
                                            colSpan: 10,
                                            alignment: 'right',
                                            bold: true
                                        }, {}, {}, {}, {}, {}, {}, {}, {}, {},
                                        {
                                            text: purchaseTotal,
                                            alignment: 'right',
                                            bold: true
                                        }
                                    ]);

                                    // Selected Branch Name & Formatted Date (Same as File 2 header)
                                    var selectedBranch = $('#store_id option:selected').text().trim();
                                    if (!selectedBranch) {
                                        selectedBranch = 'All Branches';
                                    }
                                    var generatedOn = moment().format('DD-MM-YYYY HH:mm:ss');

                                    // header section (File 2 design)
                                    doc.content.unshift(
                                        {
                                            text: 'Generated On ' + generatedOn,
                                            alignment: 'right',
                                            fontSize: 9,
                                            color: '#333333',
                                            margin: [0, 0, 0, 4]
                                        },
                                        {
                                            text: 'LIQUOR HUB',
                                            alignment: 'center',
                                            fontSize: 18,
                                            bold: true,
                                            characterSpacing: 0.5,
                                            color: '#222222',
                                            margin: [0, 0, 0, 2]
                                        },
                                        {
                                            text: selectedBranch,
                                            alignment: 'center',
                                            fontSize: 11,
                                            bold: true,
                                            decoration: 'underline',
                                            color: '#222222',
                                            margin: [0, 0, 0, 8]
                                        },
                                        {
                                            table: {
                                                widths: ['100%'],
                                                body: [
                                                    [
                                                        {
                                                            text: 'Stock Summary Report',
                                                            alignment: 'center',
                                                            fontSize: 11,
                                                            bold: true,
                                                            color: '#222222',
                                                            fillColor: '#bfbfbf',
                                                            margin: [0, 3, 0, 3]
                                                        }
                                                    ]
                                                ]
                                            },
                                            layout: 'noBorders',
                                            margin: [0, 0, 0, 10]
                                        }
                                    );

                                }
                            }
                        ]
                    }],
                    footerCallback: function(row, data) {
                        let totalQty = 0,
                            totalPrice = 0,
                            sellingTotal = 0,
                            purchaseTotal = 0,
                            totalSold = 0;
                        data.forEach(row => {
                            let qty = parseFloat(row.all_qty || 0);
                            let selling = parseFloat(row.selling_price || 0);
                            let cost = parseFloat(row.cost_price || 0);
                            let allPrice = parseFloat(row.all_price || 0);
                            let sold = parseFloat(row.sold_stock || 0);

                            totalQty += qty;
                            totalPrice += allPrice;
                            sellingTotal += selling * qty;
                            purchaseTotal += cost * qty;
                            totalSold += sold;
                        });
                        $('#total-qty').html(totalQty);
                        $('#total-sold').html(totalSold);

                        $('#total-price').html('₹' + totalPrice.toFixed(2));
                        $('#selling-total').html('₹' + sellingTotal.toFixed(2));
                        $('#purchase-total').html('₹' + purchaseTotal.toFixed(2));
                    }
                });

                $('#store_id, #product_id, #category_id, #subcategory_id').change(refreshData);
                $('#reset-filters').click(function() {
                    $('#store_id, #product_id, #category_id, #subcategory_id').val('');
                    // Reset daterangepicker to default range (e.g., this month)
                    const start = moment().startOf('month');
                    const end = moment();

                    $('#reportrange')
                        .data('daterangepicker')
                        .setStartDate(start);
                    $('#reportrange')
                        .data('daterangepicker')
                        .setEndDate(end);
                    $('#reportrange').val(start.format('YYYY-MM-DD') + ' - ' + end.format('YYYY-MM-DD'));

                    refreshData();
                });
            }

            function refreshData() {
                loadData({
                    store_id: $('#store_id').val(),
                    product_id: $('#product_id').val(),
                    category_id: $('#category_id').val(),
                    subcategory_id: $('#subcategory_id').val(),
                    date_range: $('#reportrange').val()
                });
            }

            loadData(); // initial load
        });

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
@endsection