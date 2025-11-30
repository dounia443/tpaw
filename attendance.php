<?php
// attendance.php - updated UI with AP & PA per session + sorting controls
require_once __DIR__ . '/config.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Attendance</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .session-cell { min-width: 120px; }
    .status-text { font-size: 12px; color: #374151; margin-top:4px; display:block; text-align:center; }
    .sort-btn { cursor:pointer; padding:6px 8px; border-radius:6px; border:1px solid #e5e7eb; background:#fff; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen p-6">
  <div class="max-w-6xl mx-auto">

    <header class="flex items-center justify-between mb-6">
      <div>
        <h1 class="text-2xl font-bold">Attendance System (6 sessions)</h1>
        <p class="text-sm text-gray-600">AP = Present, PA = Participated</p>
      </div>
      <nav class="space-x-2">
        <a href="attendance.php" class="px-4 py-2 rounded bg-blue-600 text-white">Attendance</a>
        <a href="reports.php" class="px-4 py-2 rounded bg-gray-100">Reports</a>
      </nav>
    </header>

    <section class="bg-white rounded shadow p-4 mb-4">
      <div class="flex items-center justify-between">
        <div class="flex gap-2 items-center">
          <input id="search" placeholder="Search by name or id" class="border p-2 rounded" />
          <button id="refreshBtn" class="px-3 py-1 rounded border">Refresh</button>
        </div>

        <div class="flex gap-2 items-center">
          <div class="text-sm text-gray-600 mr-2">Sort:</div>
          <select id="sortField" class="border p-2 rounded">
            <option value="id">ID</option>
            <option value="first_name">First</option>
            <option value="last_name">Last</option>
            <option value="AP_total">AP Total</option>
            <option value="PA_total">PA Total</option>
            <option value="Absent_total">Absent Total</option>
          </select>
          <button id="sortDirBtn" class="sort-btn" data-dir="desc">Desc ↓</button>
        </div>
      </div>
    </section>

    <section class="bg-white rounded shadow p-4">
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm" id="studentsTable">
          <thead>
            <tr class="bg-gray-100">
              <th class="p-2 border">ID</th>
              <th class="p-2 border">Last</th>
              <th class="p-2 border">First</th>
              <th class="p-2 border">Email</th>

              <!-- Sessions: display AP and PA checkboxes side-by-side -->
              <?php for($i=1;$i<=6;$i++): ?>
                <th class="p-2 border session-cell">S<?= $i ?> <div class="text-xs text-gray-500">AP / PA</div></th>
              <?php endfor; ?>

              <th class="p-2 border">AP Total</th>
              <th class="p-2 border">Absent</th>
              <th class="p-2 border">PA Total</th>
              <th class="p-2 border">Actions</th>
            </tr>
          </thead>
          <tbody id="studentsTbody">
            <!-- filled by JS -->
          </tbody>
        </table>
      </div>
    </section>

  </div>

  <script src="assets/js/ajax.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
