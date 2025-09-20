<?php
require_once __DIR__ . '/../core/dbConfig.php';
require_once __DIR__ . '/../class/auth.php';
require_once __DIR__ . '/../class/excuse_letter.php';
Auth::requireRole('admin');

// Get filter status from URL parameter
$filterStatus = $_GET['status'] ?? null;
$validStatuses = ['Pending', 'Approved', 'Rejected'];
if ($filterStatus && !in_array($filterStatus, $validStatuses)) {
    $filterStatus = null;
}

$excuseLetter = new ExcuseLetter();
$excuseLetters = $excuseLetter->getAllExcuseLetters($filterStatus);
$statusCounts = $excuseLetter->getStatusCounts();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/style.css" rel="stylesheet">
    <title>Manage Excuse Letters</title>
</head>
<body>
    <?php $title = 'Admin'; require __DIR__ . '/../partials/navbar.php'; ?>
    
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Manage Excuse Letters</h4>
            <a href="/admin/admin_home.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
        
        <!-- Status Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-warning">Pending</h5>
                        <h2 class="text-warning"><?php echo $statusCounts['Pending']; ?></h2>
                        <a href="?status=Pending" class="btn btn-sm btn-outline-warning">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-success">Approved</h5>
                        <h2 class="text-success"><?php echo $statusCounts['Approved']; ?></h2>
                        <a href="?status=Approved" class="btn btn-sm btn-outline-success">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-danger">Rejected</h5>
                        <h2 class="text-danger"><?php echo $statusCounts['Rejected']; ?></h2>
                        <a href="?status=Rejected" class="btn btn-sm btn-outline-danger">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title text-primary">All Letters</h5>
                        <h2 class="text-primary"><?php echo array_sum($statusCounts); ?></h2>
                        <a href="?" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Filter Status Display -->
        <?php if ($filterStatus): ?>
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <span>Showing only <strong><?php echo $filterStatus; ?></strong> excuse letters</span>
            <a href="?" class="btn btn-sm btn-outline-secondary">Clear Filter</a>
        </div>
        <?php endif; ?>
        
        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= ($_SESSION['message_type'] ?? 'info') === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>
        
        <!-- Excuse Letters Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Course/Year</th>
                                <th>Program</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Date Submitted</th>
                                <th>Attachment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($excuseLetters as $i => $letter): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($letter['username']); ?></strong>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($letter['course'] ?? 'N/A'); ?><br>
                                    <small class="text-muted">Year <?php echo htmlspecialchars($letter['year_level'] ?? 'N/A'); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($letter['program']); ?></td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($letter['reason']); ?>">
                                        <?php echo htmlspecialchars(substr($letter['reason'], 0, 50)) . (strlen($letter['reason']) > 50 ? '...' : ''); ?>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $statusClass = '';
                                    switch($letter['status']) {
                                        case 'Pending':
                                            $statusClass = 'badge bg-warning text-dark';
                                            break;
                                        case 'Approved':
                                            $statusClass = 'badge bg-success text-white';
                                            break;
                                        case 'Rejected':
                                            $statusClass = 'badge bg-danger text-white';
                                            break;
                                    }
                                    ?>
                                    <span class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars($letter['status']); ?></span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($letter['date_submitted'])); ?></td>
                                <td>
                                    <?php if ($letter['attachment']): ?>
                                        <a href="/uploads/excuse_letters/<?php echo htmlspecialchars($letter['attachment']); ?>" 
                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                            📎 View
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">None</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $letter['id']; ?>">
                                            View
                                        </button>
                                        <?php if ($letter['status'] === 'Pending'): ?>
                                        <form method="post" action="/core/handleForms.php" class="d-inline">
                                            <input type="hidden" name="excuse_id" value="<?php echo $letter['id']; ?>">
                                            <button type="submit" name="approveExcuseBtn" value="1" class="btn btn-sm btn-success" 
                                                    onclick="return confirm('Approve this excuse letter?')">
                                                Approve
                                            </button>
                                        </form>
                                        <form method="post" action="/core/handleForms.php" class="d-inline">
                                            <input type="hidden" name="excuse_id" value="<?php echo $letter['id']; ?>">
                                            <button type="submit" name="rejectExcuseBtn" value="1" class="btn btn-sm btn-danger" 
                                                    onclick="return confirm('Reject this excuse letter?')">
                                                Reject
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Modal for viewing full details -->
                            <div class="modal fade" id="viewModal<?php echo $letter['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Excuse Letter Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong>Student:</strong> <?php echo htmlspecialchars($letter['username']); ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Course/Year:</strong> <?php echo htmlspecialchars($letter['course'] ?? 'N/A'); ?> - Year <?php echo htmlspecialchars($letter['year_level'] ?? 'N/A'); ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Program:</strong> <?php echo htmlspecialchars($letter['program']); ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong>Status:</strong> 
                                                        <span class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars($letter['status']); ?></span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Date Submitted:</strong> <?php echo date('F j, Y g:i A', strtotime($letter['date_submitted'])); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Reason:</strong>
                                                <div class="mt-2 p-3 bg-light rounded">
                                                    <?php echo nl2br(htmlspecialchars($letter['reason'])); ?>
                                                </div>
                                            </div>
                                            <?php if ($letter['attachment']): ?>
                                            <div class="mb-3">
                                                <strong>Attachment:</strong>
                                                <div class="mt-2">
                                                    <a href="/uploads/excuse_letters/<?php echo htmlspecialchars($letter['attachment']); ?>" 
                                                       target="_blank" class="btn btn-outline-primary">
                                                        📎 Download Attachment
                                                    </a>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer">
                                            <?php if ($letter['status'] === 'Pending'): ?>
                                            <form method="post" action="/core/handleForms.php" class="d-inline">
                                                <input type="hidden" name="excuse_id" value="<?php echo $letter['id']; ?>">
                                                <button type="submit" name="approveExcuseBtn" value="1" class="btn btn-success" 
                                                        onclick="return confirm('Approve this excuse letter?')">
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="post" action="/core/handleForms.php" class="d-inline">
                                                <input type="hidden" name="excuse_id" value="<?php echo $letter['id']; ?>">
                                                <button type="submit" name="rejectExcuseBtn" value="1" class="btn btn-danger" 
                                                        onclick="return confirm('Reject this excuse letter?')">
                                                    Reject
                                                </button>
                                            </form>
                                            <?php endif; ?>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <?php endforeach; ?>
                            <?php if (empty($excuseLetters)): ?>
                            <tr><td colspan="9" class="text-center text-muted">No excuse letters found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
