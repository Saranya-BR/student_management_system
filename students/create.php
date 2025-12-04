<?php
require_once "../config/db.php";
include "../includes/header.php";

$name = $email = $course = $marks = "";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name   = trim($_POST["name"]);
    $email  = trim($_POST["email"]);
    $course = trim($_POST["course"]);
    $marks  = (int)$_POST["marks"];

    if (empty($name) || empty($email) || empty($course) || empty($marks)) {
        $error = "All fields are required!";
    } else {
        // Check if email exists (prepared statement)
        $check_stmt = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_res = $check_stmt->get_result();

        if ($check_res->num_rows > 0) {
            $error = "Email already exists!";
        } else {
            // Insert new student (prepared statement)
            $insert_stmt = $conn->prepare("INSERT INTO students (name, email, course, marks) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param("sssi", $name, $email, $course, $marks);

            if ($insert_stmt->execute()) {
                header("Location: list.php?added=success");
                    exit();}  
            else {
                $error = "Error: " . $conn->error;}

        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/add.css">
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-sm">
                <div class="card-header text-center">
                    <h4 class="mb-0"><i class="bi bi-person-plus-fill me-2"></i>Add New Student</h4>
                </div>
                <div class="card-body">

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> <?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Student Name</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Course</label>
                            <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($course) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Marks</label>
                            <input type="number" name="marks" class="form-control" value="<?= htmlspecialchars($marks) ?>" required>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="list.php" class="btn btn-secondary btn-custom">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-custom">
                                <i class="bi bi-check-circle"></i> Add Student
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include "../includes/footer.php"; ?>
