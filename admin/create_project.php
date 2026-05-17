<?php
session_start();
include('../includes/db_connection.php');

// Check admin login
if (empty($_SESSION['admin_login'])) {
    header('location: login.php');
    exit();
}

$page_title = "Assign Project";
$breadcrumb = "Project Management";
?>
<!doctype html>
<html lang="en">

<head>
     <meta charset="utf-8">
     <title>EMS - Assign Project</title>
     <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>
     <?php include '../admin/layout/header.php'; ?>
     <div class="container mt-4">
          <h3>Assign Project</h3>
          <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">'.htmlentities($_SESSION['error']).'</div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['msg'])) {
        echo '<div class="alert alert-success">'.htmlentities($_SESSION['msg']).'</div>';
        unset($_SESSION['msg']);
    }
    ?>
          <form method="POST" enctype="multipart/form-data" action="process_project.php">
               <div class="form-group">
                    <label>Project Title</label>
                    <input type="text" name="title" class="form-control" required>
               </div>
               <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required></textarea>
               </div>
               <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="starting_date" class="form-control" required>
               </div>
               <div class="form-group">
                    <label>Closing Date</label>
                    <input type="date" name="closing_date" class="form-control" required>
               </div>
               <div class="form-group">
                    <label>Upload Document</label>
                    <input type="file" name="documents" class="form-control" required>
               </div>
               <div class="form-group">
                    <label>Assign to Employee</label>
                    <select name="empId" class="form-control" required>
                         <option value="">Choose..</option>
                         <?php
                $sql = "SELECT id, FirstName, LastName FROM employees";
                $query = $dbh->prepare($sql);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                foreach ($results as $result) {
                    echo "<option value='{$result->id}'>{$result->FirstName} {$result->LastName}</option>";
                }
                ?>
                    </select>
               </div>
               <button type="submit" name="add_project" class="btn btn-primary">Add Project</button>
          </form>
     </div>
     <?php include '../admin/layout/footer.php'; ?>
</body>

</html>