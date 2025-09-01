<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Deteksi Wajah Real-Time</title>
    <style>
        body {
            text-align: center;
            margin-top: 50px;
            font-family: Arial, sans-serif;
        }
        #video, #canvas {
            position: absolute;
            top: 0;
            left: 0;
        }
        h1 {
            color: #333;
        }
    </style>
    <!-- Ini yang menghubungkan ke face.js lewat Vite -->
    @vite('resources/js/app.js')
</head>
<body>
    <h1>🎥 Deteksi Wajah via Kamera</h1>
    <p>Silakan izinkan akses kamera...</p>

    <!-- Video untuk tampilan kamera -->
    <video id="video" width="720" height="540" autoplay muted></video>
    
    <!-- Canvas untuk gambar kotak wajah -->
    <canvas id="canvas" width="720" height="540"></canvas>
</body>
</html>