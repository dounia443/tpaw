<?php
// tutorial3/take_attendance.php
require_once __DIR__ . '/config.php';

$today = date('Y-m-d');
$msg = '';
$action = $_POST['action'] ?? '';

if ($action === 'save') {
    // data structure: attendance[studentid][S1] = 1 or not set
    $attendance = $_POST['attendance'] ?? [];
    $saved = 0; $errors = [];

    foreach ($attendance as $student_id => $vals) {
        // prepare values S1..S6
        $s = [];
        for ($i=1;$i<=6;$i++) $s["S{$i}"] = empty($vals["S{$i}"]) ? 0 : 1;

        try {
            // attempt insert; unique constraint (session_date, student_id) prevents duplicates
            $ins = $db->prepare("INSERT INTO t3_daily_attendance (session_date, student_id, S1,S2,S3,S4,S5,S6, saved_by) VALUES (?, ?, ?,?,?,?,?,?, ?, ?)");
            $ins->execute([$today, (int)$student_id, $s['S1'],$s['S2'],$s['S3'],$s['S4'],$s['S5'],$s['S6'], 'web']);
            $saved++;
        } catch (Exception $e) {
            // if exists, optionally update
            if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'duplicate') !== false) {
                // update instead
                $upd = $db->prepare("UPDATE t3_daily_attendance SET S1=?,S2=?,S3=?,S4=?,S5=?,S6=?, saved_by=? WHERE session_date=? AND student_id=?");
                $upd->execute([$s['S1'],$s['S2'],$s['S3'],$s['S4'],$s['S5'],$s['S6'],'web',$today,(int)$student_id]);
                $saved++;
            } else {
                $errors[] = "ID {$student_id}: " . $e->getMessage();
            }
        }
    }

    if ($saved > 0) $msg = "Saved attendance for {$saved} students for {$today}.";
    if ($errors) $msg .= " Errors: " . implode('; ', $errors);
}

// load students
$students = $db->query("SELECT id, first_name, last_name FROM students ORDER BY id ASC")->fetchAll();

// check if any attendance exists for today
$existsStmt = $db->prepare("SELECT COUNT(*) FROM t3_daily_attendance WHERE session_date = ?");
$existsStmt->execute([$today]);
$existsCount = $existsStmt->fetchColumn();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>T3 - Take attendance</title></head>
<body style="font-family:Arial,sans-serif;margin:20px">
  <h2>Take Attendance for <?=htmlspecialchars($today)?></h2>
  <?php if($msg): ?><p style="padding:8px;background:#eef"><?=htmlspecialchars($msg)?></p><?php endif;?>

  <?php if($existsCount > 0): ?>
    <p style="background:#fff3cd;padding:10px;border-radius:4px">Warning: Attendance for today already has entries (<?=intval($existsCount)?> rows). Submitting will <strong>insert</strong> missing students and <strong>update</strong> existing rows.</p>
  <?php endif; ?>

  <form method="post">
    <input type="hidden" name="action" value="save">
    <table border="1" cellpadding="6" cellspacing="0">
      <thead>
        <tr><th>ID</th><th>Name</th><?php for($i=1;$i<=6;$i++) echo "<th>S{$i}</th>"; ?></tr>
      </thead>
      <tbody>
      <?php foreach($students as $st): ?>
        <tr>
          <td><?=htmlspecialchars($st['id'])?></td>
          <td><?=htmlspecialchars($st['first_name'].' '.$st['last_name'])?></td>
          <?php for($i=1;$i<=6;$i++): ?>
            <td style="text-align:center">
              <input type="checkbox" name="attendance[<?=htmlspecialchars($st['id'])?>][S<?= $i ?>]" value="1">
            </td>
          <?php endfor; ?>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p style="margin-top:10px"><button type="submit">Save attendance for <?=htmlspecialchars($today)?></button></p>
  </form>

  <p><a href="index.php">Back</a></p>
</body>
</html>
