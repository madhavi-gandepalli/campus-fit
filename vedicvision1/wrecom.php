<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusFit - Home</title>
  <style>
    body {
  margin: 0;
  padding: 0;
  font-family: "Segoe UI", Arial, sans-serif;
  background-color: #f4f6f9;
  color: #333;
}

/* Navbar */
.navbar {
  background-color: #fff;
  padding: 12px 20px;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
}

.navbar button {
  margin-left: 10px;
  padding: 8px 18px;
  border: none;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

.btn-login {
  background-color: #007bff;
  color: white;
}

.btn-login:hover {
  background-color: #0069d9;
}

.btn-signup {
  background-color: #28a745;
  color: white;
}

.btn-signup:hover {
  background-color: #218838;
}

/* Main content */
.container {
  max-width: 1100px;
  margin: 40px auto;
  padding: 0 20px;
  text-align: center;
}

h1 {
  font-size: 2rem;
  margin-bottom: 10px;
}

.subtitle {
  font-size: 1rem;
  color: #777;
  margin-bottom: 40px;
}

/* Cards */
.role-selection {
  display: flex;
  justify-content: center;
  gap: 25px;
  flex-wrap: wrap;
}

.card {
  background-color: #fff;
  padding: 25px;
  border-radius: 12px;
  width: 320px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.05);
  transition: transform 0.3s, box-shadow 0.3s;
  text-align: left;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}

.card h2 {
  font-size: 1.4rem;
  margin-bottom: 10px;
}

.card p {
  color: #555;
  font-size: 0.95rem;
  margin-bottom: 15px;
}

.card ul {
  padding-left: 18px;
  margin-bottom: 15px;
}

.card ul li {
  margin-bottom: 8px;
  font-size: 0.9rem;
  color: #444;
}

.card button {
  padding: 8px 14px;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  color: white;
}

.btn-learner {
  background-color: #007bff;
}

.btn-learner:hover {
  background-color: #0069d9;
}

.btn-mentor {
  background-color: #fd7e14;
}

.btn-mentor:hover {
  background-color: #e46d0d;
}

@media (max-width: 768px) {
  .role-selection {
    flex-direction: column;
    align-items: center;
  }
}

    </style>
</head>
<body>

  <!-- Navbar -->
  <div class="navbar">
    <button class="btn-login">Login</button>
    <button class="btn-signup">Signup</button>
  </div>

  <!-- Intro Section -->
  <div class="container">
    <h1>Welcome to CampusFit</h1>
    <p class="subtitle">Your fitness journey starts here — connect with expert mentors and sports trainers.</p>

    <!-- Role Selection -->
    <div class="role-selection">
      <div class="card">
        <h2>I'm a Learner</h2>
        <p>Get personalized guidance from experienced mentors.</p>
        <ul>
          <li>Custom workout plans</li>
          <li>Sports skill development</li>
          <li>Track your progress</li>
        </ul>
        <button class="btn-learner">Join as Learner</button>
      </div>

      <div class="card">
        <h2>I'm a Mentor</h2>
        <p>Help learners achieve their fitness and sports goals.</p>
        <ul>
          <li>Share your expertise</li>
          <li>Host training sessions</li>
          <li>Grow your network</li>
        </ul>
        <button class="btn-mentor">Join as Mentor</button>
      </div>
    </div>
  </div>

</body>
</html>
