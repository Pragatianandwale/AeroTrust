<nav class="navbar navbar-expand-lg sticky-top" style="background: #1a1a2e;">
    <div class="container-fluid px-4">
        <a class="navbar-brand text-white" href="index.php"><i class="fas fa-plane-departure me-2"></i>AeroTrust</a>
        <span class="badge bg-warning text-dark">Airline Dashboard</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white-50">Airline Admin</span>
            <a href="index.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid" style="background: #f8f9fa; min-height: 100vh;">
    <div class="row">
        <div class="col-md-2 bg-white border-end p-0" style="min-height: 100vh;">
            <nav class="nav flex-column p-3">
                <a href="#" class="sidebar-link active"><i class="fas fa-chart-line"></i> Compliance</a>
                <a href="#" class="sidebar-link"><i class="fas fa-plane"></i> Operations</a>
                <a href="#" class="sidebar-link"><i class="fas fa-file-invoice"></i> Claims</a>
                <a href="#" class="sidebar-link"><i class="fas fa-cog"></i> Settings</a>
            </nav>
        </div>
        
        <div class="col-md-10 p-4">
            <h3 class="mb-4">DGCA Compliance Dashboard</h3>
            
            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <small class="text-muted">Compliance Score</small>
                        <div class="fs-2 fw-700 text-success">87%</div>
                        <small>Target: 80%</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <small class="text-muted">Penalty Risk</small>
                        <div class="fs-2 fw-700 text-warning">Amber</div>
                        <small>2 routes at risk</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <small class="text-muted">Active Claims</small>
                        <div class="fs-2 fw-700">45</div>
                        <small>+12 this week</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <small class="text-muted">Resolution Rate</small>
                        <div class="fs-2 fw-700 text-success">92%</div>
                        <small>Industry avg: 78%</small>
                    </div>
                </div>
            </div>
            
            <!-- OTP Table -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between">
                    <h5 class="mb-0">Route Performance</h5>
                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-download me-1"></i>Download Report</button>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Route</th>
                                <th>Flights</th>
                                <th>OTP %</th>
                                <th>Avg Delay</th>
                                <th>Claims</th>
                                <th>Risk</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>DEL → BOM</td>
                                <td>2,450</td>
                                <td><span class="text-success fw-500">89%</span></td>
                                <td>12 min</td>
                                <td>8</td>
                                <td><span class="badge bg-success">Low</span></td>
                            </tr>
                            <tr>
                                <td>DEL → BLR</td>
                                <td>1,890</td>
                                <td><span class="text-success fw-500">85%</span></td>
                                <td>18 min</td>
                                <td>15</td>
                                <td><span class="badge bg-success">Low</span></td>
                            </tr>
                            <tr>
                                <td>BOM → HYD</td>
                                <td>1,560</td>
                                <td><span class="text-warning fw-500">78%</span></td>
                                <td>28 min</td>
                                <td>22</td>
                                <td><span class="badge bg-warning">Medium</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6>Monthly Claims Trend</h6>
                            <div class="text-center text-muted py-5">[Chart: Claims filed vs resolved]</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6>Delay Causes Distribution</h6>
                            <div class="text-center text-muted py-5">[Chart: Pie chart]</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>