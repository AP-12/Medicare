@extends('layouts.app')

@section('title', 'All Orders')

@section('content')
<div class="container-fluid px-3">
    <div class="card mb-4 border-success">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Order List</h3>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="ordersTable" style="width:100%">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Address</th>
                            <th>Medicines</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Distributor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Medicine Details Modal -->
<div class="modal fade" id="medicineModal" tabindex="-1" aria-labelledby="medicineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="medicineModalLabel">Ordered Medicines</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="medicineModalBody">
                <!-- Medicines will be injected here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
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
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    .distributor-select {
        min-width: 120px;
    }
    .distributor-select:focus {
        border-color: #2e7d32;
        box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.25);
    }
    .btn-outline-success {
        border-color: #2e7d32;
        color: #2e7d32;
    }
    .btn-outline-success:hover {
        background-color: #2e7d32;
        color: white;
    }
    table.dataTable {
        margin-top: 0 !important;
    }
    #ordersTable th, #ordersTable td {
        vertical-align: middle;
    }
    
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $('#ordersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.orders.data') }}",
        columns: [
            { data: 'id', name: 'id', width: '80px' },
            { 
                data: 'order_display', 
                name: 'order_display',
                width: '100px',
                render: function(data) {
                    return `<span class="fw-semibold">${data}</span>`;
                }
            },
            { data: 'customer_name', name: 'customer_name' },
            { data: 'address', name: 'address' },
            { 
                data: 'medicine_names', 
                name: 'medicine_names',
                render: function(data, type, row) {
                    return `<a href="#" class="text-success view-medicines" data-medicines="${row.medicine_details}">
                        <i class="fas fa-eye me-1"></i>View (${row.total_quantity})
                    </a>`;
                }
            },
            { data: 'total_quantity', name: 'total_quantity', width: '80px' },
            { 
                data: 'total_price', 
                name: 'total_price',
                render: function(data) {
                    return '₹' + parseFloat(data).toFixed(2);
                }
            },
            { 
                data: 'payment_method', 
                name: 'payment_method',
                width: '90px',
                render: function(data) {
                    const badgeClass = data === 'COD' ? 'bg-warning' : 'bg-success';
                    return `<span class="badge ${badgeClass}">${data}</span>`;
                }
            },
            {
                data: 'status',
                name: 'status',
                width: '130px',
                render: function(data, type, row) {
                    return `<span class="badge bg-${row.status_color} text-capitalize">${data.replace(/_/g, ' ')}</span>`;
                }
            },
            {
                data: 'distributor_options',
                name: 'distributor_options',
                width: '240px',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    if (!data.includes('<option')) {
                        return `<span class="text-success fw-semibold">${data}</span>`;
                    }
                    return `
                        <select class="form-select form-select-sm distributor-select" 
                                data-id="${row.id}" data-current="">
                            ${data}
                        </select>
                    `;
                }
            },
            { 
                data: 'action', 
                name: 'action', 
                width: '120px',
                orderable: false, 
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <div class="d-flex gap-2">
                           <form action="${data.delete}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>

                        </div>
                    `;
                }
            }
        ],
        scrollX: true,
        responsive: true,
        dom: "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'Bf>>" +
             "<'row'<'col-sm-12'tr>>" +
             "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        buttons: [
            {
                extend: 'copy',
                className: 'btn btn-outline-secondary',
                text: '<i class="fas fa-copy me-1"></i> Copy',
                exportOptions: {
                    columns: [0, 1, 2, 3, 5, 6, 7, 8, 9]
                }
            },
            {
                extend: 'excel',
                className: 'btn btn-outline-success',
                text: '<i class="fas fa-file-excel me-1"></i> Excel',
                filename: 'orders_list',
                title: 'Orders List',
                exportOptions: {
                    columns: [0, 1, 2, 3, 5, 6, 7, 8, 9]
                }
            },
            {
                extend: 'pdf',
                className: 'btn btn-outline-danger',
                text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                title: 'Orders List',
                exportOptions: {
                    columns: [0, 1, 2, 3, 5, 6, 7, 8, 9]
                }
            },
            {
                extend: 'print',
                className: 'btn btn-outline-info',
                text: '<i class="fas fa-print me-1"></i> Print',
                title: 'Orders List',
                exportOptions: {
                    columns: [0, 1, 2, 3, 5, 6, 7, 8, 9]
                }
            }
        ],
        initComplete: function() {
            $('.dataTables_filter input').addClass('form-control form-control-sm');
            $('.dataTables_length select').addClass('form-select form-select-sm');
        }
    });

    $(document).on('change', '.distributor-select', function () {
        const select = $(this);
        const orderId = select.data('id');
        const distributorId = select.val();
        const distributorName = select.find("option:selected").text();

        if (!distributorId) return;

        Swal.fire({
            title: 'Assign Distributor?',
            text: `Assign ${distributorName} to order #${orderId}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2e7d32',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, assign',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/admin/orders/${orderId}/assign-distributor`,
                    method: 'POST',
                    data: {
                        distributor_id: distributorId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Assigned!',
                            text: 'Distributor assigned successfully',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $('#ordersTable').DataTable().ajax.reload();
                    },
                    error: function () {
                        Swal.fire('Error', 'Failed to assign distributor', 'error');
                        $('#ordersTable').DataTable().ajax.reload();
                    }
                });
            } else {
                select.val(select.data('current'));
            }
        });
    });
    
    $(document).on('click', '.view-medicines', function (e) {
        e.preventDefault();
        const medicines = $(this).data('medicines');
        const medicineList = medicines.split('\n').map(item => `<li class="mb-2">${item}</li>`).join('');
        $('#medicineModalBody').html(`<ul class="list-unstyled">${medicineList}</ul>`);
        $('#medicineModal').modal('show');
    });
});
</script>
@endpush