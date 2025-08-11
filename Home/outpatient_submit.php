<!DOCTYPE html>
<html>
<head>
    <title>Outpatient Visit Submission</title>
    <style>
        /* Scoped styles for submission page */
        .submission-container {
            font-family: "Segoe UI", Tahoma, sans-serif;
            max-width: 700px;
            margin: 60px auto;
            padding: 25px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.08);
            text-align: center;
        }

        .submission-container p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .submission-container p.success {
            color: #2e7d32;
            font-weight: bold;
        }

        .submission-container p.error {
            color: #c62828;
            font-weight: bold;
        }

        .submission-container a.back-btn {
            display: inline-block;
            padding: 10px 18px;
            background-color: #2a7ae2;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .submission-container a.back-btn:hover {
            background-color: #1d5dbf;
        }
    </style>
</head>
<body>

<section class="submission-container">
<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pname     = htmlspecialchars(trim($_POST['patient_name']));
    $dname     = htmlspecialchars(trim($_POST['doctor_name']));
    $vdate     = $_POST['visit_date'];
    $symptoms  = htmlspecialchars(trim($_POST['symptoms']));
    $diagnosis = htmlspecialchars(trim($_POST['diagnosis']));
    $treatment = htmlspecialchars(trim($_POST['treatment']));
    $medicines = htmlspecialchars(trim($_POST['medicines']));
    $lab       = $_POST['lab_required'];
    $fee       = floatval($_POST['fee']);

    $stmt = $conn->prepare("INSERT INTO outpatient (patient_name, doctor_name, visit_date, symptoms, diagnosis, treatment, medicines, lab_required)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $pname, $dname, $vdate, $symptoms, $diagnosis, $treatment, $medicines, $lab);

    if ($stmt->execute()) {
        $visit_id = $stmt->insert_id;

        $stmt2 = $conn->prepare("INSERT INTO outpatient_billing (visit_id, patient_name, doctor_name, amount, status)
                                 VALUES (?, ?, ?, ?, 'Unpaid')");
        $stmt2->bind_param("issd", $visit_id, $pname, $dname, $fee);
        $stmt2->execute();
        $stmt2->close();

        echo "<p class='success'>✅ Visit and billing recorded successfully.</p>";
    } else {
        echo "<p class='error'>❌ Failed to record outpatient visit: {$stmt->error}</p>";
    }

    $stmt->close();
    $conn->close();
} else {
    header('Location: outpatient_form.php');
    exit;
}
?>
    <a href="outpatient_form.php" class="back-btn">← Back to Outpatient Form</a>
</section>

</body>
</html>
