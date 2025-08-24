@extends('layouts.app')

@section('title', 'All Distributors')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4 border-success">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="fas fa-users me-2"></i>Distributor List</h3>
            <a href="{{ route('admin.distributors.create') }}" class="btn btn-light">
                <i class="fas fa-plus me-1"></i> Add Distributor
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="distributorTable">
                    <thead class="table-success">
                        <tr>
                            <th width="5%">ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Pincode</th>
                            <th width="12%">Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .action-btns .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
    .table th {
        white-space: nowrap;
        background-color: #e8f5e9;
    }
    .table-success {
        --bs-table-bg: #e8f5e9;
        --bs-table-striped-bg: #e8f5e9;
        --bs-table-striped-color: #000;
        --bs-table-active-bg: #dfeddf;
        --bs-table-active-color: #000;
        --bs-table-hover-bg: #e1f0e1;
        --bs-table-hover-color: #000;
        color: #000;
        border-color: #c8e6c9;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
    .btn-light {
        background-color: #f8f9fa;
        border-color: #f8f9fa;
    }
    .btn-light:hover {
        background-color: #e2e6ea;
        border-color: #dae0e5;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        $('#distributorTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.distributors.data') }}",
            dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'Bf>>" +
                 "<'row'<'col-sm-12'tr>>" +
                 "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            buttons: [
                {
                    extend: 'copy',
                    className: 'btn btn-outline-secondary',
                    text: '<i class="fas fa-copy me-1"></i> Copy',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'excel',
                    className: 'btn btn-outline-success',
                    text: '<i class="fas fa-file-excel me-1"></i> Excel',
                    filename: 'distributors_list',
                    title: 'Distributors List',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-outline-danger',
                    text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                    title: 'Distributors List',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                },
                {
                    extend: 'print',
                    className: 'btn btn-outline-info',
                    text: '<i class="fas fa-print me-1"></i> Print',
                    title: 'Distributors List',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5]
                    }
                }
            ],
            columns: [
                { data: 'id' },
                { data: 'name' },
                { data: 'email' },
                { data: 'city' },
                { data: 'state' },
                { data: 'pincode' },
                { 
                    data: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'action-btns',
                    render: function(data) {
                        return `
                            <div class="d-flex gap-2">
                                <a href="${data.edit}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="${data.delete}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                <a href="${data.view}" class="btn btn-sm btn-outline-success" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        `;
                    }
                }
            ],
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search distributors...",
                lengthMenu: "Show _MENU_ entries per page",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries found",
                infoFiltered: "(filtered from _MAX_ total entries)"
            },
            initComplete: function() {
                $('.dataTables_filter input').addClass('form-control');
                $('.dataTables_length select').addClass('form-select');
            }
        });
    });
</script>
@endpush