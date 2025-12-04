<?php 
require_once "../config/db.php";

// ----- SEARCH -----
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// ----- SORTING -----
$allowed_sort = ['id', 'name', 'marks'];
$sort_by = isset($_GET['sort_by']) && in_array($_GET['sort_by'], $allowed_sort) ? $_GET['sort_by'] : 'id';
$order = isset($_GET['order']) && in_array($_GET['order'], ['ASC', 'DESC']) ? $_GET['order'] : 'ASC';

// ----- PAGINATION -----
$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// ----- BASE QUERY -----
$sql = "SELECT * FROM students WHERE 1";

// SEARCH FILTER
if (!empty($search)) {
    $search_param = "%$search%";
    $sql .= " AND (name LIKE ? OR email LIKE ? OR course LIKE ?)";
}

// SORTING
$sql .= " ORDER BY $sort_by $order";

// PAGINATION
$sql .= " LIMIT ?, ?";

// ----- PREPARED STATEMENT -----
$stmt = $conn->prepare($sql);
if (!empty($search)) {
    $stmt->bind_param("sssii", $search_param, $search_param, $search_param, $start, $limit);
} else {
    $stmt->bind_param("ii", $start, $limit);
}
$stmt->execute();
$result = $stmt->get_result();

// ----- TOTAL RECORDS FOR PAGINATION -----
$count_sql = "SELECT COUNT(*) AS total FROM students WHERE 1";
if (!empty($search)) {
    $count_sql .= " AND (name LIKE ? OR email LIKE ? OR course LIKE ?)";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->bind_param("sss", $search_param, $search_param, $search_param);
} else {
    $count_stmt = $conn->prepare($count_sql);
}
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);

// HEADER
include "../includes/header.php";
?>

<link rel="stylesheet" href="../assets/css/list.css">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Students List</h3>
    <a href="create.php" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Add Student
    </a>
</div>

<!-- Search Form -->
<form class="row mb-3" method="GET">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Search..."
               value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="list.php" class="btn btn-secondary">Clear</a>
    </div>
</form>

<!-- Students Table -->
<div class="table-responsive shadow">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th><a href="?sort_by=id&order=<?= $sort_by=='id' && $order=='ASC' ? 'DESC' : 'ASC' ?>&search=<?= $search ?>">ID <?= $sort_by=='id' ? ($order=='ASC' ? '↑' : '↓') : '' ?></a></th>
                <th><a href="?sort_by=name&order=<?= $sort_by=='name' && $order=='ASC' ? 'DESC' : 'ASC' ?>&search=<?= $search ?>">Name <?= $sort_by=='name' ? ($order=='ASC' ? '↑' : '↓') : '' ?></a></th>
                <th>Email</th>
                <th>Course</th>
                <th><a href="?sort_by=marks&order=<?= $sort_by=='marks' && $order=='ASC' ? 'DESC' : 'ASC' ?>&search=<?= $search ?>">Marks <?= $sort_by=='marks' ? ($order=='ASC' ? '↑' : '↓') : '' ?></a></th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <?php
                    $color = $row['marks'] >= 75 ? 'green' :
                             ($row['marks'] >= 50 ? 'blue' : 'red');
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['course']) ?></td>
                    <td style="color: <?= $color ?>;"><?= $row['marks'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');"><i class="bi bi-trash"></i> Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center text-danger">No records found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center mt-3">
        <?php if ($page > 1): ?>
            <li class="page-item"><a class="page-link" href="?page=<?= $page-1 ?>&search=<?= $search ?>&sort_by=<?= $sort_by ?>&order=<?= $order ?>">Previous</a></li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= $i==$page ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>&sort_by=<?= $sort_by ?>&order=<?= $order ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
            <li class="page-item"><a class="page-link" href="?page=<?= $page+1 ?>&search=<?= $search ?>&sort_by=<?= $sort_by ?>&order=<?= $order ?>">Next</a></li>
        <?php endif; ?>
    </ul>
</nav>

<?php include "../includes/footer.php"; ?>
