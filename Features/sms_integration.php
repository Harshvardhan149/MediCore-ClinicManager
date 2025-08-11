<!DOCTYPE html>
<html>
<head>
    <title>SMS Integration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .content {
            max-width: 600px;
            margin: 50px auto;
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            position: relative; /* for positioning button */
        }

        .content h2 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 15px;
            font-size: 26px;
        }

        .content p {
            color: #7f8c8d;
            font-size: 15px;
            text-align: center;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        form input[type="text"],
        form textarea {
            width: 100%;
            padding: 12px;
            font-size: 15px;
            border: 1px solid #ccd1d9;
            border-radius: 6px;
            resize: vertical;
            box-sizing: border-box;
        }

        form textarea {
            min-height: 100px;
        }

        form button {
            padding: 12px;
            font-size: 15px;
            background-color: #4a90e2;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form button:hover {
            background-color: #3b7dc3;
        }

        /* Back to features button */
        .back-features-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 8px 14px;
            background-color: #4a90e2;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .back-features-btn:hover {
            background-color: #3b7dc3;
        }
    </style>
</head>
<body>
<?php include('header.php'); ?>

<section class="content">
    <a href="features.php" class="back-features-btn">← Back to Features</a>
    <h2>SMS Integration</h2>
    <p>Use this form to send test SMS alerts through the hospital’s configured SMS service.</p>
    <form method="post">
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit" name="send_sms">Simulate SMS</button>
    </form>

    <?php
    if (isset($_POST['send_sms'])) {
        echo "<script>alert('SMS sent successfully');</script>";
    }
    ?>
</section>

<?php include('footer.php'); ?>
</body>
</html>
