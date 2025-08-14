<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mentor Leaderboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

  <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">

      <!-- Header -->
      <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-slate-900 mb-4 flex items-center justify-center">
          <svg class="h-10 w-10 text-yellow-500 mr-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M8 21h8m-8-4h8m-4-4v8M3 4h18M8 4l-4 8h16l-4-8" />
          </svg>
          Mentor Leaderboard
        </h1>
        <p class="text-xl text-slate-600 max-w-2xl mx-auto">
          Celebrating our top-performing mentors based on community recognition and impact
        </p>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
          <!-- Tabs -->
          <div class="flex space-x-1 bg-slate-100 p-1 rounded-xl">
            <button class="flex items-center space-x-2 px-4 py-2 rounded-lg font-medium bg-white text-blue-600 shadow-sm">
              <span>Points</span>
            </button>
            <button class="flex items-center space-x-2 px-4 py-2 rounded-lg font-medium text-slate-600 hover:text-slate-900">
              <span>Rating</span>
            </button>
            <button class="flex items-center space-x-2 px-4 py-2 rounded-lg font-medium text-slate-600 hover:text-slate-900">
              <span>Sessions</span>
            </button>
            <button class="flex items-center space-x-2 px-4 py-2 rounded-lg font-medium text-slate-600 hover:text-slate-900">
              <span>Growth</span>
            </button>
          </div>

          <!-- Time Filter -->
          <div class="flex items-center space-x-3">
            <select class="px-4 py-2 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500">
              <option>All Time</option>
              <option>This Month</option>
              <option>This Week</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Top 3 Podium -->
      <div class="mb-12">
        <div class="grid md:grid-cols-3 gap-6">
          <!-- Example Card -->
          <div class="bg-white rounded-2xl shadow-lg border-2 border-yellow-300 p-6 text-center">
            <img src="https://images.pexels.com/photos/1674752/pexels-photo-1674752.jpeg?auto=compress&cs=tinysrgb&w=150" 
                 alt="David Kim" 
                 class="w-24 h-24 rounded-full mx-auto mb-4 object-cover border-4 border-white shadow-lg">
            <h3 class="text-xl font-semibold text-slate-900 mb-1">David Kim</h3>
            <p class="text-blue-600 font-medium mb-4">Bodybuilding</p>
            <div class="flex justify-center items-center space-x-2 mb-2">
              <span class="font-bold text-lg text-slate-900">1400 pts</span>
            </div>
            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg mx-1">Pro Athlete</span>
            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-lg mx-1">Nutrition Expert</span>
          </div>

          <!-- Repeat for other top 3 mentors -->
        </div>
      </div>

      <!-- Complete Rankings -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200">
          <h3 class="text-xl font-semibold text-slate-900">Complete Rankings</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-slate-50 border-b border-slate-200">
              <tr>
                <th class="px-6 py-4 text-left text-sm font-medium text-slate-600">Rank</th>
                <th class="px-6 py-4 text-left text-sm font-medium text-slate-600">Mentor</th>
                <th class="px-6 py-4 text-center text-sm font-medium text-slate-600">Points</th>
                <th class="px-6 py-4 text-center text-sm font-medium text-slate-600">Rating</th>
                <th class="px-6 py-4 text-center text-sm font-medium text-slate-600">Sessions</th>
                <th class="px-6 py-4 text-center text-sm font-medium text-slate-600">Students</th>
                <th class="px-6 py-4 text-center text-sm font-medium text-slate-600">Growth</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
              <tr>
                <td class="px-6 py-4">#1</td>
                <td class="px-6 py-4 flex items-center space-x-3">
                  <img src="https://images.pexels.com/photos/1674752/pexels-photo-1674752.jpeg?auto=compress&cs=tinysrgb&w=150" 
                       class="w-10 h-10 rounded-full object-cover">
                  <div>
                    <div class="font-medium text-slate-900">David Kim</div>
                    <div class="text-sm text-slate-500">Bodybuilding</div>
                  </div>
                </td>
                <td class="px-6 py-4 text-center">1400</td>
                <td class="px-6 py-4 text-center">4.7</td>
                <td class="px-6 py-4 text-center">98</td>
                <td class="px-6 py-4 text-center">18</td>
                <td class="px-6 py-4 text-center text-green-600 font-medium">+22%</td>
              </tr>
              <!-- Repeat rows -->
            </tbody>
          </table>
        </div>
      </div>

      <!-- Stats -->
      <div class="mt-8 grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 text-center">
          <h3 class="text-2xl font-bold text-slate-900 mb-1">6</h3>
          <p class="text-slate-600">Active Mentors</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 text-center">
          <h3 class="text-2xl font-bold text-slate-900 mb-1">4.8</h3>
          <p class="text-slate-600">Average Rating</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 text-center">
          <h3 class="text-2xl font-bold text-slate-900 mb-1">597</h3>
          <p class="text-slate-600">Total Sessions</p>
        </div>
      </div>

    </div>
  </div>

</body>
</html>
