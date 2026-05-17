<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Employee Management System - Home</title>

     <link rel="icon" type="image/x-icon" href="assets/images/elogo.png">

     <style>
     * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          font-family: 'Poppins', sans-serif;
     }

     body {
          background: linear-gradient(to right, #2c1161 0%, #0c090e 100%);
          color: white;
          min-height: 100vh;
          overflow-x: hidden;
     }

     /* Navbar Styling */
     .navbar {
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 1.5rem 5%;
     }

     .logo img {
          height: 150px;
     }

     .nav-links a {
          text-decoration: none;
          color: rgba(255, 255, 255, 0.8);
          margin-left: 3rem;
          font-weight: 500;
          font-size: 1.2rem;
          transition: color 0.3s ease;
     }

     .nav-links a:hover {
          color: white;
     }

     /* Hero Section Styling */
     .hero-section {
          display: flex;
          align-items: center;
          justify-content: space-between;
          padding: 4rem 5%;
          height: calc(100vh - 80px);
     }

     .text-content {
          flex: 1;
          padding-right: 3rem;
     }

     .text-content h1 {
          font-size: 3.5rem;
          font-weight: 700;
          line-height: 1.2;
          margin-bottom: 1.5rem;
     }

     .text-content p {
          font-size: 1.2rem;
          line-height: 1.8;
          color: rgba(255, 255, 255, 0.7);
          max-width: 600px;
     }

     /* Image Card Styling */
     .image-content {
          flex: 1;
          display: flex;
          justify-content: flex-end;
     }

     .image-card {
          background: white;
          padding: 1.5rem;
          border-radius: 4px;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
          /* ছবি বড় করার জন্য সাইজ বাড়ানো হয়েছে */
          max-width: 3250px;
          width: 100%;
          text-align: center;
     }

     .image-card h3 {
          color: #333;
          font-size: 1.1rem;
          margin-bottom: 1.5rem;
          font-weight: 1000;
          vertical-align: middle;
     }

     .image-card img {
          width: 100%;
          height: auto;
          display: block;
     }

     /* Responsive Design */
     @media (max-width: 968px) {
          .hero-section {
               flex-direction: column;
               height: auto;
               padding: 3rem 5%;
          }

          .text-content {
               padding-right: 0;
               margin-bottom: 3rem;
               text-align: center;
          }

          .text-content p {
               margin: 0 auto;
          }

          .image-content {
               justify-content: center;
          }

          .navbar {
               flex-direction: column;
               gap: 1rem;
          }

          .nav-links a {
               margin: 0 10px;
          }
     }
     </style>
</head>

<body>

     <nav class="navbar">
          <div class="logo">
               <img src="assets/images/elogo.png" alt="EMS Logo">

          </div>
          <div class="nav-links">
               <a href="index.php">Home</a>

               <a href="registration.php">Employee Registration</a>

               <a href="login.php">Employee Dashboard</a>

               <a href="admin/login.php">Admin Dashboard</a>
          </div>
     </nav>

     <main class="hero-section">
          <div class="text-content">
               <h1>Employee<br>Management<br>System</h1>
               <p>
                    Employee management is the process by which employers ensure workers perform their jobs to the best
                    of their abilities so as to achieve business goals. It typically entails building and maintaining
                    healthy relationships with employees, as well as monitoring their daily labor and measuring
                    progress.
               </p>
          </div>

          <div class="image-content">
               <div class="image-card">
                    <h3>A Case study of Foundation Polytechnic</h3>
                    <img src="assets/images/hero-image.jpg" alt="Team Collaboration">
               </div>
          </div>
     </main>

</body>

</html>