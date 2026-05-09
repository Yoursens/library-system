<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aetheria | Gateway to Knowledge</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #d4af37;
            --dark: #0a0a0c;
            --light: #f4f4f9;
            --accent: #1a1a2e;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: var(--light);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .bg-glow {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: radial-gradient(circle at 50% 50%, #1c1c3a 0%, #0a0a0c 100%);
            z-index: -1;
        }

        .login-container {
            display: flex;
            width: 1000px;
            height: 600px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            overflow: hidden;
            transition: var(--transition);
        }

        /* Left Side: Cinematic Image */
        .login-image {
            flex: 1;
            background: linear-gradient(rgba(10, 10, 12, 0.4), rgba(10, 10, 12, 0.4)),
                        url('https://images.unsplash.com/photo-1507842217343-583777eeeb2b?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            color: white;
        }

        .image-overlay-text {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            line-height: 1.2;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }

        .image-overlay-sub {
            font-weight: 300;
            opacity: 0.8;
            margin-top: 10px;
        }

        /* Right Side: Forms */
        .login-forms {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .tab-group {
            display: flex;
            gap: 10px;
            margin-bottom: 40px;
            background: rgba(0,0,0,0.3);
            padding: 5px;
            border-radius: 12px;
        }

        .tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            border-radius: 10px;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
        }

        .tab.active {
            background: var(--primary);
            color: var(--dark);
        }

        .form-wrapper {
            position: relative;
            height: 350px;
        }

        .form-content {
            position: absolute;
            width: 100%;
            transition: var(--transition);
            opacity: 0;
            transform: translateX(20px);
            pointer-events: none;
        }

        .form-content.active {
            opacity: 1;
            transform: translateX(0);
            pointer-events: all;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            margin-bottom: 25px;
            color: var(--primary);
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            color: #aaa;
        }

        .input-group input {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 8px;
            color: white;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255,255,255,0.1);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            color: var(--dark);
            font-weight: 600;
            text-transform: uppercase;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
            background: #fff;
        }

        .error-msg {
            color: #ff4d4d;
            font-size: 0.8rem;
            margin-top: 15px;
            text-align: center;
            display: none;
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>

    <div class="login-container" data-aos="zoom-in">
        <div class="login-image">
            <h1 class="image-overlay-text">Unlocking the <br>Secrets of Time.</h1>
            <p class="image-overlay-sub">Enter the Aetheria Sanctum</p>
        </div>

        <div class="login-forms">
            <div class="tab-group">
                <div class="tab active" onclick="switchTab('user')">User</div>
                <div class="tab" onclick="switchTab('admin')">Admin</div>
            </div>

            <div class="form-wrapper">
                <!-- User Form -->
                <div id="user-form" class="form-content active">
                    <h2>Member Access</h2>
                    <form action="<?= base_url('login/auth') ?>" method="POST">
                        <input type="hidden" name="role" value="user">
                        <div class="input-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="email@example.com" required>
                        </div>
                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-login">Enter Sanctuary</button>
                    </form>
                </div>

                <!-- Admin Form -->
                <div id="admin-form" class="form-content">
                    <h2>Curator Access</h2>
                    <form action="<?= base_url('login/auth') ?>" method="POST">
                        <input type="hidden" name="role" value="admin">
                        <div class="input-group">
                            <label>Admin Username</label>
                            <input type="text" name="username" placeholder="Admin ID" required>
                        </div>
                        <div class="input-group">
                            <label>Security Key</label>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-login">Open Vault</button>
                    </form>
                </div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="error-msg" style="display: block;"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();

        function switchTab(role) {
            const tabs = document.querySelectorAll('.tab');
            const forms = document.querySelectorAll('.form-content');

            tabs.forEach(tab => tab.classList.remove('active'));
            forms.forEach(form => form.classList.remove('active'));

            document.querySelector(`.tab[onclick="switchTab('${role}')"]`).classList.add('active');
            document.getElementById(`${role}-form`).classList.add('active');
        }
    </script>
</body>
</html>
