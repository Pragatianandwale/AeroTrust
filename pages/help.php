<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="index.php"><i class="fas fa-plane-departure me-2"></i>AeroTrust</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">Help & Support</span>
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
    <h2 class="mb-4">Help & Support</h2>
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#faq">FAQ</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#contact">Contact Us</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#rights">Know Your Rights</button></li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="faq">
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">How long does an audit take?</button></h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">Our AI pipeline completes most audits in under 60 seconds. Complex cases with manual review may take 24-48 hours.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">What flights are eligible?</button></h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">Any Indian domestic flight delayed by 2+ hours is eligible for compensation under DGCA rules. International flights may have different rules.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">How do I receive payment?</button></h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">Payments are made via UPI directly to your registered mobile number or UPI ID. You can also receive via bank transfer.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">What if my claim is rejected?</button></h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">You can appeal within 30 days. Our human review team will reassess. Further escalation goes to consumer forum.</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="contact">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <select class="form-select"><option>General Inquiry</option><option>Claim Issue</option><option>Technical Problem</option><option>Other</option></select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Describe your issue..."></textarea>
                        </div>
                        <button type="button" class="btn btn-aero" onclick="submitContact()">Submit</button>
                    </form>
                    <div class="mt-4"><strong>Email:</strong> support@aerotrust.in<br><strong>Response Time:</strong> Within 24 hours</div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="rights">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5>DGCA Passenger Charter 2019</h5>
                    <table class="table mt-3">
                        <thead><tr><th>Delay Duration</th><th>Compensation</th><th>Notes</th></tr></thead>
                        <tbody>
                            <tr><td>2-4 hours</td><td>₹5,000</td><td>Domestic flights only</td></tr>
                            <tr><td>4+ hours</td><td>₹10,000</td><td>Domestic flights only</td></tr>
                            <tr><td>Any delay</td><td>Refund</td><td>Full ticket refund if opted</td></tr>
                            <tr><td>Weather delay</td><td>None</td><td>Act of God - not liable</td></tr>
                        </tbody>
                    </table>
                    <p class="text-muted small">Source: DGCA Civil Aviation Requirements (CAR) Section 3, Series M, Part IV</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function submitContact() { alert('Message submitted! We will respond within 24 hours.'); }
</script>