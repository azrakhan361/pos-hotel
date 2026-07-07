<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Royal Grand Hotel POS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}

        body{font-family:'Inter',sans-serif;min-height:100vh;background:#000;display:flex;}

        .login-left{width:50%;background:#000;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:60px;position:relative;overflow:hidden;}

        .login-left::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(ellipse at center,rgba(201,162,39,0.08) 0%,transparent 60%);pointer-events:none;}

        .brand-logo{text-align:center;margin-bottom:60px;}

        .brand-logo .crown{font-size:64px;color:#c9a227;display:block;margin-bottom:16px;}

        .brand-logo h1{color:#fff;font-size:32px;font-weight:800;letter-spacing:2px;text-transform:uppercase;line-height:1.2;}

        .brand-logo p{color:#c9a227;font-size:12px;font-weight:600;letter-spacing:4px;text-transform:uppercase;margin-top:8px;}

        .login-features{display:flex;flex-direction:column;gap:20px;width:100%;max-width:320px;}

        .feature-item{display:flex;align-items:center;gap:16px;color:#888;}

        .feature-item i{width:40px;height:40px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#c9a227;font-size:16px;flex-shrink:0;}

        .feature-item span{font-size:14px;font-weight:500;}

        .login-right{width:50%;background:#fff;display:flex;align-items:center;justify-content:center;padding:60px;}

        .login-box{width:100%;max-width:400px;}

        .login-box h2{font-size:28px;font-weight:800;color:#000;margin-bottom:8px;}

        .login-box p{color:#888;font-size:14px;margin-bottom:36px;}

        .form-group{margin-bottom:20px;}

        .form-label{display:block;font-size:13px;font-weight:700;color:#000;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;}

        .input-wrap{position:relative;}

        .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#aaa;font-size:15px;}

        .form-control{width:100%;padding:13px 14px 13px 42px;border:2px solid #e5e5e5;border-radius:10px;font-size:14px;font-family:'Inter',sans-serif;color:#000;background:#f8f8f8;transition:all 0.2s;}

        .form-control:focus{outline:none;border-color:#000;background:#fff;box-shadow:0 0 0 4px rgba(0,0,0,0.06);}

        .btn-login{width:100%;padding:14px;background:#000;color:#fff;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.2s;font-family:'Inter',sans-serif;letter-spacing:0.5px;margin-top:8px;}

        .btn-login:hover{background:#222;transform:translateY(-1px);box-shadow:0 4px 16px rgba(0,0,0,0.2);}

        .error-msg{background:#fff0f0;border:1px solid #ffcccc;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#dc3545;}

        .remember-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;}

        .remember-row label{display:flex;align-items:center;gap:8px;font-size:14px;color:#555;cursor:pointer;}

        .remember-row input[type=checkbox]{width:16px;height:16px;accent-color:#000;}

        @media(max-width:768px){.login-left{display:none;}.login-right{width:100%;}}
        
    </style>
</head>
<body>
    <div class="login-left">
        <div class="brand-logo">
            <span class="crown">&#9813;</span>
            <h1>Royal Grand<br>Hotel</h1>
            <p>POS Management System</p>
        </div>
        <div class="login-features">
            <div class="feature-item"><i class="fas fa-cash-register"></i><span>Fast POS Billing System</span></div>
            <div class="feature-item"><i class="fas fa-receipt"></i><span>Instant Receipt & KOT Generation</span></div>
            <div class="feature-item"><i class="fas fa-chart-bar"></i><span>Real-time Sales Reports</span></div>
            <div class="feature-item"><i class="fas fa-chair"></i><span>Table & Order Management</span></div>
        </div>
    </div>
    <div class="login-right">
        <div class="login-box">
            <h2>Welcome Back</h2>
            <p>Sign in to manage your hotel POS</p>
            @if($errors->any())
                <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" class="form-control" placeholder="admin@royalgrand.com" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="remember-row">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                </div>
                <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> &nbsp;Sign In</button>
            </form>
        </div>
    </div>
</body>
</html>
