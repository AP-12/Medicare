<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <i class="fas fa-pills me-2"></i>
            <span class="font-weight-bold">PharmaAdmin</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.medicines*') ? 'active' : '' }}" 
                       href="{{ route('admin.medicines.index') }}">
                        <i class="fas fa-medkit me-1"></i> Medicines
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.distributors*') ? 'active' : '' }}" 
                    href="{{ route('admin.distributors.index') }}">
                        <i class="fas fa-user-friends me-1"></i> Distributors
                    </a>
                </li>
                <!-- Additional menu items can be added here -->
            </ul>
            
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#notificationsModal">
                        <i class="fas fa-bell"></i>
                        <span class="badge bg-danger rounded-pill">3</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> 
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                            <form id="logout-form" action="#" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Notifications Modal -->
<div class="modal fade" id="notificationsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-bell me-2"></i>Notifications</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="list-group">
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">New Order Received</h6>
                            <small class="text-muted">15 min ago</small>
                        </div>
                        <p class="mb-1">Order #12345 for Paracetamol</p>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">Low Stock Alert</h6>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                        <p class="mb-1">Amoxicillin is running low (5 remaining)</p>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">System Update</h6>
                            <small class="text-muted">1 day ago</small>
                        </div>
                        <p class="mb-1">New features available in dashboard</p>
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success">Mark all as read</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .navbar {
        padding: 0.5rem 1rem;
    }
    .nav-link {
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    .nav-link:hover, .nav-link.active {
        background-color: rgba(255,255,255,0.1);
        border-radius: 4px;
    }
    .dropdown-menu {
        border: none;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    }
    .dropdown-item {
        padding: 0.5rem 1.5rem;
    }
    .dropdown-item:hover {
        background-color: #e8f5e9;
        color: #2e7d32;
    }
</style>
@endpush