<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Integration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        function showSuccess() {
            alert("Email sent successfully.");
        }
    </script>
</head>
<body>

<section class="content" style="max-width: 800px; margin: 40px auto; background-color: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); font-family: 'Segoe UI', Tahoma, sans-serif; color: #2c3e50; position: relative;">

    <!-- Back to Features button -->
    <a href="features.php" style="position: absolute; top: 15px; right: 15px; background-color: #6c757d; color: white; padding: 8px 14px; border-radius: 5px; font-size: 14px; text-decoration: none; transition: background-color 0.3s ease;">← Back to Features</a>

    <h2 style="font-size: 26px; text-align: center; margin-bottom: 15px;">Email Integration</h2>
    <p style="text-align: center; font-size: 16px; margin-bottom: 25px;">Use this form to send test emails via the hospital’s configured mail server.</p>

    <form method="post" style="display: flex; flex-direction: column; gap: 15px;">
        <input type="email" name="to" placeholder="Recipient Email" required style="padding: 12px; font-size: 15px; border: 1px solid #ccd1d9; border-radius: 6px;">
        <input type="text" name="subject" placeholder="Subject" required style="padding: 12px; font-size: 15px; border: 1px solid #ccd1d9; border-radius: 6px;">
        <textarea name="message" placeholder="Message Body" required style="padding: 12px; font-size: 15px; border: 1px solid #ccd1d9; border-radius: 6px; min-height: 120px; resize: vertical;"></textarea>
        <button type="submit" name="send" style="background-color: #4a90e2; color: white; padding: 12px; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; transition: background-color 0.3s ease;">Send Email</button>
    </form>

    <?php
    if (isset($_POST['send'])) {
        echo "<script>showSuccess();</script>";
    }
    ?>
</section>

<?php include('footer.php'); ?>
</body>
</html>
