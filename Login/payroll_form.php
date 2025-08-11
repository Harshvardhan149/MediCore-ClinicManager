<!DOCTYPE html>
<html>
<head>
    <title>Generate Salary</title>
</head>
<body style="margin:0; font-family:Arial, sans-serif; background:#f5f6f8;">

<div class="container" style="
    max-width:500px;
    margin:60px auto;
    background:#fff;
    padding:35px 30px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.06);
">
  <h2 style="
      font-size:24px;
      margin-bottom:20px;
      color:#2c3e50;
      text-align:center;
      font-weight:600;
  ">Generate Salary</h2>

  <form method="POST" action="payroll_generate.php" style="display:flex; flex-direction:column; gap:15px;">
    <label style="font-size:14px; color:#555;">Employee ID:</label>
    <input type="text" name="employee_id" required style="
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
    ">

    <label style="font-size:14px; color:#555;">Base Salary:</label>
    <input type="number" name="base_salary" required style="
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
    ">

    <label style="font-size:14px; color:#555;">Allowances:</label>
    <input type="number" name="allowances" required style="
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
    ">

    <label style="font-size:14px; color:#555;">Deductions:</label>
    <input type="number" name="deductions" required style="
        padding:10px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
    ">

    <input type="submit" value="Compute Salary" style="
        background:linear-gradient(135deg, #4a6572, #7d8fa3);
        color:#fff;
        border:none;
        border-radius:8px;
        padding:12px;
        font-size:15px;
        font-weight:600;
        cursor:pointer;
        transition:all 0.3s ease;
    " onmouseover="this.style.opacity='0.9';" onmouseout="this.style.opacity='1';">
  </form>

  <div style="text-align:center; margin-top:20px;">
    <a href="admin_dashboard.php" style="
        display:inline-block;
        background:#6c757d;
        color:#fff;
        padding:10px 16px;
        border-radius:8px;
        font-size:14px;
        text-decoration:none;
        transition:all 0.3s ease;
    " onmouseover="this.style.background='#5a6268';" onmouseout="this.style.background='#6c757d';">⬅ Back to Dashboard</a>
  </div>
</div>

</body>
</html>
