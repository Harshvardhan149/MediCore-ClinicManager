<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Outpatient Visit - Clinic Management System</title>
    <style>
        /* Scoped only to outpatient-page container */
        .outpatient-page {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background-color: #f5f8fa;
            margin: 40px auto;
            padding: 30px;
            max-width: 800px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .outpatient-page h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .outpatient-page form label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }

        .outpatient-page input[type="text"],
        .outpatient-page input[type="date"],
        .outpatient-page input[type="number"],
        .outpatient-page textarea,
        .outpatient-page select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .outpatient-page textarea {
            resize: vertical;
        }

        .outpatient-page .form-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 25px;
        }

        .outpatient-page .btn-submit {
            flex: 1;
            padding: 12px;
            background-color: #2a7ae2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .outpatient-page .btn-submit:hover {
            background-color: #1d5dbf;
        }

        .outpatient-page .btn-cancel {
            flex: 1;
            padding: 12px;
            background-color: #e74c3c;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        .outpatient-page .btn-cancel:hover {
            background-color: #c0392b;
        }

        @media (max-width: 600px) {
            .outpatient-page {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="outpatient-page">
  <h2>Outpatient Visit</h2>
  <form method="POST" action="outpatient_submit.php">
    
    <label for="patient_name">Patient Name:</label>
    <input type="text" id="patient_name" name="patient_name" required>

    <label for="doctor_name">Doctor Name:</label>
    <input type="text" id="doctor_name" name="doctor_name" required>

    <label for="visit_date">Visit Date:</label>
    <input type="date" id="visit_date" name="visit_date" required>

    <label for="symptoms">Symptoms:</label>
    <textarea id="symptoms" name="symptoms" rows="3" required></textarea>

    <label for="diagnosis">Diagnosis:</label>
    <textarea id="diagnosis" name="diagnosis" rows="3" required></textarea>

    <label for="treatment">Treatment:</label>
    <textarea id="treatment" name="treatment" rows="3" required></textarea>

    <label for="medicines">Medicines:</label>
    <input type="text" id="medicines" name="medicines" placeholder="Paracetamol, Ibuprofen">

    <label for="lab_required">Lab Test Required:</label>
    <select id="lab_required" name="lab_required" required>
      <option value="">-- Select --</option>
      <option value="Yes">Yes</option>
      <option value="No">No</option>
    </select>

    <label for="fee">Consultation Fee (AUD):</label>
    <input type="number" id="fee" name="fee" step="0.01" min="0" required>

    <div class="form-actions">
      <input type="submit" value="Submit Visit" class="btn-submit">
      <a href="index.php" class="btn-cancel">Cancel</a>
    </div>
  </form>
</div>

<?php include('footer.php'); ?>
</body>
</html>
