// Data
const features = [
    { icon: "👥", title: "Expert Mentors", description: "Connect with certified trainers and experienced fitness enthusiasts" },
    { icon: "🎯", title: "AI Recommendations", description: "Get personalized workout plans based on your goals and fitness level" },
    { icon: "🏆", title: "Points System", description: "Award points to mentors and track your progress with gamification" },
    { icon: "💬", title: "Real-time Chat", description: "Stay connected with your mentors through integrated messaging" },
    { icon: "⚡", title: "Micro Sessions", description: "Book flexible training sessions that fit your schedule" },
    { icon: "🛡️", title: "Safety First", description: "Learn proper form and injury prevention from qualified professionals" }
  ];
  
  const mentors = [
    { name: "Sarah Chen", specialty: "Strength Training", points: 1250, image: "https://images.pexels.com/photos/3768911/pexels-photo-3768911.jpeg?auto=compress&cs=tinysrgb&w=400" },
    { name: "Marcus Johnson", specialty: "Weight Loss", points: 980, image: "https://images.pexels.com/photos/1438761/pexels-photo-1438761.jpeg?auto=compress&cs=tinysrgb&w=400" },
    { name: "Emily Rodriguez", specialty: "Yoga & Flexibility", points: 1100, image: "https://images.pexels.com/photos/3985321/pexels-photo-3985321.jpeg?auto=compress&cs=tinysrgb&w=400" }
  ];
  
  // Render features
  const featuresGrid = document.getElementById("features-grid");
  features.forEach(f => {
    const div = document.createElement("div");
    div.className = "feature-card";
    div.innerHTML = `
      <div class="icon">${f.icon}</div>
      <h3>${f.title}</h3>
      <p>${f.description}</p>
    `;
    featuresGrid.appendChild(div);
  });
  
  // Render mentors
  const mentorsGrid = document.getElementById("mentors-grid");
  mentors.forEach(m => {
    const div = document.createElement("div");
    div.className = "mentor-card";
    div.innerHTML = `
      <img src="${m.image}" alt="${m.name}">
      <div class="mentor-info">
        <h3>${m.name}</h3>
        <div class="mentor-specialty">${m.specialty}</div>
        <div class="points">🏆 ${m.points} points</div>
        <a href="booking.html?mentor=${encodeURIComponent(m.name)}" class="book-btn">Book Session</a>
      </div>
    `;
    mentorsGrid.appendChild(div);
  });
  