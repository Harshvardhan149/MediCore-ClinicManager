<?php
if (isset($_POST['export'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=financial_data.csv');

    $output = fopen("php://output", "w");
    fputcsv($output, ['Date', 'Transaction', 'Amount', 'Type']);
    fputcsv($output, ['2025-08-01', 'Consultation Payment', '150', 'Credit']);
    fputcsv($output, ['2025-08-02', 'Medicine Purchase', '300', 'Debit']);
    fclose($output);
    exit;
}
?>

<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Accounting Export - Clinic Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: linear-gradient(135deg, #e0f2f1, #cfd9df);
            color: #2c3e50;
            margin: 0;
        }
        .export-container {
            max-width: 700px;
            margin: 60px auto;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(10px);
            padding: 40px 30px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            text-align: center;
        }
        h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }
        p {
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .export-btn {
            background: #27ae60;
            color: white;
            padding: 14px 26px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .export-btn:hover {
            background: #219150;
            transform: translateY(-2px);
        }
        .export-btn span {
            font-size: 20px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 18px;
            background: #2a7ae2;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .back-btn:hover {
            background: #1d5dbf;
        }
    </style>
</head>
<body>

<div class="export-container">
    <h2>Accounting Export</h2>
    <p>Download your clinic’s financial data in CSV format for reconciliation, compliance, and auditing purposes.</p>

    <form method="post">
        <button type="submit" name="export" class="export-btn">
            <span>📊</span> Export Financial Data (CSV)
        </button>
    </form>

    <a href="features.php" class="back-btn">← Back to Features</a>
</div>

<?php include('footer.php'); ?>
</body>
</html>
