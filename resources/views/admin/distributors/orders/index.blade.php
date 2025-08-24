@extends('layouts.app')

@section('title', 'My Assigned Orders')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4 border-success">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="fas fa-box me-2"></i> My Assigned Orders</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="distributorOrdersTable" style="width:100%">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Order ID</th>
                            <th>Address</th>
                            <th>Medicines</th>
                            <th>Qty</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let table = $('#distributorOrdersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('distributors.orders.data') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'order_display', name: 'order_display' },
            { data: 'address', name: 'address' },
            { data: 'medicine_names', name: 'medicine_names' },
            { data: 'total_quantity', name: 'total_quantity' },
            { data: 'total_price', name: 'total_price' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // Accept Order
    $(document).on('click', '.accept-order', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Accept Order?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Accept'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(`/distributors/orders/${id}/accept`, {_token: "{{ csrf_token() }}"}, function(res) {
                    Swal.fire('Accepted!', '', 'success');
                    table.ajax.reload();
                });
            }
        });
    });

    // Reject Order
    $(document).on('click', '.reject-order', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Reject Order?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Reject'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post(`/distributors/orders/${id}/reject`, {_token: "{{ csrf_token() }}"}, function(res) {
                    Swal.fire('Rejected!', '', 'success');
                    table.ajax.reload();
                });
            }
        });
    });
});
</script>
@endpush
