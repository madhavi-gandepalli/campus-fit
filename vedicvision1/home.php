<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CampusFit - Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            background: linear-gradient(90deg, #2c3e50, #3498db);
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.5);
        }

        .navbar a {
            color: white !important;
            font-weight: 600;
            margin-right: 15px;
            transition: 0.3s;
        }

        .navbar a:hover {
            color: #ffd700 !important;
        }

        /* Intro Section */
        .intro-section {
            text-align: center;
            padding: 100px 20px;
            color: white;
        }

        .intro-section h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .intro-section p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 30px;
            line-height: 1.6;
        }

        /* Buttons matching signup page */
        .btn-intro {
            background: white;
            color: #2c3e50;
            font-weight: bold;
            border-radius: 50px;
            padding: 12px 40px;
            margin: 10px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-intro:hover {
            transform: scale(1.05);
            background: #f0f0f0;
        }

        /* Card Sections like signup form */
        .section-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            margin: 40px auto;
            max-width: 1000px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: #333;
        }

        .section-card h2 {
            font-weight: 700;
            margin-bottom: 30px;
        }

        .section-card p {
            line-height: 1.6;
        }

        .benefits-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .benefit-card {
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            padding: 30px;
            border-radius: 20px;
            width: 250px;
            text-align: center;
            color: #fff;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .benefit-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
        }

        .benefit-card i {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .benefit-card h4 {
            margin-bottom: 15px;
            font-weight: 700;
        }

        .benefit-card p {
            font-size: 1rem;
        }

        @media (max-width:768px) {
            .intro-section h1 {
                font-size: 2.2rem;
            }

            .btn-intro {
                padding: 10px 30px;
            }

            .benefit-card {
                width: 90%;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">CampusFit</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#introduction">Introduction</a></li>
                    <li class="nav-item"><a class="nav-link" href="#benefits">Benefits</a></li>
                    <li class="nav-item"><a class="nav-link" href="vdocs.php">Sign Up</a></li>
                    <li class="nav-item"><a class="nav-link" href="vdocs.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Intro Section -->
    <section id="home" class="intro-section">
        <h1>Welcome to CampusFit</h1>
        <p>
            CampusFit connects beginners with expert fitness mentors. Personalized workouts, diet plans, real-time
            guidance,
            and a gamified experience keep you motivated and fit!
        </p>
        <div>
           <!-- <a href="vdocs.php" class="btn-intro">Sign Up</a> -->
            <a href="vdocs.php" class="btn-intro">Get Started</a>
        </div>
    </section>

    <!-- Extended About Section -->
    <section id="introduction" class="section-card container">
        <h2>About CampusFit</h2>
        <p>
            CampusFit is a comprehensive campus-wide fitness platform designed for students, beginners, and fitness
            enthusiasts.
            Our mission is to make fitness accessible, personalized, and engaging for everyone.
        </p>
        <p>
            We connect learners with experienced mentors, trainers, and advanced peers who guide them safely through
            their fitness journey.
            Whether you want to build muscle, lose weight, increase stamina, or improve sports performance, CampusFit
            provides the guidance you need.
        </p>
        <p>
            Unique to CampusFit, we utilize a Machine Learning-powered recommendation system to suggest personalized
            workout plans
            and mentor matches based on your fitness goals and current skill level. This ensures every session is
            optimized for results.
        </p>
        <p>
            Students can track their progress, monitor improvements, follow diet and nutrition plans, and learn injury
            prevention techniques.
            Gamification features like points, leaderboards, and rewards motivate users while building a supportive
            fitness community.
        </p>
        <p>
            With CampusFit, fitness is more than just workouts — it's a lifestyle. Join today to become part of a
            vibrant community,
            stay connected with peers, and achieve your fitness goals efficiently and safely.
        </p>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="section-card container">
        <h2>Why Choose CampusFit?</h2>
        <div class="benefits-row">
            <div class="benefit-card">
                <i class='bx bxs-dumbbell'></i>
                <h4>Personalized Workouts</h4>
                <p>Customized plans recommended based on your goals and skill level.</p>
            </div>
            <div class="benefit-card">
                <i class='bx bxs-user'></i>
                <h4>Expert Mentors</h4>
                <p>Book sessions online/offline with experienced trainers and peers.</p>
            </div>
            <div class="benefit-card">
                <i class='bx bxs-medal'></i>
                <h4>Gamified Experience</h4>
                <p>Award points, track progress, and climb leaderboards for motivation.</p>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>