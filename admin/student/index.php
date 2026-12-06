<?php
$title = "Student List";
ob_start();
include("../../db/admin/student.php");
$students = all_student();
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
    .content-wrapper {
        font-family: 'Poppins', sans-serif !important;
    }
    .student-avatar {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e9ecef;
    }
    #example1 th,
    #example1 td {
        vertical-align: middle;
    }
    .page-hero-blue {
        background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);
        color: #fff;
        border-radius: 0.85rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 0.35rem 1rem rgba(2, 132, 199, 0.22);
    }
    .page-hero-blue .breadcrumb {
        background: transparent;
        margin-bottom: 0;
    }
    .page-hero-blue .breadcrumb-item a,
    .page-hero-blue .breadcrumb-item.active,
    .page-hero-blue .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.88);
    }
    .student-thead th {
        background-color: #eff6ff !important;
        color: #1e40af;
        border-color: #dbeafe !important;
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
        <div class="page-hero-blue d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center" style="gap: 1rem;">
                <div class="hero-logo-badge">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </div>
                <div>
                    <span class="badge badge-light text-primary mb-1 px-2 py-1" style="font-size: 0.68rem; letter-spacing: 0.05em;">STUDENT PORTAL</span>
                    <h1 class="m-0 font-weight-bold">Student List</h1>
                    <p class="mb-0 small" style="opacity: 0.9;">Manage student transport applications, dues, and statuses</p>
                </div>
            </div>
            <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="/admin/dashboard.php">Home</a></li>
                <li class="breadcrumb-item active">Student List</li>
            </ol>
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
                            <i class="fas fa-user-graduate text-primary mr-2"></i>All Transport Applications
                        </h3>
                        <div class="card-tools ml-auto">
                            <span class="badge badge-primary badge-pill px-3 py-1">
                                <?php echo is_array($students) ? count($students) : 0; ?> Total
                            </span>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example1" class="table table-hover table-striped table-bordered mb-0">
                                <thead class="student-thead">
                                    <tr>
                                        <th style="width: 55px;">Sl.</th>
                                        <th style="width: 70px;">Photo</th>
                                        <th>Student ID</th>
                                        <th>Student Name</th>
                                        <th>Department</th>
                                        <th>Route Name</th>
                                        <th>Due Amount</th>
                                        <th class="text-center">Application Status</th>
                                        <th class="text-center" style="width: 130px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    if (empty($students)) {
                                        echo '<tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-inbox mr-2"></i>No students found</td></tr>';
                                    } else {
                                        foreach ($students as $row) {
                                            $due = $row['amount'] - $row['paid_amount'];
                                    ?>
                                            <tr>
                                                <td class="text-muted"><?php echo $i++; ?></td>
                                                <td>
                                                    <?php
                                                    if (!empty($row['image'])) {
                                                        echo '<img src="../../student/' . htmlspecialchars($row['image']) . '" alt="Student Image" class="student-avatar" onerror="this.onerror=null;this.src=\'/admin/uploads/avatar.png\';">';
                                                    } else {
                                                        echo '<img src="/admin/uploads/avatar.png" alt="Default Image" class="student-avatar">';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="font-weight-semibold"><?php echo $row['student_id']; ?></td>
                                                <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                                                <td><span class="badge badge-light border px-2 py-1"><?php echo $row['department']; ?></span></td>
                                                <td><?php echo $row['route_name']; ?></td>
                                                <td>
                                                    <?php if ($due > 0): ?>
                                                        <span class="text-danger font-weight-bold"><?php echo number_format($due); ?> Tk</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-success badge-pill px-2 py-1">Paid</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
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
                                                <td class="text-center">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Student actions">
                                                        <a href="./view.php?id=<?php echo $row['application_id']; ?>" class="btn btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                                                        <a href="./edit.php?id=<?php echo $row['application_id']; ?>" class="btn btn-outline-secondary" title="Edit"><i class="fas fa-pen"></i></a>
                                                        <a href="./delete.php?id=<?php echo $row['application_id']; ?>" class="btn btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></a>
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