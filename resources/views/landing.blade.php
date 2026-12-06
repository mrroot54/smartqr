<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Leaf Restaurant</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .logo { font-size: 80px; margin-bottom: 10px; animation: float 3s ease-in-out infinite; }
        h1 { color: #14532d; font-size: 52px; margin: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.1); }
        p { color: #166534; font-size: 18px; margin-top: 10px; margin-bottom: 50px; }
        
        .btn {
            padding: 18px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 18px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            background: #14B8A6;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 8px 20px rgba(20, 184, 166, 0.4);
            background: #0D9488;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>

    <div class="logo">🌿</div>
    <h1>Green Leaf Restaurant</h1>
    <p>Smart Digital Menu & Management System</p>

    <a href="{{ route('login') }}" class="btn">
        <span>🔐</span> Admin / Staff Login
    </a>

</body>
</html>