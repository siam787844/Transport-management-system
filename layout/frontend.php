
<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
$dashboardUrl = ($isLoggedIn && ($_SESSION['role'] ?? '') === 'admin') ? '/admin/dashboard.php' : '/student/dashboard.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $title ?? 'UU Transport Portal'; ?></title>

  <!-- Google Font: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="/asset/plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="/asset/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="/asset/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="/asset/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Theme style -->
  <link rel="stylesheet" href="/asset/dist/css/adminlte.min.css">
  <style>
    :root {
      --uu-primary: #4f46e5;
      --uu-secondary: #0284c7;
      --uu-bg: #f1f5f9;
    }
    body {
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--uu-bg);
      background-image:
        radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.08) 0px, transparent 50%),
        radial-gradient(at 100% 0%, rgba(2, 132, 199, 0.08) 0px, transparent 50%);
      color: #1e293b;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .frontend-navbar {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(148, 163, 184, 0.22);
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
      position: sticky;
      top: 0;
      z-index: 1030;
    }
    .brand-logo-wrap {
      width: 40px;
      height: 40px;
      border-radius: 0.75rem;
      background: linear-gradient(135deg, #4f46e5 0%, #0284c7 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
    }
    .frontend-main {
      flex: 1 0 auto;
      padding: 1.75rem 0 3rem;
    }
    .frontend-footer {
      background: #ffffff;
      border-top: 1px solid rgba(148, 163, 184, 0.22);
      padding: 1.25rem 0;
      color: #64748b;
      font-size: 0.875rem;
    }
    .btn-nav-primary {
      background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
      border: 0;
      color: #fff !important;
      border-radius: 0.6rem;
      font-weight: 600;
      padding: 0.45rem 1.05rem;
      box-shadow: 0 4px 12px rgba(79, 70, 229, 0.22);
    }
    .btn-nav-primary:hover {
      opacity: 0.95;
      transform: translateY(-1px);
    }
    .btn-nav-outline {
      border: 1px solid #cbd5e1;
      color: #334155 !important;
      border-radius: 0.6rem;
      font-weight: 600;
      padding: 0.45rem 1rem;
      background: #fff;
    }
    .btn-nav-outline:hover {
      background: #f8fafc;
      border-color: #94a3b8;
    }
  </style>
</head>

<body>
  <!-- Top Navigation -->
  <nav class="frontend-navbar py-2">
    <div class="container">
      <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 0.75rem;">
        <a href="/index.php" class="d-flex align-items-center text-decoration-none" style="gap: 0.75rem;">
          <div class="brand-logo-wrap">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M8 6v6M16 6v6M2 12h20M6 18h12a2 2 0 0 0 2-2V6a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v10a2 2 0 0 0 2 2z"/>
              <circle cx="7" cy="15" r="1"/>
              <circle cx="17" cy="15" r="1"/>
            </svg>
          </div>
          <div>
            <div class="font-weight-bold text-dark" style="font-size: 1.05rem; line-height: 1.15;">UU Transport</div>
            <small class="text-muted d-block" style="font-size: 0.72rem;">Campus Bus &amp; Schedule Portal</small>
          </div>
        </a>

        <div class="d-flex align-items-center" style="gap: 0.6rem;">
          <a href="/index.php#schedules" class="btn btn-sm btn-link text-secondary font-weight-semibold d-none d-sm-inline-block">
            <i class="fas fa-clock mr-1"></i>Schedules
          </a>
          <?php if ($isLoggedIn): ?>
            <a href="<?php echo $dashboardUrl; ?>" class="btn btn-sm btn-nav-primary">
              <i class="fas fa-th-large mr-1"></i>Dashboard
            </a>
            <a href="/logout.php" class="btn btn-sm btn-nav-outline">
              <i class="fas fa-sign-out-alt mr-1"></i>Logout
            </a>
          <?php else: ?>
            <a href="/login.php" class="btn btn-sm btn-nav-outline">
              <i class="fas fa-sign-in-alt mr-1"></i>Login
            </a>
            <a href="/register.php" class="btn btn-sm btn-nav-primary">
              <i class="fas fa-user-plus mr-1"></i>Register
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="frontend-main">
    <?php echo $content ?? ''; ?>
  </main>

  <!-- Footer -->
  <footer class="frontend-footer">
    <div class="container d-flex flex-wrap align-items-center justify-content-between" style="gap: 0.5rem;">
      <div>
        <strong class="text-dark">UU Transport Management System</strong> &middot; Safe &amp; reliable campus commuting
      </div>
      <div>
        <span class="badge badge-light border px-2 py-1">
          <i class="far fa-clock text-primary mr-1"></i>Dhaka Time:
          <?php
          $nowDhaka = new DateTime("now", new DateTimeZone('Asia/Dhaka'));
          echo $nowDhaka->format('g:i A');
          ?>
        </span>
      </div>
    </div>
  </footer>

  <!-- jQuery -->
  <script src="/asset/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="/asset/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- DataTables & Plugins -->
  <script src="/asset/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="/asset/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="/asset/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="/asset/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <!-- AdminLTE App -->
  <script src="/asset/dist/js/adminlte.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script>
    $(document).ready(function() {
      if ($('#route_id').length) {
        $('#route_id').select2();
      }
      if ($('#example1').length) {
        $("#example1").DataTable({
          "responsive": true,
          "lengthChange": false,
          "autoWidth": false,
          "searching": false,
          "pageLength": 10
        });
      }
    });
  </script>
</body>

</html>
