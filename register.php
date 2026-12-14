
<?php

// Start session
session_start();

// Include database connection
 include './db/db.php';

// Check if user is already logged in
if(isset($_SESSION['user_id'])) {
    // Redirect based on user role
    if($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../student/dashboard.php");
    }
    exit;
}


// Initialize error variable
$error = "";

// Process login form
if(isset($_POST['submit'])) {
   // Get form data
  $username = $_POST['username'];
  $email = $_POST['email'];
   $password = $_POST['password'];
   
   // Validate password strength
   if (strlen($password) < 8) {
       $_SESSION['error'] = 'Password must be at least 8 characters long';
       header("Location: ./register.php");
       exit;
   }
    // Validate input
    if(empty($username) || empty($password)) {
        $error = "Username and password are required";
    } else {
      
      $sql = "SELECT * FROM users WHERE email = '$email' OR username = '$username'";
      $result = mysqli_query($conn, $sql);
      
      if (mysqli_num_rows($result) > 0) {
          $_SESSION['error'] = 'Username or email already exists';
          header("Location: ./register.php");
          exit;
      } else {
          // Process the data if validation passes
          $data = $_POST;
          $query = "INSERT INTO users (username, email, password, role,status) VALUES ('".$data['username']."', '".$data['email']."', '".md5($data['password'])."', 'student','approved' )";
          $result = mysqli_query($conn, $query);
            
          $sql = "SELECT id, username, password, role, status FROM users WHERE username = '{$data['username']}' && password = '".md5($data['password'])."'";
          $result = mysqli_query($conn, $sql);        
          if($result->num_rows == 1) {
              $user = mysqli_fetch_assoc($result);
              
                  if($user['status'] == 'approved') {
                      // Set session variables
                      $_SESSION['user_id'] = $user['id'];
                      $_SESSION['username'] = $user['username'];
                      $_SESSION['role'] = $user['role'];
                      
                      // Redirect based on user role
                      if($user['role'] == 'admin') {
                          header("Location: admin/dashboard.php");
                      } else {
                          header("Location: student/profile.php");
                      }
                      exit;
                  } else {
                      $error = "Your account is pending approval";
                  }
              
          }
          
     }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register — UU Transport Portal</title>

  <!-- Google Font: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="/asset/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/asset/dist/css/adminlte.min.css">
  <style>
    body.auth-bg {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #0284c7 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }
    .auth-card {
      width: 100%;
      max-width: 440px;
      border: 0;
      border-radius: 1.15rem;
      box-shadow: 0 20px 45px rgba(15, 23, 42, 0.35);
      overflow: hidden;
    }
    .auth-header {
      background: #ffffff;
      padding: 2rem 2rem 1rem;
      text-align: center;
    }
    .auth-logo {
      width: 56px;
      height: 56px;
      border-radius: 1rem;
      background: linear-gradient(135deg, #4f46e5 0%, #0284c7 100%);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 0.85rem;
      box-shadow: 0 8px 18px rgba(79, 70, 229, 0.28);
    }
    .auth-body {
      padding: 1rem 2rem 2rem;
      background: #ffffff;
    }
    .form-control-modern {
      height: 44px;
      border-radius: 0.6rem;
      border-color: #cbd5e1;
    }
    .form-control-modern:focus {
      border-color: #4f46e5;
      box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
    }
    .btn-auth-primary {
      background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
      border: 0;
      height: 44px;
      border-radius: 0.65rem;
      font-weight: 700;
      box-shadow: 0 6px 16px rgba(79, 70, 229, 0.28);
    }
    .btn-auth-primary:hover {
      opacity: 0.95;
    }
  </style>
</head>
<body class="auth-bg">
  <div class="card auth-card">
    <div class="auth-header">
      <div class="auth-logo">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="8.5" cy="7" r="4"/>
          <line x1="20" y1="8" x2="20" y2="14"/>
          <line x1="23" y1="11" x2="17" y2="11"/>
        </svg>
      </div>
      <h3 class="font-weight-bold text-dark mb-1">Student Registration</h3>
      <p class="text-muted small mb-0">Create your UU Transport account to apply for a pass</p>
    </div>

    <div class="auth-body">
      <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger py-2 px-3 small" style="border-radius: 0.6rem;">
          <i class="fas fa-exclamation-circle mr-1"></i>
          <?php
            echo htmlspecialchars($_SESSION['error']);
            unset($_SESSION['error']);
          ?>
        </div>
      <?php endif; ?>
      <?php if(!empty($error)): ?>
        <div class="alert alert-danger py-2 px-3 small" style="border-radius: 0.6rem;">
          <i class="fas fa-exclamation-circle mr-1"></i><?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <div class="form-group">
          <label class="small font-weight-semibold text-secondary mb-1">Username</label>
          <div class="input-group">
            <input type="text" class="form-control form-control-modern" name="username" placeholder="Choose a username" required autofocus>
            <div class="input-group-append">
              <div class="input-group-text bg-light" style="border-radius: 0 0.6rem 0.6rem 0;">
                <span class="fas fa-user text-muted"></span>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="small font-weight-semibold text-secondary mb-1">Email Address</label>
          <div class="input-group">
            <input type="email" class="form-control form-control-modern" placeholder="you@example.com" name="email" required>
            <div class="input-group-append">
              <div class="input-group-text bg-light" style="border-radius: 0 0.6rem 0.6rem 0;">
                <span class="fas fa-envelope text-muted"></span>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group mb-4">
          <label class="small font-weight-semibold text-secondary mb-1">Password</label>
          <div class="input-group">
            <input type="password" id="registerPassword" class="form-control form-control-modern" placeholder="At least 8 characters" name="password" minlength="8" required>
            <div class="input-group-append">
              <button class="btn btn-light border" type="button" id="toggleRegisterPassword" style="border-radius: 0 0.6rem 0.6rem 0;" title="Show/Hide Password">
                <span class="fas fa-eye text-muted"></span>
              </button>
            </div>
          </div>
          <small class="form-text text-muted">Minimum 8 characters required.</small>
        </div>

        <button type="submit" name="submit" class="btn btn-primary btn-block btn-auth-primary mb-3">
          <i class="fas fa-user-plus mr-1"></i>Create Account
        </button>
      </form>

      <div class="d-flex justify-content-between align-items-center small pt-2 border-top">
        <a href="/index.php" class="text-secondary"><i class="fas fa-arrow-left mr-1"></i>Back to Schedules</a>
        <a href="/login.php" class="font-weight-semibold text-primary">I already have an account</a>
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="/asset/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="/asset/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="/asset/dist/js/adminlte.min.js"></script>
  <script>
    document.getElementById('toggleRegisterPassword').addEventListener('click', function () {
      var input = document.getElementById('registerPassword');
      var icon = this.querySelector('span');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    });
  </script>
</body>
</html>
