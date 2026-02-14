<?php
require_once "db.php";

// Helper: basic safe getter
function post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : "";
}

// ADD
if (isset($_POST["action"]) && $_POST["action"] === "add") {
    $name = post("name");
    $dob = post("dob");
    $favorite_color = post("favorite_color");
    $favorite_place = post("favorite_place");
    $nickname = post("nickname");

    $stmt = $conn->prepare("INSERT INTO people (name, dob, favorite_color, favorite_place, nickname) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $dob, $favorite_color, $favorite_place, $nickname);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

// UPDATE
if (isset($_POST["action"]) && $_POST["action"] === "update") {
    $id = (int)post("id");
    $name = post("name");
    $dob = post("dob");
    $favorite_color = post("favorite_color");
    $favorite_place = post("favorite_place");
    $nickname = post("nickname");

    $stmt = $conn->prepare("UPDATE people SET name=?, dob=?, favorite_color=?, favorite_place=?, nickname=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $dob, $favorite_color, $favorite_place, $nickname, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

// DELETE
if (isset($_POST["action"]) && $_POST["action"] === "delete") {
    $id = (int)post("id");
    $stmt = $conn->prepare("DELETE FROM people WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit;
}

// If editing, load that row
$editRow = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];
    $stmt = $conn->prepare("SELECT * FROM people WHERE id=?");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    $editRow = $result->fetch_assoc();
    $stmt->close();
}

// Load all rows for display
$rows = [];
$res = $conn->query("SELECT * FROM people ORDER BY id DESC");
if ($res) {
    while ($r = $res->fetch_assoc()) $rows[] = $r;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tenney Wk 3 Performance Assessment</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    h1 { margin-bottom: 10px; }
    form { border: 1px solid #ccc; padding: 16px; border-radius: 8px; max-width: 600px; }
    label { display:block; margin-top: 10px; }
    input { width: 100%; padding: 8px; margin-top: 4px; }
    .btns { margin-top: 14px; display:flex; gap:10px; }
    button { padding: 10px 14px; cursor:pointer; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align:left; }
    .actions a { margin-right: 10px; }
    .note { color:#555; margin-top: 6px; }
  </style>
</head>
<body>

<h1>Tenney Wk 3 Performance Assessment</h1>
<div class="note">Single-page PHP app connected to the <strong>sdc310_wk3pa</strong> database.</div>

<form method="post" action="index.php">
  <?php if ($editRow): ?>
    <input type="hidden" name="id" value="<?= htmlspecialchars($editRow["id"]) ?>">
    <input type="hidden" name="action" value="update">
  <?php else: ?>
    <input type="hidden" name="action" value="add">
  <?php endif; ?>

  <label>Name</label>
  <input type="text" name="name" required value="<?= htmlspecialchars($editRow["name"] ?? "") ?>">

  <label>Date of Birth</label>
  <input type="date" name="dob" required value="<?= htmlspecialchars($editRow["dob"] ?? "") ?>">

  <label>Favorite Color</label>
  <input type="text" name="favorite_color" value="<?= htmlspecialchars($editRow["favorite_color"] ?? "") ?>">

  <label>Favorite Place To Visit</label>
  <input type="text" name="favorite_place" value="<?= htmlspecialchars($editRow["favorite_place"] ?? "") ?>">

  <label>Nickname</label>
  <input type="text" name="nickname" value="<?= htmlspecialchars($editRow["nickname"] ?? "") ?>">

  <div class="btns">
    <button type="submit"><?= $editRow ? "Update" : "Add" ?></button>
    <?php if ($editRow): ?>
      <a href="index.php"><button type="button">Cancel</button></a>
    <?php endif; ?>
  </div>
</form>

<h2>Stored Personal Information</h2>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>DOB</th>
      <th>Favorite Color</th>
      <th>Favorite Place</th>
      <th>Nickname</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (count($rows) === 0): ?>
      <tr><td colspan="7">No records yet.</td></tr>
    <?php else: ?>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r["id"]) ?></td>
          <td><?= htmlspecialchars($r["name"]) ?></td>
          <td><?= htmlspecialchars($r["dob"]) ?></td>
          <td><?= htmlspecialchars($r["favorite_color"]) ?></td>
          <td><?= htmlspecialchars($r["favorite_place"]) ?></td>
          <td><?= htmlspecialchars($r["nickname"]) ?></td>
          <td class="actions">
            <a href="index.php?edit=<?= (int)$r["id"] ?>">Edit</a>

            <form method="post" action="index.php" style="display:inline;" onsubmit="return confirm('Delete this record?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
              <button type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
