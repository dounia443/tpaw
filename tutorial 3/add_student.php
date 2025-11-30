<?php
// tutorial3/add_student.php
require_once __DIR__ . '/config.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['student_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $group = trim($_POST['group'] ?? '');

    // simple validation
    if ($id === '' || !ctype_digit($id)) {
        $msg = "Student ID is required and must be numeric.";
    } elseif ($name === '') {
        $msg = "Name is required.";
    } else {
        // split name simple: first/last (store in first_name/last_name)
        $parts = preg_split('/\s+/', $name, 2);
        $first = $parts[0];
        $last = $parts[1] ?? '';

        try {
            // check duplicate
            $chk = $db->prepare("SELECT COUNT(*) FROM students WHERE id = ?");
            $chk->execute([(int)$id]);
            if ($chk->fetchColumn() > 0) {
                $msg = "Student ID already exists.";
            } else {
                $ins = $db->prepare("INSERT INTO students (id, first_name, last_name, email) VALUES (?, ?, ?, ?)");
                $ins->execute([(int)$id, $first, $last, ""]);
                // initialize an empty row in t3_daily_attendance not required; will be created when attendance saved
                $msg = "Student added successfully.";
            }
        } catch (Exception $e) {
            $msg = "DB Error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>T3 - Add student</title></head>
<body style="font-family:Arial,sans-serif;margin:20px">
  <h2>Tutorial 3 — Add Student</h2>
  <?php if($msg): ?><p style="padding:8px;background:#f0f0f0;border-radius:4px;"><?=htmlspecialchars($msg)?></p><?php endif;?>
  <form method="post">
    <label>Student ID (numbers only)<br><input name="student_id" required></label><br><br>
    <label>Full Name<br><input name="name" required></label><br><br>
    <label>Group (optional)<br><input name="group"></label><br><br>
    <button type="submit">Add Student</button>
  </form>
  <p><a href="index.php">Back</a></p>
</body>
</html>
