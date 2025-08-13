
<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM documents WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$doc = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$doc) {
    die("Document not found.");
}

$sections = $conn->query("SELECT id, name FROM sections ORDER BY name");

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reference_no = trim($_POST['reference_no'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $section_id = intval($_POST['section_id'] ?? 0);
    $status = trim($_POST['status'] ?? 'Received');
    $remarks = trim($_POST['remarks'] ?? '');

    if ($reference_no === '' || $title === '') {
        $errors[] = "Reference No and Title are required.";
    }

    if (!$errors) {
        $stmt = $conn->prepare("UPDATE documents SET reference_no=?, title=?, section_id=?, status=?, remarks=? WHERE id=?");
        $stmt->bind_param("ssissi", $reference_no, $title, $section_id, $status, $remarks, $id);
        $stmt->execute();
        header("Location: documents.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Document Tracking System (Mock)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">DTS Mock</a>
    <div class="d-flex">
      <a class="btn btn-outline-light btn-sm" href="documents.php">Documents</a>
      <span class="mx-2"></span>
      <a class="btn btn-outline-warning btn-sm" href="logout.php">Logout</a>
    </div>
  </div>
</nav>
<div class="container py-4">

<h3 class="mb-3">Edit Document</h3>
<?php if ($errors): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
<form method="post" action="edit_document.php?id=<?= $id ?>" class="bg-white p-3 rounded shadow-sm">
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label">Reference No</label>
      <input type="text" name="reference_no" class="form-control" value="<?= htmlspecialchars($doc['reference_no']) ?>" required>
    </div>
    <div class="col-md-8">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($doc['title']) ?>" required>
    </div>
    <div class="col-md-4">
      <label class="form-label">Section</label>
      <select name="section_id" class="form-select">
        <?php while($s = $sections->fetch_assoc()): ?>
          <option value="<?= $s['id'] ?>" <?= $s['id'] == $doc['section_id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <?php foreach (['Received','Processing','Completed'] as $st): ?>
          <option <?= $doc['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-12">
      <label class="form-label">Remarks</label>
      <textarea name="remarks" class="form-control" rows="3"><?= htmlspecialchars($doc['remarks']) ?></textarea>
    </div>
  </div>
  <div class="mt-3">
    <button class="btn btn-primary">Update</button>
    <a class="btn btn-outline-secondary" href="documents.php">Cancel</a>
  </div>
</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

