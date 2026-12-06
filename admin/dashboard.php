<?php
$title = "Dashboard";

include ($_SERVER['DOCUMENT_ROOT'] . "/db/admin/dashboard.php");

if (isset($_SESSION['user_id'])) {
  if ($_SESSION['role'] == 'admin') {
    header("Location: ../admin/dashboard.php");
  } else {
    header("Location: ../student/dashboard.php");
  }
  exit;
}

$data = count_all();
$total_student = (int)($data[0][0] ?? 0);
$total_bus     = (int)($data[1][0] ?? 0);
$total_route   = (int)($data[2][0] ?? 0);
$total_earn    = (float)($data[3][0] ?? 0);

// Convert mysqli_result from all_students() into an array
$todayResult = all_students();
$students = ($todayResult instanceof mysqli_result) ? mysqli_fetch_all($todayResult, MYSQLI_ASSOC) : [];
$showingRecent = false;

// Fall back to latest 6 applications when there are no new registrations today
if (empty($students) && isset($conn)) {
  $showingRecent = true;
  $recentSql = "SELECT
      ta.id AS application_id,
      ta.student_id,
      p.first_name,
      p.last_name,
      p.image,
      p.department,
      r.route_name,
      r.amount,
      ta.application_status,
      ta.paid_amount,
      ta.created_at
    FROM transport_applications ta
    JOIN users u ON ta.student_id = u.id
    JOIN profiles p ON u.id = p.user_id
    JOIN routes r ON ta.route_id = r.id
    ORDER BY ta.id DESC
    LIMIT 6";
  $recentRes = mysqli_query($conn, $recentSql);
  if ($recentRes instanceof mysqli_result) {
    $students = mysqli_fetch_all($recentRes, MYSQLI_ASSOC);
  }
}

// Application status counts & total schedules
$statusCounts = ['approved' => 0, 'pending' => 0, 'rejected' => 0];
$totalSchedules = 0;
if (isset($conn)) {
  $statusRes = mysqli_query($conn, "SELECT application_status, COUNT(*) AS cnt FROM transport_applications GROUP BY application_status");
  if ($statusRes instanceof mysqli_result) {
    while ($sRow = mysqli_fetch_assoc($statusRes)) {
      $key = strtolower($sRow['application_status']);
      if (isset($statusCounts[$key])) {
        $statusCounts[$key] = (int)$sRow['cnt'];
      }
    }
  }
  $schedRes = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM schedules");
  if ($schedRes instanceof mysqli_result) {
    $schedRow = mysqli_fetch_assoc($schedRes);
    $totalSchedules = (int)($schedRow['cnt'] ?? 0);
  }
}

ob_start();
?>

<style>
  .dashboard-stat-card {
    border-radius: 0.75rem;
    border: 0;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
  }
  .dashboard-stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.12) !important;
  }
  .dashboard-stat-card .icon-circle {
    width: 52px;
    height: 52px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
  }
  .student-avatar {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e9ecef;
  }
  .quick-action-btn {
    border-radius: 0.6rem;
    padding: 0.65rem 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
</style>

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1 class="m-0 font-weight-bold text-dark">Admin Dashboard</h1>
        <p class="text-muted mb-0 small">Overview of students, fleet, routes, schedules, and revenue</p>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <!-- KPI Summary Cards -->
    <div class="row">
      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card dashboard-stat-card shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold small">Registered Students</span>
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo number_format($total_student); ?></h2>
            </div>
            <div class="icon-circle bg-info text-white">
              <i class="fas fa-users"></i>
            </div>
          </div>
          <div class="card-footer bg-transparent border-top-0 pt-0">
            <a href="/admin/student/index.php" class="small text-info font-weight-semibold">
              View students <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card dashboard-stat-card shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold small">Total Buses</span>
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo number_format($total_bus); ?></h2>
            </div>
            <div class="icon-circle bg-success text-white">
              <i class="fas fa-bus"></i>
            </div>
          </div>
          <div class="card-footer bg-transparent border-top-0 pt-0">
            <a href="/admin/bus/index.php" class="small text-success font-weight-semibold">
              Manage buses <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card dashboard-stat-card shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold small">Total Routes</span>
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo number_format($total_route); ?></h2>
            </div>
            <div class="icon-circle bg-warning text-white">
              <i class="fas fa-route"></i>
            </div>
          </div>
          <div class="card-footer bg-transparent border-top-0 pt-0">
            <a href="/admin/route/index.php" class="small text-warning font-weight-semibold">
              Manage routes <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card dashboard-stat-card shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold small">Total Earnings</span>
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo number_format($total_earn); ?> <small class="text-muted" style="font-size: 0.95rem;">Tk</small></h2>
            </div>
            <div class="icon-circle bg-danger text-white">
              <i class="fas fa-coins"></i>
            </div>
          </div>
          <div class="card-footer bg-transparent border-top-0 pt-0">
            <a href="/admin/shedule/index.php" class="small text-danger font-weight-semibold">
              <?php echo $totalSchedules; ?> Active schedules <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Dashboard Content Row -->
    <div class="row mt-2">
      <!-- Recent / Today's Registered Students Table -->
      <div class="col-lg-8 mb-3">
        <div class="card card-outline card-primary shadow-sm h-100" style="border-radius: 0.75rem;">
          <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title font-weight-bold mb-0">
              <i class="fas fa-user-graduate text-primary mr-2"></i>
              <?php echo $showingRecent ? "Recent Registered Students" : "Today's Registered Students"; ?>
            </h3>
            <div class="card-tools ml-auto">
              <span class="badge badge-primary badge-pill px-3 py-1 mr-2">
                <?php echo count($students); ?> <?php echo $showingRecent ? 'Latest' : 'Today'; ?>
              </span>
              <a href="/admin/student/index.php" class="btn btn-sm btn-outline-primary">
                View All
              </a>
            </div>
          </div>

          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-striped mb-0">
                <thead class="thead-light">
                  <tr>
                    <th style="width: 50px;">Sl.</th>
                    <th style="width: 65px;">Photo</th>
                    <th>Student</th>
                    <th>Department</th>
                    <th>Route</th>
                    <th class="text-center">Status</th>
                    <th class="text-center" style="width: 70px;">View</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  if (empty($students)) {
                    echo '<tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox mr-2"></i>No student applications found</td></tr>';
                  } else {
                    foreach ($students as $row) {
                      $imgSrc = !empty($row['image']) ? '../../student/' . htmlspecialchars($row['image']) : '/admin/uploads/avatar.png';
                  ?>
                      <tr>
                        <td class="align-middle text-muted"><?php echo $i++; ?></td>
                        <td class="align-middle">
                          <img src="<?php echo $imgSrc; ?>" alt="Student Image" class="student-avatar" onerror="this.onerror=null;this.src='/admin/uploads/avatar.png';">
                        </td>
                        <td class="align-middle">
                          <div class="font-weight-semibold text-dark"><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></div>
                          <small class="text-muted">ID: <?php echo htmlspecialchars($row['student_id']); ?></small>
                        </td>
                        <td class="align-middle">
                          <span class="badge badge-light border px-2 py-1"><?php echo htmlspecialchars($row['department']); ?></span>
                        </td>
                        <td class="align-middle"><?php echo htmlspecialchars($row['route_name']); ?></td>
                        <td class="align-middle text-center">
                          <?php
                          if ($row['application_status'] == 'approved') {
                            echo '<span class="badge badge-success badge-pill px-3 py-2"><i class="fas fa-check-circle mr-1"></i>Approved</span>';
                          } elseif ($row['application_status'] == 'pending') {
                            echo '<span class="badge badge-warning badge-pill px-3 py-2"><i class="fas fa-hourglass-half mr-1"></i>Pending</span>';
                          } else {
                            echo '<span class="badge badge-danger badge-pill px-3 py-2"><i class="fas fa-times-circle mr-1"></i>Rejected</span>';
                          }
                          ?>
                        </td>
                        <td class="align-middle text-center">
                          <a href="/admin/student/view.php?id=<?php echo (int)$row['application_id']; ?>" class="btn btn-sm btn-outline-info" title="View Details">
                            <i class="fas fa-eye"></i>
                          </a>
                        </td>
                      </tr>
                  <?php
                    }
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Application Summary & Quick Actions -->
      <div class="col-lg-4 mb-3">
        <div class="card card-outline card-info shadow-sm mb-3" style="border-radius: 0.75rem;">
          <div class="card-header">
            <h3 class="card-title font-weight-bold mb-0">
              <i class="fas fa-chart-pie text-info mr-2"></i>Application Status
            </h3>
          </div>
          <div class="card-body">
            <?php
            $appTotal = max(1, array_sum($statusCounts));
            $approvedPct = round(($statusCounts['approved'] / $appTotal) * 100);
            $pendingPct  = round(($statusCounts['pending'] / $appTotal) * 100);
            $rejectedPct = round(($statusCounts['rejected'] / $appTotal) * 100);
            ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between small font-weight-semibold mb-1">
                <span class="text-success"><i class="fas fa-check-circle mr-1"></i>Approved</span>
                <span><?php echo $statusCounts['approved']; ?> (<?php echo $approvedPct; ?>%)</span>
              </div>
              <div class="progress progress-xs">
                <div class="progress-bar bg-success" style="width: <?php echo $approvedPct; ?>%"></div>
              </div>
            </div>

            <div class="mb-3">
              <div class="d-flex justify-content-between small font-weight-semibold mb-1">
                <span class="text-warning"><i class="fas fa-hourglass-half mr-1"></i>Pending</span>
                <span><?php echo $statusCounts['pending']; ?> (<?php echo $pendingPct; ?>%)</span>
              </div>
              <div class="progress progress-xs">
                <div class="progress-bar bg-warning" style="width: <?php echo $pendingPct; ?>%"></div>
              </div>
            </div>

            <div>
              <div class="d-flex justify-content-between small font-weight-semibold mb-1">
                <span class="text-danger"><i class="fas fa-times-circle mr-1"></i>Rejected</span>
                <span><?php echo $statusCounts['rejected']; ?> (<?php echo $rejectedPct; ?>%)</span>
              </div>
              <div class="progress progress-xs">
                <div class="progress-bar bg-danger" style="width: <?php echo $rejectedPct; ?>%"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="card card-outline card-secondary shadow-sm" style="border-radius: 0.75rem;">
          <div class="card-header">
            <h3 class="card-title font-weight-bold mb-0">
              <i class="fas fa-bolt text-secondary mr-2"></i>Quick Actions
            </h3>
          </div>
          <div class="card-body d-flex flex-column" style="gap: 0.6rem;">
            <a href="/admin/bus/create.php" class="btn btn-outline-success quick-action-btn">
              <span><i class="fas fa-bus mr-2"></i>Add New Bus</span>
              <i class="fas fa-plus"></i>
            </a>
            <a href="/admin/route/create.php" class="btn btn-outline-warning quick-action-btn">
              <span><i class="fas fa-route mr-2"></i>Add New Route</span>
              <i class="fas fa-plus"></i>
            </a>
            <a href="/admin/shedule/create.php" class="btn btn-outline-primary quick-action-btn">
              <span><i class="fas fa-clock mr-2"></i>Add Bus Schedule</span>
              <i class="fas fa-plus"></i>
            </a>
            <a href="/admin/user/index.php" class="btn btn-outline-dark quick-action-btn">
              <span><i class="fas fa-user-cog mr-2"></i>Manage Users</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
$content = ob_get_clean();
include '../layout/layout.php';
?>
