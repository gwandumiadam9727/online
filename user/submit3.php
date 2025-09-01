<?php
require '../includes/auth.php';
require '../config/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $nationality = trim($_POST['nationality']);
    $entry_qualification = $_POST['entry_qualification'] ?? '';
    $application_type = $_POST['application_type'] ?? '';
    $form4_index_number = !empty($_POST['form4_index_number']) ? trim($_POST['form4_index_number']) : null;
    $form4_completion_year = !empty($_POST['form4_completion_year']) ? (int)$_POST['form4_completion_year'] : null;
    $course_id = (int)$_POST['course_id'];

    $errors = [];
    $required = ['first_name', 'last_name', 'phone', 'date_of_birth', 'gender', 'entry_qualification', 'application_type', 'course_id'];
    foreach ($required as $field) {
        if (empty($$field)) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required.";
        }
    }

    if (empty($errors) && $course_id <= 0) {
        $errors[] = "Invalid course selected.";
    }

    if (!empty($errors)) {
        $_SESSION['flash_message'] = "Please fix: " . implode(", ", $errors);
        $_SESSION['flash_type'] = "error";
        header("Location: application.php");
        exit;
    }

    // Get the current active intake
    $stmt = mysqli_prepare($connection, "SELECT intake_id FROM intakes WHERE status = 'open' ORDER BY start_date DESC LIMIT 1");
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$row) {
        $_SESSION['flash_message'] = "No active intake available. Please contact the administrator.";
        $_SESSION['flash_type'] = "error";
        header("Location: application.php");
        exit;
    }
    $intake_id = $row['intake_id'];

    $stmt = mysqli_prepare($connection, "SELECT 1 FROM applications WHERE user_id = ? AND course_id = ? AND intake_id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iii", $user_id, $course_id, $intake_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $_SESSION['flash_message'] = "You have already applied to this course in the current intake.";
            $_SESSION['flash_type'] = "error";
            mysqli_stmt_close($stmt);
            header("Location: application.php");
            exit;
        }
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['flash_message'] = "System error. Please try again later.";
        $_SESSION['flash_type'] = "error";
        header("Location: application.php");
        exit;
    }

    $uploaded_files = [];
    $upload_dir = '../uploads/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed = ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
    $max_size = 8 * 1024 * 1024;

    if (isset($_FILES['academic_documents']) && !empty($_FILES['academic_documents']['name'][0])) {
        $file_count = count($_FILES['academic_documents']['name']);
        for ($i = 0; $i < $file_count; $i++) {
            $err = $_FILES['academic_documents']['error'][$i];
            if ($err !== UPLOAD_ERR_OK) {
                $_SESSION['flash_message'] = "Upload error: " . $err;
                $_SESSION['flash_type'] = "error";
                header("Location: application.php");
                exit;
            }

            $file_name = $_FILES['academic_documents']['name'][$i];
            $tmp_name = $_FILES['academic_documents']['tmp_name'][$i];
            $file_size = $_FILES['academic_documents']['size'][$i];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_ext, $allowed)) {
                $_SESSION['flash_message'] = "Invalid file type: $file_name";
                $_SESSION['flash_type'] = "error";
                header("Location: application.php");
                exit;
            }

            if ($file_size > $max_size) {
                $_SESSION['flash_message'] = "File too large: $file_name";
                $_SESSION['flash_type'] = "error";
                header("Location: application.php");
                exit;
            }

            $new_name = uniqid('doc_', true) . '.' . $file_ext;
            $file_path = $upload_dir . $new_name;

            if (!move_uploaded_file($tmp_name, $file_path)) {
                $_SESSION['flash_message'] = "Failed to move uploaded file: $file_name";
                $_SESSION['flash_type'] = "error";
                header("Location: application.php");
                exit;
            }

            $uploaded_files[] = [$file_name, $file_path, $file_ext];
        }
    }

    mysqli_autocommit($connection, FALSE);

    $stmt = mysqli_prepare($connection, "INSERT INTO applications 
        (user_id, first_name, last_name, phone, address, date_of_birth, gender, nationality, 
         entry_qualification, application_type, form4_index_number, form4_completion_year, 
         course_id, intake_id, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'submitted')");

    mysqli_stmt_bind_param($stmt, "isssssssssssii",
        $user_id, $first_name, $last_name, $phone, $address,
        $date_of_birth, $gender, $nationality, $entry_qualification,
        $application_type, $form4_index_number, $form4_completion_year,
        $course_id, $intake_id
    );

    if (!mysqli_stmt_execute($stmt)) {
        mysqli_rollback($connection);
        $_SESSION['flash_message'] = "Database error: " . mysqli_stmt_error($stmt);
        $_SESSION['flash_type'] = "error";
        mysqli_stmt_close($stmt);
        mysqli_autocommit($connection, TRUE);
        header("Location: application.php");
        exit;
    }

    $application_id = mysqli_insert_id($connection);
    mysqli_stmt_close($stmt);

    foreach ($uploaded_files as $file) {
        $stmt = mysqli_prepare($connection, "INSERT INTO documents (app_id, file_name, file_path, file_type) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "isss", $application_id, $file[0], $file[1], $file[2]);
            if (!mysqli_stmt_execute($stmt)) {
                mysqli_rollback($connection);
                $_SESSION['flash_message'] = "Failed to save document: " . mysqli_stmt_error($stmt);
                $_SESSION['flash_type'] = "error";
                mysqli_stmt_close($stmt);
                mysqli_autocommit($connection, TRUE);
                header("Location: application.php");
                exit;
            }
            mysqli_stmt_close($stmt);
        } else {
            mysqli_rollback($connection);
            $_SESSION['flash_message'] = "System error. Please try again later.";
            $_SESSION['flash_type'] = "error";
            mysqli_autocommit($connection, TRUE);
            header("Location: application.php");
            exit;
        }
    }

    mysqli_commit($connection);
    mysqli_autocommit($connection, TRUE);

    $_SESSION['flash_message'] = "Application submitted successfully!";
    $_SESSION['flash_type'] = "success";
    header("Location: application.php");
    exit;
}

header("Location: application.php");
exit;
?>
