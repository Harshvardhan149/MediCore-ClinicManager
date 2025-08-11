<?php include('header.php'); ?>

<div class="container appointment-page">
  <h2>Book Appointment</h2>
  <p>Please fill in the details below to schedule an appointment with the concerned doctor.</p>
  <form method="POST" action="appointment_submit.php" class="appointment-form">
    <label for="patient_name">Patient Name:</label>
    <input type="text" id="patient_name" name="patient_name" required>

    <label for="doctor_name">Doctor Name:</label>
    <input type="text" id="doctor_name" name="doctor_name" required>

    <label for="appointment_date">Appointment Date:</label>
    <input type="date" id="appointment_date" name="appointment_date" required>

    <label for="appointment_time">Appointment Time:</label>
    <input type="time" id="appointment_time" name="appointment_time" required>

    <label for="treatment_type">Treatment Type:</label>
    <input type="text" id="treatment_type" name="treatment_type" required>

    <input type="submit" value="Schedule">
    <a href="index.php" class="cancel-btn">Cancel</a>
  </form>
</div>

<?php include('footer.php'); ?>

<style>
  .appointment-page {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f7fa;
    color: #333;
    margin: 50px auto;
    padding: 30px 40px;
    max-width: 550px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  }

  .appointment-page h2 {
    text-align: center;
    margin-bottom: 10px;
    color: #2e4a62;
  }

  .appointment-page p {
    text-align: center;
    font-size: 14px;
    margin-bottom: 25px;
    color: #555;
  }

  .appointment-form {
    display: flex;
    flex-direction: column;
  }

  .appointment-form label {
    margin-bottom: 6px;
    font-weight: 500;
  }

  .appointment-form input[type="text"],
  .appointment-form input[type="date"],
  .appointment-form input[type="time"] {
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #cbd2d9;
    border-radius: 4px;
    background-color: #fdfdfd;
  }

  .appointment-form input[type="submit"] {
    padding: 10px;
    background-color: #b0cde4;
    color: #2e3f51;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
  }

  .appointment-form input[type="submit"]:hover {
    background-color: #9dbcd6;
  }

  .cancel-btn {
    display: inline-block;
    text-align: center;
    padding: 10px;
    background-color: #e4b0b0;
    color: #4a2e2e;
    border-radius: 4px;
    margin-top: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s ease;
  }

  .cancel-btn:hover {
    background-color: #d69b9b;
  }

  @media (max-width: 600px) {
    .appointment-page {
      margin: 30px 15px;
      padding: 20px;
    }

    .appointment-page h2 {
      font-size: 22px;
    }

    .appointment-form input[type="submit"],
    .cancel-btn {
      font-size: 16px;
    }
  }
</style>
