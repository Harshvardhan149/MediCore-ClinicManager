<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - Clinic Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            color: #2c3e50;
            margin: 0;
        }
        section.content {
            max-width: 800px;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(8px);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        h2 {
            font-size: 28px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input, textarea {
            padding: 12px;
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 8px;
            font-size: 16px;
            background-color: rgba(255,255,255,0.85);
        }
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        button {
            background: #2980b9;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #1f6a93;
        }
        .contact-info {
            margin-top: 30px;
        }
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            font-size: 16px;
        }
        .info-item span {
            font-size: 20px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<section class="content">
    <h2>Contact Us</h2>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo "<script>alert('Message sent successfully. Our team will get back to you shortly.');</script>";
    }
    ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit">Send Message</button>
    </form>
</section>

<?php include('footer.php'); ?>
</body>
</html>
