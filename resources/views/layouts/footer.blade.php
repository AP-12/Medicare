<footer class="bg-success text-white py-4 mt-auto">
    <div class="container-fluid">
        <div class="row">
            <!-- Company Info -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-pills fa-2x me-2 text-white-50"></i>
                    <h4 class="mb-0 text-white">PharmaAdmin</h4>
                </div>
                <p class="mb-3">Comprehensive medicine management system for pharmacies and healthcare providers.</p>
                <div class="social-icons">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-sm-6 col-md-4 col-lg-2 mb-4 mb-md-0">
                <h5 class="text-white mb-3">Quick Links</h5>
                <ul class="list-unstyled">
                    <!--  -->
                    <li class="mb-2"><a href="{{ route('admin.medicines.index') }}" class="text-white-50">Medicines</a></li>
                    <li class="mb-2"><a href="{{ route('admin.distributors.index') }}" class="text-white-50">Distributors</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50">Orders</a></li>
                </ul>
            </div>
            
            <!-- Support -->
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4 mb-md-0">
                <h5 class="text-white mb-3">Support</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="#" class="text-white-50 d-flex align-items-center">
                            <i class="fas fa-question-circle me-2"></i> Help Center
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-white-50 d-flex align-items-center">
                            <i class="fas fa-book me-2"></i> Documentation
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="#" class="text-white-50 d-flex align-items-center">
                            <i class="fas fa-bug me-2"></i> Report Issue
                        </a>
                    </li>
                    <li>
                        <span class="text-white-50 d-flex align-items-center">
                            <i class="fas fa-phone me-2"></i> +1 (555) 123-4567
                        </span>
                    </li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div class="col-md-4 col-lg-3">
                <h5 class="text-white mb-3">Newsletter</h5>
                <p class="small text-white-50">Subscribe for updates on new features and medicines.</p>
                <form class="mb-3">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your email" aria-label="Your email">
                        <button class="btn btn-light" type="submit">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
                <p class="small mb-0 text-white-50">
                    <i class="fas fa-info-circle me-1"></i> We'll never share your email.
                </p>
            </div>
        </div>
        
        <hr class="my-4 bg-white-10">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                <p class="mb-0 small text-white-50">
                    &copy; {{ date('Y') }} PharmaAdmin. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <ul class="list-inline mb-0">
                    <li class="list-inline-item">
                        <a href="#" class="text-white-50 small">Privacy Policy</a>
                    </li>
                    <li class="list-inline-item mx-2 text-white-50">•</li>
                    <li class="list-inline-item">
                        <a href="#" class="text-white-50 small">Terms of Service</a>
                    </li>
                    <li class="list-inline-item mx-2 text-white-50">•</li>
                    <li class="list-inline-item">
                        <a href="#" class="text-white-50 small">Sitemap</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

@push('styles')
<style>
    footer {
        background: linear-gradient(135deg, #2e7d32 0%, #388e3c 100%);
    }
    .social-icons a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: rgba(255,255,255,0.1);
        transition: all 0.3s ease;
    }
    .social-icons a:hover {
        background-color: rgba(255,255,255,0.2);
        transform: translateY(-2px);
    }
    .bg-white-10 {
        background-color: rgba(255,255,255,0.1);
    }
    .text-white-50 {
        color: rgba(255,255,255,0.7);
    }
    footer a {
        text-decoration: none;
        transition: all 0.3s ease;
    }
    footer a:hover {
        color: white !important;
    }
</style>
@endpush