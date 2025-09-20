<?php 
    require_once __DIR__ . '/../core/dbConfig.php';
    require_once __DIR__ . '/../class/auth.php';
    require_once __DIR__ . '/../class/excuse_letter.php';
    Auth::requireRole('student');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/style.css" rel="stylesheet">
    <title>Submit Excuse Letter</title>
</head>
<body>
    <?php $title = 'Student'; require __DIR__ . '/../partials/navbar.php'; ?>
    
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Submit an Excuse Letter</h5>
                        <p class="text-muted">Kindly fill out the form below to submit an excuse letter</p>
                        
                        <?php if (isset($_SESSION['message'])): ?>
                            <div class="alert alert-<?= ($_SESSION['message_type'] ?? 'info') === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($_SESSION['message']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
                        <?php endif; ?>
                        
                        <form method="post" action="/core/handleForms.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="program" class="form-label">Program/Course <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="program" name="program" required 
                                       placeholder="e.g., Computer Science, Mathematics, etc.">
                            </div>
                            
                            <div class="mb-3">
                                <label for="reason" class="form-label">Reason for Excuse <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="reason" name="reason" rows="4" required 
                                          placeholder="Please provide a detailed explanation for your absence or tardiness..."></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="attachment" class="form-label">Attachment (Optional)</label>
                                <input type="file" class="form-control" id="attachment" name="attachment" 
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <div class="form-text">Accepted formats: PDF, DOC, DOCX, JPG, PNG (Max 5MB)</div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" name="submitExcuseBtn" value="1" class="btn btn-primary">
                                    Submit Excuse Letter
                                </button>
                                <a href="/student/student_home.php" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row justify-content-center mt-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">My Excuse Letters</h5>
                        <p class="text-muted">View your previously submitted excuse letters and their status</p>
                        <a href="/student/excuseL_history.php" class="btn btn-outline-primary">View History</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>