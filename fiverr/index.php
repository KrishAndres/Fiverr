<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root {
            --primary-color: #1dbf73;
            --secondary-color: #00732e;
            --accent-color: #ff7640;
            --dark-color: #404145;
            --light-gray: #f7f7f7;
            --white: #ffffff;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
        }

        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .hero-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            margin: 2rem 1rem;
            border-radius: 20px;
            padding: 3rem 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            text-align: center;
        }

        .hero-title {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            color: var(--dark-color);
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.8;
        }

        .role-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 2rem;
            position: relative;
        }

        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .role-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .card-image-wrapper {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .role-card:hover .card-image {
            transform: scale(1.05);
        }

        .card-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255,255,255,0.9);
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .client-icon {
            color: var(--primary-color);
        }

        .freelancer-icon {
            color: var(--accent-color);
        }

        .card-content {
            padding: 2rem;
        }

        .card-title {
            color: var(--dark-color);
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .card-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .cta-button {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .client-button {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }

        .freelancer-button {
            background: linear-gradient(135deg, var(--accent-color), #e55a2b);
            color: white;
        }

        .cta-button:hover {
            color: white;
            text-decoration: none;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .features-section {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 2rem;
            margin: 2rem 1rem;
            text-align: center;
            display: none; /* Hide this section since features are now in hero */
        }

        .feature-item {
            color: var(--dark-color);
            margin-bottom: 1rem;
            padding: 1rem;
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
            display: block;
        }

        .feature-item h5 {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-color);
        }

        .feature-item p {
            color: #666;
            margin-bottom: 0;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-section {
                margin: 1rem 0.5rem;
                padding: 2rem 1rem;
            }
            
            .card-content {
                padding: 1.5rem;
            }
        }

        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .shape:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .shape:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
    </style>
</head>
<body>
    <!-- Floating Background Shapes -->
    <div class="floating-shapes">
        <i class="fas fa-circle shape" style="font-size: 50px; color: var(--primary-color);"></i>
        <i class="fas fa-square shape" style="font-size: 40px; color: var(--accent-color);"></i>
        <i class="fas fa-triangle shape" style="font-size: 45px; color: var(--secondary-color);"></i>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-briefcase mr-2"></i>
                Fiverr Clone
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ml-auto">
                    <a class="nav-link text-white" href="#about">About</a>
                    <a class="nav-link text-white" href="#services">Services</a>
                    <a class="nav-link text-white" href="#contact">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <!-- Hero Section -->
        <div class="hero-section">
            <h1 class="hero-title">Welcome to Your Freelance Journey</h1>
            <p class="hero-subtitle">Connect talented professionals with amazing opportunities</p>
            
            <!-- Features Section -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="feature-item text-center">
                        <i class="fas fa-users feature-icon"></i>
                        <h5>Connect Globally</h5>
                        <p>Join thousands of professionals worldwide</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="feature-item text-center">
                        <i class="fas fa-shield-alt feature-icon"></i>
                        <h5>Secure Platform</h5>
                        <p>Protected transactions and verified users</p>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="feature-item text-center">
                        <i class="fas fa-clock feature-icon"></i>
                        <h5>24/7 Support</h5>
                        <p>Round-the-clock assistance for all users</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Role Selection Cards -->
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="role-card">
                        <div class="card-image-wrapper">
                            <img src="https://i.pinimg.com/1200x/12/11/e1/1211e16d1923e2c37f83a653c52188be.jpg" 
                                 alt="Hire Talent" class="card-image">
                            <div class="card-icon">
                                <i class="fas fa-search client-icon"></i>
                            </div>
                        </div>
                        <div class="card-content">
                            <h2 class="card-title">
                                <i class="fas fa-user-tie mr-2" style="color: var(--primary-color);"></i>
                                Looking for Talent?
                            </h2>
                            <p class="card-description">
                                Find skilled professionals who can bring your projects to life. From content creators to developers, 
                                discover experts who understand your vision and deliver exceptional results that exceed expectations.
                            </p>
                            <div class="text-center">
                                <a href="client/login.php" class="cta-button client-button">
                                    <i class="fas fa-arrow-right mr-2"></i>
                                    Start as Client
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="role-card">
                        <div class="card-image-wrapper">
                            <img src="https://i.pinimg.com/1200x/7c/60/05/7c6005347a471c2b237ecb28181084fb.jpg" 
                                 alt="Find Work" class="card-image">
                            <div class="card-icon">
                                <i class="fas fa-laptop-code freelancer-icon"></i>
                            </div>
                        </div>
                        <div class="card-content">
                            <h2 class="card-title">
                                <i class="fas fa-rocket mr-2" style="color: var(--accent-color);"></i>
                                Ready to Work?
                            </h2>
                            <p class="card-description">
                                Showcase your skills and connect with clients worldwide. Build your reputation, grow your business, 
                                and turn your expertise into a thriving freelance career with unlimited potential.
                            </p>
                            <div class="text-center">
                                <a href="freelancer/login.php" class="cta-button freelancer-button">
                                    <i class="fas fa-arrow-right mr-2"></i>
                                    Start as Freelancer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>