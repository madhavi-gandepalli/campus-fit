<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gym Buddy Connect</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6C5CE7;
            --secondary: #FD79A8;
            --dark: #2D3436;
            --light: #F5F6FA;
            --success: #00B894;
            --warning: #FDCB6E;
            --danger: #D63031;
            --card-bg: #FFFFFF;
            --shadow: 0 10px 20px rgba(0,0,0,0.1);
            --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--card-bg);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        header {
            background: var(--gradient);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        header h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        header p {
            opacity: 0.9;
            font-weight: 300;
        }

        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: white;
            position: absolute;
            right: 25px;
            top: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: bold;
            box-shadow: var(--shadow);
        }

        .tabs {
            display: flex;
            background: white;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        .tab {
            flex: 1;
            text-align: center;
            padding: 18px;
            cursor: pointer;
            font-weight: 600;
            color: #777;
            transition: all 0.3s ease;
            position: relative;
        }

        .tab.active {
            color: var(--primary);
        }

        .tab.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50%;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px 3px 0 0;
        }

        .tab i {
            margin-right: 8px;
        }

        .tab-badge {
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-left: 5px;
        }

        .tab-content {
            padding: 25px;
            display: none;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--dark);
            position: relative;
            padding-left: 15px;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 5px;
            height: 70%;
            width: 4px;
            background: var(--gradient);
            border-radius: 4px;
        }

        /* Dashboard Styles */
        .start-workout-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .workout-form {
            display: flex;
            gap: 10px;
        }

        select, button {
            padding: 12px 15px;
            border-radius: 10px;
            border: none;
            font-size: 1rem;
        }

        select {
            flex: 1;
            background: var(--light);
            border: 1px solid rgba(0,0,0,0.1);
        }

        button {
            background: var(--gradient);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 92, 231, 0.4);
        }

        .activities-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .activity-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
        }

        .activity-card:hover {
            transform: translateY(-5px);
        }

        .activity-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-details {
            flex: 1;
        }

        .activity-name {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .activity-type {
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .activity-time {
            color: #777;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        /* Friends Styles */
        .friends-list, .search-results {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .friend-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .friend-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .friend-avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .friend-name {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .friend-status {
            font-size: 0.8rem;
            color: #777;
            margin-bottom: 15px;
        }

        .friend-action {
            width: 100%;
            padding: 8px;
            border-radius: 8px;
            border: none;
            background: var(--success);
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .friend-action.added {
            background: #ddd;
            cursor: default;
        }

        .friend-action:hover:not(.added) {
            background: #00a884;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-box input {
            flex: 1;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.1);
            font-size: 1rem;
        }

        /* Notifications Styles */
        .notifications-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .notification-card {
            background: white;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            align-items: center;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .notification-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 5px;
            background: var(--primary);
        }

        .notification-card.unread {
            background: rgba(108, 92, 231, 0.05);
        }

        .notification-card.unread::before {
            background: var(--danger);
        }

        .notification-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .notification-text {
            flex: 1;
        }

        .notification-time {
            color: #777;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--success);
            color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 1000;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast i {
            font-size: 1.2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                border-radius: 10px;
            }
            
            .tab {
                padding: 15px 10px;
                font-size: 0.9rem;
            }
            
            .tab i {
                margin-right: 5px;
            }
            
            .friends-list, .search-results {
                grid-template-columns: 1fr;
            }
            
            .workout-form {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Gym Buddy Connect</h1>
            <p>Stay connected with your workout partners</p>
            <div class="user-avatar">J</div>
        </header>

        <div class="tabs">
            <div class="tab active" data-tab="dashboard">
                <i class="fas fa-home"></i> Dashboard
            </div>
            <div class="tab" data-tab="friends">
                <i class="fas fa-users"></i> Friends
            </div>
            <div class="tab" data-tab="notifications">
                <i class="fas fa-bell"></i> Notifications
                <span class="tab-badge">2</span>
            </div>
        </div>

        <div id="dashboard" class="tab-content active">
            <div class="start-workout-card">
                <h2 class="section-title">Start New Workout</h2>
                <div class="workout-form">
                    <select id="workout-type">
                        <option value="weight training">🏋️ Weight Training</option>
                        <option value="cardio">🏃 Cardio</option>
                        <option value="yoga">🧘 Yoga</option>
                        <option value="crossfit">🔥 CrossFit</option>
                        <option value="swimming">🏊 Swimming</option>
                    </select>
                    <button id="start-workout"><i class="fas fa-play"></i> Start</button>
                </div>
            </div>

            <h2 class="section-title">Friends Activity</h2>
            <div class="activities-list" id="activities-list">
                <!-- Activities will be added here -->
            </div>
        </div>

        <div id="friends" class="tab-content">
            <h2 class="section-title">My Friends</h2>
            <div class="friends-list" id="friends-list">
                <!-- Friends will be added here -->
            </div>

            <h2 class="section-title">Add New Friends</h2>
            <div class="search-box">
                <input type="text" id="search-friend" placeholder="Search by name...">
                <button id="search-btn"><i class="fas fa-search"></i></button>
            </div>
            <div class="search-results" id="search-results">
                <!-- Search results will be added here -->
            </div>
        </div>

        <div id="notifications" class="tab-content">
            <h2 class="section-title">Recent Notifications</h2>
            <div class="notifications-list" id="notifications-list">
                <!-- Notifications will be added here -->
            </div>
        </div>
    </div>

    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toast-message"></span>
    </div>

    <script>
        // Mock Data
        const currentUser = {
            id: 1,
            name: "John",
            avatar: "J",
            friends: [2, 3]
        };

        const users = [
            { id: 1, name: "John", avatar: "J" },
            { id: 2, name: "Alice", avatar: "A" },
            { id: 3, name: "Bob", avatar: "B" },
            { id: 4, name: "Charlie", avatar: "C" },
            { id: 5, name: "Diana", avatar: "D" },
            { id: 6, name: "Ethan", avatar: "E" }
        ];

        let activities = [
            { userId: 2, name: "Alice", avatar: "A", type: "weight training", time: "2023-06-15T10:30:00" },
            { userId: 3, name: "Bob", avatar: "B", type: "cardio", time: "2023-06-15T09:15:00" },
            { userId: 2, name: "Alice", avatar: "A", type: "yoga", time: "2023-06-14T07:00:00" }
        ];

        let notifications = [
            { id: 1, userId: 2, name: "Alice", avatar: "A", message: "started a weight training workout", time: "2023-06-15T10:30:00", read: false },
            { id: 2, userId: 3, name: "Bob", avatar: "B", message: "started a cardio workout", time: "2023-06-15T09:15:00", read: false },
            { id: 3, userId: 2, name: "Alice", avatar: "A", message: "accepted your friend request", time: "2023-06-14T18:45:00", read: true }
        ];

        // DOM Elements
        const tabButtons = document.querySelectorAll('.tab');
        const tabContents = document.querySelectorAll('.tab-content');
        const notificationBadge = document.querySelector('.tab-badge');
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toast-message');

        // Initialize App
        document.addEventListener('DOMContentLoaded', () => {
            renderDashboard();
            renderFriends();
            renderNotifications();
            updateNotificationBadge();

            // Tab Switching
            tabButtons.forEach(tab => {
                tab.addEventListener('click', () => {
                    // Remove active class from all tabs
                    tabButtons.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));

                    // Add active class to clicked tab
                    tab.classList.add('active');
                    document.getElementById(tab.dataset.tab).classList.add('active');

                    // Mark notifications as read if viewing notifications tab
                    if (tab.dataset.tab === 'notifications') {
                        markNotificationsAsRead();
                    }
                });
            });

            // Start Workout
            document.getElementById('start-workout').addEventListener('click', startWorkout);

            // Search Friends
            document.getElementById('search-btn').addEventListener('click', searchFriends);
            document.getElementById('search-friend').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') searchFriends();
            });
        });

        // Render Dashboard
        function renderDashboard() {
            const activitiesList = document.getElementById('activities-list');
            activitiesList.innerHTML = '';

            activities.sort((a, b) => new Date(b.time) - new Date(a.time));

            activities.forEach(activity => {
                const activityCard = document.createElement('div');
                activityCard.className = 'activity-card';
                activityCard.innerHTML = `
                    <div class="activity-avatar">${activity.avatar}</div>
                    <div class="activity-details">
                        <div class="activity-name">${activity.name}</div>
                        <div class="activity-type">${activity.type}</div>
                        <div class="activity-time">${formatTime(activity.time)}</div>
                    </div>
                `;
                activitiesList.appendChild(activityCard);
            });
        }

        // Render Friends List
        function renderFriends() {
            const friendsList = document.getElementById('friends-list');
            friendsList.innerHTML = '';

            currentUser.friends.forEach(friendId => {
                const friend = users.find(u => u.id === friendId);
                if (friend) {
                    const friendCard = document.createElement('div');
                    friendCard.className = 'friend-card';
                    friendCard.innerHTML = `
                        <div class="friend-avatar">${friend.avatar}</div>
                        <div class="friend-name">${friend.name}</div>
                        <div class="friend-status">Gym Buddy</div>
                        <button class="friend-action added">Friends</button>
                    `;
                    friendsList.appendChild(friendCard);
                }
            });
        }

        // Render Notifications
        function renderNotifications() {
            const notificationsList = document.getElementById('notifications-list');
            notificationsList.innerHTML = '';

            notifications.sort((a, b) => new Date(b.time) - new Date(a.time));

            notifications.forEach(notif => {
                const notificationCard = document.createElement('div');
                notificationCard.className = `notification-card ${notif.read ? '' : 'unread'}`;
                notificationCard.innerHTML = `
                    <div class="notification-avatar">${notif.avatar}</div>
                    <div class="notification-text">
                        <strong>${notif.name}</strong> ${notif.message}
                        <div class="notification-time">${formatTime(notif.time)}</div>
                    </div>
                `;
                notificationsList.appendChild(notificationCard);
            });
        }

        // Search Friends
        function searchFriends() {
            const searchTerm = document.getElementById('search-friend').value.trim().toLowerCase();
            const searchResults = document.getElementById('search-results');
            searchResults.innerHTML = '';

            if (!searchTerm) return;

            const results = users.filter(user => 
                user.id !== currentUser.id &&
                !currentUser.friends.includes(user.id) &&
                user.name.toLowerCase().includes(searchTerm)
            );

            if (results.length === 0) {
                searchResults.innerHTML = '<p style="grid-column:1/-1;text-align:center;color:#777;">No users found</p>';
                return;
            }

            results.forEach(user => {
                const friendCard = document.createElement('div');
                friendCard.className = 'friend-card';
                friendCard.innerHTML = `
                    <div class="friend-avatar">${user.avatar}</div>
                    <div class="friend-name">${user.name}</div>
                    <div class="friend-status">Available</div>
                    <button class="friend-action" data-id="${user.id}">Add Friend</button>
                `;
                searchResults.appendChild(friendCard);
            });

            // Add event listeners to new buttons
            document.querySelectorAll('.friend-action:not(.added)').forEach(btn => {
                btn.addEventListener('click', () => addFriend(btn.dataset.id));
            });
        }

        // Add Friend
        function addFriend(friendId) {
            const id = parseInt(friendId);
            const friend = users.find(u => u.id === id);

            if (!currentUser.friends.includes(id)) {
                currentUser.friends.push(id);
                showToast(`You are now friends with ${friend.name}!`);
                renderFriends();
                searchFriends(); // Refresh search results
            }
        }

        // Start Workout
        function startWorkout() {
            const workoutType = document.getElementById('workout-type').value;
            const typeEmoji = {
                'weight training': '🏋️',
                'cardio': '🏃',
                'yoga': '🧘',
                'crossfit': '🔥',
                'swimming': '🏊'
            }[workoutType] || '💪';

            // Add to activities
            const newActivity = {
                userId: currentUser.id,
                name: currentUser.name,
                avatar: currentUser.avatar,
                type: `${typeEmoji} ${workoutType}`,
                time: new Date().toISOString()
            };
            activities.unshift(newActivity);

            // Create notifications for friends
            currentUser.friends.forEach(friendId => {
                const friend = users.find(u => u.id === friendId);
                if (friend) {
                    const newNotification = {
                        id: notifications.length + 1,
                        userId: currentUser.id,
                        name: currentUser.name,
                        avatar: currentUser.avatar,
                        message: `started a ${workoutType} workout`,
                        time: new Date().toISOString(),
                        read: false
                    };
                    notifications.unshift(newNotification);
                }
            });

            showToast(`Workout started! Your friends have been notified.`);
            renderDashboard();
            updateNotificationBadge();
        }

        // Mark Notifications as Read
        function markNotificationsAsRead() {
            notifications.forEach(notif => notif.read = true);
            updateNotificationBadge();
        }

        // Update Notification Badge
        function updateNotificationBadge() {
            const unreadCount = notifications.filter(n => !n.read).length;
            notificationBadge.textContent = unreadCount;
            notificationBadge.style.display = unreadCount > 0 ? 'inline-flex' : 'none';
        }

        // Show Toast Notification
        function showToast(message) {
            toastMessage.textContent = message;
            toast.classList.add('show');
            
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Format Time
        function formatTime(isoString) {
            const date = new Date(isoString);
            const now = new Date();
            
            // If today, show time
            if (date.toDateString() === now.toDateString()) {
                return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            }
            
            // If yesterday, show "Yesterday"
            const yesterday = new Date(now);
            yesterday.setDate(yesterday.getDate() - 1);
            if (date.toDateString() === yesterday.toDateString()) {
                return 'Yesterday at ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            }
            
            // Otherwise, show date
            return date.toLocaleDateString() + ' at ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }
    </script>
</body>
</html>