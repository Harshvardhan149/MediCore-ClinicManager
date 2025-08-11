<!DOCTYPE html>
<html>
<head>
    <title>Web Camera Interface - Clinic Management System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        /* Content Card */
        .content {
            max-width: 600px;
            margin: 60px auto;
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            text-align: center;
            position: relative; /* for positioning button */
        }

        .content h2 {
            color: #2d3436;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .content p {
            font-size: 15px;
            color: #636e72;
            margin-bottom: 25px;
        }

        /* Webcam Styling */
        video#webcam {
            border: 3px solid #4a90e2;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background-color: #4a90e2;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #3b7dc3;
        }

        /* Captured Image */
        #snapshot {
            margin-top: 20px;
            border: 2px solid #ccc;
            border-radius: 8px;
            display: none;
        }

        /* Back to Features Button */
        .back-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #6c757d;
            color: white;
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 5px;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #5a6268;
        }
    </style>
    <script>
        function startCamera() {
            const video = document.getElementById('webcam');
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => {
                    video.srcObject = stream;
                })
                .catch(err => {
                    alert("Camera access denied or unavailable.");
                });
        }

        function captureImage() {
            const video = document.getElementById('webcam');
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            const snapshot = document.getElementById('snapshot');
            snapshot.src = canvas.toDataURL('image/png');
            snapshot.style.display = 'block';
        }
    </script>
</head>
<body onload="startCamera()">
<?php include('header.php'); ?>

<section class="content">
    <a href="features.php" class="back-btn">← Back to Features</a>
    <h2>Web Camera Interface</h2>
    <p>This module provides a basic web camera interface for capturing patient images or conducting virtual consultations.</p>
    
    <video id="webcam" width="320" height="240" autoplay></video>
    <br>
    <button class="btn" onclick="captureImage()">📸 Capture Image</button>
    <br>
    <img id="snapshot" width="320" height="240" alt="Captured Image">
</section>

<?php include('footer.php'); ?>
</body>
</html>
