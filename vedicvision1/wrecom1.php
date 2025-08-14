
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Workout Recommendation</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #f8fafc;
    margin: 0;
    padding: 0;
  }
  .container {
    max-width: 900px;
    margin: auto;
    padding: 20px;
  }
  .card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    margin-bottom: 20px;
  }
  .btn {
    padding: 12px 20px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.2s;
  }
  .btn-primary {
    background: linear-gradient(to right, #2563eb, #9333ea);
    color: white;
  }
  .btn-primary:hover {
    background: linear-gradient(to right, #1d4ed8, #7e22ce);
  }
  .btn-outline {
    border: 1px solid #2563eb;
    color: #2563eb;
    background: transparent;
  }
  .btn-outline:hover {
    background: #eff6ff;
  }
  .option {
    border: 2px solid #cbd5e1;
    border-radius: 12px;
    padding: 16px;
    text-align: left;
    cursor: pointer;
    transition: border 0.2s, background 0.2s;
  }
  .option.selected {
    border-color: #2563eb;
    background: #eff6ff;
  }
  .hidden {
    display: none;
  }
  textarea {
    width: 100%;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    padding: 10px;
    resize: none;
  }
  .progress {
    background: #e2e8f0;
    height: 8px;
    border-radius: 8px;
    overflow: hidden;
    margin: 10px auto;
    max-width: 400px;
  }
  .progress-bar {
    background: linear-gradient(to right, #2563eb, #9333ea);
    height: 8px;
    width: 0%;
    transition: width 0.3s;
  }
</style>
</head>
<body>

<div class="container">
  <!-- Progress -->
  <div class="text-center">
    <h1>AI Workout Recommendations</h1>
    <p>Answer a few questions to get your personalized fitness plan</p>
    <div class="progress">
      <div class="progress-bar" id="progress-bar"></div>
    </div>
    <p id="step-text">Step 1 of 4</p>
  </div>

  <!-- Step 1 -->
  <div class="card step" id="step-1">
    <h2>What's your primary fitness goal?</h2>
    <div>
      <div class="option" data-field="goal" data-value="weight_loss">Weight Loss</div>
      <div class="option" data-field="goal" data-value="muscle_gain">Muscle Building</div>
      <div class="option" data-field="goal" data-value="strength">Strength Training</div>
      <div class="option" data-field="goal" data-value="endurance">Endurance</div>
      <div class="option" data-field="goal" data-value="general">General Fitness</div>
    </div>
  </div>

  <!-- Step 2 -->
  <div class="card step hidden" id="step-2">
    <h2>What's your current fitness level?</h2>
    <div>
      <div class="option" data-field="fitnessLevel" data-value="beginner">Beginner</div>
      <div class="option" data-field="fitnessLevel" data-value="intermediate">Intermediate</div>
      <div class="option" data-field="fitnessLevel" data-value="advanced">Advanced</div>
    </div>
  </div>

  <!-- Step 3 -->
  <div class="card step hidden" id="step-3">
    <h2>How much time can you dedicate?</h2>
    <div>
      <div class="option" data-field="timeAvailable" data-value="30min">30 minutes</div>
      <div class="option" data-field="timeAvailable" data-value="45min">45 minutes</div>
      <div class="option" data-field="timeAvailable" data-value="60min">60 minutes</div>
      <div class="option" data-field="timeAvailable" data-value="90min">90+ minutes</div>
    </div>
  </div>

  <!-- Step 4 -->
  <div class="card step hidden" id="step-4">
    <h2>Additional Information</h2>
    <label>Any injuries or physical limitations?</label>
    <textarea id="injuries"></textarea>
    <br><br>
    <label>Exercise preferences (optional)</label>
    <textarea id="preferences"></textarea>
  </div>

  <!-- Navigation -->
  <div style="display: flex; justify-content: space-between;">
    <button class="btn" id="back-btn" disabled>Back</button>
    <button class="btn btn-primary" id="next-btn">Next</button>
  </div>

  <!-- Recommendations -->
  <div id="recommendations" class="hidden">
    <div class="card">
      <h2>Your AI-Powered Workout Plan</h2>
      <p><strong>Mentor:</strong> Marcus Johnson</p>
      <p><strong>Specialty:</strong> Weight Loss Specialist</p>
      <p><strong>Plan:</strong> Fat Burning & Cardio Program - 12 weeks, 4-5 sessions/week</p>
    </div>
    <button class="btn btn-outline" id="restart-btn">Get New Recommendations</button>
  </div>
</div>

<script>
  let step = 1;
  const totalSteps = 4;
  const formData = { goal: '', fitnessLevel: '', timeAvailable: '', injuries: '', preferences: '' };

  const updateProgress = () => {
    document.getElementById('progress-bar').style.width = `${(step / totalSteps) * 100}%`;
    document.getElementById('step-text').innerText = `Step ${step} of ${totalSteps}`;
  };

  document.querySelectorAll('.option').forEach(option => {
    option.addEventListener('click', () => {
      const field = option.dataset.field;
      const value = option.dataset.value;
      formData[field] = value;
      document.querySelectorAll(`[data-field="${field}"]`).forEach(o => o.classList.remove('selected'));
      option.classList.add('selected');
    });
  });

  document.getElementById('next-btn').addEventListener('click', () => {
    if (step < totalSteps) {
      document.getElementById(`step-${step}`).classList.add('hidden');
      step++;
      document.getElementById(`step-${step}`).classList.remove('hidden');
      document.getElementById('back-btn').disabled = false;
      if (step === totalSteps) {
        document.getElementById('next-btn').innerText = 'Get Recommendations';
      }
    } else {
      formData.injuries = document.getElementById('injuries').value;
      formData.preferences = document.getElementById('preferences').value;
      document.querySelectorAll('.step').forEach(s => s.classList.add('hidden'));
      document.getElementById('recommendations').classList.remove('hidden');
      document.getElementById('back-btn').style.display = 'none';
      document.getElementById('next-btn').style.display = 'none';
    }
    updateProgress();
  });

  document.getElementById('back-btn').addEventListener('click', () => {
    if (step > 1) {
      document.getElementById(`step-${step}`).classList.add('hidden');
      step--;
      document.getElementById(`step-${step}`).classList.remove('hidden');
      document.getElementById('next-btn').innerText = 'Next';
      if (step === 1) {
        document.getElementById('back-btn').disabled = true;
      }
    }
    updateProgress();
  });

  document.getElementById('restart-btn').addEventListener('click', () => {
    step = 1;
    updateProgress();
    document.getElementById('recommendations').classList.add('hidden');
    document.getElementById('step-1').classList.remove('hidden');
    document.getElementById('back-btn').style.display = 'inline-block';
    document.getElementById('next-btn').style.display = 'inline-block';
    document.getElementById('next-btn').innerText = 'Next';
    document.getElementById('back-btn').disabled = true;
  });

  updateProgress();
</script>

</body>
</html>
