<?php

    
$title = "Dashboard";

include($_SERVER['DOCUMENT_ROOT'] . "/db/admin/shedule.php");
include($_SERVER['DOCUMENT_ROOT'] . "/db/student/transport.php");


$check = check_reg();

if ($check == false) {
  $data = NULL;
  $activeRoute = null;
} else {
  $check['route_name'] = ($check['start_point'] == 'DSC') ? $check['end_point'] : $check['start_point'];
  $activeRoute = $check['route_name'];
  $data = search_shedule($activeRoute);
}

ob_start();
?>

<style>
  .student-stat-card {
    border-radius: 0.75rem;
    border: 0;
  }
  .student-stat-card .icon-circle {
    width: 48px;
    height: 48px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
  }
</style>

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2 align-items-center">
      <div class="col-sm-6">
        <h1 class="m-0 font-weight-bold text-dark">Student Dashboard</h1>
        <p class="text-muted mb-0 small">Check your assigned route and today's bus departure times</p>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/student/dashboard.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <!-- Summary Row -->
    <div class="row mb-3">
      <div class="col-md-6 mb-3 mb-md-0">
        <div class="card student-stat-card shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold small">Assigned Route</span>
              <h4 class="mb-0 mt-1 font-weight-bold text-dark">
                <?php echo $activeRoute ? htmlspecialchars($activeRoute) : 'Not Registered'; ?>
              </h4>
            </div>
            <div class="icon-circle bg-primary text-white">
              <i class="fas fa-route"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card student-stat-card shadow-sm h-100">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold small">Available Schedules Today</span>
              <h4 class="mb-0 mt-1 font-weight-bold text-dark">
                <?php echo is_array($data) ? count($data) : 0; ?> Buses
              </h4>
            </div>
            <div class="icon-circle bg-success text-white">
              <i class="fas fa-bus"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Schedule Table Card -->
    <div class="row">
      <div class="col-12">
        <div class="card card-outline card-primary shadow-sm" style="border-radius: 0.75rem;">
          <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title font-weight-bold mb-0">
              <i class="fas fa-clock text-primary mr-2"></i>Transport Schedule
            </h3>
            <div class="card-tools ml-auto">
              <a href="/student/transport.php" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-ticket-alt mr-1"></i>Transport Details
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="table-responsive">
              <table id="example1" class="table table-hover table-striped table-bordered mb-0">
                <thead class="thead-light">
                  <tr>
                    <th style="width: 60px;">Sl.</th>
                    <th>Route Name</th>
                    <th>Bus Number</th>
                    <th>Bus Capacity</th>
                    <th>Departure Time</th>
                    <th>Availability</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i = 1;
                  if (empty($data)) {
                    echo '<tr><td colspan="6" class="text-center text-muted py-4"><i class="fas fa-info-circle mr-2"></i>No transport schedules found for your account.</td></tr>';
                  } else {
                    foreach ($data as $row) {
                  ?>
                      <tr>
                        <td class="align-middle text-muted"><?php echo $i++; ?></td>
                        <td class="align-middle font-weight-semibold"><?php echo $row['route_name']; ?></td>
                        <td class="align-middle"><span class="badge badge-info px-2 py-1"><?php echo $row['bus_number']; ?></span></td>
                        <td class="align-middle"><?php echo $row['capacity']; ?> Seats</td>
                        <td class="align-middle font-weight-semibold">
                          <?php echo date('g:i A', timestamp: strtotime($row['departure_time'])); ?>
                        </td>
                        <td class="align-middle">
                          <?php
                          $departure_time = $row['departure_time'];
                          $dateTime = new DateTime("now", new DateTimeZone('Asia/Dhaka'));
                          $current_time = $dateTime->format('H:i:s');

                          $departure = new DateTime($departure_time);
                          $current = new DateTime($current_time);

                          if ($current > $departure) {
                            echo '<span class="badge badge-danger badge-pill px-3 py-2"><i class="fas fa-times-circle mr-1"></i>Bus has already left</span>';
                          } else {
                            $interval = $current->diff($departure);
                            echo '<span class="badge badge-success badge-pill px-3 py-2"><i class="fas fa-check-circle mr-1"></i>Leaves in ' . $interval->format('%H hrs, %I mins') . '</span>';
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
