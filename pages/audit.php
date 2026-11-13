<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-plane-departure me-2"></i>AeroTrust
        </a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">Audit a Flight</span>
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
    <div class="row">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="mb-4">
                <h2>Audit a Flight</h2>
                <p class="text-muted">Enter your flight details and our AI will audit it in under 60 seconds</p>
            </div>
            
            <!-- Input Form -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form id="auditForm">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Flight Number</label>
                                <input type="text" class="form-control" id="flightNumber" placeholder="e.g. 6E-456" required>
                                <div class="form-text">Airline code + flight number</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">PNR Number</label>
                                <input type="text" class="form-control" id="pnrNumber" placeholder="e.g. ABC123" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Travel Date</label>
                                <input type="date" class="form-control" id="travelDate" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Passenger Name</label>
                                <input type="text" class="form-control" id="passengerName" placeholder="As per ticket">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">UPI ID (for settlement)</label>
                                <input type="text" class="form-control" id="upiId" placeholder="e.g. mobile@upi">
                                <div class="form-text">Optional - can be added later</div>
                            </div>
                        </div>
                        
                        <button type="button" class="btn btn-aero btn-lg mt-4" onclick="startAudit()">
                            <i class="fas fa-rocket me-2"></i>Start AI Audit
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- AI Pipeline Panels -->
            <div id="pipelineContainer">
                <!-- Panel 1: Live Flight Lookup -->
                <div class="ai-pipeline-panel" id="panel-1">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="agent-badge">AGENT A</span>
                        <span class="badge bg-secondary">Vision</span>
                        <span class="live-dot"></span>
                        <span class="small text-muted">LIVE</span>
                    </div>
                    <h5>Live Flight Lookup</h5>
                    <div id="panel-1-content">
                        <div class="text-center py-4">
                            <div class="spinner-border text-danger" role="status"></div>
                            <p class="mt-2 text-muted">Analyzing flight data...</p>
                        </div>
                    </div>
                </div>
                
                <!-- Panel 2: Vision Agent -->
                <div class="ai-pipeline-panel" id="panel-2">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="agent-badge">AGENT A</span>
                        <span class="badge bg-secondary">Vision</span>
                        <i class="fas fa-eye text-danger"></i>
                    </div>
                    <h5>Agent A — Vision Scanner</h5>
                    <p class="text-muted">Analyzing airport tarmac footage for objects and delays</p>
                    <div id="panel-2-content"></div>
                </div>
                
                <!-- Panel 3: Audio Agent -->
                <div class="ai-pipeline-panel" id="panel-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="agent-badge">AGENT A</span>
                        <span class="badge bg-secondary">Audio</span>
                        <i class="fas fa-microphone text-danger"></i>
                    </div>
                    <h5>Agent A — ATC Transcript</h5>
                    <p class="text-muted">Transcribing Air Traffic Control communications</p>
                    <div id="panel-3-content"></div>
                </div>
                
                <!-- Status Bar -->
                <div class="alert alert-info my-4" id="status-bar-1" style="display: none;">
                    <i class="fas fa-check-circle me-2"></i>Agent A Complete — Handing off to Agent B Fault Attribution...
                </div>
                
                <!-- Panel 4: Fault Attribution -->
                <div class="ai-pipeline-panel" id="panel-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="agent-badge">AGENT B</span>
                        <span class="badge bg-warning text-dark">Fault Attribution</span>
                    </div>
                    <h5>Agent B — Fault Attribution</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div id="fault-box" class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>AIRLINE — LIABLE PARTY</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div id="shap-chart"></div>
                        </div>
                    </div>
                    <div id="panel-4-content" class="mt-3"></div>
                </div>
                
                <!-- Status Bar 2 -->
                <div class="alert alert-info my-4" id="status-bar-2" style="display: none;">
                    <i class="fas fa-check-circle me-2"></i>Agent B Complete — Executing Settlement via Agent C...
                </div>
                
                <!-- Panel 5: Settlement -->
                <div class="ai-pipeline-panel" id="panel-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="agent-badge">AGENT C</span>
                        <span class="badge bg-success">Settlement</span>
                    </div>
                    <h5>Agent C — Settlement</h5>
                    <div class="row">
                        <div class="col-md-7">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>Claim Letter</h6>
                                    <pre class="small" style="white-space: pre-wrap;" id="claim-letter"></pre>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5 text-center">
                            <div id="upi-qr"></div>
                            <button class="btn btn-success btn-lg mt-3" onclick="executeSettlement()">
                                <i class="fas fa-credit-card me-2"></i>Execute Settlement
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Panel 6: Witness Mesh -->
                <div class="ai-pipeline-panel" id="panel-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="agent-badge">MESH</span>
                        <span class="badge bg-info">Witness Verification</span>
                    </div>
                    <h5>Passenger Witness Mesh</h5>
                    <div id="witness-map" class="bg-light rounded p-4" style="min-height: 300px;"></div>
                    <div id="panel-6-content" class="mt-3"></div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">DGCA Compensation Rules</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="fw-500 text-success">Delay > 2 hours</div>
                        <div class="text-muted">₹5,000 compensation</div>
                    </div>
                    <div class="mb-3">
                        <div class="fw-500 text-success">Delay > 4 hours</div>
                        <div class="text-muted">₹10,000 compensation</div>
                    </div>
                    <div class="mb-3">
                        <div class="fw-500 text-danger">Weather / Act of God</div>
                        <div class="text-muted">No compensation</div>
                    </div>
                    <div>
                        <div class="fw-500 text-warning">Cancellation</div>
                        <div class="text-muted">Full refund + compensation</div>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Audit History</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>6E-456</span>
                                <span class="claim-status status-approved">Approved</span>
                            </div>
                            <small class="text-muted">₹10,000 • 2 days ago</small>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>SG-234</span>
                                <span class="claim-status status-review">Review</span>
                            </div>
                            <small class="text-muted">₹5,000 • 5 days ago</small>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <span>AI-405</span>
                                <span class="claim-status status-rejected">Rejected</span>
                            </div>
                            <small class="text-muted">₹0 • 1 week ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function startAudit() {
    const flight = $('#flightNumber').val().trim();
    const pnr = $('#pnrNumber').val().trim();
    const date = $('#travelDate').val();
    
    if (!flight || !pnr || !date) {
        alert('Please fill in all fields');
        return;
    }
    
    // Show pipeline panels
    const panels = ['panel-1', 'panel-2', 'panel-3', 'panel-4', 'panel-5', 'panel-6'];
    let delay = 500;
    
    // Panel 1: Live Flight Lookup
    setTimeout(() => {
        $('#panel-1').addClass('active');
        
        // Simulate API call
        const flightNum = flight.toUpperCase();
        $('#panel-1-content').html(`
            <div class="alert alert-info">
                <i class="fas fa-plane me-2"></i>
                <strong>Flight ${flightNum}</strong> — Last detected at 28.56°N, 77.10°E
            </div>
            <div class="alert alert-warning">
                <i class="fas fa-clock me-2"></i>
                <strong>Delay detected: 180 minutes</strong>
            </div>
            <div class="text-muted small">Source: OpenSky ADS-B + OpenWeatherMap</div>
        `);
    }, delay);
    
    // Panel 2: Vision
    delay += 2000;
    setTimeout(() => {
        $('#panel-2').addClass('active');
        $('#panel-2-content').html(`
            <div class="timeline-item">
                <i class="fas fa-check-circle text-success me-2"></i>10:15 — Aircraft detected at Gate 4B
            </div>
            <div class="timeline-item">
                <i class="fas fa-check-circle text-success me-2"></i>10:32 — Fuel truck arrived
            </div>
            <div class="timeline-item" style="border-color: #dc3545;">
                <i class="fas fa-exclamation-triangle text-danger me-2"></i>11:58 — Fuel truck contact: 86 minutes
                <span class="badge bg-danger">FLAG: exceeds 45 min</span>
            </div>
            <div class="small text-muted mt-2">Classes: airplane (0.92), fuel_truck (0.87), ground_crew (0.78)</div>
        `);
    }, delay);
    
    // Panel 3: Audio
    delay += 2000;
    setTimeout(() => {
        $('#panel-3').addClass('active');
        $('#panel-3-content').html(`
            <div class="card bg-light">
                <div class="card-body">
                    <p class="mb-2"><strong>ATC Transcript:</strong></p>
                    <p class="mb-2">"6E-456, hold position, crew shuttle inbound, expect 45 more minutes."</p>
                    <p class="text-muted small mb-0">— Delhi Ground, 11:45 UTC</p>
                </div>
            </div>
            <div class="alert alert-danger mt-2">
                <i class="fas fa-gavel me-2"></i>
                <strong>Delay Cause: CREW LATE</strong>
            </div>
        `);
    }, delay);
    
    // Status Bar 1
    delay += 2000;
    setTimeout(() => {
        $('#status-bar-1').show();
    }, delay);
    
    // Panel 4: Fault Attribution
    delay += 2000;
    setTimeout(() => {
        $('#panel-4').addClass('active');
        $('#fault-box').html(`
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>AIRLINE — LIABLE PARTY</strong>
        `);
        
        // SHAP breakdown
        $('#panel-4-content').html(`
            <h6>SHAP Feature Attribution</h6>
            <div class="mb-2">
                <div class="d-flex justify-content-between">
                    <span>CarrierDelay</span>
                    <strong>72%</strong>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-danger" style="width: 72%;"></div>
                </div>
            </div>
            <div class="mb-2">
                <div class="d-flex justify-content-between">
                    <span>LateAircraft</span>
                    <strong>18%</strong>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: 18%;"></div>
                </div>
            </div>
            <div class="mb-2">
                <div class="d-flex justify-content-between">
                    <span>WeatherDelay</span>
                    <strong>10%</strong>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 10%;"></div>
                </div>
            </div>
            <p class="mt-3 small">
                Under DGCA Passenger Charter 2019 Section 4.1, the airline is fully liable 
                and must compensate <strong>₹10,000</strong>.
            </p>
        `);
    }, delay);
    
    // Status Bar 2
    delay += 2000;
    setTimeout(() => {
        $('#status-bar-2').show();
    }, delay);
    
    // Panel 5: Settlement
    delay += 2000;
    setTimeout(() => {
        $('#panel-5').addClass('active');
        $('#claim-letter').text(`CLAIM LETTER — AeroTrust Auto-Generated
        
Date: ${new Date().toLocaleDateString()}
Claim ID: CLM-${Date.now().slice(-6)}

To: Airline Compliance Officer

Subject: Compensation Claim for Flight ${flight.toUpperCase()}

I hereby claim compensation under DGCA Passenger Charter 2019 Section 4.1 for a delay of 180 minutes caused by crew late arrival.

Evidence:
- ADS-B data: Aircraft at gate 11:45 vs scheduled 10:15
- Fuel truck contact: 86 minutes (threshold: 45 min)
- ATC transcript confirms crew shuttle delay

Claim Amount: Rs. 10,000

This claim is made under consumer protection laws and the DGCA Passenger Charter. Failure to pay within 30 days will result in automatic escalation to the appropriate consumer forum.

Passenger: ${$('#passengerName').val() || 'Passenger'}
PNR: ${pnr}`);
        
        $('#upi-qr').html(`
            <div class="bg-white p-3 rounded d-inline-block">
                <i class="fas fa-qrcode" style="font-size: 4rem;"></i>
            </div>
            <p class="small text-muted mt-2">Scan to pay ₹10,000</p>
        `);
    }, delay);
    
    // Panel 6: Witness Mesh
    delay += 2000;
    setTimeout(() => {
        $('#panel-6').addClass('active');
        $('#witness-map').html(`
            <div class="text-center">
                <i class="fas fa-map-marker-alt text-danger" style="font-size: 3rem;"></i>
                <p class="mt-2"><strong>Delhi Airport (DEL)</strong></p>
            </div>
        `);
        $('#panel-6-content').html(`
            <div class="alert alert-success">
                <i class="fas fa-users me-2"></i>
                <strong>23 passengers</strong> detected at Gate 4B at delay time.
                <strong>All confirm delay.</strong> Airline departure claim VERIFIED.
            </div>
        `);
    }, delay);
}

function executeSettlement() {
    if (confirm('Proceed with settlement? The claim will be submitted to the airline.')) {
        alert('Settlement executed! Your claim has been submitted and is pending approval.');
        window.location.href = 'index.php?page=claims';
    }
}
</script>