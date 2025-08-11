<?php
require_once 'db_connect.php';

// Placeholder for real notification integration
function sendNotification($type, $recipientName) {
    // To integrate: SMTP, Twilio, Firebase, etc.
    return;
}

// Handle only POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name   = isset($_POST['patient_name']) ? htmlspecialchars(trim($_POST['patient_name'])) : '';
    $doctor_name    = isset($_POST['doctor_name']) ? htmlspecialchars(trim($_POST['doctor_name'])) : '';
    $date           = isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '';
    $time           = isset($_POST['appointment_time']) ? $_POST['appointment_time'] : '';
    $treatment      = isset($_POST['treatment_type']) ? htmlspecialchars(trim($_POST['treatment_type'])) : '';

    echo "<div class='container'>";

    if (empty($patient_name) || empty($doctor_name) || empty($date) || empty($time) || empty($treatment)) {
        echo "<p class='error'>❌ All fields are required to schedule an appointment.</p>";
    } else {
        $conflictSql = "SELECT id FROM appointments WHERE appointment_date = ? AND appointment_time = ? AND doctor_name = ?";
        $conflictStmt = $conn->prepare($conflictSql);
        $conflictStmt->bind_param("sss", $date, $time, $doctor_name);
        $conflictStmt->execute();
        $conflictResult = $conflictStmt->get_result();

        if ($conflictResult->num_rows > 0) {
            echo "<p class='error'>❌ This time slot is already booked for Dr. $doctor_name. Please choose a different time.</p>";
        } else {
            $insertSql = "INSERT INTO appointments (appointment_date, appointment_time, treatment_type, patient_name, doctor_name) VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertSql);
            $insertStmt->bind_param("sssss", $date, $time, $treatment, $patient_name, $doctor_name);

            if ($insertStmt->execute()) {
                echo "<p class='success'>✅ Appointment successfully scheduled for <strong>$patient_name</strong> with Dr. <strong>$doctor_name</strong> on <strong>$date</strong> at <strong>$time</strong>.</p>";
                sendNotification('email', $patient_name);
                sendNotification('sms', $patient_name);
            } else {
                echo "<p class='error'>❌ Scheduler error: {$insertStmt->error}</p>";
            }
            $insertStmt->close();
        }

        $conflictStmt->close();
    }

    echo "<a href='appointment_form.php' class='back-btn'>⬅ Back to Schedule</a>";
    echo "</div>";
    $conn->close();
} else {
    header('Location: appointment_form.php');
    exit;
}
?>

<!-- Updated CSS -->
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body, html {
    height: 100%;
    font-family: 'Segoe UI', sans-serif;
    background-color: #eef2f7;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Centered Container */
.container {
    max-width: 600px;
    width: 90%;
    padding: 25px;
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.success {
    color: #155724;
    background-color: #d4edda;
    padding: 14px;
    border-radius: 5px;
    border: 1px solid #c3e6cb;
    margin-bottom: 20px;
}

.error {
    color: #721c24;
    background-color: #f8d7da;
    padding: 14px;
    border-radius: 5px;
    border: 1px solid #f5c6cb;
    margin-bottom: 20px;
}

/* Back Button */
.back-btn {
    display: inline-block;
    padding: 10px 18px;
    background-color: #4a90e2;
    color: #fff;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    transition: background-color 0.3s ease;
}

.back-btn:hover {
    background-color: #3b7dc1;
}

/* Responsive */
@media (max-width: 600px) {
    .container {
        padding: 20px;
    }
}
</style>
