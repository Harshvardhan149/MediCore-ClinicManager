<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Benefits - Clinic Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            color: #2c3e50;
            margin: 0;
        }
        section {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }
        h2 {
            text-align: center;
            font-size: 30px;
            margin-bottom: 40px;
            color: #1a2a3a;
            font-weight: 600;
        }
        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }
        .benefit-card {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            padding: 25px 20px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            backdrop-filter: blur(8px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(255,255,255,0.3);
        }
        .benefit-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .icon {
            font-size: 40px;
            margin-bottom: 15px;
        }
        .benefit-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #1a2a3a;
        }
        .benefit-desc {
            font-size: 14px;
            color: #4a4a4a;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<section>
    <h2>Key System Benefits</h2>
    <div class="benefits-grid">
        <div class="benefit-card">
            <div class="icon">⚡</div>
            <div class="benefit-title">Instant Patient Insights</div>
            <div class="benefit-desc">Retrieve patient records and clinical data in real time for faster decision-making.</div>
        </div>
        <div class="benefit-card">
            <div class="icon">🛡️</div>
            <div class="benefit-title">Secure Data Storage</div>
            <div class="benefit-desc">Industry-standard encryption for all electronic health and medical records.</div>
        </div>
        <div class="benefit-card">
            <div class="icon">📈</div>
            <div class="benefit-title">Operational Analytics</div>
            <div class="benefit-desc">Gain actionable insights with built-in reporting and performance dashboards.</div>
        </div>
        <div class="benefit-card">
            <div class="icon">🌐</div>
            <div class="benefit-title">Anywhere Access</div>
            <div class="benefit-desc">Access the system securely from desktops, tablets, and smartphones.</div>
        </div>
        <div class="benefit-card">
            <div class="icon">🤝</div>
            <div class="benefit-title">Enhanced Collaboration</div>
            <div class="benefit-desc">Streamlined communication between clinical, billing, and administrative teams.</div>
        </div>
        <div class="benefit-card">
            <div class="icon">💳</div>
            <div class="benefit-title">Simplified Billing</div>
            <div class="benefit-desc">Integrated billing workflows and automated claims management.</div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
