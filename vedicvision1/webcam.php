<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Fitness Coach - Advanced Form Checker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@3.11.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/pose-detection@0.0.6"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/examples/js/controls/OrbitControls.js"></script>
    <!-- Add Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.6.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.6.0/firebase-firestore-compat.js"></script>
    <!-- Firebase SDK -->
<script src="https://www.gstatic.com/firebasejs/9.6.0/firebase-app-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.6.0/firebase-firestore-compat.js"></script>
<script src="https://www.gstatic.com/firebasejs/9.6.0/firebase-analytics-compat.js"></script>
    <style>
        :root {
            --primary: #4285f4;
            --secondary:rgb(236, 244, 238);
            --danger: #ea4335;
            --warning: #fbbc05;
            --dark: #202124;
            --light: #f8f9fa;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: #f5f5f5;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            text-align: center;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .tagline {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 900px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }
        
        .panel {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        
        .panel-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .video-container {
            position: relative;
            width: 100%;
            background: black;
            border-radius: 8px;
            overflow: hidden;
            aspect-ratio: 4/3;
        }
        
        #video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }
        
        #canvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        
        #pose3d {
            width: 100%;
            height: 400px;
            background: #f0f0f0;
            border-radius: 8px;
        }
        
        .controls {
            display: flex;
            gap: 10px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        button {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-warning {
            background-color: var(--warning);
            color: var(--dark);
        }
        
        button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
            transform: none;
        }
        
        select, input {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .exercise-info {
            margin-bottom: 20px;
        }
        
        .exercise-description {
            margin-bottom: 15px;
            color: #555;
        }
        
        .feedback-container {
            margin-top: 20px;
        }
        
        .score-display {
            font-size: 2rem;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            color: var(--primary);
        }
        
        .feedback-list {
            list-style: none;
        }
        
        .feedback-item {
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .feedback-good {
            border-left: 4px solid var(--secondary);
        }
        
        .feedback-bad {
            border-left: 4px solid var(--danger);
        }
        
        .progress-container {
            margin-top: 30px;
        }
        
        .progress-chart {
            width: 100%;
            height: 300px;
        }
        
        .history-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        
        .history-item:last-child {
            border-bottom: none;
        }
        
        .history-score {
            font-weight: bold;
            color: var(--primary);
        }
        
        .timer-display {
            font-size: 1.5rem;
            text-align: center;
            margin: 15px 0;
            font-family: monospace;
        }
        
        .tab-container {
            margin-top: 20px;
        }
        
        .tabs {
            display: flex;
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }
        
        .tab {
            padding: 10px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        
        .tab.active {
            border-bottom: 3px solid var(--primary);
            font-weight: bold;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
            background: var(--secondary);
            color: white;
        }
        
        .recommendation {
            padding: 15px;
            background: #e8f0fe;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .social-share {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .social-btn {
            padding: 8px 12px;
            border-radius: 6px;
            color: white;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .twitter {
            background: #1DA1F2;
        }
        
        .facebook {
            background: #4267B2;
        }
        
        .whatsapp {
            background: #25D366;
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .hidden {
            display: none;
        }
        
        .score-gauge {
            width: 200px;
            height: 200px;
            margin: 0 auto;
            position: relative;
        }
        
        .score-gauge-circle {
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }
        
        .score-gauge-circle circle {
            fill: none;
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dashoffset 0.5s ease;
        }
        
        .score-gauge-circle-bg {
            stroke: #f5f5f5;
        }
        
        .score-gauge-circle-fill {
            stroke: var(--primary);
        }
        
        .score-gauge-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--dark);
        }
        
        .score-gauge-label {
            position: absolute;
            top: 65%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1rem;
            color: #666;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1>AI Fitness Coach</h1>
            <p class="tagline">Real-time form analysis with advanced AI - No installation required</p>
        </div>
    </header>
    
    <div class="container">
        <div class="main-content">
            <div class="left-column">
                <div class="panel">
                    <h2 class="panel-title">📹 Camera Feed</h2>
                    <div class="video-container">
                        <video id="video" autoplay playsinline></video>
                        <canvas id="canvas"></canvas>
                    </div>
                    
                    <div class="controls">
                        <button id="startBtn" class="btn-primary">
                            <span id="startIcon">▶️</span> Start Camera
                        </button>
                        <button id="checkBtn" class="btn-secondary" disabled>
                            <span id="checkIcon">🔍</span> Analyze Form
                        </button>
                        <button id="stopBtn" class="btn-danger" disabled>
                            <span id="stopIcon">⏹️</span> Stop
                        </button>
                    </div>
                    
                    <div class="exercise-info">
                        <label for="exercise-select">Select Exercise:</label>
                        <select id="exercise-select">
                            <option value="squat">Squat</option>
                            <option value="pushup">Push-Up</option>
                            <option value="lunge">Lunge</option>
                            <option value="plank">Plank</option>
                            <option value="shoulder_press">Shoulder Press</option>
                        </select>
                        
                        <div class="exercise-description" id="exercise-description">
                            Select an exercise to see instructions and proper form tips.
                        </div>
                    </div>
                    
                    <div class="timer-container hidden" id="timer-container">
                        <div class="timer-display" id="timer">00:00:00</div>
                        <div class="controls">
                            <button id="startTimer" class="btn-secondary">Start Timer</button>
                            <button id="stopTimer" class="btn-danger">Stop Timer</button>
                            <button id="resetTimer" class="btn-warning">Reset</button>
                        </div>
                    </div>
                </div>
                
                <div class="panel">
                    <h2 class="panel-title">📊 Performance Score</h2>
                    <div class="score-gauge">
                        <svg class="score-gauge-circle" viewBox="0 0 100 100">
                            <circle class="score-gauge-circle-bg" cx="50" cy="50" r="45"></circle>
                            <circle class="score-gauge-circle-fill" cx="50" cy="50" r="45" stroke-dasharray="283" stroke-dashoffset="283"></circle>
                        </svg>
                        <div class="score-gauge-text" id="score-display">--</div>
                        <div class="score-gauge-label">Form Score</div>
                    </div>
                    <div class="progress-chart">
                        <canvas id="scoreChart"></canvas>
                    </div>
                </div>
                
                <div class="panel">
                    <h2 class="panel-title">📅 Workout History</h2>
                    <div id="history-list">
                        <p>Your workout history will appear here.</p>
                    </div>
                </div>
            </div>
            
            <div class="right-column">
                <div class="panel">
                    <h2 class="panel-title">🦴 3D Pose Visualization</h2>
                    <div id="pose3d"></div>
                </div>
                
                <div class="panel">
                    <div class="tab-container">
                        <div class="tabs">
                            <div class="tab active" data-tab="feedback">Feedback</div>
                            <div class="tab" data-tab="recommendations">Recommendations</div>
                            <div class="tab" data-tab="progress">Progress</div>
                        </div>
                        
                        <div class="tab-content active" id="feedback-tab">
                            <h3 class="panel-title">💡 Form Feedback</h3>
                            <div id="feedback-text">Start the camera and select an exercise to begin form analysis.</div>
                            <ul class="feedback-list" id="feedback-list"></ul>
                        </div>
                        
                        <div class="tab-content" id="recommendations-tab">
                            <h3 class="panel-title">🌟 Personalized Recommendations</h3>
                            <div id="recommendations-container">
                                <p>Complete your first analysis to get personalized recommendations.</p>
                            </div>
                        </div>
                        
                        <div class="tab-content" id="progress-tab">
                            <h3 class="panel-title">📈 Your Progress</h3>
                            <div class="progress-chart">
                                <canvas id="progressChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="panel">
                    <h2 class="panel-title">🔔 Voice Feedback</h2>
                    <div class="controls">
                        <button id="enableVoice" class="btn-primary">Enable Voice</button>
                        <button id="disableVoice" class="btn-danger">Disable Voice</button>
                    </div>
                    <div class="recommendation">
                        <p>Voice feedback will guide you through your exercises with real-time corrections.</p>
                    </div>
                </div>
                
                <div class="panel">
                    <h2 class="panel-title">📱 Share Your Progress</h2>
                    <div class="social-share">
                        <button class="social-btn twitter">Twitter</button>
                        <button class="social-btn facebook">Facebook</button>
                        <button class="social-btn whatsapp">WhatsApp</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyDEXAMPLEEXAMPLEEXAMPLEEXAMPLE", // Replace with your actual API key
            authDomain: "your-project-id.firebaseapp.com",
            projectId: "your-project-id", // Replace with your project ID
            storageBucket: "your-project-id.appspot.com",
            messagingSenderId: "123456789012", // Replace with your sender ID
            appId: "1:123456789012:web:EXAMPLEEXAMPLEEXAMPLE" // Replace with your app ID
        };

        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        const db = firebase.firestore();

        // Main application
        document.addEventListener('DOMContentLoaded', () => {
            // DOM elements
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const ctx = canvas.getContext('2d');
            const startBtn = document.getElementById('startBtn');
            const checkBtn = document.getElementById('checkBtn');
            const stopBtn = document.getElementById('stopBtn');
            const exerciseSelect = document.getElementById('exercise-select');
            const exerciseDescription = document.getElementById('exercise-description');
            const feedbackText = document.getElementById('feedback-text');
            const feedbackList = document.getElementById('feedback-list');
            const scoreDisplay = document.getElementById('score-display');
            const scoreGaugeFill = document.querySelector('.score-gauge-circle-fill');
            const historyList = document.getElementById('history-list');
            const timerDisplay = document.getElementById('timer');
            const startTimerBtn = document.getElementById('startTimer');
            const stopTimerBtn = document.getElementById('stopTimer');
            const resetTimerBtn = document.getElementById('resetTimer');
            const timerContainer = document.getElementById('timer-container');
            const enableVoiceBtn = document.getElementById('enableVoice');
            const disableVoiceBtn = document.getElementById('disableVoice');
            const recommendationsContainer = document.getElementById('recommendations-container');
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            // State variables
            let detector;
            let animationId;
            let isChecking = false;
            let currentExercise = 'squat';
            let score = 0;
            let workoutHistory = [];
            let timerInterval;
            let timerSeconds = 0;
            let voiceEnabled = false;
            let speechSynthesis = window.speechSynthesis;
            let pose3dScene, pose3dCamera, pose3dRenderer, pose3dControls;
            let scoreChart, progressChart;
            let lastPoseTime = 0;
            let userId = generateUserId(); // Generate or get user ID
            
            // Initialize 3D scene
            init3DScene();
            
            // Initialize charts
            initCharts();
            
            // Generate a unique user ID for anonymous tracking
            function generateUserId() {
                let id = localStorage.getItem('fitnessCoachUserId');
                if (!id) {
                    id = 'user_' + Math.random().toString(36).substr(2, 9);
                    localStorage.setItem('fitnessCoachUserId', id);
                }
                return id;
            }
            
            // Exercise form rules with advanced analysis
            const exerciseRules = {
                squat: {
                    name: "Squat",
                    description: "Stand with feet shoulder-width apart. Lower your body as if sitting back into a chair, keeping your chest up and knees over toes. Go until thighs are parallel to the floor, then return to standing.",
                    difficulty: "Intermediate",
                    muscles: ["Quadriceps", "Glutes", "Hamstrings"],
                    checkpoints: [
                        {
                            name: "Knee Alignment",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftAnkle = keypoints.find(k => k.name === 'left_ankle');
                                const rightAnkle = keypoints.find(k => k.name === 'right_ankle');
                                const leftKnee = keypoints.find(k => k.name === 'left_knee');
                                const rightKnee = keypoints.find(k => k.name === 'right_knee');
                                
                                if (!leftAnkle || !rightAnkle || !leftKnee || !rightKnee) return null;
                                
                                // Calculate knee-to-ankle alignment
                                const leftAlignment = Math.abs(leftKnee.x - leftAnkle.x) / canvas.width;
                                const rightAlignment = Math.abs(rightKnee.x - rightAnkle.x) / canvas.width;
                                
                                // Score based on how close to perfect alignment (0 is perfect)
                                const alignmentScore = 1 - (leftAlignment + rightAlignment) / 2;
                                return {
                                    passed: alignmentScore > 0.7,
                                    score: alignmentScore,
                                    feedback: {
                                        good: "Excellent knee alignment! Your knees are tracking properly over your toes.",
                                        bad: "Keep knees aligned over toes to prevent strain. Imagine tracking your knees over your second toe."
                                    }
                                };
                            }
                        },
                        {
                            name: "Depth",
                            importance: 0.25,
                            check: (keypoints) => {
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                const leftKnee = keypoints.find(k => k.name === 'left_knee');
                                
                                if (!leftHip || !leftKnee) return null;
                                
                                // Calculate depth (hips below knees is good)
                                const depthRatio = (leftHip.y - leftKnee.y) / canvas.height;
                                const depthScore = Math.min(1, Math.max(0, 1 - depthRatio * 2)); // Normalize to 0-1
                                
                                return {
                                    passed: depthScore > 0.6,
                                    score: depthScore,
                                    feedback: {
                                        good: "Great depth! You're achieving full range of motion.",
                                        bad: "Try to go deeper. Aim to get your hips below knee level for full range."
                                    }
                                };
                            }
                        },
                        {
                            name: "Back Straightness",
                            importance: 0.25,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                
                                if (!leftShoulder || !leftHip) return null;
                                
                                // Calculate angle between shoulder and hip
                                const angle = Math.atan2(leftHip.y - leftShoulder.y, leftHip.x - leftShoulder.x) * 180 / Math.PI;
                                
                                // Score based on how close to vertical (90 degrees)
                                const angleDiff = Math.abs(angle - 90);
                                const angleScore = 1 - angleDiff / 45; // 45 degrees deviation max
                                
                                return {
                                    passed: angleScore > 0.7,
                                    score: angleScore,
                                    feedback: {
                                        good: "Perfect back position! You're maintaining a strong, neutral spine.",
                                        bad: "Keep your back straight. Avoid rounding or arching - imagine keeping a straight line from shoulders to hips."
                                    }
                                };
                            }
                        },
                        {
                            name: "Tempo Control",
                            importance: 0.2,
                            check: (keypoints, previousKeypoints, timeDelta) => {
                                // This requires tracking over time
                                if (!previousKeypoints || timeDelta > 1000) return null;
                                
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                const prevLeftHip = previousKeypoints.find(k => k.name === 'left_hip');
                                
                                if (!leftHip || !prevLeftHip) return null;
                                
                                // Calculate vertical movement speed
                                const speed = Math.abs(leftHip.y - prevLeftHip.y) / timeDelta;
                                
                                // Ideal speed is neither too fast nor too slow
                                const speedScore = Math.max(0, 1 - Math.abs(speed - 0.002) / 0.002);
                                
                                return {
                                    passed: speedScore > 0.6,
                                    score: speedScore,
                                    feedback: {
                                        good: "Good tempo! You're controlling the movement well.",
                                        bad: "Control your movement speed. 2 seconds down, 1 second up is ideal."
                                    }
                                };
                            }
                        }
                    ],
                    tips: [
                        "Keep your weight in your heels to maintain balance",
                        "Engage your core throughout the movement",
                        "Keep your chest up and look forward",
                        "Go as low as you can while maintaining good form"
                    ],
                    commonMistakes: [
                        "Letting knees cave inward",
                        "Rounding the lower back",
                        "Lifting heels off the ground",
                        "Not going deep enough"
                    ]
                },
                pushup: {
                    name: "Push-Up",
                    description: "Start in a plank position with hands slightly wider than shoulder-width. Lower your body until your chest nearly touches the floor, keeping your body straight. Push back up to the starting position.",
                    difficulty: "Intermediate",
                    muscles: ["Chest", "Triceps", "Shoulders"],
                    checkpoints: [
                        {
                            name: "Body Alignment",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                const leftAnkle = keypoints.find(k => k.name === 'left_ankle');
                                
                                if (!leftShoulder || !leftHip || !leftAnkle) return null;
                                
                                // Calculate angles between body segments
                                const shoulderToHipAngle = Math.atan2(leftHip.y - leftShoulder.y, leftHip.x - leftShoulder.x) * 180 / Math.PI;
                                const hipToAnkleAngle = Math.atan2(leftAnkle.y - leftHip.y, leftAnkle.x - leftHip.x) * 180 / Math.PI;
                                
                                const angleDiff = Math.abs(shoulderToHipAngle - hipToAnkleAngle);
                                const alignmentScore = 1 - angleDiff / 30; // 30 degrees max deviation
                                
                                return {
                                    passed: alignmentScore > 0.7,
                                    score: alignmentScore,
                                    feedback: {
                                        good: "Perfect plank position! Your body forms a straight line from shoulders to ankles.",
                                        bad: "Keep your body straight. Avoid sagging hips or piking - engage your core to maintain alignment."
                                    }
                                };
                            }
                        },
                        {
                            name: "Depth",
                            importance: 0.25,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftElbow = keypoints.find(k => k.name === 'left_elbow');
                                
                                if (!leftShoulder || !leftElbow) return null;
                                
                                const elbowAngle = calculateAngle(
                                    keypoints.find(k => k.name === 'left_wrist'),
                                    leftElbow,
                                    leftShoulder
                                );
                                
                                const depthScore = 1 - Math.min(90, elbowAngle) / 90;
                                
                                return {
                                    passed: depthScore > 0.8,
                                    score: depthScore,
                                    feedback: {
                                        good: "Great depth! You're achieving full range of motion.",
                                        bad: "Go deeper. Aim to get your chest within a few inches of the floor."
                                    }
                                };
                            }
                        },
                        {
                            name: "Elbow Position",
                            importance: 0.25,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftElbow = keypoints.find(k => k.name === 'left_elbow');
                                
                                if (!leftShoulder || !leftElbow) return null;
                                
                                const angle = Math.atan2(leftElbow.y - leftShoulder.y, leftElbow.x - leftShoulder.x) * 180 / Math.PI;
                                const angleScore = 1 - Math.abs(angle - 45) / 45;
                                
                                return {
                                    passed: angleScore > 0.7,
                                    score: angleScore,
                                    feedback: {
                                        good: "Perfect elbow position! About 45 degrees from your body.",
                                        bad: "Adjust elbow position. Aim for about 45 degrees from your body - not too wide, not too narrow."
                                    }
                                };
                            }
                        },
                        {
                            name: "Scapular Movement",
                            importance: 0.2,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const rightShoulder = keypoints.find(k => k.name === 'right_shoulder');
                                
                                if (!leftShoulder || !rightShoulder) return null;
                                
                                const shoulderWidth = Math.abs(leftShoulder.x - rightShoulder.x);
                                const shoulderHeightDiff = Math.abs(leftShoulder.y - rightShoulder.y);
                                
                                const stabilityScore = 1 - (shoulderHeightDiff / shoulderWidth);
                                
                                return {
                                    passed: stabilityScore > 0.8,
                                    score: stabilityScore,
                                    feedback: {
                                        good: "Excellent shoulder stability! Your shoulder blades are moving together properly.",
                                        bad: "Control your shoulder movement. Keep shoulder blades stable and avoid winging."
                                    }
                                };
                            }
                        }
                    ],
                    tips: [
                        "Keep your core engaged throughout the movement",
                        "Maintain a neutral neck position - look slightly ahead",
                        "Lower yourself slowly and with control",
                        "Press through your palms to engage chest muscles"
                    ],
                    commonMistakes: [
                        "Sagging hips",
                        "Dropping head",
                        "Flaring elbows out too wide",
                        "Not going through full range of motion"
                    ]
                },
                lunge: {
                    name: "Lunge",
                    description: "Stand tall, step forward with one leg and lower your hips until both knees are bent at about 90 degrees. Push back up to the starting position.",
                    difficulty: "Intermediate",
                    muscles: ["Quadriceps", "Glutes", "Hamstrings"],
                    checkpoints: [
                        {
                            name: "Front Knee Alignment",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftKnee = keypoints.find(k => k.name === 'left_knee');
                                const leftAnkle = keypoints.find(k => k.name === 'left_ankle');
                                
                                if (!leftKnee || !leftAnkle) return null;
                                
                                const alignment = Math.abs(leftKnee.x - leftAnkle.x) / canvas.width;
                                const alignmentScore = 1 - alignment;
                                
                                return {
                                    passed: alignmentScore > 0.8,
                                    score: alignmentScore,
                                    feedback: {
                                        good: "Perfect front knee alignment! Your knee is directly above your ankle.",
                                        bad: "Keep your front knee aligned over your ankle to prevent strain."
                                    }
                                };
                            }
                        },
                        {
                            name: "Depth",
                            importance: 0.25,
                            check: (keypoints) => {
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                const leftKnee = keypoints.find(k => k.name === 'left_knee');
                                const rightKnee = keypoints.find(k => k.name === 'right_knee');
                                
                                if (!leftHip || !leftKnee || !rightKnee) return null;
                                
                                const depthRatio = (leftHip.y - Math.min(leftKnee.y, rightKnee.y)) / canvas.height;
                                const depthScore = Math.min(1, Math.max(0, 1.5 - depthRatio * 2));
                                
                                return {
                                    passed: depthScore > 0.7,
                                    score: depthScore,
                                    feedback: {
                                        good: "Great depth! Both knees are at about 90 degrees.",
                                        bad: "Go deeper. Aim for both knees to form 90-degree angles at the bottom."
                                    }
                                };
                            }
                        },
                        {
                            name: "Torso Upright",
                            importance: 0.25,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                
                                if (!leftShoulder || !leftHip) return null;
                                
                                const angle = Math.atan2(leftHip.y - leftShoulder.y, leftHip.x - leftShoulder.x) * 180 / Math.PI;
                                const angleScore = 1 - Math.abs(angle - 90) / 30;
                                
                                return {
                                    passed: angleScore > 0.7,
                                    score: angleScore,
                                    feedback: {
                                        good: "Perfect torso position! You're maintaining an upright posture.",
                                        bad: "Keep your torso upright. Avoid leaning too far forward or backward."
                                    }
                                };
                            }
                        },
                        {
                            name: "Balance",
                            importance: 0.2,
                            check: (keypoints) => {
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                const rightHip = keypoints.find(k => k.name === 'right_hip');
                                
                                if (!leftHip || !rightHip) return null;
                                
                                const hipHeightDiff = Math.abs(leftHip.y - rightHip.y) / canvas.height;
                                const balanceScore = 1 - hipHeightDiff * 2;
                                
                                return {
                                    passed: balanceScore > 0.7,
                                    score: balanceScore,
                                    feedback: {
                                        good: "Excellent balance! You're maintaining good control.",
                                        bad: "Work on your balance. Keep your hips level and centered."
                                    }
                                };
                            }
                        }
                    ],
                    tips: [
                        "Keep your upper body straight and shoulders back",
                        "Engage your core to help with balance",
                        "Lower down until both knees are at 90-degree angles",
                        "Push through your front heel to return to standing"
                    ],
                    commonMistakes: [
                        "Front knee collapsing inward",
                        "Leaning too far forward",
                        "Not going deep enough",
                        "Back knee touching the ground"
                    ]
                },
                plank: {
                    name: "Plank",
                    description: "Begin in a push-up position but bend your elbows and rest your weight on your forearms. Keep your body straight from head to heels.",
                    difficulty: "Beginner",
                    muscles: ["Core", "Shoulders"],
                    checkpoints: [
                        {
                            name: "Body Alignment",
                            importance: 0.4,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                const leftAnkle = keypoints.find(k => k.name === 'left_ankle');
                                
                                if (!leftShoulder || !leftHip || !leftAnkle) return null;
                                
                                const shoulderToHipAngle = Math.atan2(leftHip.y - leftShoulder.y, leftHip.x - leftShoulder.x) * 180 / Math.PI;
                                const hipToAnkleAngle = Math.atan2(leftAnkle.y - leftHip.y, leftAnkle.x - leftHip.x) * 180 / Math.PI;
                                
                                const angleDiff = Math.abs(shoulderToHipAngle - hipToAnkleAngle);
                                const alignmentScore = 1 - angleDiff / 30;
                                
                                return {
                                    passed: alignmentScore > 0.8,
                                    score: alignmentScore,
                                    feedback: {
                                        good: "Perfect plank position! Your body forms a straight line.",
                                        bad: "Keep your body straight. Avoid sagging hips or lifting your buttocks."
                                    }
                                };
                            }
                        },
                        {
                            name: "Elbow Position",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftElbow = keypoints.find(k => k.name === 'left_elbow');
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                
                                if (!leftElbow || !leftShoulder) return null;
                                
                                const elbowToShoulderDistance = Math.abs(leftElbow.y - leftShoulder.y) / canvas.height;
                                const positionScore = 1 - elbowToShoulderDistance * 5;
                                
                                return {
                                    passed: positionScore > 0.7,
                                    score: positionScore,
                                    feedback: {
                                        good: "Great elbow position! Directly under your shoulders.",
                                        bad: "Adjust elbow position. They should be directly under your shoulders."
                                    }
                                };
                            }
                        },
                        {
                            name: "Core Engagement",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                
                                if (!leftShoulder || !leftHip) return null;
                                
                                const hipHeight = leftHip.y / canvas.height;
                                const shoulderHeight = leftShoulder.y / canvas.height;
                                const coreScore = 1 - Math.abs(hipHeight - shoulderHeight) * 3;
                                
                                return {
                                    passed: coreScore > 0.7,
                                    score: coreScore,
                                    feedback: {
                                        good: "Excellent core engagement! You're maintaining a strong plank position.",
                                        bad: "Engage your core more. Imagine pulling your belly button toward your spine."
                                    }
                                };
                            }
                        }
                    ],
                    tips: [
                        "Keep your neck neutral by looking at the floor",
                        "Engage your core and glutes throughout",
                        "Breathe steadily while holding the position",
                        "Start with shorter holds and gradually increase time"
                    ],
                    commonMistakes: [
                        "Sagging hips",
                        "Lifting hips too high",
                        "Holding breath",
                        "Looking forward instead of down"
                    ]
                },
                shoulder_press: {
                    name: "Shoulder Press",
                    description: "Stand with feet shoulder-width apart, hold weights at shoulder height. Press the weights overhead until arms are straight, then lower back down.",
                    difficulty: "Advanced",
                    muscles: ["Shoulders", "Triceps"],
                    checkpoints: [
                        {
                            name: "Arm Alignment",
                            importance: 0.4,
                            check: (keypoints) => {
                                const leftWrist = keypoints.find(k => k.name === 'left_wrist');
                                const leftElbow = keypoints.find(k => k.name === 'left_elbow');
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                
                                if (!leftWrist || !leftElbow || !leftShoulder) return null;
                                
                                const angle = calculateAngle(leftWrist, leftElbow, leftShoulder);
                                const angleScore = 1 - Math.abs(angle - 180) / 45;
                                
                                return {
                                    passed: angleScore > 0.7,
                                    score: angleScore,
                                    feedback: {
                                        good: "Perfect arm alignment! Your arms are straight overhead.",
                                        bad: "Press the weights straight up. Avoid arching your back or pushing forward."
                                    }
                                };
                            }
                        },
                        {
                            name: "Core Stability",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                const leftHip = keypoints.find(k => k.name === 'left_hip');
                                
                                if (!leftShoulder || !leftHip) return null;
                                
                                const angle = Math.atan2(leftHip.y - leftShoulder.y, leftHip.x - leftShoulder.x) * 180 / Math.PI;
                                const stabilityScore = 1 - Math.abs(angle - 90) / 30;
                                
                                return {
                                    passed: stabilityScore > 0.7,
                                    score: stabilityScore,
                                    feedback: {
                                        good: "Excellent core stability! You're maintaining a strong, upright position.",
                                        bad: "Engage your core more. Avoid excessive arching of your lower back."
                                    }
                                };
                            }
                        },
                        {
                            name: "Elbow Position",
                            importance: 0.3,
                            check: (keypoints) => {
                                const leftElbow = keypoints.find(k => k.name === 'left_elbow');
                                const leftShoulder = keypoints.find(k => k.name === 'left_shoulder');
                                
                                if (!leftElbow || !leftShoulder) return null;
                                
                                const angle = Math.atan2(leftElbow.y - leftShoulder.y, leftElbow.x - leftShoulder.x) * 180 / Math.PI;
                                const angleScore = 1 - Math.abs(angle - 45) / 45;
                                
                                return {
                                    passed: angleScore > 0.7,
                                    score: angleScore,
                                    feedback: {
                                        good: "Great elbow position! About 45 degrees from your body.",
                                        bad: "Keep elbows slightly in front of the bar. Don't flare them out too much."
                                    }
                                };
                            }
                        }
                    ],
                    tips: [
                        "Keep your core engaged throughout the movement",
                        "Press the weights directly overhead",
                        "Avoid locking your elbows at the top",
                        "Control the weight on the way down"
                    ],
                    commonMistakes: [
                        "Arching the lower back",
                        "Pushing head forward",
                        "Using too much weight with poor form",
                        "Partial range of motion"
                    ]
                }
            };
            
            // Event listeners
            startBtn.addEventListener('click', startCamera);
            checkBtn.addEventListener('click', toggleFormCheck);
            stopBtn.addEventListener('click', stopCamera);
            exerciseSelect.addEventListener('change', (e) => {
                currentExercise = e.target.value;
                updateExerciseInfo();
            });
            startTimerBtn.addEventListener('click', startTimer);
            stopTimerBtn.addEventListener('click', stopTimer);
            resetTimerBtn.addEventListener('click', resetTimer);
            enableVoiceBtn.addEventListener('click', enableVoiceFeedback);
            disableVoiceBtn.addEventListener('click', disableVoiceFeedback);
            
            // Tab switching
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    tab.classList.add('active');
                    const tabId = tab.getAttribute('data-tab') + '-tab';
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Initialize
            updateExerciseInfo();
            loadWorkoutHistory();
            
            // Functions
            async function startCamera() {
                try {
                    startBtn.innerHTML = '<span class="loading"></span> Starting...';
                    startBtn.disabled = true;
                    
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: { 
                            facingMode: 'user', 
                            width: { ideal: 1280 },
                            height: { ideal: 720 }
                        },
                        audio: false
                    });
                    
                    video.srcObject = stream;
                    video.onloadedmetadata = () => {
                        video.play();
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        
                        // Enable/disable buttons
                        startBtn.innerHTML = '<span>🎥</span> Camera Active';
                        startBtn.disabled = true;
                        checkBtn.disabled = false;
                        stopBtn.disabled = false;
                        
                        // Show timer controls
                        timerContainer.classList.remove('hidden');
                        
                        // Load the pose detection model
                        loadPoseDetectionModel();
                    };
                } catch (err) {
                    console.error("Error accessing camera:", err);
                    feedbackText.textContent = "Could not access the camera. Please ensure you've granted camera permissions.";
                    startBtn.innerHTML = '<span>▶️</span> Start Camera';
                    startBtn.disabled = false;
                }
            }
            
            async function loadPoseDetectionModel() {
                try {
                    checkBtn.innerHTML = '<span class="loading"></span> Loading AI...';
                    checkBtn.disabled = true;
                    
                    // Load TensorFlow.js backend
                    await tf.setBackend('webgl');
                    await tf.ready();
                    
                    // Load the MoveNet model (single-pose detection)
                    const model = poseDetection.SupportedModels.MoveNet;
                    const detectorConfig = {
                        modelType: poseDetection.movenet.modelType.SINGLEPOSE_THUNDER,
                        enableSmoothing: true
                    };
                    
                    detector = await poseDetection.createDetector(model, detectorConfig);
                    console.log("Pose detection model loaded");
                    
                    checkBtn.innerHTML = '<span>🔍</span> Analyze Form';
                    checkBtn.disabled = false;
                    
                    feedbackText.textContent = "AI model loaded! Click 'Analyze Form' to begin.";
                } catch (err) {
                    console.error("Error loading pose detection model:", err);
                    feedbackText.textContent = "Error loading AI model. Please try refreshing the page.";
                    checkBtn.innerHTML = '<span>🔍</span> Analyze Form';
                    checkBtn.disabled = false;
                }
            }
            
            let previousKeypoints = null;
            let lastPoseTimestamp = 0;
            
            function toggleFormCheck() {
                isChecking = !isChecking;
                
                if (isChecking) {
                    checkBtn.innerHTML = '<span>⏸️</span> Pause Analysis';
                    checkBtn.classList.remove('btn-secondary');
                    checkBtn.classList.add('btn-warning');
                    detectPose();
                } else {
                    cancelAnimationFrame(animationId);
                    checkBtn.innerHTML = '<span>🔍</span> Analyze Form';
                    checkBtn.classList.remove('btn-warning');
                    checkBtn.classList.add('btn-secondary');
                    clearCanvas();
                }
            }
            
            async function detectPose() {
                if (!isChecking) return;
                
                try {
                    const startTime = performance.now();
                    
                    // Estimate poses
                    const poses = await detector.estimatePoses(video);
                    const currentTime = Date.now();
                    
                    // Clear canvas
                    clearCanvas();
                    
                    // Draw video frame
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                    
                    if (poses.length > 0) {
                        const pose = poses[0];
                        drawKeypoints(pose.keypoints);
                        drawSkeleton(pose.keypoints);
                        
                        // Calculate time delta since last pose
                        const timeDelta = currentTime - lastPoseTimestamp;
                        
                        // Analyze form based on current exercise
                        analyzeForm(pose.keypoints, previousKeypoints, timeDelta);
                        
                        // Update 3D visualization
                        update3DPose(pose.keypoints);
                        
                        // Store current keypoints for next frame comparison
                        previousKeypoints = pose.keypoints;
                        lastPoseTimestamp = currentTime;
                    }
                    
                    // Calculate processing time and adjust FPS if needed
                    const processingTime = performance.now() - startTime;
                    const targetFPS = 15; // Aim for 15 FPS for balance between smoothness and performance
                    const delay = Math.max(0, 1000 / targetFPS - processingTime);
                    
                    // Continue the loop
                    animationId = setTimeout(detectPose, delay);
                } catch (err) {
                    console.error("Error detecting pose:", err);
                    feedbackText.textContent = "Error analyzing your pose. Please try again.";
                    isChecking = false;
                    checkBtn.innerHTML = '<span>🔍</span> Analyze Form';
                    cancelAnimationFrame(animationId);
                }
            }
            
            function drawKeypoints(keypoints) {
                const keypointRadius = 4;
                const keypointColor = '#FF2D00';
                
                keypoints.forEach(keypoint => {
                    if (keypoint.score > 0.3) {
                        ctx.beginPath();
                        ctx.arc(keypoint.x, keypoint.y, keypointRadius, 0, 2 * Math.PI);
                        ctx.fillStyle = keypointColor;
                        ctx.fill();
                    }
                });
            }
            
            function drawSkeleton(keypoints) {
                const skeletonColor = '#00A5FF';
                const skeletonLineWidth = 2;
                
                // Define connections between keypoints (simplified MoveNet skeleton)
                const connections = [
                    ['left_shoulder', 'right_shoulder'],
                    ['left_shoulder', 'left_elbow'],
                    ['left_elbow', 'left_wrist'],
                    ['right_shoulder', 'right_elbow'],
                    ['right_elbow', 'right_wrist'],
                    ['left_shoulder', 'left_hip'],
                    ['right_shoulder', 'right_hip'],
                    ['left_hip', 'right_hip'],
                    ['left_hip', 'left_knee'],
                    ['left_knee', 'left_ankle'],
                    ['right_hip', 'right_knee'],
                    ['right_knee', 'right_ankle']
                ];
                
                connections.forEach(([startJoint, endJoint]) => {
                    const startPoint = keypoints.find(k => k.name === startJoint);
                    const endPoint = keypoints.find(k => k.name === endJoint);
                    
                    if (startPoint && endPoint && startPoint.score > 0.3 && endPoint.score > 0.3) {
                        ctx.beginPath();
                        ctx.moveTo(startPoint.x, startPoint.y);
                        ctx.lineTo(endPoint.x, endPoint.y);
                        ctx.lineWidth = skeletonLineWidth;
                        ctx.strokeStyle = skeletonColor;
                        ctx.stroke();
                    }
                });
            }
            
            function analyzeForm(keypoints, previousKeypoints, timeDelta) {
                const exercise = exerciseRules[currentExercise];
                if (!exercise) return;
                
                feedbackList.innerHTML = '';
                let totalScore = 0;
                let maxPossibleScore = 0;
                let checkpointsPassed = 0;
                let totalCheckpoints = 0;
                
                exercise.checkpoints.forEach(checkpoint => {
                    const result = checkpoint.check(keypoints, previousKeypoints, timeDelta);
                    if (result !== null) { // Only show feedback if we have enough data
                        totalCheckpoints++;
                        maxPossibleScore += checkpoint.importance;
                        
                        if (result.passed) {
                            checkpointsPassed++;
                            totalScore += checkpoint.importance * result.score;
                            
                            const li = document.createElement('li');
                            li.className = 'feedback-item feedback-good';
                            li.innerHTML = `
                                <span>✅</span>
                                <div>
                                    <strong>${checkpoint.name}:</strong> ${result.feedback.good}
                                    <div class="score">Score: ${Math.round(result.score * 100)}%</div>
                                </div>
                            `;
                            feedbackList.appendChild(li);
                            
                            // Provide voice feedback if enabled
                            if (voiceEnabled && Math.random() < 0.1) { // 10% chance to speak feedback
                                speak(result.feedback.good);
                            }
                        } else {
                            totalScore += checkpoint.importance * result.score * 0.5; // Partial credit for failed checks
                            
                            const li = document.createElement('li');
                            li.className = 'feedback-item feedback-bad';
                            li.innerHTML = `
                                <span>❌</span>
                                <div>
                                    <strong>${checkpoint.name}:</strong> ${result.feedback.bad}
                                    <div class="score">Score: ${Math.round(result.score * 100)}%</div>
                                </div>
                            `;
                            feedbackList.appendChild(li);
                            
                            // More likely to provide corrective voice feedback
                            if (voiceEnabled && Math.random() < 0.3) {
                                speak(result.feedback.bad);
                            }
                        }
                    }
                });
                
                // Calculate overall score (0-100)
                if (maxPossibleScore > 0) {
                    score = Math.round((totalScore / maxPossibleScore) * 100);
                    updateScoreDisplay(score);
                    
                    // Add to history if significant movement detected
                    if (checkpointsPassed > 0 && score > 30) {
                        addToHistory(score);
                    }
                }
                
                if (feedbackList.children.length === 0) {
                    feedbackText.textContent = "Adjust your position so all body parts are visible to the camera.";
                } else if (checkpointsPassed === totalCheckpoints) {
                    feedbackText.textContent = `Perfect ${exercise.name} form! Keep it up!`;
                    if (voiceEnabled) speak(`Great job with your ${exercise.name}! Perfect form!`);
                } else {
                    feedbackText.textContent = `Some ${exercise.name} form corrections needed:`;
                }
                
                // Update recommendations based on performance
                updateRecommendations(score, checkpointsPassed, totalCheckpoints);
            }
            
            function updateScoreDisplay(score) {
                scoreDisplay.textContent = score;
                
                // Update gauge visualization
                const circumference = 283; // 2 * π * r (where r is 45)
                const offset = circumference - (score / 100) * circumference;
                scoreGaugeFill.style.strokeDashoffset = offset;
                
                // Change color based on score
                if (score > 70) {
                    scoreGaugeFill.style.stroke = '#34a853'; // Green
                } else if (score > 40) {
                    scoreGaugeFill.style.stroke = '#fbbc05'; // Yellow
                } else {
                    scoreGaugeFill.style.stroke = '#ea4335'; // Red
                }
                
                // Update chart
                updateScoreChart(score);
            }
            
            function calculateAngle(a, b, c) {
                if (!a || !b || !c) return 0;
                
                const ab = { x: b.x - a.x, y: b.y - a.y };
                const cb = { x: b.x - c.x, y: b.y - c.y };
                
                const dot = ab.x * cb.x + ab.y * cb.y;
                const cross = ab.x * cb.y - ab.y * cb.x;
                
                return Math.abs(Math.atan2(cross, dot) * 180 / Math.PI);
            }
            
            function clearCanvas() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
            
            function stopCamera() {
                if (video.srcObject) {
                    video.srcObject.getTracks().forEach(track => track.stop());
                }
                
                clearTimeout(animationId);
                clearCanvas();
                
                // Reset buttons
                startBtn.innerHTML = '<span>▶️</span> Start Camera';
                startBtn.disabled = false;
                checkBtn.innerHTML = '<span>🔍</span> Analyze Form';
                checkBtn.disabled = true;
                checkBtn.classList.remove('btn-warning');
                checkBtn.classList.add('btn-secondary');
                stopBtn.disabled = true;
                isChecking = false;
                
                // Hide timer
                timerContainer.classList.add('hidden');
                stopTimer();
                
                // Reset feedback
                feedbackText.textContent = "Camera stopped. Start the camera to begin form analysis.";
                feedbackList.innerHTML = '';
                scoreDisplay.textContent = '--';
                scoreGaugeFill.style.strokeDashoffset = 283;
            }
            
            function updateExerciseInfo() {
                const exercise = exerciseRules[currentExercise];
                if (exercise) {
                    exerciseDescription.innerHTML = `
                        <p><strong>Description:</strong> ${exercise.description}</p>
                        <p><strong>Difficulty:</strong> ${exercise.difficulty} <span class="badge">${exercise.muscles.join(', ')}</span></p>
                        <div class="exercise-tips">
                            <p><strong>Tips:</strong></p>
                            <ul>
                                ${exercise.tips.map(tip => `<li>${tip}</li>`).join('')}
                            </ul>
                        </div>
                    `;
                }
            }
            
            // Timer functions
            function startTimer() {
                if (!timerInterval) {
                    timerInterval = setInterval(updateTimer, 1000);
                    startTimerBtn.disabled = true;
                    stopTimerBtn.disabled = false;
                }
            }
            
            function stopTimer() {
                clearInterval(timerInterval);
                timerInterval = null;
                startTimerBtn.disabled = false;
                stopTimerBtn.disabled = true;
            }
            
            function resetTimer() {
                stopTimer();
                timerSeconds = 0;
                updateTimerDisplay();
            }
            
            function updateTimer() {
                timerSeconds++;
                updateTimerDisplay();
            }
            
            function updateTimerDisplay() {
                const hours = Math.floor(timerSeconds / 3600);
                const minutes = Math.floor((timerSeconds % 3600) / 60);
                const seconds = timerSeconds % 60;
                
                timerDisplay.textContent = 
                    `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            }
            
            // Voice feedback functions
            function enableVoiceFeedback() {
                if ('speechSynthesis' in window) {
                    voiceEnabled = true;
                    enableVoiceBtn.disabled = true;
                    disableVoiceBtn.disabled = false;
                    speak("Voice feedback enabled. Let's get started with your workout!");
                } else {
                    alert("Your browser doesn't support speech synthesis. Try Chrome or Edge.");
                }
            }
            
            function disableVoiceFeedback() {
                voiceEnabled = false;
                enableVoiceBtn.disabled = false;
                disableVoiceBtn.disabled = true;
                speechSynthesis.cancel();
            }
            
            function speak(text) {
                if (!voiceEnabled) return;
                
                speechSynthesis.cancel(); // Cancel any ongoing speech
                
                const utterance = new SpeechSynthesisUtterance(text);
                utterance.rate = 1.0;
                utterance.pitch = 1.0;
                utterance.volume = 1.0;
                
                speechSynthesis.speak(utterance);
            }
            
            // History functions
            async function addToHistory(score) {
                const exercise = exerciseRules[currentExercise];
                if (!exercise) return;
                
                const historyItem = {
                    date: new Date().toISOString(),
                    exercise: currentExercise,
                    exerciseName: exercise.name,
                    score: score,
                    duration: timerSeconds,
                    userId: userId
                };
                
                try {
                    // Add to Firestore
                    await db.collection('workoutHistory').add(historyItem);
                    
                    // Add to local array
                    workoutHistory.unshift(historyItem);
                    
                    // Update display
                    updateHistoryDisplay();
                    updateProgressChart();
                } catch (error) {
                    console.error("Error saving workout history:", error);
                    // Fallback to localStorage if Firestore fails
                    workoutHistory.unshift(historyItem);
                    localStorage.setItem('workoutHistory', JSON.stringify(workoutHistory));
                    updateHistoryDisplay();
                }
            }
            
            async function loadWorkoutHistory() {
                try {
                    // Try to load from Firestore first
                    const snapshot = await db.collection('workoutHistory')
                        .where('userId', '==', userId)
                        .orderBy('date', 'desc')
                        .limit(10)
                        .get();
                    
                    if (!snapshot.empty) {
                        workoutHistory = snapshot.docs.map(doc => doc.data());
                        updateHistoryDisplay();
                        updateProgressChart();
                        return;
                    }
                    
                    // Fallback to localStorage if no Firestore data
                    const localHistory = JSON.parse(localStorage.getItem('workoutHistory')) || [];
                    workoutHistory = localHistory;
                    updateHistoryDisplay();
                } catch (error) {
                    console.error("Error loading workout history:", error);
                    // Fallback to localStorage
                    const localHistory = JSON.parse(localStorage.getItem('workoutHistory')) || [];
                    workoutHistory = localHistory;
                    updateHistoryDisplay();
                }
            }
            
            function updateHistoryDisplay() {
                if (workoutHistory.length === 0) {
                    historyList.innerHTML = '<p>Your workout history will appear here.</p>';
                    return;
                }
                
                historyList.innerHTML = '';
                
                workoutHistory.slice(0, 10).forEach(item => {
                    const date = new Date(item.date);
                    const timeString = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                    const dateString = date.toLocaleDateString();
                    
                    const div = document.createElement('div');
                    div.className = 'history-item';
                    div.innerHTML = `
                        <div>
                            <strong>${item.exerciseName}</strong>
                            <div class="text-sm">${dateString} ${timeString}</div>
                        </div>
                        <div class="history-score">${item.score}%</div>
                    `;
                    
                    historyList.appendChild(div);
                });
            }
            
            // 3D Visualization functions
            function init3DScene() {
                const container = document.getElementById('pose3d');
                
                // Create scene
                pose3dScene = new THREE.Scene();
                pose3dScene.background = new THREE.Color(0xf0f0f0);
                
                // Create camera
                pose3dCamera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
                pose3dCamera.position.set(0, 0, 5);
                
                // Create renderer
                pose3dRenderer = new THREE.WebGLRenderer({ antialias: true });
                pose3dRenderer.setSize(container.clientWidth, container.clientHeight);
                container.appendChild(pose3dRenderer.domElement);
                
                // Add controls
                pose3dControls = new THREE.OrbitControls(pose3dCamera, pose3dRenderer.domElement);
                pose3dControls.enableDamping = true;
                pose3dControls.dampingFactor = 0.25;
                
                // Add lights
                const ambientLight = new THREE.AmbientLight(0x404040);
                pose3dScene.add(ambientLight);
                
                const directionalLight = new THREE.DirectionalLight(0xffffff, 0.5);
                directionalLight.position.set(1, 1, 1);
                pose3dScene.add(directionalLight);
                
                // Add axes helper
                const axesHelper = new THREE.AxesHelper(1);
                pose3dScene.add(axesHelper);
                
                // Start animation loop
                animate3DScene();
            }
            
            function animate3DScene() {
                requestAnimationFrame(animate3DScene);
                pose3dControls.update();
                pose3dRenderer.render(pose3dScene, pose3dCamera);
            }
            
            let skeleton = null;
            let keypointSpheres = [];
            
            function update3DPose(keypoints) {
                // Clear previous pose
                if (skeleton) pose3dScene.remove(skeleton);
                keypointSpheres.forEach(sphere => pose3dScene.remove(sphere));
                keypointSpheres = [];
                
                // Create keypoint spheres
                const sphereGeometry = new THREE.SphereGeometry(0.05, 16, 16);
                const sphereMaterial = new THREE.MeshBasicMaterial({ color: 0xff0000 });
                
                const keypointPositions = {};
                
                keypoints.forEach(kp => {
                    if (kp.score > 0.3) {
                        // Convert 2D coordinates to 3D space
                        const x = (kp.x / canvas.width - 0.5) * 4;
                        const y = -(kp.y / canvas.height - 0.5) * 3;
                        const z = 0; // Flat for now
                        
                        const sphere = new THREE.Mesh(sphereGeometry, sphereMaterial);
                        sphere.position.set(x, y, z);
                        pose3dScene.add(sphere);
                        keypointSpheres.push(sphere);
                        
                        keypointPositions[kp.name] = new THREE.Vector3(x, y, z);
                    }
                });
                
                // Create skeleton
                const skeletonMaterial = new THREE.LineBasicMaterial({ color: 0x0000ff });
                const connections = [
                    ['left_shoulder', 'right_shoulder'],
                    ['left_shoulder', 'left_elbow'],
                    ['left_elbow', 'left_wrist'],
                    ['right_shoulder', 'right_elbow'],
                    ['right_elbow', 'right_wrist'],
                    ['left_shoulder', 'left_hip'],
                    ['right_shoulder', 'right_hip'],
                    ['left_hip', 'right_hip'],
                    ['left_hip', 'left_knee'],
                    ['left_knee', 'left_ankle'],
                    ['right_hip', 'right_knee'],
                    ['right_knee', 'right_ankle']
                ];
                
                const skeletonGeometry = new THREE.BufferGeometry();
                const vertices = [];
                
                connections.forEach(([start, end]) => {
                    if (keypointPositions[start] && keypointPositions[end]) {
                        vertices.push(keypointPositions[start].x, keypointPositions[start].y, keypointPositions[start].z);
                        vertices.push(keypointPositions[end].x, keypointPositions[end].y, keypointPositions[end].z);
                    }
                });
                
                if (vertices.length > 0) {
                    skeletonGeometry.setAttribute('position', new THREE.Float32BufferAttribute(vertices, 3));
                    skeleton = new THREE.LineSegments(skeletonGeometry, skeletonMaterial);
                    pose3dScene.add(skeleton);
                }
            }
            
            // Chart functions
            function initCharts() {
                // Score chart
                const scoreCtx = document.getElementById('scoreChart').getContext('2d');
                scoreChart = new Chart(scoreCtx, {
                    type: 'line',
                    data: {
                        labels: Array(10).fill(''), // Empty labels for recent scores
                        datasets: [{
                            label: 'Recent Scores',
                            data: Array(10).fill(0),
                            borderColor: '#4285f4',
                            backgroundColor: 'rgba(66, 133, 244, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
                
                // Progress chart
                const progressCtx = document.getElementById('progressChart').getContext('2d');
                progressChart = new Chart(progressCtx, {
                    type: 'line',
                    data: {
                        labels: [],
                        datasets: [{
                            label: 'Form Score',
                            data: [],
                            borderColor: '#4285f4',
                            backgroundColor: 'rgba(66, 133, 244, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
                
                updateProgressChart();
            }
            
            function updateScoreChart(score) {
                if (scoreChart) {
                    // Shift all scores to the left and add new score at the end
                    const scores = scoreChart.data.datasets[0].data;
                    scores.shift();
                    scores.push(score);
                    
                    scoreChart.update();
                }
            }
            
            function updateProgressChart() {
                if (!progressChart) return;
                
                // Group history by date
                const historyByDate = {};
                workoutHistory.forEach(item => {
                    const date = new Date(item.date).toLocaleDateString();
                    if (!historyByDate[date]) {
                        historyByDate[date] = [];
                    }
                    historyByDate[date].push(item.score);
                });
                
                // Calculate average scores per date
                const dates = Object.keys(historyByDate);
                const averageScores = dates.map(date => {
                    const scores = historyByDate[date];
                    return scores.reduce((sum, score) => sum + score, 0) / scores.length;
                });
                
                // Update chart
                progressChart.data.labels = dates;
                progressChart.data.datasets[0].data = averageScores;
                progressChart.update();
            }
            
            // Recommendations functions
            function updateRecommendations(score, passed, total) {
                const exercise = exerciseRules[currentExercise];
                if (!exercise) return;
                
                let recommendationsHTML = '';
                
                if (passed === total) {
                    recommendationsHTML = `
                        <div class="recommendation">
                            <h4>Great Job!</h4>
                            <p>Your form is excellent. Consider increasing difficulty by:</p>
                            <ul>
                                <li>Adding weights to your ${exercise.name}</li>
                                <li>Increasing your reps or sets</li>
                                <li>Trying a more advanced variation</li>
                            </ul>
                        </div>
                    `;
                } else if (score > 70) {
                    recommendationsHTML = `
                        <div class="recommendation">
                            <h4>Good Form!</h4>
                            <p>You're doing well with ${exercise.name}. Focus on:</p>
                            <ul>
                                ${exercise.checkpoints
                                    .filter(cp => {
                                        const result = cp.check(previousKeypoints);
                                        return result && !result.passed;
                                    })
                                    .map(cp => `<li>${cp.name}: ${cp.feedback.bad}</li>`)
                                    .join('')}
                            </ul>
                        </div>
                    `;
                } else {
                    recommendationsHTML = `
                        <div class="recommendation">
                            <h4>Needs Improvement</h4>
                            <p>Focus on these areas for your ${exercise.name}:</p>
                            <ul>
                                ${exercise.checkpoints
                                    .filter(cp => {
                                        const result = cp.check(previousKeypoints);
                                        return result && !result.passed;
                                    })
                                    .slice(0, 3)
                                    .map(cp => `<li>${cp.name}: ${cp.feedback.bad}</li>`)
                                    .join('')}
                            </ul>
                            <p>Common mistakes to avoid:</p>
                            <ul>
                                ${exercise.commonMistakes
                                    .map(mistake => `<li>${mistake}</li>`)
                                    .join('')}
                            </ul>
                        </div>
                    `;
                }
                
                // Add exercise tips
                recommendationsHTML += `
                    <div class="recommendation">
                        <h4>${exercise.name} Tips</h4>
                        <ul>
                            ${exercise.tips.map(tip => `<li>${tip}</li>`).join('')}
                        </ul>
                    </div>
                `;
                
                recommendationsContainer.innerHTML = recommendationsHTML;
            }
            
            // Handle window resize
            window.addEventListener('resize', () => {
                if (pose3dRenderer && pose3dCamera) {
                    const container = document.getElementById('pose3d');
                    pose3dCamera.aspect = container.clientWidth / container.clientHeight;
                    pose3dCamera.updateProjectionMatrix();
                    pose3dRenderer.setSize(container.clientWidth, container.clientHeight);
                }
            });
        });
    </script>
</body>
</html>