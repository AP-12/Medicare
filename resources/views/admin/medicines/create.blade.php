@extends('layouts.app')

@section('title', 'Add New Medicine')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0"><i class="fas fa-pills me-2"></i>Add New Medicine</h4>
        </div>
        
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.medicines.store') }}" method="POST" enctype="multipart/form-data" id="medicineForm">
                @csrf

                <div class="row">
                    <!-- Medicine Info Section -->
                    <div class="col-md-6">
                        <div class="card mb-4 border-success">
                            <div class="card-header bg-light-success text-success">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Medicine Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control" placeholder="Enter medicine name" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="company" class="form-label">Company <span class="text-danger">*</span></label>
                                        <input type="text" name="company" id="company" class="form-control" placeholder="Enter company name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <input type="text" name="category" id="category" class="form-control" placeholder="Enter category">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="price" id="price" class="form-control" placeholder="0.00" step="0.01" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="discount" class="form-label">Discount</label>
                                        <div class="input-group">
                                            <input type="number" name="discount" id="discount" class="form-control" placeholder="0" step="0.01">
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="rating" class="form-label">Rating</label>
                                        <div class="input-group">
                                            <input type="number" name="rating" id="rating" class="form-control" placeholder="0.0" step="0.1" min="0" max="5">
                                            <span class="input-group-text"><i class="fas fa-star text-warning"></i></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="type" class="form-label">Medicine Type</label>
                                    <select name="type" id="type" class="form-select">
                                        <option value="indianMnc">Indian MNC</option>
                                        <option value="foreignMnc">Foreign MNC</option>
                                        <option value="homeopathic">Homeopathic</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="image" class="form-label">Medicine Image <span class="text-danger">*</span></label>
                                    <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                                    <small class="text-muted">Recommended size: 500x500px</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter medicine description"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Medicine Details Section -->
                    <div class="col-md-6">
                        <div class="card mb-4 border-success">
                            <div class="card-header bg-light-success text-success">
                                <h5 class="mb-0"><i class="fas fa-flask me-2"></i>Medicine Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="composition" class="form-label">Composition <span class="text-danger">*</span></label>
                                    <input type="text" name="composition" id="composition" class="form-control" placeholder="Enter active ingredients" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="dosage" class="form-label">Dosage</label>
                                        <input type="text" name="dosage" id="dosage" class="form-control" placeholder="e.g. 500mg">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="manufacturer" class="form-label">Manufacturer</label>
                                        <input type="text" name="manufacturer" id="manufacturer" class="form-control" placeholder="Enter manufacturer">
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="expiry" class="form-label">Expiry Period</label>
                                        <input type="text" name="expiry" id="expiry" class="form-control" placeholder="e.g. 2 years">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="storage" class="form-label">Storage</label>
                                        <input type="text" name="storage" id="storage" class="form-control" placeholder="e.g. Room temperature">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="prescription" class="form-label">Prescription Required</label>
                                    <select name="prescription" id="prescription" class="form-select">
                                        <option value="0">No Prescription</option>
                                        <option value="1">Requires Prescription</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="side_effects" class="form-label">Side Effects</label>
                                    <textarea name="side_effects" id="side_effects" class="form-control" rows="3" placeholder="Enter possible side effects"></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Benefits Section -->
                        <div class="card border-success">
                            <div class="card-header bg-light-success text-success">
                                <h5 class="mb-0"><i class="fas fa-heart me-2"></i>Benefits</h5>
                            </div>
                            <div class="card-body">
                                <div id="benefits">
                                    <div class="mb-3 benefit-row">
                                        <div class="input-group">
                                            <input type="text" name="benefits[]" class="form-control" placeholder="Enter benefit">
                                            <button type="button" class="btn btn-outline-danger remove-benefit" disabled>
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" id="addBenefit" class="btn btn-success btn-sm mt-2">
                                    <i class="fas fa-plus me-1"></i> Add Benefit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- MRP -->
                    <div class="col-md-3 mb-3">
                        <label for="mrp" class="form-label">MRP <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="mrp" id="mrp" class="form-control" placeholder="0.00" step="0.01" required>
                        </div>
                    </div>

                    <!-- GST (%) -->
                    <div class="col-md-3 mb-3">
                        <label for="gst" class="form-label">GST (%)</label>
                        <div class="input-group">
                            <input type="number" name="gst" id="gst" class="form-control" placeholder="0" step="0.01" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>

                    <!-- Extra Percentage (%) -->
                    <div class="col-md-3 mb-3">
                        <label for="extra_percentage" class="form-label">Extra (%)</label>
                        <div class="input-group">
                            <input type="number" name="extra_percentage" id="extra_percentage" class="form-control" placeholder="0" step="0.01" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>

                    <!-- Distributor Price -->
                    <div class="col-md-3 mb-3">
                        <label for="distributor_price" class="form-label">Distributor Price</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" name="distributor_price" id="distributor_price" class="form-control" placeholder="0.00" step="0.01" readonly>
                        </div>
                    </div>
                </div>

                
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-success px-4">
                        <i class="fas fa-save me-2"></i> Save Medicine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-light-success {
        background-color: #e8f5e9;
    }
    .border-success {
        border-color: #4caf50 !important;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.125);
    }
    .benefit-row:not(:first-child) .remove-benefit {
        display: block !important;
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
function calculateDistributorPrice() {
    const mrp = parseFloat($('#mrp').val()) || 0;
    const gst = parseFloat($('#gst').val()) || 0;
    const extra = parseFloat($('#extra_percentage').val()) || 0;

    // Step 1: Remove GST from MRP to get base price
    const basePrice = mrp / (1 + gst / 100);

    // Step 2: Subtract distributor commission (extra)
    const distributorPrice = basePrice - (basePrice * (extra / 100));

    // Step 3: Show in field
    $('#distributor_price').val(distributorPrice.toFixed(2));
}





    $(document).ready(function () {
        // Trigger calculation when any of these fields change
$('#mrp, #gst, #extra_percentage').on('input', calculateDistributorPrice);
        // Add benefit field
        let benefitCount = 1;
        $('#addBenefit').on('click', function () {
            benefitCount++;
            $('#benefits').append(
                `<div class="mb-3 benefit-row">
                    <div class="input-group">
                        <input type="text" name="benefits[]" class="form-control" placeholder="Enter benefit">
                        <button type="button" class="btn btn-outline-danger remove-benefit">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>`
            );
        });

        // Remove benefit field
        $(document).on('click', '.remove-benefit', function () {
            $(this).closest('.benefit-row').remove();
        });

        // Form validation
        $('#medicineForm').validate({
            rules: {
                name: { required: true },
                company: { required: true },
                price: { required: true, number: true, min: 0 },
                mrp: { number: true, min: 0 },
                image: { required: true },
                composition: { required: true },
                discount: { number: true, min: 0, max: 100 },
                rating: { number: true, min: 0, max: 5 }
            },
            messages: {
                name: "Please enter medicine name",
                company: "Please enter company name",
                price: "Please enter a valid price",
                mrp: "Please enter a valid MRP",
                image: "Please upload an image",
                composition: "Please enter composition",
                discount: "Discount must be between 0-100%",
                rating: "Rating must be between 0-5"
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.mb-3').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });
</script>
@endpush