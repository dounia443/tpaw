<?php
// tutorial3/index.php
require_once __DIR__ . '/config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Tutorial 3 - Attendance</title>
  <style>body{font-family:Arial,sans-serif;margin:20px;} a{display:inline-block;margin:6px 10px;padding:8px 12px;background:#2b6cb0;color:#fff;text-decoration:none;border-radius:4px}</style>
</head>
<body>
  <h1>Tutorial 3 — Attendance Module</h1>
  <nav>
    <a href="add_student.php">Add student (T3)</a>
    <a href="list_students.php">List students</a>
    <a href="take_attendance.php">Take today's attendance</a>
    <a href="close_session.php">Close today's session</a>
  </nav>
  <p style="color:#666">This module uses the same database and students table but stores daily attendance in its own table <code>t3_daily_attendance</code>.</p>
</body>
</html>
