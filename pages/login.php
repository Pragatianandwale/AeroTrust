<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-plane-departure me-2"></i>AeroTrust
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <ul class="nav nav-tabs mb-4" id="authTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="passenger-tab" data-bs-toggle="tab" data-bs-target="#passenger" type="button">
                        <i class="fas fa-user me-2"></i>Passenger Login
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button">
                        <i class="fas fa-user-plus me-2"></i>Register
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="airline-tab" data-bs-toggle="tab" data-bs-target="#airline" type="button">
                        <i class="fas fa-building me-2"></i>Airline / Admin
                    </button>
                </li>
            </ul>
            
            <div class="tab-content" id="authTabsContent">
                <div class="tab-pane fade show active" id="passenger" role="tabpanel">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Passenger Login</h4>
                            <p class="text-muted mb-4">Login with your mobile number to access your dashboard and claims.</p>
                            
                            <form id="passengerLoginForm">
                                <div class="mb-3">
                                    <label class="form-label">Mobile Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text">+91</span>
                                        <input type="tel" class="form-control" id="mobileNumber" placeholder="9876543210" maxlength="10" required>
                                    </div>
                                    <div class="form-text">Enter your registered mobile number</div>
                                </div>
                                
                                <div class="mb-3" id="otpSection" style="display: none;">
                                    <label class="form-label">One Time Password</label>
                                    <input type="text" class="form-control" id="otpCode" placeholder="Enter 6-digit OTP" maxlength="6">
                                    <div class="form-text">OTP sent to your mobile</div>
                                </div>
                                
                                <button type="button" class="btn btn-aero w-100" id="sendOtpBtn" onclick="sendOTP()">
                                    <i class="fas fa-sms me-2"></i>Send OTP
                                </button>
                            </form>
                            
                            <div class="alert alert-info mt-4">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Demo Mode:</strong> Use mobile <code>9876543210</code> and OTP <code>123456</code> to login without real Firebase.
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="register" role="tabpanel">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Create Your Account</h4>
                            <p class="text-muted mb-4">Register in just 30 seconds using your mobile and PAN card.</p>
                            
                            <form id="registerForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" class="form-control" id="fullName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Mobile Number *</label>
                                        <div class="input-group">
                                            <span class="input-group-text">+91</span>
                                            <input type="tel" class="form-control" id="regMobile" placeholder="9876543210" maxlength="10" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email (Optional)</label>
                                        <input type="email" class="form-control" id="email">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">PAN Card *</label>
                                        <input type="text" class="form-control" id="panCard" placeholder="ABCDE1234F" maxlength="10" required>
                                        <div class="form-text"><i class="fas fa-info-circle"></i> Required for claim verification and TDS compliance</div>
                                    </div>
                                </div>
                                
                                <div class="mb-3 mt-3">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="regOtp" placeholder="Enter OTP sent to your mobile" maxlength="6">
                                        <button type="button" class="btn btn-outline-secondary" onclick="sendRegistrationOTP()">Verify</button>
                                    </div>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="consent" required>
                                    <label class="form-check-label" for="consent">
                                        I consent to the processing of my personal data as per DPDP Act 2023
                                    </label>
                                </div>
                                
                                <button type="button" class="btn btn-aero w-100" onclick="registerUser()">
                                    <i class="fas fa-user-plus me-2"></i>Create My Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="tab-pane fade" id="airline" role="tabpanel">
                    <div class="card border-0 shadow-sm" style="background: #1a1a2e;">
                        <div class="card-body p-4">
                            <h4 class="text-white mb-4">Airline / Admin Login</h4>
                            <p class="text-white-50 mb-4">For airline compliance officers and internal admin users only.</p>
                            
                            <form id="airlineLoginForm">
                                <div class="mb-3">
                                    <label class="form-label text-white">Email Address</label>
                                    <input type="email" class="form-control" id="airlineEmail" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white">Password</label>
                                    <input type="password" class="form-control" id="airlinePassword" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label text-white">TOTP Code</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="totpCode" placeholder="6-digit code" maxlength="6" required>
                                        <span class="input-group-text bg-transparent border-secondary">
                                            <i class="fas fa-mobile-alt"></i>
                                        </span>
                                    </div>
                                    <div class="form-text text-white-50">Enter the 6-digit code from your Google Authenticator</div>
                                </div>
                                
                                <button type="button" class="btn btn-outline-light w-100" onclick="airlineLogin()">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>
                            </form>
                            
                            <p class="text-center mt-4">
                                <a href="index.php?page=admin" class="text-white-50">Go to Admin Panel</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let otpSent = false;

function sendOTP() {
    const mobile = $('#mobileNumber').val().trim();
    if (mobile.length !== 10) {
        alert('Please enter a valid 10-digit mobile number');
        return;
    }
    
    // Check for demo mode
    if (mobile === '9876543210') {
        $('#otpSection').show();
        $('#sendOtpBtn').html('<i class="fas fa-check me-2"></i>Demo: Use OTP 123456');
        $('#sendOtpBtn').prop('disabled', true);
        otpSent = true;
        
        // Auto-fill demo OTP
        setTimeout(() => {
            $('#otpCode').val('123456');
        }, 500);
    } else {
        // Real Firebase OTP would be sent here
        // For demo, simulate OTP send
        $.post('api/auth/send-otp.php', { mobile: mobile }, function(response) {
            if (response.success) {
                $('#otpSection').show();
                $('#sendOtpBtn').html('<i class="fas fa-check me-2"></i>Verify & Login');
                $('#sendOtpBtn').prop('onclick', 'verifyAndLogin()');
                otpSent = true;
            }
        });
    }
}

function verifyAndLogin() {
    const mobile = $('#mobileNumber').val().trim();
    const otp = $('#otpCode').val().trim();
    
    if (otp.length !== 6) {
        alert('Please enter the 6-digit OTP');
        return;
    }
    
    // Demo mode or real verification
    if (mobile === '9876543210' && otp === '123456') {
        // Demo login
        sessionStorage.setItem('userRole', 'passenger');
        sessionStorage.setItem('userName', 'Demo Passenger');
        window.location.href = 'index.php?page=dashboard';
    } else {
        // Real Firebase verification
        $.post('api/auth/verify-otp.php', { mobile: mobile, otp: otp }, function(response) {
            if (response.success) {
                sessionStorage.setItem('token', response.token);
                sessionStorage.setItem('userRole', 'passenger');
                window.location.href = 'index.php?page=dashboard';
            } else {
                alert(response.message);
            }
        });
    }
}

function registerUser() {
    const name = $('#fullName').val().trim();
    const mobile = $('#regMobile').val().trim();
    const pan = $('#panCard').val().trim().toUpperCase();
    
    if (!name || !mobile || !pan) {
        alert('Please fill in all required fields');
        return;
    }
    
    if (!$('#consent').is(':checked')) {
        alert('Please accept the consent for data processing');
        return;
    }
    
    $.post('api/auth/register.php', {
        name: name,
        mobile: mobile,
        pan: pan,
        email: $('#email').val().trim()
    }, function(response) {
        if (response.success) {
            alert('Registration successful! Please login.');
            $('#passenger-tab').click();
        } else {
            alert(response.message);
        }
    });
}

function airlineLogin() {
    const email = $('#airlineEmail').val().trim();
    const password = $('#airlinePassword').val();
    const totp = $('#totpCode').val().trim();
    
    if (!email || !password || !totp) {
        alert('Please fill in all fields');
        return;
    }
    
    $.post('api/auth/airline-login.php', {
        email: email,
        password: password,
        totp: totp
    }, function(response) {
        if (response.success) {
            sessionStorage.setItem('token', response.token);
            sessionStorage.setItem('userRole', response.role);
            if (response.role === 'admin') {
                window.location.href = 'index.php?page=admin';
            } else {
                window.location.href = 'index.php?page=airline';
            }
        } else {
            alert(response.message);
        }
    });
}
</script>