<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-plane-departure me-2"></i>AeroTrust
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">My Claims</span>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-2"></i>Demo Passenger
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="index.php?page=dashboard">Dashboard</a></li>
                    <li><a class="dropdown-item" href="index.php?page=settings">Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="index.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">My Claims</h2>
            <p class="text-muted mb-0">Manage and track your compensation claims</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary" onclick="exportCSV()">
                <i class="fas fa-download me-2"></i>Export CSV
            </button>
            <a href="index.php?page=audit" class="btn btn-aero">
                <i class="fas fa-plus me-2"></i>New Audit
            </a>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-2">
                    <select class="form-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="submitted">Submitted</option>
                        <option value="review">Under Review</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="paid">Paid</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control" id="dateFrom" placeholder="From date">
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control" id="dateTo" placeholder="To date">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" id="flightSearch" placeholder="Search by flight number">
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-secondary w-100" onclick="filterClaims()">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Claims Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Claim ID</th>
                        <th>Flight</th>
                        <th>Travel Date</th>
                        <th>Fault Party</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="claimsTable">
                    <tr>
                        <td><strong>CLM-001</strong></td>
                        <td>6E-456</td>
                        <td>Dec 12, 2024</td>
                        <td><span class="fault-party-badge fault-airline">Airline</span></td>
                        <td>₹10,000</td>
                        <td><span class="claim-status status-approved">Approved</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewClaim('CLM-001')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>CLM-002</strong></td>
                        <td>SG-234</td>
                        <td>Dec 15, 2024</td>
                        <td><span class="fault-party-badge fault-airline">Airline</span></td>
                        <td>₹5,000</td>
                        <td><span class="claim-status status-review">Under Review</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewClaim('CLM-002')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>CLM-003</strong></td>
                        <td>AI-405</td>
                        <td>Nov 28, 2024</td>
                        <td><span class="fault-party-badge fault-weather">Weather</span></td>
                        <td>₹0</td>
                        <td><span class="claim-status status-rejected">Rejected</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewClaim('CLM-003')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong>CLM-004</strong></td>
                        <td>6E-789</td>
                        <td>Nov 20, 2024</td>
                        <td><span class="fault-party-badge fault-airline">Airline</span></td>
                        <td>₹10,000</td>
                        <td><span class="claim-status status-paid">Paid</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewClaim('CLM-004')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Claim Detail Drawer -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="claimDrawer">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Claim Details <span id="drawerClaimId"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="mb-4">
            <h6>Summary</h6>
            <div class="card bg-light">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Flight</small>
                            <div class="fw-500">6E-456</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Date</small>
                            <div class="fw-500">Dec 12, 2024</div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Delay Duration</small>
                            <div class="fw-500">180 minutes</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Fault Party</small>
                            <div><span class="fault-party-badge fault-airline">Airline</span></div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Amount</small>
                            <div class="fs-4 fw-700 text-success">₹10,000</div>
                        </div>
                        <div><span class="claim-status status-approved">Approved</span></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mb-4">
            <h6>AI Audit Trail</h6>
            <div class="accordion" id="auditAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#visionData">
                            Agent A — Vision
                        </button>
                    </h2>
                    <div id="visionData" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <p><strong>Detected Objects:</strong></p>
                            <ul class="small">
                                <li>Aircraft at Gate 4B — 10:15</li>
                                <li>Fuel truck arrived — 10:32</li>
                                <li>Fuel truck contact: 86 min ⚠️</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#audioData">
                            Agent A — Audio
                        </button>
                    </h2>
                    <div id="audioData" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <p><strong>ATC Transcript:</strong></p>
                            <p class="small">"6E-456, hold position, crew shuttle inbound..."</p>
                            <p class="small text-muted">— Delhi Ground 11:45 UTC</p>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faultData">
                            Agent B — Fault Attribution
                        </button>
                    </h2>
                    <div id="faultData" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            <p><strong>SHAP Attribution:</strong></p>
                            <ul class="small">
                                <li>CarrierDelay: 72%</li>
                                <li>LateAircraft: 18%</li>
                                <li>WeatherDelay: 10%</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mb-4">
            <h6>Documents</h6>
            <div class="d-grid gap-2">
                <button class="btn btn-outline-secondary" onclick="downloadDocument('CLM-001', 'letter')">
                    <i class="fas fa-file-pdf me-2"></i>Download Claim Letter
                </button>
                <button class="btn btn-outline-secondary" onclick="downloadDocument('CLM-001', 'evidence')">
                    <i class="fas fa-file-archive me-2"></i>Download Evidence ZIP
                </button>
                <button class="btn btn-outline-secondary" onclick="downloadDocument('CLM-001', 'receipt')">
                    <i class="fas fa-file-invoice me-2"></i>Download Payment Receipt
                </button>
            </div>
        </div>
        
        <div>
            <h6>Payment Status</h6>
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <div class="bg-success rounded-circle p-1 me-2" style="width: 24px; height: 24px;">
                            <i class="fas fa-check text-white small"></i>
                        </div>
                        <div>
                            <small class="fw-500">Claim Filed</small>
                            <div class="small text-muted">Dec 12, 2024 2:30 PM</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <div class="bg-primary rounded-circle p-1 me-2" style="width: 24px; height: 24px;">
                            <i class="fas fa-check text-white small"></i>
                        </div>
                        <div>
                            <small class="fw-500">Approved</small>
                            <div class="small text-muted">Dec 14, 2024 10:15 AM</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-success rounded-circle p-1 me-2" style="width: 24px; height: 24px;">
                            <i class="fas fa-check text-white small"></i>
                        </div>
                        <div>
                            <small class="fw-500">Paid</small>
                            <div class="small text-muted">Dec 14, 2024 4:45 PM</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewClaim(claimId) {
    $('#drawerClaimId').text('#' + claimId);
    const drawer = new bootstrap.Offcanvas($('#claimDrawer'));
    drawer.show();
}

function filterClaims() {
    // Filter logic would go here
    alert('Filtering claims...');
}

function exportCSV() {
    alert('Exporting to CSV...');
}

function downloadDocument(claimId, type) {
    const types = {
        letter: 'Claim Letter',
        evidence: 'Evidence',
        receipt: 'Receipt'
    };
    alert(`Downloading ${types[type] || 'Document'}...`);
}
</script>