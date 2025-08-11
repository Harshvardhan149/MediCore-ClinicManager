<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .hover-card {
            flex: 1 1 300px;
            max-width: 350px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15), 0 0 10px rgba(0,150,255,0.2);
        }
        .hover-btn {
            display: inline-block;
            padding: 10px 20px;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .hover-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body style="margin:0;font-family:'Segoe UI',Tahoma,sans-serif;background-color:#f7faff;color:#2c3e50;line-height:1.6;">

    <?php include('header.php'); ?>

    <section style="text-align:center;padding:70px 20px;background:linear-gradient(135deg,#e6f4ff,#f8fbff);box-shadow:inset 0 -1px 0 rgba(0,0,0,0.05);border-radius:0 0 30px 30px;">
        <h1 style="font-size:2.8em;color:#2c3e50;margin-bottom:15px;text-shadow:1px 1px 3px rgba(0,0,0,0.1);">
            Welcome to the Clinic Management System
        </h1>
        <p style="font-size:1.15em;max-width:700px;margin:0 auto 40px;color:#4a5568;">
            Designed to meet the needs of modern healthcare facilities, our platform offers an all-in-one solution for patient registration, appointment scheduling, and outpatient management. Built with a focus on accuracy, security, and ease of use, it ensures your clinic operates efficiently while maintaining high standards of patient care.
        </p>

        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:25px;max-width:1200px;margin:0 auto;">
            
            <!-- Patient Registration -->
            <div class="hover-card">
                <div style="padding:30px;text-align:center;">
                    <div style="font-size:50px;color:#007bff;margin-bottom:15px;">
                        <i class="fa fa-user-plus"></i>
                    </div>
                    <h3 style="font-weight:600;margin-bottom:10px;color:#007bff;">Patient<br>Registration</h3>
                    <p style="font-size:14px;color:#6c757d;margin-bottom:15px;">
                        Capture and securely store essential patient details including demographics, insurance coverage, and emergency contacts. This module streamlines onboarding, reduces paperwork, and ensures records are always up-to-date for accurate diagnosis and billing.
                    </p>
                    <a href="patient_form.html" class="hover-btn" style="background-color:#007bff;">Register Now</a>
                </div>
            </div>

            <!-- Appointment Scheduling -->
            <div class="hover-card">
                <div style="padding:30px;text-align:center;">
                    <div style="font-size:50px;color:#28a745;margin-bottom:15px;">
                        <i class="fa fa-calendar-check"></i>
                    </div>
                    <h3 style="font-weight:600;margin-bottom:10px;color:#28a745;">Appointment<br>Scheduling</h3>
                    <p style="font-size:14px;color:#6c757d;margin-bottom:15px;">
                        Easily allocate consultation slots, coordinate doctor availability, and send automated reminders to patients. The scheduling system minimizes wait times, optimizes resource usage, and supports both in-person and telehealth appointments.
                    </p>
                    <a href="appointment_submit.php" class="hover-btn" style="background-color:#28a745;">Schedule Now</a>
                </div>
            </div>

            <!-- Outpatient Management -->
            <div class="hover-card">
                <div style="padding:30px;text-align:center;">
                    <div style="font-size:50px;color:#ff9800;margin-bottom:15px;">
                        <i class="fa fa-hospital-user"></i>
                    </div>
                    <h3 style="font-weight:600;margin-bottom:10px;color:#ff9800;">Outpatient<br>Management</h3>
                    <p style="font-size:14px;color:#6c757d;margin-bottom:15px;">
                        Manage outpatient visits from check-in to billing, with integrated tracking for lab tests, prescriptions, and follow-ups. This feature ensures a seamless flow of information, enabling clinicians to provide better care with real-time access to patient histories.
                    </p>
                    <a href="outpatient_submit.php" class="hover-btn" style="background-color:#ff9800;">Manage Now</a>
                </div>
            </div>

        </div>
    </section>

    <?php include('footer.php'); ?>

</body>
</html>
