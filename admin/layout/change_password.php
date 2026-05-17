<?php
session_start();
include('../includes/db_connection.php');

// Admin login session check
if (!isset($_SESSION['admin_login'])) {
    header('location:login.php');
    exit();
}

$success_message = "";
$error_message = "";

if (isset($_POST['update_password'])) {

    $old_password = trim($_POST['old_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($new_password !== $confirm_password) {
        $error_message = "New password and confirm password do not match!";
    } else {

        $username = $_SESSION['admin_login'];

        // Fetch current password hash
        $sql = "SELECT Password FROM admin WHERE UserName = :username";
        $query = $dbh->prepare($sql);
        $query->bindParam(':username', $username, PDO::PARAM_STR);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_OBJ);

        if ($result && password_verify($old_password, $result->Password)) {

            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password in database
            $updateSql = "UPDATE admin SET Password = :password WHERE UserName = :username";
            $updateQuery = $dbh->prepare($updateSql);
            $updateQuery->bindParam(':password', $hashed_password, PDO::PARAM_STR);
            $updateQuery->bindParam(':username', $username, PDO::PARAM_STR);
            $updateQuery->execute();

            $success_message = "Password updated successfully!";
        } else {
            $error_message = "Old password is incorrect!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <title>Change Password</title>
     <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>

<body>

     <div class="container mt-5">
          <div class="row justify-content-center">
               <div class="col-md-5">
                    <div class="card">
                         <div class="card-header text-center">
                              <h4>Change Admin Password</h4>
                         </div>
                         <div class="card-body">

                              <?php if ($error_message) { ?>
                              <div class="alert alert-danger"><?php echo $error_message; ?></div>
                              <?php } ?>

                              <?php if ($success_message) { ?>
                              <div class="alert alert-success"><?php echo $success_message; ?></div>
                              <?php } ?>

                              <form method="POST">
                                   <div class="form-group mb-3">
                                        <label>Old Password</label>
                                        <input type="password" name="old_password" class="form-control" required>
                                   </div>

                                   <div class="form-group mb-3">
                                        <label>New Password</label>
                                        <input type="password" name="new_password" class="form-control" required>
                                   </div>

                                   <div class="form-group mb-3">
                                        <label>Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control" required>
                                   </div>

                                   <button type="submit" name="update_password" class="btn btn-primary w-100">
                                        Update Password
                                   </button>
                              </form>

                         </div>
                    </div>
               </div>
          </div>
     </div>

</body>

</html>