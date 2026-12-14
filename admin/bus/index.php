
<?php
$title = "Bus List";
ob_start();
include ($_SERVER['DOCUMENT_ROOT'] . "/db/admin/bus.php");
$busRes = all_bus();
$data = ($busRes instanceof mysqli_result) ? mysqli_fetch_all($busRes, MYSQLI_ASSOC) : (is_array($busRes) ? $busRes : []);
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');
    .content-wrapper {
        font-family: 'DM Sans', sans-serif !important;
    }
    #example1 th,
    #example1 td {
        vertical-align: middle;
    }
    .page-hero-emerald {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #fff;
        border-radius: 0.85rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 0.35rem 1rem rgba(5, 150, 105, 0.22);
    }
    .page-hero-emerald .breadcrumb {
        background: transparent;
        margin-bottom: 0;
    }
    .page-hero-emerald .breadcrumb-item a,
    .page-hero-emerald .breadcrumb-item.active,
    .page-hero-emerald .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.9);
    }
    .bus-thead th {
        background-color: #ecfdf5 !important;
        color: #065f46;
        border-color: #a7f3d0 !important;
    }
    .hero-logo-badge {
        width: 54px;
        height: 54px;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.35);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }
</style>

<section class="content-header">
    <div class="container-fluid">
        <div class="page-hero-emerald d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <div class="hero-logo-badge">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 6v6M16 6v6M2 12h20M6 18h12a2 2 0 0 0 2-2V6a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v10a2 2 0 0 0 2 2z"/>
                        <circle cx="7" cy="15" r="1"/>
                        <circle cx="17" cy="15" r="1"/>
                    </svg>
                </div>
                <div>
                    <span class="badge badge-light text-success mb-1 px-2 py-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">FLEET MANAGEMENT</span>
                    <h1 class="m-0 font-weight-bold">Bus List</h1>
                    <p class="mb-0 small" style="opacity: 0.92;">Manage fleet buses, capacities, drivers, and active status</p>
                </div>
            </div>
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
                <li class="breadcrumb-item active">Bus List</li>
            </ol>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-success shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-bus text-success mr-2"></i>All Fleet Buses
                        </h3>
                        <div class="card-tools ml-auto d-flex align-items-center">
                            <span class="badge badge-success badge-pill px-3 py-1 mr-2">
                                <?php echo count($data); ?> Buses
                            </span>
                            <a href="./create.php" class="btn btn-sm btn-success">
                                <i class="fas fa-plus mr-1"></i>Add New
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-hover table-striped table-bordered mb-0">
                                <thead class="bus-thead">
                                    <tr>
                                        <th style="width: 55px;">Sl.</th>
                                        <th>Bus Number</th>
                                        <th>Bus Capacity</th>
                                        <th>Driver Name</th>
                                        <th>Driver Contact</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center" style="width: 130px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    if (empty($data)) {
                                        echo '<tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox mr-2"></i>No buses found</td></tr>';
                                    } else {
                                        foreach ($data as $row) {
                                    ?>
                                            <tr>
                                                <td class="text-muted"><?php echo $i++; ?></td>
                                                <td class="font-weight-semibold text-success"><?php echo htmlspecialchars($row['bus_number']); ?></td>
                                                <td><span class="badge badge-light border px-2 py-1"><?php echo (int)$row['capacity']; ?> Seats</span></td>
                                                <td><?php echo htmlspecialchars($row['driver_name']); ?></td>
                                                <td><i class="fas fa-phone-alt text-muted mr-1 small"></i><?php echo htmlspecialchars($row['driver_phone']); ?></td>
                                                <td class="text-center">
                                                    <?php
                                                    if ($row['status'] == 'active') {
                                                        echo '<span class="badge badge-success badge-pill px-3 py-2"><i class="fas fa-check-circle mr-1"></i>Active</span>';
                                                    } elseif ($row['status'] == 'maintenance') {
                                                        echo '<span class="badge badge-warning badge-pill px-3 py-2"><i class="fas fa-tools mr-1"></i>Maintenance</span>';
                                                    } else {
                                                        echo '<span class="badge badge-danger badge-pill px-3 py-2"><i class="fas fa-times-circle mr-1"></i>Inactive</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Bus actions">
                                                        <a href="./view.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                                                        <a href="./edit.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-secondary" title="Edit"><i class="fas fa-pen"></i></a>
                                                        <a href="./delete.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></a>
                                                    </div>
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
include '../../layout/layout.php';
?>
