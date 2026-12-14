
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
if(isset($_POST['login'])) {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $pass = md5($password);
    // Validate input
    if(empty($username) || empty($password)) {
        $error = "Username and password are required";
    } else {
      
        // Query the database for the user
        $sql = "SELECT id, username, password, role, status FROM users WHERE username = '$username' && password = '$pass'";
        $result = $conn->query($sql);
      
        if($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
                if($user['status'] == 'approved') {
                    // Set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    
                    // Redirect based on user role
                    if($user['role'] == 'admin') {
                        header("Location: admin/dashboard.php");
                    } else {
                        header("Location: student/dashboard.php");
                    }
                    exit;
                } else {
                    $error = "Your account is pending approval";
                }
            
        } else {
            $error = "Invalid username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In — UU Transport Portal</title>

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
      max-width: 420px;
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
          <path d="M8 6v6M16 6v6M2 12h20M6 18h12a2 2 0 0 0 2-2V6a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v10a2 2 0 0 0 2 2z"/>
          <circle cx="7" cy="15" r="1"/>
          <circle cx="17" cy="15" r="1"/>
        </svg>
      </div>
      <h3 class="font-weight-bold text-dark mb-1">Welcome Back</h3>
      <p class="text-muted small mb-0">Sign in to the UU Transport Portal</p>
    </div>

    <div class="auth-body">
      <?php if(!empty($error)): ?>
        <div class="alert alert-danger py-2 px-3 small" style="border-radius: 0.6rem;">
          <i class="fas fa-exclamation-circle mr-1"></i><?php echo htmlspecialchars($error); ?>
        </div>
      <?php endif; ?>

      <form action="login.php" method="post">
        <div class="form-group">
          <label class="small font-weight-semibold text-secondary mb-1">Username</label>
          <div class="input-group">
            <input type="text" class="form-control form-control-modern" placeholder="Enter your username" name="username" required autofocus>
            <div class="input-group-append">
              <div class="input-group-text bg-light" style="border-radius: 0 0.6rem 0.6rem 0;">
                <span class="fas fa-user text-muted"></span>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group mb-4">
          <label class="small font-weight-semibold text-secondary mb-1">Password</label>
          <div class="input-group">
            <input type="password" id="loginPassword" class="form-control form-control-modern" placeholder="Enter your password" name="password" required>
            <div class="input-group-append">
              <button class="btn btn-light border" type="button" id="toggleLoginPassword" style="border-radius: 0 0.6rem 0.6rem 0;" title="Show/Hide Password">
                <span class="fas fa-eye text-muted"></span>
              </button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-auth-primary mb-3" name="login">
          <i class="fas fa-sign-in-alt mr-1"></i>Sign In
        </button>
      </form>

      <div class="d-flex justify-content-between align-items-center small pt-2 border-top">
        <a href="/index.php" class="text-secondary"><i class="fas fa-arrow-left mr-1"></i>Back to Schedules</a>
        <a href="/register.php" class="font-weight-semibold text-primary">Create an account</a>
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
    document.getElementById('toggleLoginPassword').addEventListener('click', function () {
      var input = document.getElementById('loginPassword');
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
