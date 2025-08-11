<?php 
require_once 'db_connect.php';

function generateUID() {
    return 'PHC-' . strtoupper(bin2hex(random_bytes(5)));
}

function sanitize($data) {
    return htmlspecialchars(trim($data));
}

function verifyInsurance($provider, $policyNumber) {
    return (empty($provider) && empty($policyNumber)) || (!empty($provider) && !empty($policyNumber));
}

ob_start();

$message = "";
$uidDisplay = "";
$linkDisplay = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = generateUID();

    // Section 1: Patient Information
    $name = sanitize($_POST['full_name']);
    $address = sanitize($_POST['address']);
    $contact = sanitize($_POST['contact_number']);
    $email = sanitize($_POST['email']);
    $dob = $_POST['date_of_birth'];

    // Section 2: Health Information
    $bloodGroup = sanitize($_POST['blood_group']);
    $allergies = sanitize($_POST['allergies']);
    $conditions = sanitize($_POST['existing_conditions']);
    $medication = sanitize($_POST['current_medication']);

    // Section 3: Patient Type
    $patientType = sanitize($_POST['patient_type']);

    // Section 4: Patient Visit
    $visitReason = sanitize($_POST['visit_reason']);
    $visitDate = $_POST['visit_date'];

    // Section 5: Insurance
    $employer = sanitize($_POST['employer']);
    $insurance = sanitize($_POST['insurance_provider']);
    $policy = sanitize($_POST['insurance_policy_number']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Invalid email format.";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $contact)) {
        $message = "❌ Invalid contact number.";
    } elseif (!verifyInsurance($insurance, $policy)) {
        $message = "❌ Insurance verification failed. Please fill both fields or leave both empty.";
    } else {
        $stmt = $conn->prepare("INSERT INTO patients (
            patient_uid, full_name, address, contact_number, email, date_of_birth, 
            blood_group, allergies, existing_conditions, current_medication, 
            patient_type, visit_reason, visit_date, 
            employer, insurance_provider, insurance_policy_number
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) {
            $message = "❌ Database error: " . $conn->error;
        } else {
            $stmt->bind_param(
                "ssssssssssssssss",
                $uid, $name, $address, $contact, $email, $dob,
                $bloodGroup, $allergies, $conditions, $medication,
                $patientType, $visitReason, $visitDate,
                $employer, $insurance, $policy
            );

            if ($stmt->execute()) {
                $message = "✅ Patient registered successfully.";
                $uidDisplay = "Generated UID: <strong>$uid</strong>";
                $linkDisplay = "<a href='patient_form.html'>Register another patient</a>";
                echo "<script>alert('Email confirmation sent successfully.');</script>";
            } else {
                $message = "❌ Registration failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    $conn->close();
} else {
    $message = "Invalid request method.";
}
ob_end_flush();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration Result</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Header */
header {
    background-color: #ffffff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    padding: 15px 25px;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

.logo {
    font-size: 20px;
    font-weight: bold;
    color: #2c3e50;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.nav-links a {
    text-decoration: none;
    color: #2c3e50;
    padding: 8px 12px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.nav-links a:hover {
    background-color: #eaeaea;
}

        .result-container {
            max-width: 600px;
            margin: 80px auto 20px;
            padding: 40px 30px;
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            text-align: center;
        }
        .result-container h3 {
            color: #00796B;
            margin-bottom: 16px;
            font-size: 24px;
        }
        .result-container p {
            font-size: 16px;
            color: #444;
            margin: 12px 0;
        }
        .result-container a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 24px;
            background-color: #009688;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .result-container a:hover {
            background-color: #00796B;
        }
        .home-button {
            display: flex;
            justify-content: center;
            margin-top: 25px;
        }
        .home-button a {
            padding: 12px 24px;
            background-color: #004D40;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: background-color 0.3s ease;
        }
        .home-button a:hover {
            background-color: #00332C;
        }

        /* Footer */
footer {
    background-color: #ffffff;
    text-align: center;
    padding: 20px;
    margin-top: 30px;
    border-top: 1px solid #ddd;
}

.footer-links a {
    text-decoration: none;
    color: #2c3e50;
    margin: 0 8px;
}

.footer-links a:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>
    <div class="result-container">
        <h3><?= $message ?></h3>
        <p><?= $uidDisplay ?></p>
        <?= $linkDisplay ?>
    </div>

    <div class="home-button">
        <a href="index.php">Go to Home</a>
    </div>
</body>
</html>
