<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Features - Clinic Management System</title>
</head>
<body style="font-family:'Segoe UI', Tahoma, sans-serif;background-color:#f5f8fa;margin:0;padding:0;color:#2c3e50;">

<section style="max-width:900px;margin:40px auto;padding:30px;background-color:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.05);">
    <h2 style="text-align:center;font-size:26px;color:#34495e;margin-bottom:20px;">System Features</h2>
    <p style="font-size:16px;margin-bottom:20px;line-height:1.8;">
        The Clinic Management System is built to simplify day-to-day clinical operations while ensuring data accuracy, regulatory compliance, and patient satisfaction. It seamlessly integrates core healthcare functions, from administrative workflows to patient interaction tools, all within one secure, browser-based environment:
    </p>
    <ul style="list-style-type:disc;padding-left:25px;">
        <li style="margin-bottom:12px;font-size:16px;">Web-based deployment with support for both on-premise hosting and secure remote access</li>
        <li style="margin-bottom:12px;font-size:16px;">Compliance with HL7 standards and integration with PACS imaging, EHR, and EMR frameworks</li>
        <li style="margin-bottom:12px;font-size:16px;">Developed using PHP, MySQL, HTML, CSS, and JavaScript for stability, scalability, and easy maintenance</li>
    </ul>

    <!-- Premium Feature Cards -->
    <div style="display:flex;flex-direction:column;gap:25px;margin-top:40px;align-items:center;">
        
        <!-- Row 1 -->
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="email_integration.php" style="flex:1;min-width:200px;max-width:250px;display:flex;flex-direction:column;align-items:center;padding:20px;background:linear-gradient(135deg,#4a90e2,#357abd);color:#fff;border-radius:10px;text-decoration:none;box-shadow:0 4px 10px rgba(0,0,0,0.1);transition:transform 0.3s ease, box-shadow 0.3s ease;">
                <div style="font-size:40px;margin-bottom:10px;">📧</div>
                <strong style="font-size:18px;margin-bottom:6px;">Email Integration</strong>
                <span style="text-align:center;font-size:14px;opacity:0.9;">
                    Automate communication by sending appointment confirmations, lab results, and administrative updates directly to patient inboxes, reducing manual follow-up efforts.
                </span>
            </a>

            <a href="sms_integration.php" style="flex:1;min-width:200px;max-width:250px;display:flex;flex-direction:column;align-items:center;padding:20px;background:linear-gradient(135deg,#27ae60,#1e874b);color:#fff;border-radius:10px;text-decoration:none;box-shadow:0 4px 10px rgba(0,0,0,0.1);transition:transform 0.3s ease, box-shadow 0.3s ease;">
                <div style="font-size:40px;margin-bottom:10px;">📱</div>
                <strong style="font-size:18px;margin-bottom:6px;">SMS Integration</strong>
                <span style="text-align:center;font-size:14px;opacity:0.9;">
                    Deliver instant reminders and urgent updates to patients and staff via SMS, ensuring timely communication and improved appointment attendance rates.
                </span>
            </a>
        </div>

        <!-- Row 2 -->
        <div style="display:flex;gap:20px;justify-content:center;flex-wrap:wrap;">
            <a href="webcam_interface.php" style="flex:1;min-width:200px;max-width:250px;display:flex;flex-direction:column;align-items:center;padding:20px;background:linear-gradient(135deg,#e67e22,#ca6516);color:#fff;border-radius:10px;text-decoration:none;box-shadow:0 4px 10px rgba(0,0,0,0.1);transition:transform 0.3s ease, box-shadow 0.3s ease;">
                <div style="font-size:40px;margin-bottom:10px;">📷</div>
                <strong style="font-size:18px;margin-bottom:6px;">Webcam Interface</strong>
                <span style="text-align:center;font-size:14px;opacity:0.9;">
                    Capture and store high-quality ID photos of patients and staff securely, directly from within the system, improving identification accuracy and record integrity.
                </span>
            </a>

            <a href="accounting_export.php" style="flex:1;min-width:200px;max-width:250px;display:flex;flex-direction:column;align-items:center;padding:20px;background:linear-gradient(135deg,#8e44ad,#6d3187);color:#fff;border-radius:10px;text-decoration:none;box-shadow:0 4px 10px rgba(0,0,0,0.1);transition:transform 0.3s ease, box-shadow 0.3s ease;">
                <div style="font-size:40px;margin-bottom:10px;">📊</div>
                <strong style="font-size:18px;margin-bottom:6px;">Accounting Export</strong>
                <span style="text-align:center;font-size:14px;opacity:0.9;">
                    Generate detailed financial reports and export transaction records for audits, tax filings, and third-party accounting software integration with minimal effort.
                </span>
            </a>
        </div>
    </div>

    <script>
        // Hover animation
        document.querySelectorAll('a[href$=".php"]').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'scale(1.05)';
                card.style.boxShadow = '0 8px 20px rgba(0,0,0,0.2)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'scale(1)';
                card.style.boxShadow = '0 4px 10px rgba(0,0,0,0.1)';
            });
        });
    </script>
</section>

<?php include 'footer.php'; ?>
</body>
</html>
