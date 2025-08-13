
<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = trim($_GET['q'] ?? '');

$sql = "SELECT d.id, d.reference_no, d.title, d.status, d.date_created, d.remarks, s.name AS section_name
        FROM documents d
        LEFT JOIN sections s ON s.id = d.section_id";

if ($search !== '') {
    $sql .= " WHERE d.reference_no LIKE ? OR d.title LIKE ? OR d.status LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%" . $search . "%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $docs = $stmt->get_result();
} else {
    $docs = $conn->query($sql . " ORDER BY d.date_created DESC");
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

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Documents</h3>
  <div>
    <a class="btn btn-primary" href="add_document.php">Add Document</a>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="documents.php">
  <div class="col-auto">
    <input type="text" class="form-control" name="q" placeholder="Search by ref no / title / status" value="<?= htmlspecialchars($search) ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary" type="submit">Search</button>
    <a class="btn btn-outline-dark" href="documents.php">Reset</a>
  </div>
</form>

<div class="table-responsive shadow-sm">
<table class="table table-striped table-hover bg-white">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Reference No</th>
      <th>Title</th>
      <th>Section</th>
      <th>Status</th>
      <th>Date</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php $i=1; while($row = $docs->fetch_assoc()): ?>
    <tr>
      <td><?= $i++; ?></td>
      <td><?= htmlspecialchars($row['reference_no']); ?></td>
      <td><?= htmlspecialchars($row['title']); ?></td>
      <td><?= htmlspecialchars($row['section_name'] ?? 'N/A'); ?></td>
      <td><span class="badge text-bg-secondary"><?= htmlspecialchars($row['status']); ?></span></td>
      <td><?= htmlspecialchars($row['date_created']); ?></td>
      <td>
        <a class="btn btn-sm btn-outline-primary" href="edit_document.php?id=<?= $row['id']; ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="delete_document.php?id=<?= $row['id']; ?>" onclick="return confirm('Delete this document?');">Delete</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

