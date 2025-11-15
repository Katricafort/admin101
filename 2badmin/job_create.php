<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Create Job</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>

<body class="p-3">
    <h3>Create Job <a href="jobs_list.php" class="btn btn-sm btn-secondary">Back</a></h3>
    <form action="job_store.php" method="POST" enctype="multipart/form-data">
        <div><label>Company name</label><input name="company_name" class="form-control" required></div>
        <div><label>Title</label><input name="title" class="form-control" required></div>
        <div><label>Description</label><textarea name="description" class="form-control"></textarea></div>
        <div><label>Requirements</label><textarea name="requirements" class="form-control"></textarea></div>
        <div><label>Image (optional)</label><input type="file" name="image" accept="image/*" class="form-control"></div>
        <div class="mt-2"><button class="btn btn-success">Create</button></div>
    </form>
</body>

</html>