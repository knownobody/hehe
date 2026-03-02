<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Multimedia</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
        }

        /* Fullscreen video */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .video-background video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Overlay container */
        .overlay-content {
            position: relative;
            z-index: 1;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            pointer-events: none; /* biar tidak menghalangi klik di video */
        }

        .overlay-content h1, .overlay-content p {
            opacity: 0;
            animation: fadeText 5s ease forwards;
        }

        .overlay-content h1 {
            font-size: 3em;
            margin-bottom: 20px;
            animation-delay: 0.5s;
        }

        .overlay-content p {
            font-size: 1.5em;
            animation-delay: 1.5s;
        }

        @keyframes fadeText {
            0% { opacity: 0; transform: translateY(20px); }
            10% { opacity: 1; transform: translateY(0); }
            80% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(-20px); }
        }

        @media (max-width: 768px) {
            .overlay-content h1 {
                font-size: 2em;
            }
            .overlay-content p {
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <div class="video-background">
        <video autoplay muted loop>
            <source src="profiloneska.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <!-- Overlay Content -->
    <div class="overlay-content">
        <h1>Profil Oneska</h1>
        <p>Welcome to our multimedia showcase</p>
    </div>
</body>
</html>