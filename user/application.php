<?php
require '../includes/auth.php';
require '../config/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get flash message
$message = $_SESSION['flash_message'] ?? '';
$messageType = $_SESSION['flash_type'] ?? '';
unset($_SESSION['flash_message'], $_SESSION['flash_type']);

// Get courses
$courses = [];
$result = mysqli_query($connection, "SELECT * FROM courses WHERE intake_limit > 0");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }
    mysqli_free_result($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Form - Online Admission System</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial,sans-serif; background:#f5f7fa; padding:20px; }
        .form-container { max-width:800px; margin:0 auto; background:white; padding:30px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
        .form-section { margin-bottom:30px; padding-bottom:20px; border-bottom:1px solid #eee; }
        .form-section h2 { color:#2c3e50; margin-bottom:20px; padding-bottom:10px; border-bottom:2px solid #3498db; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; margin-bottom:5px; font-weight:bold; color:#333; }
        .form-group input, .form-group select, .form-group textarea { width:100%; padding:12px; border:1px solid #ddd; border-radius:5px; font-size:16px; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline:none; border-color:#3498db; box-shadow:0 0 0 2px rgba(52,152,219,0.2); }
        .form-row { display:flex; gap:20px; }
        .form-row .form-group { flex:1; }
        .btn { background:#3498db; color:white; padding:12px 25px; border:none; border-radius:5px; cursor:pointer; font-size:16px; font-weight:bold; margin-right:10px; }
        .btn:hover { background:#2980b9; }
        .btn-submit { background:#27ae60; }
        .btn-submit:hover { background:#229954; }
        .alert { padding:15px; border-radius:5px; margin-bottom:20px; }
        .alert.success { background:#d4edda; color:#155724; border:1px solid #c3e6cb; }
        .alert.error { background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; }
        .file-upload-area { border:2px dashed #3498db; border-radius:5px; padding:20px; text-align:center; background:#f8f9fa; margin:10px 0; }
        .file-upload-area:hover { background:#e3f2fd; }
    </style>
</head>
<body>

<?php if ($message): ?>
    <div class="alert <?php echo htmlspecialchars($messageType); ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <h1>Application Form</h1>

    <form method="POST" action="submit3.php" enctype="multipart/form-data" onsubmit="return validateForm()">
        <!-- Personal Info -->
        <div class="form-section">
            <h2>Personal Information</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth *</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number *</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="nationality">Nationality</label>
                    <input type="text" id="nationality" name="nationality">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3"></textarea>
                </div>
            </div>
        </div>

        <!-- Academic Info -->
        <div class="form-section">
            <h2>Academic Information</h2>
            <div class="form-row">
                <div class="form-group">
                    <label for="entry_qualification">Entry Qualification *</label>
                    <select id="entry_qualification" name="entry_qualification" required>
                        <option value="">Select Qualification</option>
                        <option value="Form Six">Form Six</option>
                        <option value="O-Level">O-Level</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="application_type">Application Type *</label>
                    <select id="application_type" name="application_type" required>
                        <option value="">Select Type</option>
                        <option value="Undergraduate">Undergraduate</option>
                        <option value="Postgraduate Diploma">Postgraduate Diploma</option>
                    </select>
                </div>
            </div>

            <div class="form-row" id="form4_fields" style="display:none;">
                <div class="form-group">
                    <label for="form4_index_number">Form 4 Index Number</label>
                    <input type="text" id="form4_index_number" name="form4_index_number" placeholder="e.g., S1234-0000-2021">
                </div>
                <div class="form-group">
                    <label for="form4_completion_year">Completion Year</label>
                    <input type="number" id="form4_completion_year" name="form4_completion_year" min="1990" max="2025" placeholder="e.g., 2022">
                </div>
            </div>
        </div>

        <!-- Course Selection -->
        <div class="form-section">
            <h2>Course Selection</h2>
            <div class="form-group">
                <label for="course_id">Select a Course *</label>
                <select id="course_id" name="course_id" required>
                    <option value="">Select a Course</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['course_id']; ?>">
                            <?php echo htmlspecialchars($course['name'] . " (" . $course['code'] . ")"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- File Upload -->
        <div class="form-section">
            <h2>Document Upload</h2>
            <p>Please upload academic documents (PDF, JPG, PNG - Max 8MB)</p>
            <div class="form-group">
                <label for="academic_documents">Academic Documents *</label>
                <div class="file-upload-area">
                    <input type="file" id="academic_documents" name="academic_documents[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    <p>Click to select files or drag and drop here</p>
                </div>
            </div>
        </div>

        <div class="form-group">
            <button type="submit" name="submit" class="btn btn-submit" onclick="return confirm('Are you sure you want to submit your application?')">
                Submit Application
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('entry_qualification').addEventListener('change', function() {
    const form4Fields = document.getElementById('form4_fields');
    if (this.value === 'O-Level' || this.value === 'Form Six') {
        form4Fields.style.display = 'flex';
    } else {
        form4Fields.style.display = 'none';
    }
});
document.getElementById('entry_qualification').dispatchEvent(new Event('change'));

document.getElementById('academic_documents').addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    if (files.length > 0) {
        const fileNames = files.map(f => f.name).join(', ');
        this.nextElementSibling.innerHTML = `Selected: ${fileNames}`;
    } else {
        this.nextElementSibling.innerHTML = 'Click to select files or drag and drop here';
    }
});
</script>

</body>
</html>