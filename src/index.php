<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>XKCD Subscribe</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(-45deg, #e0c3fc, #f9f3ff, #dcd6f7, #cbb4d4);
            background-size: 400% 400%;
            animation: gradient 10s ease infinite;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .box {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 300px;
            margin: 15px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #ba68c8;
            color: white;
            font-weight: bold;
        }
        .unsubscribe {
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <h1>🌈 Subscribe to XKCD Comics</h1>

    <div class="box">
        <form method="POST" action="verify_email.php">
            <label>Email:</label>
            <input type="email" name="email" required>
            <button type="submit">Send Code</button>
        </form>
    </div>

    <div class="box">
        <form method="POST" action="verify_email.php">
            <label>Verification Code:</label>
            <input type="text" name="verification_code" required maxlength="6">
            <button type="submit">Verify</button>
        </form>
    </div>

    <div class="unsubscribe">
        Want to unsubscribe? <a href="unsubscribe.php">Click here</a>
    </div>
</body>
</html>
<