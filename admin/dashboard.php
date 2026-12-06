<?php
$title = "Dashboard";

include ($_SERVER['DOCUMENT_ROOT'] ."/db/admin/dashboard.php");

$students = all_students();
$data = count_all();
$total_student = $data[0];
$total_bus = $data[1];
$total_route = $data[2];
$total_earn = $data[3];
if(isset($_SESSION['user_id'])) {
  // Redirect based on user role
  if($_SESSION['role'] == 'admin') {
      header("Location: ../admin/dashboard.php");
  } else {
      header("Location: ../student/dashboard.php");
  }
  exit;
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
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e9ecef;
  }
  .page-hero-indigo {
    background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
    color: #fff;
    border-radius: 0.85rem;
    padding: 1.25rem 1.5rem;
    box-shadow: 0 0.35rem 1rem rgba(79, 70, 229, 0.22);
  }
  .page-hero-indigo .breadcrumb {
    background: transparent;
    margin-bottom: 0;
  }
  .page-hero-indigo .breadcrumb-item a,
  .page-hero-indigo .breadcrumb-item.active,
  .page-hero-indigo .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.88);
  }
</style>

<div class="content-header">
  <div class="container-fluid">
    <div class="page-hero-indigo d-flex flex-wrap align-items-center justify-content-between">
      <div>
        <h1 class="m-0 font-weight-bold"><i class="fas fa-tachometer-alt mr-2"></i>Admin Dashboard</h1>
        <p class="mb-0 small" style="opacity: 0.9;">Overview of students, fleet, routes, and revenue</p>
      </div>
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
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
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo $total_student[0]; ?></h2>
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
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo $total_bus[0]; ?></h2>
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
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo $total_route[0]; ?></h2>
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
              <h2 class="mb-0 mt-1 font-weight-bold text-dark"><?php echo $total_earn[0]; ?> <small class="text-muted" style="font-size: 0.95rem;">Tk</small></h2>
            </div>
            <div class="icon-circle bg-danger text-white">
              <i class="fas fa-coins"></i>
            </div>
          </div>
          <div class="card-footer bg-transparent border-top-0 pt-0">
            <a href="/admin/shedule/index.php" class="small text-danger font-weight-semibold">
              View schedules <i class="fas fa-arrow-right ml-1"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Today's Registered Students Table -->
    <div class="row mt-2">
      <div class="col-12">
        <div class="card card-outline card-primary shadow-sm" style="border-radius: 0.75rem;">
          <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title font-weight-bold mb-0">
              <i class="fas fa-user-graduate text-primary mr-2"></i>Today's Registered Students
            </h3>
            <div class="card-tools ml-auto">
              <span class="badge badge-primary badge-pill px-3 py-1 mr-2">
                <?php echo is_array($students) ? count($students) : 0; ?> Today
              </span>
              <a href="/admin/student/index.php" class="btn btn-sm btn-outline-primary">
                View All
              </a>
            </div>
          </div>

          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="thead-light">
                  <tr>
                    <th style="width: 60px;">Sl.</th>
                    <th style="width: 80px;">Photo</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Department</th>
                    <th>Route Name</th>
                    <th class="text-center">Application Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  if (empty($students)) {
                    echo '<tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox mr-2"></i>No students registered today</td></tr>';
                  } else {
                    foreach ($students as $row) {
                  ?>
                      <tr>
                        <td class="align-middle text-muted"><?php echo $i++; ?></td>
                        <td class="align-middle">
                          <img src="../../student/<?php echo $row['image']; ?>" alt="Student Image" class="student-avatar">
                        </td>
                        <td class="align-middle font-weight-semibold"><?php echo $row['student_id']; ?></td>
                        <td class="align-middle"><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                        <td class="align-middle"><span class="badge badge-light border px-2 py-1"><?php echo $row['department']; ?></span></td>
                        <td class="align-middle"><?php echo $row['route_name']; ?></td>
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
    </div>
  </div>
</section>



<?php
$content = ob_get_clean();
include '../layout/layout.php';
?>
