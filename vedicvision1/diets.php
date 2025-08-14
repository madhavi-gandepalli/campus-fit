<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nutrition & Diet Plans</title>
<style>
/* ===== style.css ===== */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background-color: #f9fbfd;
    color: #333;
    text-align: center;
}

header {
    padding: 20px;
}

header h1 {
    font-size: 28px;
    color: #1b1b1b;
}

header p {
    color: #666;
}

.tabs {
    display: flex;
    justify-content: center;
    background-color: white;
    padding: 10px;
    gap: 10px;
}

.tab-btn {
    padding: 10px 20px;
    border: none;
    background-color: #eaeaea;
    cursor: pointer;
    border-radius: 6px;
    font-weight: bold;
}

.tab-btn.active {
    background-color: #00a859;
    color: white;
}

.tab-content {
    display: none;
    padding: 20px;
}

.tab-content.active {
    display: block;
}

.goals {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin: 20px;
    flex-wrap: wrap;
}

.goal-card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    font-size: 24px;
    font-weight: bold;
    min-width: 120px;
}

.goal-card span {
    display: block;
    font-size: 14px;
    color: #555;
    margin-top: 5px;
}

.green { background-color: #e8f8ee; color: #00a859; }
.blue { background-color: #eaf3ff; color: #0077ff; }
.orange { background-color: #fff3e6; color: #ff6600; }
.purple { background-color: #f4eaff; color: #8000ff; }

.meals {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin: 20px;
}

.meal-card {
    background: white;
    padding: 15px;
    border-radius: 10px;
    width: 250px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.meal-card h3 {
    color: #00a859;
}

.meal-card p {
    margin: 5px 0;
}

.meal-card .calories {
    font-weight: bold;
    color: #00a859;
}

button {
    background-color: #00a859;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background-color: #008a49;
}

/* Calorie Calculator Form */
.calculator-form {
    background: white;
    padding: 20px;
    max-width: 500px;
    margin: auto;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.form-row {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

input, select {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.calculate-btn {
    background: linear-gradient(to right, #00a859, #0077ff);
    width: 100%;
    font-size: 16px;
    padding: 12px;
    border-radius: 8px;
}

.result {
    font-weight: bold;
    color: #333;
    margin-top: 15px;
}

/* Supplements */
.supplements {
    padding: 20px;
    background: #fdf6ec;
}

.supplements h2 {
    color: #5b4636;
    text-align: center;
    margin-bottom: 15px;
}

.supplements p {
    text-align: center;
    margin-bottom: 30px;
    color: #7a5c4f;
}

.supplements .container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
}

.supplements .card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    width: 250px;
    text-align: center;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.supplements .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.12);
}

.supplements h3 {
    color: #4e3620;
}

.supplements h4 {
    margin-top: 10px;
    color: #6b4e3d;
}

.supplements .learn-more {
    display: inline-block;
    margin-top: 10px;
    padding: 8px 12px;
    background: #ffb347;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    transition: background 0.2s;
}

.supplements .learn-more:hover {
    background: #ff9933;
}

/* ===== nutrition.css ===== */
.container {
    display: flex;
    justify-content: center;
    gap: 20px;
    padding: 30px;
    flex-wrap: wrap;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    width: 300px;
}

.card h3 {
    margin-top: 0;
    font-size: 18px;
    color: #111;
}

.card p {
    color: #555;
}

.card h4 {
    margin-top: 15px;
    margin-bottom: 8px;
    font-size: 14px;
    color: #111;
}

.tags {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.tag {
    background-color: #bbf7d0;
    color: #065f46;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 13px;
}

.time {
    margin-top: 10px;
    font-size: 13px;
    color: #555;
}

/* Supplement Guide Styles */
.supplement-container {
    max-width: 1000px;
    margin: 40px auto;
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.supplement-title {
    text-align: center;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 5px;
}

.supplement-subtitle {
    text-align: center;
    font-size: 14px;
    color: gray;
    margin-bottom: 30px;
}

.supplement-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.supplement-card {
    background-color: #fff;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.supplement-card h2 {
    font-size: 18px;
    margin: 0;
}

.supplement-card p {
    margin: 5px 0;
    color: #666;
}

.supplement-label {
    font-weight: bold;
    color: black;
}

.learn-btn {
    display: block;
    width: 100%;
    padding: 10px;
    text-align: center;
    border: 1px solid green;
    border-radius: 5px;
    color: green;
    text-decoration: none;
    font-weight: bold;
    margin-top: 15px;
    transition: 0.3s;
}

.learn-btn:hover {
    background-color: green;
    color: white;
}
</style>
</head>
<body>

<header>
    <h1>🥗 Nutrition & Diet Plans</h1>
    <p>Fuel your fitness journey with personalized meal plans and nutrition guidance</p>
</header>

<nav class="tabs">
    <button class="tab-btn active" onclick="showTab(event, 'meal-plans')">Meal Plans</button>
    <button class="tab-btn" onclick="showTab(event, 'calorie-calculator')">Calorie Calculator</button>
    <button class="tab-btn" onclick="showTab(event, 'nutrition-tips')">Nutrition Tips</button>
    <button class="tab-btn" onclick="showTab(event, 'supplements')">Supplements</button>
</nav>

<!-- Meal Plans Tab -->
<section id="meal-plans" class="tab-content active">
    <h2>Daily Nutrition Goals</h2>
    <div class="goals">
        <div class="goal-card green">2000 <span>Calories</span></div>
        <div class="goal-card blue">150 <span>Protein (g)</span></div>
        <div class="goal-card orange">225 <span>Carbs (g)</span></div>
        <div class="goal-card purple">56 <span>Fat (g)</span></div>
    </div>

    <div class="meals">
        <div class="meal-card">
            <h3>Breakfast</h3>
            <p><strong>Greek Yogurt with Berries</strong></p>
            <p><span class="blue">20g</span> Protein | <span class="orange">30g</span> Carbs | <span class="purple">8g</span> Fat</p>
            <p class="calories">250 cal</p>
            <button onclick="addToPlan('Greek Yogurt with Berries')">Add to Meal Plan</button>
        </div>

        <div class="meal-card">
            <h3>Lunch</h3>
            <p><strong>Grilled Chicken Salad</strong></p>
            <p><span class="blue">35g</span> Protein | <span class="orange">15g</span> Carbs | <span class="purple">22g</span> Fat</p>
            <p class="calories">400 cal</p>
            <button onclick="addToPlan('Grilled Chicken Salad')">Add to Meal Plan</button>
        </div>
    </div>
</section>

<!-- Calorie Calculator Tab -->
<section id="calorie-calculator" class="tab-content">
    <h2>Personalized Calorie Calculator</h2>
    <form id="calorieForm" class="calculator-form">
        <div class="form-row">
            <input type="number" id="age" placeholder="Age" required>
            <select id="gender" required>
                <option value="male">Male</option>
                <option value="female">Female</option>
            </select>
        </div>
        <div class="form-row">
            <input type="number" id="weight" placeholder="Weight (kg)" required>
            <input type="number" id="height" placeholder="Height (cm)" required>
        </div>
        <div class="form-row">
            <select id="activity" required>
                <option value="1.2">Sedentary (little to no exercise)</option>
                <option value="1.375">Lightly active (light exercise 1-3 days/week)</option>
                <option value="1.55">Moderately active (exercise 3-5 days/week)</option>
                <option value="1.725">Very active (hard exercise 6-7 days/week)</option>
                <option value="1.9">Extra active (very hard exercise/physical job)</option>
            </select>
        </div>
        <button type="submit" class="calculate-btn">Calculate My Calories</button>
    </form>
    <p id="calorieResult" class="result"></p>
</section>

<!-- Nutrition Tips Tab -->
<section id="nutrition-tips" class="tab-content">
    <h2>Nutrition Tips</h2>
    <div class="container">
        <div class="card">
            <h3>Pre-Workout Nutrition</h3>
            <p>Eat 30–60 minutes before exercise</p>
            <h4>Recommended Foods:</h4>
            <div class="tags">
                <span class="tag">Banana</span>
                <span class="tag">Oatmeal</span>
                <span class="tag">Greek Yogurt</span>
            </div>
            <div class="time">⏱ 30–60 min before</div>
        </div>
        <div class="card">
            <h3>Post-Workout Recovery</h3>
            <p>Focus on protein and carbs within 30 minutes</p>
            <h4>Recommended Foods:</h4>
            <div class="tags">
                <span class="tag">Protein Shake</span>
                <span class="tag">Chocolate Milk</span>
                <span class="tag">Chicken & Rice</span>
            </div>
            <div class="time">⏱ Within 30 min</div>
        </div>
        <div class="card">
            <h3>Hydration Goals</h3>
            <p>Aim for 8–10 glasses of water daily</p>
            <h4>Recommended Foods:</h4>
            <div class="tags">
                <span class="tag">Water</span>
                <span class="tag">Herbal Tea</span>
                <span class="tag">Coconut Water</span>
            </div>
            <div class="time">⏱ Throughout day</div>
        </div>
    </div>
</section>

<!-- Supplements Tab -->
<section id="supplements" class="tab-content">
    <div class="supplement-container">
        <div class="supplement-title">Supplement Guide</div>
        <div class="supplement-subtitle">Consult with your healthcare provider before starting any supplement regimen</div>
        <div class="supplement-grid">
            <div class="supplement-card">
                <h2>Whey Protein</h2>
                <p>Muscle building</p>
                <p><span class="supplement-label">Timing:</span> Post-workout</p>
                <p><span class="supplement-label">Dosage:</span> 25-30g</p>
                <a href="#" class="learn-btn" onclick="learnMore('Whey Protein')">Learn More</a>
            </div>
            <div class="supplement-card">
                <h2>Creatine</h2>
                <p>Strength & power</p>
                <p><span class="supplement-label">Timing:</span> Daily</p>
                <p><span class="supplement-label">Dosage:</span> 3-5g</p>
                <a href="#" class="learn-btn" onclick="learnMore('Creatine')">Learn More</a>
            </div>
            <div class="supplement-card">
                <h2>Omega-3</h2>
                <p>Recovery & health</p>
                <p><span class="supplement-label">Timing:</span> With meals</p>
                <p><span class="supplement-label">Dosage:</span> 1-2g</p>
                <a href="#" class="learn-btn" onclick="learnMore('Omega-3')">Learn More</a>
            </div>
            <div class="supplement-card">
                <h2>Vitamin D</h2>
                <p>Bone health</p>
                <p><span class="supplement-label">Timing:</span> Morning</p>
                <p><span class="supplement-label">Dosage:</span> 1000-2000 IU</p>
                <a href="#" class="learn-btn" onclick="learnMore('Vitamin D')">Learn More</a>
            </div>
        </div>
    </div>
</section>

<script>
function showTab(event, tabId) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById(tabId).classList.add('active');
}

function addToPlan(mealName) {
    alert(mealName + " has been added to your meal plan!");
}

document.getElementById('calorieForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    let age = parseInt(document.getElementById('age').value);
    let gender = document.getElementById('gender').value;
    let weight = parseFloat(document.getElementById('weight').value);
    let height = parseFloat(document.getElementById('height').value);
    let activity = parseFloat(document.getElementById('activity').value);
    let bmr;
    if (gender === 'male') {
        bmr = 10 * weight + 6.25 * height - 5 * age + 5;
    } else {
        bmr = 10 * weight + 6.25 * height - 5 * age - 161;
    }
    let calories = Math.round(bmr * activity);
    document.getElementById('calorieResult').textContent = `Your daily calorie requirement is approximately ${calories} kcal.`;
}

);

function learnMore(supplement) {
    alert("Learn more about " + supplement + " coming soon!");
}
</script>

</body>
</html>



