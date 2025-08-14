<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CampusFit - Injury Prevention</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f9fbff;
        color: #1d1d1f;
    }

    /* Navbar */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 40px;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .navbar-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .logo {
        font-weight: bold;
        font-size: 20px;
        color: #007aff;
    }
    .navbar-links a {
        text-decoration: none;
        color: #333;
        margin: 0 10px;
        font-weight: 500;
    }
    .navbar-buttons button {
        padding: 8px 15px;
        border-radius: 8px;
        border: none;
        font-weight: bold;
        cursor: pointer;
    }
    .safety-btn {
        background: #e0f0ff;
        color: #007aff;
    }
    .join-btn {
        background: linear-gradient(90deg, #6b73ff, #000dff);
        color: white;
    }

    /* Page Heading */
    .page-header {
        text-align: center;
        padding: 30px 20px;
    }
    .page-header h1 {
        font-size: 28px;
        margin-bottom: 10px;
    }
    .page-header p {
        color: #555;
        max-width: 600px;
        margin: auto;
    }


    /* Cards Section */
    .cards-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        padding: 30px 50px;
    }
    .card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .card h3 {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 18px;
        margin-bottom: 10px;
    }
    .card ul {
        list-style: none;
        padding: 0;
    }
    .card ul li {
        margin-bottom: 8px;
        color: #333;
    }
    .card ul li::before {
        content: "●";
        color: #22c55e;
        font-weight: bold;
        display: inline-block;
        width: 1em;
        margin-left: -1em;
    }
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="navbar-left">
        <div class="logo">🏋 CampusFit</div>
        <div class="navbar-links">
            <a href="home1.php">Home</a>
            <a href="findmentor.php">Find Mentors</a>
            <a href="webcam.php">AI couch</a>
            <a href="leaderboard1.php">Leaderboard</a>
            <a href="diets.php">Diet Plans</a>
        </div>
    </div>
    <div class="navbar-buttons">
        
    </div>
</div>

<!-- Page Header -->
<div class="page-header">
    <h1>🛡 Injury Prevention & Safety</h1>
    <p>Stay safe, train smart, and prevent injuries with proper techniques and knowledge</p>
</div>

<!-- Cards -->
<div class="cards-container">
    <div class="card">
        <h3>🛡 Listen to Your Body</h3>
        <p>Pain is your body's warning system. Don't ignore it.</p>
        <ul>
            <li>Distinguish between discomfort and pain</li>
            <li>Take rest days when needed</li>
            <li>Don't exercise through sharp or persistent pain</li>
            <li>Consult healthcare providers for concerning symptoms</li>
        </ul>
    </div>
    <div class="card">
        <h3>🛡 Progress Gradually</h3>
        <p>Sudden increases in intensity often lead to injury.</p>
        <ul>
            <li>Follow the 10% rule - increase by no more than 10% weekly</li>
            <li>Master form before adding weight</li>
            <li>Allow adaptation time between progressions</li>
            <li>Be patient with your fitness journey</li>
        </ul>
    </div>
    <div class="card">
        <h3>🛡 Proper Form First</h3>
        <p>Quality movement patterns prevent injury and improve results.</p>
        <ul>
            <li>Learn from qualified instructors</li>
            <li>Use mirrors to check form</li>
            <li>Start with bodyweight movements</li>
            <li>Record yourself to analyze technique</li>
        </ul>
    </div>
    <div class="card">
        <h3>🛡 Recovery is Key</h3>
        <p>Rest and recovery are when your body adapts and grows stronger.</p>
        <ul>
            <li>Get 7-9 hours of quality sleep</li>
            <li>Include rest days in your routine</li>
            <li>Stay hydrated throughout the day</li>
            <li>Eat adequate protein for muscle repair</li>
        </ul>
    </div>
</div>

<script>
    // Tab switching functionality (basic)
    const tabs = document.querySelectorAll(".tab");
    tabs.forEach(tab => {
        tab.addEventListener("click", () => {
            tabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");
            // You can add content switching here if needed
        });
    });
</script>

</body>
</html>


