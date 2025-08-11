<div class="container" style="max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; font-family: Arial, sans-serif; background-color: #f9f9f9;">
  <h2 style="text-align: center; color: #333;">Payroll Summary</h2>
  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $empId = $_POST['employee_id'];
      $base = $_POST['base_salary'];
      $allow = $_POST['allowances'];
      $deduct = $_POST['deductions'];
      $net = $base + $allow - $deduct;

      echo "<p>Employee ID: <strong>$empId</strong></p>";
      echo "<p>Base Salary: ₹$base</p>";
      echo "<p>Allowances: ₹$allow</p>";
      echo "<p>Deductions: ₹$deduct</p>";
      echo "<hr>";
      echo "<h3 style='color: green;'>Net Salary: ₹$net</h3>";
      echo "<br><a href='payroll_form.php' style='display: inline-block; padding: 8px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;'>Back to Form</a>";
  } else {
      echo "<p style='color: red;'>Invalid Request</p>";
      echo "<br><a href='payroll_form.php' style='display: inline-block; padding: 8px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 4px;'>Back to Form</a>";
  }
  ?>
</div>
