<nav class="navbar navbar-expand-lg sticky-top" style="background: #1a1a2e;">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white" href="index.php"><i class="fas fa-plane-departure me-2"></i>AeroTrust Admin</a>
        <span class="badge bg-danger">Super Admin</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white" id="clock">12:34:56</span>
            <span class="text-white-50">Admin User</span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid" style="background: #f8f9fa; min-height: 100vh;">
    <div class="row">
        <div class="col-md-2 bg-white border-end p-0" style="min-height: 100vh;">
            <nav class="nav flex-column p-3">
                <a href="#" class="sidebar-link active" onclick="showAdminSection('command')"><i class="fas fa-chart-line"></i> Command Center</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('users')"><i class="fas fa-users"></i> Users</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('audits')"><i class="fas fa-search"></i> Audit Jobs</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('claims')"><i class="fas fa-file-invoice"></i> Claims</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('payments')"><i class="fas fa-credit-card"></i> Payments</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('ai')"><i class="fas fa-robot"></i> AI Pipeline</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('database')"><i class="fas fa-database"></i> Database</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('security')"><i class="fas fa-shield-alt"></i> Security Logs</a>
                <a href="#" class="sidebar-link" onclick="showAdminSection('settings')"><i class="fas fa-cog"></i> Settings</a>
            </nav>
        </div>
        
        <div class="col-md-10 p-4" id="adminContent">
            <!-- Command Center -->
            <div id="section-command">
                <h3 class="mb-4">Admin Command Center</h3>
                
                <!-- Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-2">
                        <div class="stat-card">
                            <small class="text-muted">Total Users</small>
                            <div class="fs-3 fw-700">12,450</div>
                            <small class="text-success">+145 today</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <small class="text-muted">Total Audits</small>
                            <div class="fs-3 fw-700">8,920</div>
                            <small class="text-success">+89 today</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <small class="text-muted">Claims Filed</small>
                            <div class="fs-3 fw-700">3,456</div>
                            <small class="text-success">+23 today</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <small class="text-muted">Compensation Claimed</small>
                            <div class="fs-3 fw-700">₹2.4Cr</div>
                            <small class="text-success">+₹1.2L today</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card">
                            <small class="text-muted">Revenue (10%)</small>
                            <div class="fs-3 fw-700">₹24L</div>
                            <small class="text-muted">This month</small>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="stat-card" style="border-left: 4px solid #ff9800;">
                            <small class="text-muted">Active Jobs</small>
                            <div class="fs-3 fw-700 text-warning">7</div>
                            <small class="text-muted">Running</small>
                        </div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>Claims (30 days)</h6>
                                <div class="text-center text-muted py-4">[Line Chart]</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>Fault Distribution</h6>
                                <div class="text-center text-muted py-4">[Pie Chart]</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>Top Airlines</h6>
                                <div class="text-center text-muted py-4">[Bar Chart]</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Feeds -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">Recent Audit Jobs</div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>6E-456</span>
                                        <span class="badge bg-success">Complete</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>SG-234</span>
                                        <span class="badge bg-warning">In Progress</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>AI-789</span>
                                        <span class="badge bg-danger">Failed</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">Recent Claims</div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>CLM-001</span>
                                        <span class="text-success">₹10,000</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>CLM-002</span>
                                        <span class="text-warning">₹5,000</span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between">
                                        <span>CLM-003</span>
                                        <span class="text-danger">₹0</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- System Health -->
                <div class="row g-4 mt-2">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex justify-content-around">
                                <div><span class="health-indicator health-online me-2"></span>API Server</div>
                                <div><span class="health-indicator health-online me-2"></span>Database</div>
                                <div><span class="health-indicator health-online me-2"></span>Redis</div>
                                <div><span class="health-indicator health-online me-2"></span>Celery (5 workers)</div>
                                <div><span class="health-indicator health-online me-2"></span>AI Models</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Claims Management -->
            <div id="section-claims" style="display: none;">
                <h3 class="mb-4">Claims Management</h3>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Claim ID</th>
                                    <th>User</th>
                                    <th>Flight</th>
                                    <th>Amount</th>
                                    <th>Fee (10%)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>CLM-001</td>
                                    <td>Rajesh K.</td>
                                    <td>6E-456</td>
                                    <td>₹10,000</td>
                                    <td>₹1,000</td>
                                    <td><span class="claim-status status-review">Under Review</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-success" onclick="updateClaim('CLM-001', 'approved')">Approve</button>
                                        <button class="btn btn-sm btn-danger" onclick="updateClaim('CLM-001', 'rejected')">Reject</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>CLM-002</td>
                                    <td>Priya S.</td>
                                    <td>SG-234</td>
                                    <td>₹5,000</td>
                                    <td>₹500</td>
                                    <td><span class="claim-status status-approved">Approved</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="updateClaim('CLM-002', 'paid')">Mark Paid</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Other sections would be similar -->
            <div id="section-users" style="display: none;">
                <h3 class="mb-4">User Management</h3>
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr><th>ID</th><th>Name</th><th>Mobile</th><th>Role</th><th>Status</th><th>Claims</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <tr><td>USR-001</td><td>Demo Passenger</td><td>9876543210</td><td><span class="badge bg-primary">Passenger</span></td><td><span class="badge bg-success">Active</span></td><td>12</td><td><button class="btn btn-sm btn-outline-danger">Ban</button></td></tr>
                                <tr><td>USR-002</td><td>Airline Admin</td><td>airline@domain.com</td><td><span class="badge bg-warning">Airline</span></td><td><span class="badge bg-success">Active</span></td><td>0</td><td><button class="btn btn-sm btn-outline-danger">Ban</button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div id="section-ai" style="display: none;">
                <h3 class="mb-4">AI Pipeline Health</h3>
                <div class="row g-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>YOLOv8</h6>
                                <div class="text-success"><span class="health-indicator health-online me-2"></span>Loaded</div>
                                <small class="text-muted">mAP@50: 0.87</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>Whisper</h6>
                                <div class="text-success"><span class="health-indicator health-online me-2"></span>API Connected</div>
                                <small class="text-muted">WER: 15.08%</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>GPT-4o-mini</h6>
                                <div class="text-success"><span class="health-indicator health-online me-2"></span>API Connected</div>
                                <small class="text-muted">145 calls today</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6>XGBoost + SHAP</h6>
                                <div class="text-success"><span class="health-indicator health-online me-2"></span>Loaded</div>
                                <small class="text-muted">Accuracy: 91.3%</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showAdminSection(section) {
    $('#section-command, #section-claims, #section-users, #section-ai').hide();
    $('#section-' + section).show();
    $('.sidebar-link').removeClass('active');
    event.target.closest('.sidebar-link').classList.add('active');
}

setInterval(() => {
    const now = new Date();
    $('#clock').text(now.toLocaleTimeString());
}, 1000);

function updateClaim(id, status) {
    alert('Claim ' + id + ' marked as ' + status);
}
</script>