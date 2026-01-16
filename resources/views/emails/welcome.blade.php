<!DOCTYPE html>
<html>
<head>
    <title>Welcome to TastyBytes</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #1f1f1f;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .header h1 {
            color: #f1c40f;
            margin: 0;
        }
        .content {
            padding: 30px;
            color: #333333;
            line-height: 1.6;
        }
        .button {
            display: inline-block;
            background-color: #f1c40f;
            color: #2f3640;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #888888;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>TastyBytes 🍔</h1>
        </div>
        <div class="content">
            <h2>Hello, {{ $user->name }}!</h2>
            <p>Welcome to <strong>TastyBytes</strong>! We are thrilled to have you on board.</p>
            <p>Your account has been successfully created. You can now browse our delicious menu and order your favorite meals right to your doorstep.</p>
            
            <center>
                <a href="{{ url('/') }}" class="button">Order Now</a>
            </center>
            
            <p>If you have any questions, feel free to reply to this email.</p>
            <p>Happy Eating! 🍕</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} TastyBytes. All rights reserved.
        </div>
    </div>
</body>
</html>
