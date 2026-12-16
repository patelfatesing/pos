@extends('layouts.backend.datatable_layouts')

@section('page-content')
    <style>
        #roles_table {
            width: 100% !important;
            margin: 0 !important;
        }

        #roles_table th,
        #roles_table td {
            text-align: center !important;
            vertical-align: middle !important;
        }

        #roles_table td:last-child .btn,
        #roles_table td:last-child a,
        #roles_table td:last-child button {
            padding-top: 2px !important;
            padding-bottom: 2px !important;
            line-height: 1.3 !important;
        }

        .roles-table-wrapper {
            overflow-x: hidden !important;
        }
    </style>

    <div class="content-page">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="card-header mb-1 d-flex flex-wrap align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-0">Role List</h4>
                        </div>
                        <a href="{{ route('roles.create') }}" class="btn btn-success add-list">
                            <i class="las la-plus mr-3"></i>Create New Role
                        </a>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive rounded roles-table-wrapper">
                        <table class="table table-striped table-bordered text-center w-100" id="roles_table">
                            <thead class="bg-white">
                                <tr class="ligth ligth-data">
                                    <th class="text-center">Sr No</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Created Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            if ($.fn.DataTable.isDataTable('#roles_table')) {
                $('#roles_table').DataTable().clear().destroy();
            }

            $('#roles_table').DataTable({
                processing: true,
                serverSide: true,
                responsive: false,
                autoWidth: false,
                scrollX: false,
                searching: false,
                ordering: false,
                paging: false,
                info: false,
                lengthChange: false,
                dom: "t",
                ajax: {
                    url: '{{ url('roles/get-data') }}',
                    type: 'POST',
                    data: function(d) {
                        d.start = 0;
                        d.length = 1000;
                        d.order = [{
                            column: 3,
                            dir: 'desc'
                        }];
                    }
                },
                columnDefs: [{
                    targets: '_all',
                    className: 'text-center align-middle'
                }],
                columns: [
                    {
                        data: null,
                        name: 'sr_no',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'is_active',
                        name: 'is_active',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });

        function delete_role(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "{{ url('roles/delete') }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            id: id
                        },
                        success: function(res) {
                            if (res.status === "error") {
                                Swal.fire("Error!", res.message, "error");
                                return;
                            }
                            $('#roles_table').DataTable().ajax.reload(null, false);
                            Swal.fire("Deleted!", "The role has been deleted.", "success");
                        },
                        error: function() {
                            Swal.fire("Error!", "An error occurred while deleting.", "error");
                        }
                    });
                }
            });
        }
    </script>
@endsection