<?php
require_once __DIR__ . '/dbConfig.php';
require_once __DIR__ . '/models.php';

// Button-driven handlers
if (isset($_POST['registerBtn'])) {
	$username = trim($_POST['username'] ?? '');
	$password = trim($_POST['password'] ?? '');
	$role = $_POST['role'] ?? 'student';
	$course = $_POST['course'] ?? null;
	$year = isset($_POST['year_level']) && $_POST['year_level'] !== '' ? (int)$_POST['year_level'] : null;
	$response = registerUser($pdo, $username, $password, $role, $course, $year);
	$_SESSION['message'] = $response['message'] ?? '';
	header('Location: /index.php' . ($response['statusCode'] === '200' ? '?registered=1' : '?error=1'));
	exit;
}

if (isset($_POST['loginBtn'])) {
	$username = trim($_POST['username'] ?? '');
	$password = trim($_POST['password'] ?? '');
	$response = loginUser($pdo, $username, $password);
	if ($response['statusCode'] === '200') {
		header('Location: /dashboard.php');
		exit;
	}
	$_SESSION['message'] = $response['message'] ?? '';
	header('Location: /index.php?error=1');
	exit;
}

if (isset($_GET['logoutBtn']) || isset($_POST['logoutBtn'])) {
	session_destroy();
	header('Location: /index.php');
	exit;
}

if (isset($_POST['markAttendanceBtn'])) {
	if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
		header('Location: /index.php');
		exit;
	}
	$status = $_POST['status'] ?? 'Present';
	$response = markAttendanceForStudent($pdo, (int)$_SESSION['user_id'], $status);
	$_SESSION['message'] = $response['message'] ?? '';
	header('Location: /student/attendance_history.php');
	exit;
}

if (isset($_POST['addCourseBtn'])) {
	if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
		header('Location: /index.php');
		exit;
	}
	$courseName = trim($_POST['course_name'] ?? '');
	$response = addCourseModel($pdo, $courseName);
	$_SESSION['message'] = $response['message'] ?? '';
	header('Location: /admin/admin_home.php');
	exit;
}

if (isset($_POST['updateCourseBtn'])) {
	if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
		header('Location: /index.php');
		exit;
	}
	$courseId = isset($_POST['course_id']) ? (int)$_POST['course_id'] : 0;
	$courseName = trim($_POST['course_name'] ?? '');
	$response = updateCourseModel($pdo, $courseId, $courseName);
	$_SESSION['message'] = $response['message'] ?? '';
	header('Location: /admin/admin_home.php');
	exit;
}


//Excuse letter function//

if(isset($_POST['submitExcuseBtn'])) {
    if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
        header('Location: /index.php');
        exit;
    }
    
    // Get form data
    $studentId = $_SESSION['user_id'];
    $program = trim($_POST['program'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $attachment = null;
    
    // Validate required fields
    if (empty($program) || empty($reason)) {
        $_SESSION['message'] = 'Program and reason are required fields.';
        $_SESSION['message_type'] = 'error';
        header('Location: /student/excuseL_homepage.php');
        exit;
    }
    
    // Handle file upload if present
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/excuse_letters/';
        
        // Create upload directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . basename($_FILES['attachment']['name']);
        $uploadPath = $uploadDir . $fileName;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadPath)) {
            $attachment = $fileName;
        } else {
            $_SESSION['message'] = 'Failed to upload attachment.';
            $_SESSION['message_type'] = 'error';
            header('Location: /student/excuseL_homepage.php');
            exit;
        }
    }
    
    // Submit excuse letter
    $response = submitExcuseLetterModel($pdo, $studentId, $program, $reason, $attachment);
    
    if ($response['statusCode'] === '200') {
        $_SESSION['message'] = 'Excuse letter submitted successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = $response['message'] ?? 'Failed to submit excuse letter.';
        $_SESSION['message_type'] = 'error';
    }
    
    header('Location: /student/excuseL_homepage.php');
    exit;
}

// Admin Excuse Letter Handlers
if(isset($_POST['approveExcuseBtn'])) {
    if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: /index.php');
        exit;
    }
    
    $excuseId = isset($_POST['excuse_id']) ? (int)$_POST['excuse_id'] : 0;
    
    if ($excuseId <= 0) {
        $_SESSION['message'] = 'Invalid excuse letter ID.';
        $_SESSION['message_type'] = 'error';
        header('Location: /admin/excuse_letters.php');
        exit;
    }
    
    $response = updateExcuseLetterStatusModel($pdo, $excuseId, 'Approved');
    
    if ($response['statusCode'] === '200') {
        $_SESSION['message'] = 'Excuse letter approved successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = $response['message'] ?? 'Failed to approve excuse letter.';
        $_SESSION['message_type'] = 'error';
    }
    
    header('Location: /admin/excuse_letters.php');
    exit;
}

if(isset($_POST['rejectExcuseBtn'])) {
    if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header('Location: /index.php');
        exit;
    }
    
    $excuseId = isset($_POST['excuse_id']) ? (int)$_POST['excuse_id'] : 0;
    
    if ($excuseId <= 0) {
        $_SESSION['message'] = 'Invalid excuse letter ID.';
        $_SESSION['message_type'] = 'error';
        header('Location: /admin/excuse_letters.php');
        exit;
    }
    
    $response = updateExcuseLetterStatusModel($pdo, $excuseId, 'Rejected');
    
    if ($response['statusCode'] === '200') {
        $_SESSION['message'] = 'Excuse letter rejected successfully!';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = $response['message'] ?? 'Failed to reject excuse letter.';
        $_SESSION['message_type'] = 'error';
    }
    
    header('Location: /admin/excuse_letters.php');
    exit;
}

// Backward-compatible action-style handlers
$action = $_POST['action'] ?? $_GET['action'] ?? '';
switch ($action) {
	case 'register':
		$username = trim($_POST['username'] ?? '');
		$password = trim($_POST['password'] ?? '');
		$role = $_POST['role'] ?? 'student';
		$course = $_POST['course'] ?? null;
		$year = isset($_POST['year_level']) && $_POST['year_level'] !== '' ? (int)$_POST['year_level'] : null;
		$response = registerUser($pdo, $username, $password, $role, $course, $year);
		$_SESSION['message'] = $response['message'] ?? '';
		header('Location: /index.php' . ($response['statusCode'] === '200' ? '?registered=1' : '?error=1'));
		exit;
	case 'login':
		$username = trim($_POST['username'] ?? '');
		$password = trim($_POST['password'] ?? '');
		$response = loginUser($pdo, $username, $password);
		if ($response['statusCode'] === '200') {
			header('Location: /dashboard.php');
			exit;
		}
		$_SESSION['message'] = $response['message'] ?? '';
		header('Location: /index.php?error=1');
		exit;
	case 'logout':
		session_destroy();
		header('Location: /index.php');
		exit;
	case 'mark_attendance':
		if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'student') {
			header('Location: /index.php');
			exit;
		}
		$status = $_POST['status'] ?? 'Present';
		$response = markAttendanceForStudent($pdo, (int)$_SESSION['user_id'], $status);
		$_SESSION['message'] = $response['message'] ?? '';
		header('Location: /student/attendance_history.php');
		exit;
	case 'add_course':
		if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
			header('Location: /index.php');
			exit;
		}
		$courseName = trim($_POST['course_name'] ?? '');
		$response = addCourseModel($pdo, $courseName);
		$_SESSION['message'] = $response['message'] ?? '';
		header('Location: /admin/admin_home.php');
		exit;
	case 'update_course':
		if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
			header('Location: /index.php');
			exit;
		}
		$courseId = isset($_POST['course_id']) ? (int)$_POST['course_id'] : 0;
		$courseName = trim($_POST['course_name'] ?? '');
		$response = updateCourseModel($pdo, $courseId, $courseName);
		$_SESSION['message'] = $response['message'] ?? '';
		header('Location: /admin/admin_home.php');
		exit;
	default:
		header('Location: /index.php');
		exit;
}
?>
