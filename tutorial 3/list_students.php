<?php
// tutorial3/list_students.php
require_once __DIR__ . '/config.php';

$rows = [];
try {
    $stmt = $db->query("SELECT id, first_name, last_name, email FROM students ORDER BY id ASC");
    $rows = $stmt->fetchAll();
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>T3 - List students</title></head>
<body style="font-family:Arial,sans-serif;margin:20px">
  <h2>Students</h2>
  <?php if(!empty($error)): ?><p style="color:red"><?=htmlspecialchars($error)?></p><?php endif;?>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>First</th><th>Last</th><th>Email</th></tr>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?=htmlspecialchars($r['id'])?></td>
        <td><?=htmlspecialchars($r['first_name'])?></td>
        <td><?=htmlspecialchars($r['last_name'])?></td>
        <td><?=htmlspecialchars($r['email'])?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><a href="index.php">Back</a></p>
</body>
</html>
