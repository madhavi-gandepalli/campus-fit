<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusFit Registration</title>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f9fafb;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 20px;
    }
    .text-center { text-align: center; }
    .card {
      background: white;
      border-radius: 1rem;
      padding: 2rem;
      border: 2px solid #e2e8f0;
      cursor: pointer;
      transition: 0.3s ease;
    }
    .card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
    }
    .btn {
      display: inline-block;
      padding: 12px 20px;
      border-radius: 0.75rem;
      font-weight: bold;
      color: white;
      cursor: pointer;
      border: none;
      text-align: center;
    }
    .btn-green {
      background: linear-gradient(to right, #16a34a, #2563eb);
    }
    .btn-purple {
      background: linear-gradient(to right, #9333ea, #ec4899);
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    input, textarea {
      padding: 12px;
      border: 1px solid #cbd5e1;
      border-radius: 0.75rem;
      font-size: 1rem;
      width: 100%;
    }
    label {
      font-weight: bold;
      margin-bottom: 4px;
      display: block;
    }
    .hidden { display: none; }
  </style>
</head>
<body>
  <div class="container">
    <!-- Role Selection -->
    <div id="role-selection">
      <div class="text-center">
        <h1>Join CampusFit</h1>
        <p>Choose how you'd like to participate in our fitness community</p>
      </div>
      <div class="grid">
        <div class="card" onclick="selectRole('learner')">
          <div class="text-center">
            <div class="btn btn-green">Join as Learner</div>
          </div>
        </div>
        <div class="card" onclick="selectRole('mentor')">
          <div class="text-center">
            <div class="btn btn-purple">Join as Mentor</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Registration Form -->
    <div id="registration-form" class="hidden">
      <div class="text-center">
        <h2 id="form-title"></h2>
        <p>Complete your registration to get started</p>
      </div>
      <form onsubmit="submitForm(event)" action="mentordb.php">
        <div>
          <label>Full Name</label>
          <input type="text" id="name" name="full_name" required />
        </div>
        <div>
          <label>Email Address</label>
          <input type="email" id="email" name="email" required />
        </div>
        <div>
          <label>Password</label>
          <input type="password" id="password" name="password" required />
        </div>
        <div>
          <label>Confirm Password</label>
          <input type="password" id="confirmPassword" name="confirm_password" required />
        </div>

        <div id="mentor-fields" class="hidden">
          <div>
            <label>Areas of Expertise</label>
            <input type="text" id="expertise" name="areas_of_expertise" />
          </div>
          <div>
            <label>Experience & Certifications</label>
            <textarea id="experience" name="experience_certifications" ></textarea>
          </div>
        </div>

        <div id="learner-fields" class="hidden">
          <label>Fitness Goals</label>
          <textarea id="goals"></textarea>
        </div>

        <div>
          <input type="checkbox" id="terms" required />
          <label for="terms">I agree to CampusFit's Terms of Service and Privacy Policy</label>
        </div>

        <button class="btn btn-purple" type="submit">Complete Registration</button>
      </form>
      <div class="text-center" style="margin-top: 1rem;">
        <button onclick="goBack()" style="background:none;border:none;color:#2563eb;cursor:pointer;">← Back to role selection</button>
      </div>
    </div>
  </div>

  <script>
    let selectedRole = null;

    function selectRole(role) {
      selectedRole = role;
      document.getElementById('role-selection').classList.add('hidden');
      document.getElementById('registration-form').classList.remove('hidden');
      document.getElementById('form-title').textContent = role === 'mentor' ? 'Become a Mentor' : 'Join as Learner';
      document.getElementById('mentor-fields').classList.toggle('hidden', role !== 'mentor');
      document.getElementById('learner-fields').classList.toggle('hidden', role !== 'learner');
    }

    function goBack() {
      document.getElementById('role-selection').classList.remove('hidden');
      document.getElementById('registration-form').classList.add('hidden');
    }

    function submitForm(event) {
      event.preventDefault();
      const name = document.getElementById('name').value;
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirmPassword').value;

      if (password !== confirmPassword) {
        alert('Passwords do not match!');
        return;
      }

      const user = {
        id: Math.random().toString(36).substr(2, 9),
        name,
        email,
        role: selectedRole,
        ...(selectedRole === 'mentor' ? { expertise: document.getElementById('expertise').value, experience: document.getElementById('experience').value } : {}),
        ...(selectedRole === 'learner' ? { goals: document.getElementById('goals').value } : {})
      };

      console.log('User Registered:', user);
      alert('Registration successful!');
    }
  </script>
</body>
</html>
