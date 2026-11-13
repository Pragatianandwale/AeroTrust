<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php"><i class="fas fa-plane-departure me-2"></i>AeroTrust</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">My Documents</span>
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
    <h2 class="mb-4">My Documents</h2>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="bg-danger bg-opacity-10 p-3 rounded me-3">
                            <i class="fas fa-file-pdf text-danger fa-2x"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Claim Letter - 6E-456</h6>
                            <small class="text-muted">Dec 12, 2024 • PDF • 245 KB</small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="previewDoc('letter-6E-456')">
                                    <i class="fas fa-eye me-1"></i>Preview
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="downloadDoc('letter-6E-456')">
                                    <i class="fas fa-download me-1"></i>Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="bg-warning bg-opacity-10 p-3 rounded me-3">
                            <i class="fas fa-file-archive text-warning fa-2x"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Audit Evidence - 6E-456</h6>
                            <small class="text-muted">Dec 12, 2024 • ZIP • 2.4 MB</small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="previewDoc('evidence-6E-456')">
                                    <i class="fas fa-eye me-1"></i>Preview
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="downloadDoc('evidence-6E-456')">
                                    <i class="fas fa-download me-1"></i>Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                            <i class="fas fa-file-invoice text-success fa-2x"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Payment Receipt - 6E-789</h6>
                            <small class="text-muted">Nov 20, 2024 • PDF • 128 KB</small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="previewDoc('receipt-6E-789')">
                                    <i class="fas fa-eye me-1"></i>Preview
                                </button>
                                <button class="btn btn-sm btn-outline-secondary" onclick="downloadDoc('receipt-6E-789')">
                                    <i class="fas fa-download me-1"></i>Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewDoc(docId) { window.open('api/preview.php?doc=' + docId, '_blank'); }
function downloadDoc(docId) { window.location.href = 'api/download.php?doc=' + docId; }
</script>