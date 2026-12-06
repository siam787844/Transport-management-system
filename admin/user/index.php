<?php
$title = "User List";
ob_start();
include ("../../db/admin/user.php");
$userRes = all_user();
$data = ($userRes instanceof mysqli_result) ? mysqli_fetch_all($userRes, MYSQLI_ASSOC) : (is_array($userRes) ? $userRes : []);
?>

<style>
    #example1 th,
    #example1 td {
        vertical-align: middle;
    }
    .page-hero-teal {
        background: linear-gradient(135deg, #0f766e 0%, #06b6d4 100%);
        color: #fff;
        border-radius: 0.85rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 0.35rem 1rem rgba(15, 118, 110, 0.22);
    }
    .page-hero-teal .breadcrumb {
        background: transparent;
        margin-bottom: 0;
    }
    .page-hero-teal .breadcrumb-item a,
    .page-hero-teal .breadcrumb-item.active,
    .page-hero-teal .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.9);
    }
    .user-thead th {
        background-color: #ecfeff !important;
        color: #155e75;
        border-color: #a5f3fc !important;
    }
</style>

<section class="content-header">
    <div class="container-fluid">
        <div class="page-hero-teal d-flex flex-wrap align-items-center justify-content-between">
            <div>
                <h1 class="m-0 font-weight-bold"><i class="fas fa-users-cog mr-2"></i>User List</h1>
                <p class="mb-0 small" style="opacity: 0.92;">Manage system accounts, roles, and approval statuses</p>
            </div>
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
                <li class="breadcrumb-item active">User List</li>
            </ol>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-outline card-info shadow-sm" style="border-radius: 0.75rem;">
                    <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                        <h3 class="card-title font-weight-bold mb-0">
                            <i class="fas fa-users text-info mr-2"></i>All System Users
                        </h3>
                        <div class="card-tools ml-auto d-flex align-items-center">
                            <span class="badge badge-info badge-pill px-3 py-1 mr-2">
                                <?php echo count($data); ?> Users
                            </span>
                            <a href="./create.php" class="btn btn-sm btn-info">
                                <i class="fas fa-plus mr-1"></i>Add New
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-hover table-striped table-bordered mb-0">
                                <thead class="user-thead">
                                    <tr>
                                        <th style="width: 55px;">Sl.</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th class="text-center">Role</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center" style="width: 110px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    if (empty($data)) {
                                        echo '<tr><td colspan="6" class="text-center text-muted py-4"><i class="fas fa-inbox mr-2"></i>No users found</td></tr>';
                                    } else {
                                        foreach ($data as $row) {
                                    ?>
                                            <tr>
                                                <td class="text-muted"><?php echo $i++; ?></td>
                                                <td class="font-weight-semibold text-info"><?php echo htmlspecialchars($row['username']); ?></td>
                                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                                <td class="text-center">
                                                    <?php if ($row['role'] == 'admin'): ?>
                                                        <span class="badge badge-dark badge-pill px-3 py-1"><i class="fas fa-user-shield mr-1"></i>Admin</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-light border px-3 py-1"><i class="fas fa-user mr-1 text-info"></i>Student</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php
                                                    if ($row['status'] == 'approved') {
                                                        echo '<span class="badge badge-success badge-pill px-3 py-2"><i class="fas fa-check-circle mr-1"></i>Approved</span>';
                                                    } elseif ($row['status'] == 'pending') {
                                                        echo '<span class="badge badge-warning badge-pill px-3 py-2"><i class="fas fa-hourglass-half mr-1"></i>Pending</span>';
                                                    } else {
                                                        echo '<span class="badge badge-danger badge-pill px-3 py-2"><i class="fas fa-times-circle mr-1"></i>Rejected</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="User actions">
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