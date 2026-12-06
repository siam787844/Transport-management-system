<?php
$title = "Route List";
ob_start();
include($_SERVER['DOCUMENT_ROOT'] . "/db/admin/route.php");
$data = all_route();
?>

<style>
    #example1 th,
    #example1 td {
        vertical-align: middle;
    }
    .page-hero-amber {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
        color: #fff;
        border-radius: 0.85rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 0.35rem 1rem rgba(217, 119, 6, 0.22);
    }
    .page-hero-amber .breadcrumb {
        background: transparent;
        margin-bottom: 0;
    }
    .page-hero-amber .breadcrumb-item a,
    .page-hero-amber .breadcrumb-item.active,
    .page-hero-amber .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.9);
    }
    .route-thead th {
        background-color: #fffbeb !important;
        color: #92400e;
        border-color: #fde68a !important;
    }
</style>

<section class="content-header">
    <div class="container-fluid">
        <div class="page-hero-amber d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <h1 class="m-0 font-weight-bold"><i class="fas fa-route mr-2"></i>Route List</h1>
                <p class="mb-0 small" style="opacity: 0.92;">Manage campus transport routes, distances, and fee amounts</p>
            </div>
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
                <li class="breadcrumb-item active">Route List</li>
            </ol>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-warning shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-route text-warning mr-2"></i>All Transport Routes
                        </h3>
                        <div class="card-tools ml-auto d-flex align-items-center">
                            <span class="badge badge-warning text-dark badge-pill px-3 py-1 mr-2">
                                <?php echo is_array($data) ? count($data) : 0; ?> Routes
                            </span>
                            <a href="./create.php" class="btn btn-sm btn-warning text-dark font-weight-bold">
                                <i class="fas fa-plus mr-1"></i>Add New
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-hover table-striped table-bordered mb-0">
                                <thead class="route-thead">
                                    <tr>
                                        <th style="width: 55px;">Sl.</th>
                                        <th>Route Name</th>
                                        <th>Start Point</th>
                                        <th>End Point</th>
                                        <th>Distance</th>
                                        <th>Fees</th>
                                        <th class="text-center" style="width: 130px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    if (empty($data)) {
                                        echo '<tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-inbox mr-2"></i>No routes found</td></tr>';
                                    } else {
                                        foreach ($data as $row) {
                                    ?>
                                            <tr>
                                                <td class="text-muted"><?php echo $i++; ?></td>
                                                <td class="font-weight-semibold"><?php echo $row['route_name']; ?></td>
                                                <td><span class="badge badge-light border px-2 py-1"><i class="fas fa-map-marker-alt text-success mr-1"></i><?php echo $row['start_point']; ?></span></td>
                                                <td><span class="badge badge-light border px-2 py-1"><i class="fas fa-flag-checkered text-danger mr-1"></i><?php echo $row['end_point']; ?></span></td>
                                                <td><?php echo $row['distance']; ?></td>
                                                <td><span class="font-weight-bold text-primary"><?php echo number_format((float)$row['amount']); ?> Tk</span></td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Route actions">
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