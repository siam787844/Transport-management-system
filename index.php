
<?php
$title = "UU Transport Portal — Live Bus Schedule";
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("./db/admin/shedule.php");
include($_SERVER['DOCUMENT_ROOT'] . "/db/admin/route.php");

$routeRes = all_route();
$route = ($routeRes instanceof mysqli_result) ? mysqli_fetch_all($routeRes, MYSQLI_ASSOC) : (is_array($routeRes) ? $routeRes : []);

$searchQuery = isset($_REQUEST["route_name"]) ? trim($_REQUEST["route_name"]) : "";
if (!empty($searchQuery)) {
    $data = search_shedule($searchQuery);
} else {
    $data = all_shedule();
}

$dateTime = new DateTime("now", new DateTimeZone('Asia/Dhaka'));
$current_time = $dateTime->format('H:i:s');
$currentObj = new DateTime($current_time);

$upcomingCount = 0;
foreach ($data as $item) {
    $depObj = new DateTime($item['departure_time']);
    if ($currentObj <= $depObj) {
        $upcomingCount++;
    }
}

ob_start();
?>

<style>
  .hero-banner {
    background: linear-gradient(135deg, #312e81 0%, #4f46e5 55%, #0284c7 100%);
    border-radius: 1.15rem;
    color: #fff;
    padding: 2.25rem 2rem;
    box-shadow: 0 14px 34px rgba(49, 46, 129, 0.22);
    position: relative;
    overflow: hidden;
  }
  .hero-banner::after {
    content: "";
    position: absolute;
    right: -60px;
    top: -60px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    pointer-events: none;
  }
  .hero-pill-stat {
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 0.85rem;
    padding: 0.75rem 1rem;
    backdrop-filter: blur(6px);
  }
  .search-card {
    border-radius: 1rem;
    border: 1px solid rgba(148, 163, 184, 0.22);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
  }
  .route-chip {
    display: inline-block;
    padding: 0.35rem 0.8rem;
    border-radius: 999px;
    background: #eef2ff;
    color: #4338ca;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid #c7d2fe;
    transition: all 0.15s ease;
  }
  .route-chip:hover,
  .route-chip.active {
    background: #4f46e5;
    color: #fff;
    border-color: #4f46e5;
    text-decoration: none;
  }
  .schedule-card {
    border-radius: 1rem;
    border: 0;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07);
    overflow: hidden;
  }
  .schedule-thead th {
    background-color: #f8fafc !important;
    color: #334155;
    font-weight: 700;
    border-bottom: 2px solid #e2e8f0 !important;
    text-transform: uppercase;
    font-size: 0.78rem;
    letter-spacing: 0.04em;
  }
  #example1 td {
    vertical-align: middle;
  }
  .step-card {
    border-radius: 1rem;
    border: 1px solid rgba(148, 163, 184, 0.2);
    background: #fff;
    padding: 1.35rem;
    height: 100%;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
  }
  .step-icon {
    width: 44px;
    height: 44px;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    margin-bottom: 0.85rem;
  }
</style>

<div class="container">
  <!-- Hero Section -->
  <div class="hero-banner mb-4">
    <div class="row align-items-center">
      <div class="col-lg-7 mb-3 mb-lg-0">
        <span class="badge badge-light text-primary px-3 py-1 mb-2" style="font-size: 0.75rem; font-weight: 700;">
          <i class="fas fa-bus mr-1"></i>UU CAMPUS TRANSPORT
        </span>
        <h1 class="font-weight-bold mb-2" style="font-size: 2.1rem; letter-spacing: -0.02em;">
          Find Your Campus Bus in Seconds
        </h1>
        <p class="mb-3" style="opacity: 0.92; max-width: 560px;">
          Browse live departure schedules, check bus capacities, search by route or bus number, and manage your student transport pass online.
        </p>
        <div class="d-flex flex-wrap" style="gap: 0.65rem;">
          <a href="#schedules" class="btn btn-light text-primary font-weight-bold px-3">
            <i class="fas fa-search mr-1"></i>Check Schedules
          </a>
          <a href="/register.php" class="btn btn-outline-light font-weight-semibold px-3">
            <i class="fas fa-user-plus mr-1"></i>Apply for Transport
          </a>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="row">
          <div class="col-4">
            <div class="hero-pill-stat text-center">
              <div class="h3 font-weight-bold mb-0"><?php echo count($route); ?></div>
              <small style="opacity: 0.88;">Routes</small>
            </div>
          </div>
          <div class="col-4">
            <div class="hero-pill-stat text-center">
              <div class="h3 font-weight-bold mb-0"><?php echo count($data); ?></div>
              <small style="opacity: 0.88;">Schedules</small>
            </div>
          </div>
          <div class="col-4">
            <div class="hero-pill-stat text-center">
              <div class="h3 font-weight-bold mb-0"><?php echo $upcomingCount; ?></div>
              <small style="opacity: 0.88;">Upcoming</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Search & Quick Filter Bar -->
  <div id="schedules" class="card search-card bg-white mb-4">
    <div class="card-body">
      <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
        <div class="row align-items-center">
          <div class="col-md-8 mb-2 mb-md-0">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text bg-white border-right-0">
                  <i class="fas fa-search text-primary"></i>
                </span>
              </div>
              <input list="route" type="search" name="route_name" class="form-control border-left-0"
                placeholder="Search by route (e.g. Dhanmondi, Uttara, Mirpur-10) or bus number (e.g. UU_BUS-1)..."
                value="<?php echo htmlspecialchars($searchQuery); ?>">
              <datalist id="route">
                <?php foreach ($route as $r) { ?>
                  <option value="<?php echo htmlspecialchars($r['route_name']); ?>">
                <?php } ?>
              </datalist>
            </div>
          </div>
          <div class="col-md-4 d-flex" style="gap: 0.5rem;">
            <button type="submit" class="btn btn-primary font-weight-semibold flex-grow-1">
              <i class="fas fa-filter mr-1"></i>Search
            </button>
            <?php if (!empty($searchQuery)): ?>
              <a href="/index.php#schedules" class="btn btn-outline-secondary font-weight-semibold">
                Reset
              </a>
            <?php endif; ?>
          </div>
        </div>
      </form>

      <!-- Popular Quick Filter Chips -->
      <div class="d-flex flex-wrap align-items-center mt-3" style="gap: 0.45rem;">
        <span class="small text-muted font-weight-semibold mr-1">Quick filter:</span>
        <a href="/index.php#schedules" class="route-chip <?php echo empty($searchQuery) ? 'active' : ''; ?>">All</a>
        <?php
        $quickFilters = ['Dhanmondi', 'Uttara', 'Mirpur-10', 'Tongi', 'Savar', 'Narayanganj'];
        foreach ($quickFilters as $qf) {
          $isActive = (strcasecmp($searchQuery, $qf) === 0);
        ?>
          <a href="/index.php?route_name=<?php echo urlencode($qf); ?>#schedules"
             class="route-chip <?php echo $isActive ? 'active' : ''; ?>">
            <?php echo $qf; ?>
          </a>
        <?php } ?>
      </div>
    </div>
  </div>

  <!-- Schedule Table -->
  <div class="card schedule-card mb-4">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap">
      <div>
        <h4 class="mb-0 font-weight-bold text-dark">
          <i class="fas fa-clock text-primary mr-2"></i>Today's Bus Schedule
        </h4>
        <small class="text-muted">
          <?php echo !empty($searchQuery) ? 'Showing results for "' . htmlspecialchars($searchQuery) . '"' : 'All active university transport departures'; ?>
        </small>
      </div>
      <span class="badge badge-primary badge-pill px-3 py-2">
        <?php echo count($data); ?> <?php echo count($data) === 1 ? 'Bus' : 'Buses'; ?>
      </span>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table id="example1" class="table table-hover table-striped table-bordered mb-0">
          <thead class="schedule-thead">
            <tr>
              <th style="width: 55px;">Sl.</th>
              <th>Route Name</th>
              <th>Bus Number</th>
              <th>Capacity</th>
              <th>Departure Time</th>
              <th>Availability</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $i = 1;
            if (empty($data)) {
              echo '<tr><td colspan="6" class="text-center text-muted py-4"><i class="fas fa-bus-alt mr-2"></i>No bus schedules found matching your search.</td></tr>';
            } else {
              foreach ($data as $row) {
                $departure_time = $row['departure_time'];
                $departure = new DateTime($departure_time);
            ?>
                <tr>
                  <td class="text-muted"><?php echo $i++; ?></td>
                  <td class="font-weight-semibold text-dark">
                    <i class="fas fa-route text-primary mr-1"></i><?php echo htmlspecialchars($row['route_name']); ?>
                  </td>
                  <td>
                    <span class="badge badge-info px-2 py-1">
                      <i class="fas fa-bus mr-1"></i><?php echo htmlspecialchars($row['bus_number']); ?>
                    </span>
                  </td>
                  <td><span class="badge badge-light border px-2 py-1"><?php echo (int)$row['capacity']; ?> Seats</span></td>
                  <td class="font-weight-bold text-primary">
                    <?php echo date('g:i A', strtotime($departure_time)); ?>
                  </td>
                  <td>
                    <?php
                    if ($currentObj > $departure) {
                      echo '<span class="badge badge-danger badge-pill px-3 py-2"><i class="fas fa-times-circle mr-1"></i>Bus has already left</span>';
                    } else {
                      $interval = $currentObj->diff($departure);
                      echo '<span class="badge badge-success badge-pill px-3 py-2"><i class="fas fa-check-circle mr-1"></i>Leaves in ' . $interval->format('%H hrs %I mins') . '</span>';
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

  <!-- How It Works Guide -->
  <div class="row">
    <div class="col-md-4 mb-3 mb-md-0">
      <div class="step-card">
        <div class="step-icon bg-primary text-white"><i class="fas fa-search-location"></i></div>
        <h5 class="font-weight-bold mb-1">1. Check Your Route</h5>
        <p class="text-muted small mb-0">Search or filter by pickup point or bus number to view daily departure times and seat capacity.</p>
      </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
      <div class="step-card">
        <div class="step-icon bg-success text-white"><i class="fas fa-id-card"></i></div>
        <h5 class="font-weight-bold mb-1">2. Register Online</h5>
        <p class="text-muted small mb-0">Create a student account, complete your profile, and submit your campus transport application.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="step-card">
        <div class="step-icon bg-info text-white"><i class="fas fa-bus"></i></div>
        <h5 class="font-weight-bold mb-1">3. Track &amp; Ride</h5>
        <p class="text-muted small mb-0">Sign in to your student dashboard anytime to view your assigned route and upcoming bus countdown.</p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
include './layout/frontend.php';
?>
