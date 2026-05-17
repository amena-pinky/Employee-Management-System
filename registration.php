<?php
include('includes/db_connection.php');
$msg = '';
$error = '';

if (isset($_POST['register'])) {
    // ফর্ম থেকে ডাটা নেওয়া
    $fname = $_POST['firstName'];
    $lname = $_POST['lastName'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); 
    $department = $_POST['department'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender']; 
    $phone = $_POST['phone'];
    
    // ডাটাবেসের এরর ঠেকানোর জন্য ডিফল্ট ভ্যালুসমূহ
    $address = "Not Updated"; // ডিফল্ট ঠিকানা
    $city = "Not Updated";    // ডিফল্ট শহর
    $status = 1;              // স্ট্যাটাস অ্যাক্টিভ
    $salary = 0;              // ডিফল্ট স্যালারি ০

    // অটোমেটিক EmpId তৈরি
    $empid = "EMP-" . rand(10000, 99999);

    try {
        // ইমেইল আগে আছে কিনা চেক করা
        $checkSql = "SELECT Email FROM employees WHERE Email = :email";
        $checkQuery = $dbh->prepare($checkSql);
        $checkQuery->bindParam(':email', $email, PDO::PARAM_STR);
        $checkQuery->execute();

        if ($checkQuery->rowCount() > 0) {
            $error = "Email already exists! Please try another.";
        } else {
            // ডাটা ইনসার্ট করা (Address, City ও Salary সহ)
            $sql = "INSERT INTO employees(EmpId, FirstName, LastName, Email, Password, Dob, Gender, Phone, Department, Address, City, Status, salary) VALUES(:empid, :fname, :lname, :email, :password, :dob, :gender, :phone, :dept, :address, :city, :status, :salary)";
            $query = $dbh->prepare($sql);

            $query->bindParam(':empid', $empid, PDO::PARAM_STR);
            $query->bindParam(':fname', $fname, PDO::PARAM_STR);
            $query->bindParam(':lname', $lname, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':password', $password, PDO::PARAM_STR);
            $query->bindParam(':dob', $dob, PDO::PARAM_STR);
            $query->bindParam(':gender', $gender, PDO::PARAM_STR);
            $query->bindParam(':phone', $phone, PDO::PARAM_STR);
            $query->bindParam(':dept', $department, PDO::PARAM_STR);
            $query->bindParam(':address', $address, PDO::PARAM_STR);
            $query->bindParam(':city', $city, PDO::PARAM_STR);
            $query->bindParam(':status', $status, PDO::PARAM_STR);
            $query->bindParam(':salary', $salary, PDO::PARAM_STR);

            $query->execute();
            $lastInsertId = $dbh->lastInsertId();

            if ($lastInsertId) {
                // সফল হলে জাভাস্ক্রিপ্ট দিয়ে লগইন পেজে পাঠিয়ে দেওয়া হবে
                echo "<script>alert('Registration successful! Please Login.'); window.location.href='login.php';</script>";
            } else {
                $error = "Something went wrong. Please try again";
            }
        }
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Employee Registration</title>
     <link rel="icon" type="image/x-icon" href="assets/images/elogo.png">
     <link rel="stylesheet" href="assets/css/bootstrap.min.css">
     <link rel="stylesheet" href="assets/css/font-awesome.min.css">
     <link rel="stylesheet" href="assets/css/themify-icons.css">
     <link rel="stylesheet" href="assets/css/styles.css">
     <link rel="stylesheet" href="assets/css/responsive.css">

     <style>
     body {
          background: linear-gradient(to right, #141e30, #243b55);
          min-height: 100vh;
     }

     .login-box {
          background: #fff;
          padding: 40px;
          border-radius: 10px;
          box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
     }

     .login-form-head h4 {
          color: #333;
          font-weight: 600;
     }

     .form-gp label {
          color: #666;
     }
     </style>
</head>

<body>
     <div class="login-area">
          <div class="container">
               <div class="login-box ptb--50" style="margin-top: 50px; margin-bottom: 50px;">
                    <form method="POST" name="signup">
                         <div class="login-form-head text-center">
                              <h4>Employee Registration</h4>
                              <p>Create your account</p>
                         </div>

                         <div class="login-form-body">
                              <?php if($error){ ?><div class="alert alert-danger"><?php echo htmlentities($error); ?>
                              </div><?php } ?>

                              <div class="row">
                                   <div class="col-md-6">
                                        <div class="form-group">
                                             <label>First Name</label>
                                             <input type="text" name="firstName" class="form-control" required>
                                        </div>
                                   </div>
                                   <div class="col-md-6">
                                        <div class="form-group">
                                             <label>Last Name</label>
                                             <input type="text" name="lastName" class="form-control" required>
                                        </div>
                                   </div>
                              </div>

                              <div class="form-group mt-3">
                                   <label>Email Address</label>
                                   <input type="email" name="email" class="form-control" required>
                              </div>

                              <div class="form-group mt-3">
                                   <label>Password</label>
                                   <input type="password" name="password" class="form-control" required>
                              </div>

                              <div class="row mt-3">
                                   <div class="col-md-6">
                                        <div class="form-group">
                                             <label>Phone Number (11 digits)</label>
                                             <input type="text" name="phone" class="form-control" required
                                                  minlength="11" maxlength="11" pattern="[0-9]{11}"
                                                  title="Please enter exactly 11 digits">
                                        </div>
                                   </div>
                                   <div class="col-md-6">
                                        <div class="form-group">
                                             <label>Gender</label>
                                             <select name="gender" class="form-control" required>
                                                  <option value="">Select Gender</option>
                                                  <option value="Male">Male</option>
                                                  <option value="Female">Female</option>
                                                  <option value="Other">Other</option>
                                             </select>
                                        </div>
                                   </div>
                              </div>

                              <div class="row mt-3">
                                   <div class="col-md-6">
                                        <div class="form-group">
                                             <label>Date of Birth</label>
                                             <input type="date" name="dob" class="form-control" required>
                                        </div>
                                   </div>
                                   <div class="col-md-6">
                                        <div class="form-group">
                                             <label>Department</label>
                                             <select name="department" class="form-control" required>
                                                  <option value="">Select Department</option>
                                                  <option value="IT">IT</option>
                                                  <option value="HR">HR</option>
                                                  <option value="Finance">Finance</option>
                                                  <option value="Marketing">Marketing</option>
                                                  <option value="Technology">Technology</option>
                                                  <option value="Operations">Operations</option>
                                             </select>
                                        </div>
                                   </div>
                              </div>

                              <div class="submit-btn-area mt-4">
                                   <button id="form_submit" type="submit" name="register"
                                        class="btn btn-primary btn-block">Register <i
                                             class="ti-arrow-right"></i></button>
                              </div>

                              <div class="form-footer text-center mt-4">
                                   <p class="text-muted">Already have an account? <a href="login.php">Log in</a></p>
                                   <p class="text-muted"><a href="index.php">Back to Home</a></p>
                              </div>
                         </div>
                    </form>
               </div>
          </div>
     </div>
</body>

</html>