<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Your Session</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f9ff;
        margin: 0;
        padding: 0;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding: 30px;
        gap: 30px;
    }

    /* Left Card - Mentor Info */
    .mentor-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        width: 280px;
        text-align: center;
    }

    .mentor-card img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 10px;
    }

    .mentor-card h2 {
        margin: 5px 0;
        font-size: 20px;
    }

    .mentor-card a {
        color: #0077ff;
        text-decoration: none;
        font-weight: bold;
    }

    .mentor-info {
        text-align: left;
        margin-top: 15px;
        font-size: 14px;
    }

    .mentor-info div {
        margin: 5px 0;
    }

    /* Right Card - Booking */
    .booking-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        width: 500px;
    }

    .booking-card h2 {
        margin-bottom: 15px;
    }

    .session-type {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .session-option {
        flex: 1;
        padding: 10px;
        text-align: center;
        border: 2px solid #ddd;
        border-radius: 8px;
        cursor: pointer;
    }

    .session-option.active {
        border-color: #0077ff;
        background-color: #eaf3ff;
    }

    /* Date selector */
    .date-list {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .date {
        flex: 1;
        text-align: center;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 6px;
        cursor: pointer;
    }

    .date.active {
        background: #0077ff;
        color: white;
        border-color: #0077ff;
    }

    /* Time selector */
    .time-list {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .time {
        padding: 8px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        cursor: pointer;
    }

    .time.active {
        background: #0077ff;
        color: white;
        border-color: #0077ff;
    }

    textarea {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ddd;
        border-radius: 6px;
        margin-bottom: 20px;
    }

    .summary {
        background: #f9fbff;
        padding: 15px;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .confirm-btn {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        color: white;
        background: linear-gradient(90deg, #4a90e2, #7b61ff);
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .confirm-btn:hover {
        opacity: 0.9;
    }
</style>
</head>
<body>

<div class="container">
    <!-- Mentor Info -->
    <div class="mentor-card">
        <img src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg" alt="Sarah Chen">
        <h2>Sarah Chen</h2>
        <a href="#">Strength Training & Powerlifting</a>
        <div class="mentor-info">
            <div>⭐ <strong>Rating:</strong> 4.9/5</div>
            <div>🏆 <strong>Points:</strong> 1250</div>
            <p>Certified personal trainer specializing in strength training and powerlifting. Helped 100+ clients achieve their fitness goals.</p>
        </div>
    </div>

    <!-- Booking Form -->
    <div class="booking-card">
        <h2>Book Your Session</h2>

        <!-- Session Type -->
        <div class="session-type">
            <div class="session-option active" onclick="selectSession(this)">Online Session<br><small>Via video call</small></div>
            <div class="session-option" onclick="selectSession(this)">In-Person Session<br><small>Campus gym</small></div>
        </div>

        <!-- Select Date -->
        <strong>📅 Select Date</strong>
        <div class="date-list">
            <div class="date active" onclick="selectDate(this)">Mon<br>15</div>
            <div class="date" onclick="selectDate(this)">Tue<br>16</div>
            <div class="date" onclick="selectDate(this)">Wed<br>17</div>
            <div class="date" onclick="selectDate(this)">Thu<br>18</div>
            <div class="date" onclick="selectDate(this)">Fri<br>19</div>
        </div>

        <!-- Select Time -->
        <strong>⏰ Select Time</strong>
        <div class="time-list">
            <div class="time active" onclick="selectTime(this)">9:00 AM</div>
            <div class="time" onclick="selectTime(this)">11:00 AM</div>
            <div class="time" onclick="selectTime(this)">1:00 PM</div>
            <div class="time" onclick="selectTime(this)">4:00 PM</div>
            <div class="time" onclick="selectTime(this)">7:00 PM</div>
        </div>

        <!-- Notes -->
        <label><strong>Session Notes (Optional)</strong></label>
        <textarea placeholder="Any specific goals, areas to focus on, or questions you have..."></textarea>

        <!-- Summary -->
        <div class="summary">
            <strong>Booking Summary</strong><br>
            Mentor: Sarah Chen<br>
            Type: Online<br>
            Date & Time: Tue 16, 9:00 AM
        </div>

        <!-- Confirm Button -->
        <button class="confirm-btn">Confirm Booking</button>
    </div>
</div>

<script>
    function selectSession(el) {
        document.querySelectorAll('.session-option').forEach(e => e.classList.remove('active'));
        el.classList.add('active');
    }

    function selectDate(el) {
        document.querySelectorAll('.date').forEach(e => e.classList.remove('active'));
        el.classList.add('active');
    }

    function selectTime(el) {
        document.querySelectorAll('.time').forEach(e => e.classList.remove('active'));
        el.classList.add('active');
    }
</script>

</body>
</html>
