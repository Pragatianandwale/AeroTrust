<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php"><i class="fas fa-plane-departure me-2"></i>AeroTrust</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">Settings</span>
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle me-2"></i>Demo Passenger
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="index.php?page=dashboard">Dashboard</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="index.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container py-4">
    <h2 class="mb-4">Settings</h2>
    <div class="row">
        <div class="col-lg-8">
            <!-- Profile -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Profile</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="Demo Passenger">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mobile Number</label>
                            <input type="text" class="form-control" value="9876543210" disabled>
                            <div class="form-text">Login credential - cannot be changed</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="demo@aerotrust.in">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">PAN Card</label>
                            <input type="text" class="form-control" value="ABCDE1234F" disabled>
                            <div class="form-text">Required for claim verification</div>
                        </div>
                    </div>
                    <button class="btn btn-aero mt-3" onclick="saveProfile()">Save Changes</button>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Notifications</h5>
                </div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="emailNotify" checked>
                        <label class="form-check-label" for="emailNotify">Email Notifications</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="smsNotify" checked>
                        <label class="form-check-label" for="smsNotify">SMS Alerts</label>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="pushNotify" checked>
                        <label class="form-check-label" for="pushNotify">Push Notifications</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="claimNotify" checked>
                        <label class="form-check-label" for="claimNotify">Claim Status Updates</label>
                    </div>
                </div>
            </div>
            
            <!-- Security -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Security</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">Last Login</small>
                            <div>Dec 14, 2024 2:30 PM</div>
                            <small class="text-muted">Device: Chrome on Windows</small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">IP Address</small>
                            <div>103.xxx.xxx.xxx</div>
                        </div>
                    </div>
                    <hr>
                    <button class="btn btn-outline-danger me-2" onclick="logoutAllDevices()">Log Out All Devices</button>
                    <button class="btn btn-outline-danger" onclick="deleteAccount()">Delete Account</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function saveProfile() { alert('Profile saved!'); }
function logoutAllDevices() { if(confirm('Log out all devices?')) alert('Done'); }
function deleteAccount() { if(confirm('Permanently delete account? This cannot be undone.')) alert('Account deleted'); }
</script>