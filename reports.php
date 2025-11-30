<?php
require_once __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Reports</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">
  <div class="max-w-6xl mx-auto p-6">
    <header class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold">Reports</h1>
        <p class="text-sm text-gray-600">Attendance summary & charts</p>
      </div>
      <div>
        <a href="attendance.php" class="px-4 py-2 bg-gray-200 rounded">Back to Attendance</a>
      </div>
    </header>

    <section class="bg-white rounded shadow p-4 mb-6">
      <h2 class="font-semibold mb-3">Summary</h2>
      <div id="summary" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-3 border rounded">
          <div class="text-sm text-gray-500">Total Students</div>
          <div id="totalStudents" class="text-2xl font-bold">0</div>
        </div>
        <div class="p-3 border rounded">
          <div class="text-sm text-gray-500">Total Present (all sessions)</div>
          <div id="totalPresent" class="text-2xl font-bold">0</div>
        </div>
        <div class="p-3 border rounded">
          <div class="text-sm text-gray-500">Total Absent (all sessions)</div>
          <div id="totalAbsent" class="text-2xl font-bold">0</div>
        </div>
      </div>
    </section>

    <section class="bg-white rounded shadow p-4">
      <h2 class="font-semibold mb-3">Presence per Student</h2>
      <canvas id="presentChart" height="120"></canvas>
    </section>
  </div>

  <script src="assets/js/ajax.js"></script>
  <script>
    async function loadReports() {
      const res = await apiGet('api/get_reports.php');
      if (!res.success) {
        alert('Failed to load reports: ' + (res.error || 'Unknown'));
        return;
      }
      document.getElementById('totalStudents').textContent = res.report.length;
      document.getElementById('totalPresent').textContent = res.tot_present;
      document.getElementById('totalAbsent').textContent = res.tot_absent;

      const labels = res.report.map(r => r.name);
      const data = res.report.map(r => r.present);

      const ctx = document.getElementById('presentChart').getContext('2d');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Present (out of 6)',
            data,
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          scales: { y: { beginAtZero: true, max: 6 } }
        }
      });
    }

    loadReports();
  </script>
</body>
</html>
