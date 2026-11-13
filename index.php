<?php
session_start();

$page = $_GET['page'] ?? 'home';
$judgeMode = isset($_GET['judgemode']) && $_GET['judgemode'] === 'true';

function getFileContent($file) {
    if (file_exists($file)) {
        return file_get_contents($file);
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AeroTrust — Autonomous Aviation Audit & Settlement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --aero-red: #e63946;
            --aero-dark: #1a1a2e;
            --aero-blue: #16213e;
            --aero-accent: #0f3460;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--aero-red) !important;
        }
        .btn-aero {
            background: var(--aero-red);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-aero:hover {
            background: #c1121f;
            color: white;
            transform: translateY(-2px);
        }
        .hero-section {
            background: linear-gradient(135deg, var(--aero-dark) 0%, var(--aero-blue) 50%, var(--aero-accent) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="0.5"/></svg>');
            animation: rotate 60s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .hero-text {
            color: white;
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.2;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-4px);
        }
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--aero-dark);
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }
        .live-ticker {
            background: var(--aero-dark);
            color: white;
            padding: 12px 0;
            font-family: monospace;
        }
        .live-dot {
            width: 8px;
            height: 8px;
            background: #00ff00;
            border-radius: 50%;
            display: inline-block;
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }
        .how-it-works-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .step-number {
            width: 48px;
            height: 48px;
            background: var(--aero-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            margin: 0 auto 16px;
        }
        .ai-pipeline-panel {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: none;
        }
        .ai-pipeline-panel.active {
            display: block;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .agent-badge {
            background: var(--aero-red);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .timeline-item {
            padding: 12px 16px;
            border-left: 3px solid #ddd;
            margin-left: 20px;
            position: relative;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 18px;
            width: 13px;
            height: 13px;
            background: white;
            border: 3px solid var(--aero-red);
            border-radius: 50%;
        }
        .fault-party-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .fault-airline { background: #ffebee; color: #c62828; }
        .fault-weather { background: #e8f5e9; color: #2e7d32; }
        .fault-atc { background: #fff3e0; color: #ef6c00; }
        .fault-airport { background: #e3f2fd; color: #1565c0; }
        .claim-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        .status-submitted { background: #fff8e1; color: #f57f17; }
        .status-review { background: #e3f2fd; color: #1565c0; }
        .status-approved { background: #e8f5e9; color: #2e7d32; }
        .status-rejected { background: #ffebee; color: #c62828; }
        .status-paid { background: #1b5e20; color: white; }
        .judge-panel {
            background: #1a1a2e;
            color: #00ff00;
            padding: 24px;
            border-radius: 12px;
            font-family: monospace;
            display: none;
        }
        .judge-panel.active {
            display: block;
        }
        .judge-panel h3 {
            border-bottom: 1px solid #00ff00;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .judge-q {
            color: #00ff00;
            margin: 16px 0 8px;
        }
        .judge-a {
            color: #88ff88;
            margin-bottom: 16px;
        }
        .sidebar {
            background: white;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }
        .sidebar-link {
            padding: 14px 20px;
            color: #333;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background: #f8f9fa;
            border-left-color: var(--aero-red);
            color: var(--aero-red);
        }
        .admin-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        .health-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
        }
        .health-online { background: #4caf50; }
        .health-offline { background: #f44336; }
        .health-warning { background: #ff9800; }
        footer {
            background: var(--aero-dark);
            color: white;
            padding: 40px 0 20px;
        }
        .footer-link {
            color: #aaa;
            text-decoration: none;
        }
        .footer-link:hover { color: white; }
    </style>
</head>
<body>
    <?php include 'pages/' . $page . '.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        // Live Ticker Update
        function updateLiveTicker() {
            $.get('api/live-stats.php', function(data) {
                $('.delayed-flights-count').text(data.delayedFlights);
                $('.last-updated').text(data.lastUpdated);
            });
        }
        setInterval(updateLiveTicker, 30000);
        
        // AI Pipeline Animation
        function runPipeline() {
            const panels = ['panel-1', 'panel-2', 'panel-3', 'panel-4', 'panel-5', 'panel-6'];
            let delay = 500;
            
            panels.forEach((panel, index) => {
                setTimeout(() => {
                    $('#' + panel).addClass('active');
                    if (index === 0) initLiveFlightLookup();
                    if (index === 1) initVisionAgent();
                    if (index === 2) initAudioAgent();
                    if (index === 3) initFaultAttribution();
                    if (index === 4) initSettlement();
                    if (index === 5) initWitnessMesh();
                }, delay);
                delay += 2000;
            });
        }
        
        function initLiveFlightLookup() {
            $.get('api/flight-lookup.php', { flight: $('#flightNumber').val() }, function(data) {
                $('#panel-1-content').html(data.html);
            });
        }
        
        function initVisionAgent() {
            $.get('api/vision-agent.php', {}, function(data) {
                $('#panel-2-content').html(data.html);
            });
        }
        
        function initAudioAgent() {
            $.get('api/audio-agent.php', {}, function(data) {
                $('#panel-3-content').html(data.html);
            });
        }
        
        function initFaultAttribution() {
            $.get('api/fault-agent.php', {}, function(data) {
                $('#panel-4-content').html(data.html);
            });
        }
        
        function initSettlement() {
            $.get('api/settlement-agent.php', {}, function(data) {
                $('#panel-5-content').html(data.html);
            });
        }
        
        function initWitnessMesh() {
            $.get('api/witness-mesh.php', {}, function(data) {
                $('#panel-6-content').html(data.html);
            });
        }
        
        // Claim Status Update
        function checkClaimStatus(claimId) {
            $.get('api/claim-status.php', { claimId: claimId }, function(data) {
                $('.claim-status-badge').attr('class', 'claim-status ' + data.statusClass);
                $('.claim-status-badge').text(data.statusText);
            });
        }
        
        // Download Handler
        function downloadDocument(claimId, docType) {
            window.location.href = 'api/download.php?claimId=' + claimId + '&type=' + docType;
        }
        
        // Judge Mode Toggle
        <?php if ($judgeMode): ?>
        $(document).ready(function() {
            $('.judge-panel').addClass('active');
        });
        <?php endif; ?>
    </script>
</body>
</html>