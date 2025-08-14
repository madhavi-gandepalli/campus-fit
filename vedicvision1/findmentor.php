<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Find Your Perfect Mentor</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f9ff;
        margin: 0;
        padding: 0;
    }

    header {
        text-align: center;
        padding: 30px 20px 10px;
    }

    header h1 {
        font-size: 28px;
        font-weight: bold;
        color: #111;
        margin-bottom: 5px;
    }

    header p {
        color: #555;
        font-size: 16px;
        max-width: 600px;
        margin: auto;
    }

    .search-filter {
        display: flex;
        justify-content: center;
        align-items: center;
        background: white;
        border-radius: 12px;
        padding: 10px;
        max-width: 900px;
        margin: 20px auto;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        gap: 10px;
    }

    .search-filter input {
        flex: 1;
        padding: 10px;
        border: none;
        outline: none;
        font-size: 14px;
    }

    .search-filter button,
    .search-filter select {
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ddd;
        background: #fff;
        cursor: pointer;
    }

    .mentor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        max-width: 1100px;
        margin: auto;
        padding: 10px;
    }

    .mentor-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        transition: 0.3s;
        display: flex;
        flex-direction: column;
    }

    .mentor-card:hover {
        transform: translateY(-5px);
    }

    .mentor-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .mentor-info {
        padding: 15px;
        text-align: left;
        flex-grow: 1;
    }

    .mentor-info h3 {
        margin: 0;
        font-size: 18px;
    }

    .mentor-info a {
        color: #0077ff;
        text-decoration: none;
        font-weight: bold;
    }

    .mentor-info p {
        font-size: 14px;
        color: #555;
        margin: 8px 0;
    }

    .rating {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin: 8px 0;
        color: #ff9800;
    }

    .details {
        font-size: 13px;
        color: #444;
        margin-top: 10px;
    }

    .details span {
        display: block;
        margin-bottom: 4px;
    }

    .book-btn {
        display: block;
        background-color: #00a859;
        color: white;
        text-align: center;
        padding: 10px;
        font-weight: bold;
        text-decoration: none;
        border-radius: 0 0 12px 12px;
        transition: background 0.3s;
    }

    .book-btn:hover {
        background-color: #008a49;
    }
</style>
</head>
<body>

<header>
    <h1>Find Your Perfect Mentor</h1>
    <p>Connect with experienced fitness professionals who can guide you towards your goals</p>
</header>

<div class="search-filter">
    <input type="text" id="searchInput" placeholder="Search mentors by name or specialty...">
    <button>🔍</button>
    <select id="filterSelect">
        <option value="all">All Mentors</option>
        <option value="strength">Strength Training</option>
        <option value="weight">Weight Loss</option>
        <option value="yoga">Yoga</option>
    </select>
</div>

<div class="mentor-grid" id="mentorGrid">
    <!-- Mentor 1 -->
    <div class="mentor-card" data-category="strength">
        <img src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg" alt="Sarah Chen">
        <div class="mentor-info">
            <h3>Sarah Chen</h3>
            <a href="#">Strength Training & Powerlifting</a>
            <div class="rating">
                <span>⭐ 4.9</span>
                <span>🏆 1250</span>
            </div>
            <p>Certified personal trainer specializing in strength training and powerlifting. Helped 100+ clients achieve their fitness goals.</p>
            <div class="details">
                <span>🟢 5 years experience</span>
            </div>
        </div>
        <a href="booking.php" class="book-btn" onclick="bookSession('Sarah Chen')">Book Session</a>
    </div>

    <!-- Mentor 2 -->
    <div class="mentor-card" data-category="weight">
        <img src="https://images.pexels.com/photos/3408744/pexels-photo-3408744.jpeg" alt="Marcus Johnson">
        <div class="mentor-info">
            <h3>Marcus Johnson</h3>
            <a href="#">Weight Loss & Cardio</a>
            <div class="rating">
                <span>⭐ 4.8</span>
                <span>🏆 980</span>
            </div>
            <p>Former athlete turned fitness mentor. Specializes in sustainable weight loss and cardiovascular health.</p>
            <div class="details">
                <span>🟢 3 years experience</span>
            </div>
        </div>
        <a href="booking1.php" class="book-btn" onclick="bookSession('Marcus Johnson')">Book Session</a>
    </div>

    <!-- Mentor 3 -->
    <div class="mentor-card" data-category="yoga">
        <img src="https://images.pexels.com/photos/3985062/pexels-photo-3985062.jpeg" alt="Emily Rodriguez">
        <div class="mentor-info">
            <h3>Emily Rodriguez</h3>
            <a href="#">Yoga & Flexibility</a>
            <div class="rating">
                <span>⭐ 4.9</span>
                <span>🏆 1100</span>
            </div>
            <p>RYT-500 certified yoga instructor with expertise in flexibility, mindfulness, and injury rehabilitation.</p>
            <div class="details">
                <span>🟢 4 years experience</span>
            </div>
        </div>
        <a href="booking2.php" class="book-btn" onclick="bookSession('Emily Rodriguez')">Book Session</a>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const filterSelect = document.getElementById('filterSelect');
    const mentorCards = document.querySelectorAll('.mentor-card');

    function filterMentors() {
        const searchText = searchInput.value.toLowerCase();
        const filterValue = filterSelect.value;

        mentorCards.forEach(card => {
            const name = card.querySelector('h3').textContent.toLowerCase();
            const specialty = card.querySelector('a').textContent.toLowerCase();
            const category = card.dataset.category;

            if (
                (name.includes(searchText) || specialty.includes(searchText)) &&
                (filterValue === 'all' || category === filterValue)
            ) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterMentors);
    filterSelect.addEventListener('change', filterMentors);

    function bookSession(name) {
        alert(`Booking session with ${name}...`);
    }
</script>

</body>
</html>
