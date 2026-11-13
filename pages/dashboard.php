<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <div class="p-3 border-bottom">
                <a class="navbar-brand" href="index.php">
                    <i class="fas fa-plane-departure me-2"></i>AeroTrust
                </a>
            </div>
            
            <nav class="nav flex-column">
                <a href="index.php?page=dashboard" class="sidebar-link active">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="index.php?page=audit" class="sidebar-link">
                    <i class="fas fa-plane-departure"></i> Audit a Flight
                </a>
                <a href="index.php?page=claims" class="sidebar-link">
                    <i class="fas fa-list-alt"></i> My Claims
                </a>
                <a href="index.php?page=documents" class="sidebar-link">
                    <i class="fas fa-folder"></i> My Documents
                </a>
                <a href="index.php?page=settings" class="sidebar-link">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <a href="index.php?page=help" class="sidebar-link">
                    <i class="fas fa-question-circle"></i> Help & Support
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-10" style="background: #f8f9fa;">
            <!-- Top Bar -->
            <div class="bg-white p-3 d-flex justify-content-between align-items-center border-bottom">
                <div></div>
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative">
                        <i class="fas fa-bell" style="font-size: 1.2rem;"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">
                            3
                        </span>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-2"></i>Demo Passenger
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?page=settings">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Content -->
            <div class="p-4">
                <h3 class="mb-4">Welcome back, Demo Passenger!</h3>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Flights Audited</div>
                                    <div class="stat-value">12</div>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-plane text-danger"></i>
                                </div>
                            </div>
                            <div class="text-success small mt-2"><i class="fas fa-arrow-up"></i> +2 this week</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Total Claimed</div>
                                    <div class="stat-value">₹45,000</div>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-hand-holding-usd text-warning"></i>
                                </div>
                            </div>
                            <div class="text-success small mt-2"><i class="fas fa-arrow-up"></i> +₹15,000 this week</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Amount Received</div>
                                    <div class="stat-value">₹30,000</div>
                                </div>
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                            </div>
                            <div class="text-muted small mt-2">3 claims paid</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left: 4px solid #ff9800;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="stat-label">Pending</div>
                                    <div class="stat-value text-warning">₹15,000</div>
                                </div>
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                            </div>
                            <div class="text-warning small mt-2">2 claims in review</div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="fw-500">Claim approved for 6E-456</div>
                                <div class="text-muted small">₹10,000 awarded</div>
                                <div class="small text-muted">2 hours ago</div>
                            </div>
                            <div class="timeline-item">
                                <div class="fw-500">Audit started for SG-234</div>
                                <div class="small text-muted">Travel date: Tomorrow</div>
                                <div class="small text-muted">Yesterday</div>
                            </div>
                            <div class="timeline-item">
                                <div class="fw-500">Claim letter downloaded</div>
                                <div class="small text-muted">For 6E-123</div>
                                <div class="small text-muted">3 days ago</div>
                            </div>
                            <div class="timeline-item">
                                <div class="fw-500">Claim rejected for AI-405</div>
                                <div class="small text-muted">Weather delay - not eligible</div>
                                <div class="small text-muted">5 days ago</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="index.php?page=audit" class="btn btn-aero w-100 py-3">
                            <i class="fas fa-search me-2"></i>Audit a New Flight
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php?page=claims" class="btn btn-outline-secondary w-100 py-3">
                            <i class="fas fa-list me-2"></i>Check Claim Status
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php?page=documents" class="btn btn-outline-secondary w-100 py-3">
                            <i class="fas fa-download me-2"></i>Download Documents
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="index.php?page=help" class="btn btn-outline-secondary w-100 py-3">
                            <i class="fas fa-headset me-2"></i>Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>