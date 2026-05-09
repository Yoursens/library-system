<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aetheria Library | The Future of Knowledge</title>
    <!-- Google Fonts: Poppins & Playfair Display for a premium look -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #d4af37; /* Gold */
            --dark: #0a0a0c;
            --light: #f4f4f9;
            --accent: #1a1a2e;
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: var(--light);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* Cinematic Background Gradient */
        .bg-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, #1c1c3a 0%, #0a0a0c 100%);
            z-index: -1;
        }

        /* Navbar */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 25px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(10, 10, 12, 0.8);
            backdrop-filter: blur(10px);
            transition: var(--transition);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: 2px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: var(--light);
            text-decoration: none;
            font-weight: 300;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            opacity: 0.8;
        }

        .nav-links a:hover {
            color: var(--primary);
            opacity: 1;
            transform: translateY(-2px);
        }

        .login-btn {
            background: var(--primary);
            color: var(--dark) !important;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600 !important;
            opacity: 1 !important;
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
        }

        .login-btn:hover {
            background: #fff !important;
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.5);
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
            position: relative;
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            z-index: 1;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 8vw, 6rem);
            line-height: 1.1;
            margin-bottom: 20px;
            background: linear-gradient(to right, #fff, var(--primary), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: titleFade 2s ease-out;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            max-width: 600px;
            margin-bottom: 40px;
            opacity: 0;
            animation: subtitleFade 2s ease-out 0.5s forwards;
            color: #a0a0a0;
        }

        .cta-button {
            padding: 15px 40px;
            background: var(--primary);
            color: var(--dark);
            text-decoration: none;
            font-weight: 600;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: var(--transition);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.4);
            opacity: 0;
            animation: subtitleFade 2s ease-out 1s forwards;
        }

        .cta-button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.6);
            background: #fff;
        }

        /* Cinematic Image Transition Section */
        .cinematic-container {
            position: relative;
            height: 150vh; /* Extra height to allow for scroll transition */
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 10vh;
        }

        .cinematic-image-wrapper {
            position: sticky;
            top: 10vh;
            width: 80vw;
            max-width: 1000px;
            height: 60vh;
            transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            transform: translateX(0);
        }

        .cinematic-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.8), 0 0 0 1px rgba(212, 175, 55, 0.3);
            filter: grayscale(0.3) brightness(0.8);
            transition: all 0.8s ease;
        }

        .image-description {
            position: absolute;
            right: -300px;
            top: 0;
            width: 300px;
            opacity: 0;
            transition: all 0.8s ease;
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            text-align: left;
            font-size: 1.2rem;
            line-height: 1.6;
            font-style: italic;
        }

        /* State when scrolled */
        .cinematic-container.scrolled .cinematic-image-wrapper {
            transform: translateX(-30vw); /* Move to the left */
            width: 50vw;
        }

        .cinematic-container.scrolled .image-description {
            right: 20px;
            opacity: 1;
            transform: translateX(-20px);
        }

        .cinematic-container.scrolled .cinematic-image-wrapper img {
            filter: grayscale(0) brightness(1);
            box-shadow: -20px 20px 60px rgba(0,0,0,0.9);
        }

        /* Features Section */

        .features {
            padding: 100px 50px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: auto;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 55, 0.1);
            transition: var(--transition);
            cursor: pointer;
            text-align: center;
        }

        .feature-card:hover {
            background: rgba(255, 255, 255, 0.07);
            border-color: var(--primary);
            transform: translateY(-10px);
        }

        .feature-card h3 {
            font-family: 'Playfair Display', serif;
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #ccc;
            line-height: 1.6;
            font-weight: 300;
        }

        /* Animations */
        @keyframes titleFade {
            from { opacity: 0; transform: translateY(30px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        @keyframes subtitleFade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Floating shapes for cinematic feel */
        .shape {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            border-radius: 50%;
            opacity: 0.3;
            animation: drift 15s infinite alternate ease-in-out;
        }

        .shape-1 { width: 400px; height: 400px; background: var(--primary); top: -10%; left: -10%; }
        .shape-2 { width: 300px; height: 300px; background: #4b0082; bottom: 10%; right: -5%; animation-delay: 2s; }

        @keyframes drift {
            from { transform: translate(0, 0); }
            to { transform: translate(100px, 50px); }
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>

    <nav>
        <a href="#" class="logo">AETHERIA</a>
        <div class="nav-links">
            <a href="<?= base_url('books') ?>">Archives</a>
            <a href="<?= base_url('members') ?>">Society</a>
            <a href="<?= base_url('loans') ?>">Registry</a>
            <a href="<?= base_url('login') ?>" class="login-btn">Login</a>
        </div>
    </nav>

    <section class="hero">
        <h1 class="hero-title" data-aos="fade-up">The Sanctuary of<br>Infinite Wisdom</h1>
        <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="200">
            Step into Aetheria. A cinematic digital library designed for the modern scholar. Where timeless knowledge meets futuristic precision. Discover rare manuscripts, ancient scrolls, and contemporary insights all in one ethereal space.
        </p>
        <div style="display: flex; gap: 20px;" data-aos="zoom-in" data-aos-delay="400">
            <a href="<?= base_url('books') ?>" class="cta-button">Explore Archives</a>
            <a href="<?= base_url('members') ?>" class="cta-button" style="background: transparent; color: var(--primary); border: 1px solid var(--primary); box-shadow: none;">Join Society</a>
        </div>
    </section>

    <div class="cinematic-container" id="cinematicTrigger">
        <div class="cinematic-image-wrapper">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=80" alt="Aetheria Library Visual">
            <div class="image-description">
                <p>"Knowledge is the only light that never fades. In the heart of Aetheria, the whispers of a thousand years await those brave enough to seek the truth."</p>
            </div>
        </div>
    </div>

    <section class="features">

        <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
            <h3>Celestial Search</h3>
            <p>Locate any tome in seconds. Our advanced indexing system ensures that knowledge is never more than a click away.</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
            <h3>Elite Membership</h3>
            <p>Join an exclusive society of thinkers. Track your intellectual journey and curate your personal reading sanctuary.</p>
        </div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
            <h3>Instant Registry</h3>
            <p>Seamlessly borrow and return volumes with a futuristic registry system that manages the flow of wisdom.</p>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
        });

        // Scroll transition logic for the cinematic image
        window.addEventListener('scroll', () => {
            const trigger = document.getElementById('cinematicTrigger');
            const rect = trigger.getBoundingClientRect();

            // Trigger transition when the top of the container is near the top of the viewport
            if (rect.top < 200) {
                trigger.classList.add('scrolled');
            } else {
                trigger.classList.remove('scrolled');
            }
        });
    </script>

</body>
</html>
