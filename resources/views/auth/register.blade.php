<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Food Delivery</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* 1. Body & Background Setup */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at center, #1e1e1e 0%, #121212 100%);
            background-size: cover;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #f5f6fa;
        }

        /* 2. The Main Card */
        .register-card {
            background: #1f1f1f;
            width: 100%;
            max-width: 420px;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin: 20px;
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #f1c40f, #f39c12);
        }

        /* 3. Logo & Titles */
        .brand-logo {
            font-size: 32px;
            font-weight: 800;
            color: #f1c40f;
            margin-bottom: 15px;
            letter-spacing: -1px;
        }

        h2 {
            margin: 0;
            color: #fff;
            font-size: 24px;
            font-weight: 600;
        }

        p {
            color: #888;
            margin-top: 8px;
            margin-bottom: 35px;
            font-size: 14px;
        }

        /* 4. Form Inputs */
        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #bbb;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 14px 16px;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 10px;
            box-sizing: border-box;
            font-family: inherit;
            color: #fff;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: #f1c40f;
            background: #333;
            box-shadow: 0 0 0 4px rgba(241, 196, 15, 0.1);
        }

        /* 5. Buttons */
        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f1c40f 0%, #f39c12 100%);
            color: #121212;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(241, 196, 15, 0.2);
            filter: brightness(1.1);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* 6. Footer Links */
        .footer-link {
            margin-top: 30px;
            font-size: 14px;
            color: #888;
        }
        a {
            color: #f1c40f;
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
            transition: 0.3s;
        }
        a:hover {
            color: #f39c12;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="brand-logo">🍔 TastyBytes</div>
        
        <div>
            <h2>Join the Club</h2>
            <p>Create your account today</p>
        </div>
        
        <div>
            <form action="{{ url('/register-post') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" id="name" placeholder="John Doe" required>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="example@mail.com" required>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Create a strong password" required>
                </div>

                <div>
                    <button type="submit" class="btn-register">Register Now</button>
                </div>
            </form>

            <div class="footer-link">
                <p>Already have an account? <a href="{{ url('/login') }}">Login here</a></p>
            </div>
        </div>
    </div>

</body>
</html>