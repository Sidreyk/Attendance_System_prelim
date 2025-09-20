<?php
require_once __DIR__ . '/../core/dbConfig.php';
require_once __DIR__ . '/../class/auth.php';
require_once __DIR__ . '/../class/excuse_letter.php';
Auth::requireRole('student');

$userId = $_SESSION['user_id'] ?? null;
$excuseLetters = [];
if ($userId) {
    $excuseLetter = new ExcuseLetter();
    $excuseLetters = $excuseLetter->getByStudentId((int)$userId);
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/style.css" rel="stylesheet">
    <title>My Excuse Letters</title>
</head>
<body>
    <?php $title = 'Student'; require __DIR__ . '/../partials/navbar.php'; ?>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">My Excuse Letters</h4>
            <a href="/student/excuseL_homepage.php" class="btn btn-primary">Submit New Excuse Letter</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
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
                                <span class="text-muted">No attachment</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $letter['id']; ?>">
                                View Details
                            </button>
                        </td>
                    </tr>
                    
                    <!-- Modal for viewing full details -->
                    <div class="modal fade" id="viewModal<?php echo $letter['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Excuse Letter Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <strong>Program:</strong> <?php echo htmlspecialchars($letter['program']); ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Status:</strong> 
                                        <span class="<?php echo $statusClass; ?>"><?php echo htmlspecialchars($letter['status']); ?></span>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Date Submitted:</strong> <?php echo date('F j, Y g:i A', strtotime($letter['date_submitted'])); ?>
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
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php endforeach; ?>
                    <?php if (empty($excuseLetters)): ?>
                    <tr><td colspan="7" class="text-center text-muted">No excuse letters submitted yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <a href="/student/student_home.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>