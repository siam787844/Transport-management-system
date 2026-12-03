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
</style>

<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0 font-weight-bold text-dark">Route List</h1>
                <p class="text-muted mb-0 small">Manage campus transport routes, distances, and fee amounts</p>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
                    <li class="breadcrumb-item active">Route List</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-primary shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-route text-primary mr-2"></i>All Transport Routes
                        </h3>
                        <div class="card-tools ml-auto d-flex align-items-center">
                            <span class="badge badge-primary badge-pill px-3 py-1 mr-2">
                                <?php echo is_array($data) ? count($data) : 0; ?> Routes
                            </span>
                            <a href="./create.php" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus mr-1"></i>Add New
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-hover table-striped table-bordered mb-0">
                                <thead class="thead-light">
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