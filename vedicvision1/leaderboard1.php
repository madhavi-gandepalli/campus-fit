<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mentor Leaderboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f7f9fc;
        margin: 0;
        padding: 0;
    }
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 40px;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    header h2 {
        color: #333;
    }
    nav a {
        margin: 0 15px;
        text-decoration: none;
        color: #333;
        font-weight: 500;
    }
    nav a.active {
        color: #0066ff;
    }
    .top-cards {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 40px;
        flex-wrap: wrap;
    }
    .mentor-card {
        background: white;
        padding: 20px;
        border-radius: 15px;
        width: 250px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 2px solid transparent;
        position: relative;
    }
    .mentor-card.gold {
        border-color: gold;
    }
    .mentor-card.silver {
        border-color: silver;
    }
    .mentor-card.bronze {
        border-color: #cd7f32;
    }
    .mentor-card img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
    }
    .mentor-card h3 {
        margin: 5px 0;
        font-size: 18px;
        color: #222;
    }
    .mentor-card p {
        color: #0066ff;
        font-size: 14px;
        margin: 2px 0 10px;
    }
    .mentor-card .points {
        font-weight: bold;
        color: #444;
        margin-bottom: 10px;
    }
    .badge {
        display: inline-block;
        background: #e6e9f2;
        color: #444;
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 8px;
        margin: 2px;
    }
    .leaderboard-table {
        max-width: 900px;
        margin: 50px auto;
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #eee;
    }
    th {
        background: #f4f6fb;
        font-weight: 600;
    }
</style>
</head>
<body>

<!-- Top Mentors -->
<h1 class="text-4xl font-bold text-slate-900 mb-4 flex items-center justify-center">
          <center>Mentor Leaderboard</center>
        </h1>
<div class="top-cards">
    <div class="mentor-card silver">
        <img src="https://i.pravatar.cc/80?img=11" alt="Sarah Chen">
        <h3>Sarah Chen</h3>
        <p>Strength Training</p>
        <div class="points">🏆 1250 pts</div>
        <span class="badge">Top Mentor</span>
        <span class="badge">Expert Trainer</span>
    </div>
    <div class="mentor-card gold">
        <img src="https://i.pravatar.cc/80?img=12" alt="David Kim">
        <h3>David Kim</h3>
        <p>Bodybuilding</p>
        <div class="points">🏆 1400 pts</div>
        <span class="badge">Pro Athlete</span>
        <span class="badge">Nutrition Expert</span>
    </div>
    <div class="mentor-card bronze">
        <img src="https://i.pravatar.cc/80?img=13" alt="Emily Rodriguez">
        <h3>Emily Rodriguez</h3>
        <p>Yoga & Flexibility</p>
        <div class="points">🏆 1100 pts</div>
        <span class="badge">Mindfulness Master</span>
        <span class="badge">Certified Instructor</span>
    </div>
</div>

<!-- Complete Rankings Table -->
<div class="leaderboard-table">
    <h2>Complete Rankings</h2>
    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Mentor</th>
                <th>Points</th>
                <th>Rating</th>
                <th>Sessions</th>
                <th>Students</th>
                <th>Growth</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>David Kim</td>
                <td>1400</td>
                <td>⭐⭐⭐⭐⭐</td>
                <td>200</td>
                <td>150</td>
                <td>+15%</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Sarah Chen</td>
                <td>1250</td>
                <td>⭐⭐⭐⭐</td>
                <td>180</td>
                <td>130</td>
                <td>+12%</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Emily Rodriguez</td>
                <td>1100</td>
                <td>⭐⭐⭐⭐</td>
                <td>170</td>
                <td>120</td>
                <td>+10%</td>
            </tr>
        </tbody>
    </table>
</div>

</body>
</html>
