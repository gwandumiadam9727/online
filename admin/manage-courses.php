<?php
require '../includes/auth.php';
require '../config/db.php';
requireAdmin();

$message = '';

// Handle Add/Edit/Delete
if ($_POST) {
    if (isset($_POST['add'])) {
        $name = trim($_POST['name']);
        $code = trim($_POST['code']);
        $duration = trim($_POST['duration']);
        $faculty = trim($_POST['faculty']);
        $intake_limit = (int)$_POST['intake_limit'];

        // Validate input
        if (empty($name) || empty($code) || empty($duration) || empty($faculty) || $intake_limit <= 0) {
            $message = " All fields are required and intake limit must be positive!";
        } else {
            $stmt = mysqli_prepare($connection, "INSERT INTO courses (name, code, duration, faculty, intake_limit) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssi", $name, $code, $duration, $faculty, $intake_limit);
            
            if (mysqli_stmt_execute($stmt)) {
                $message = " Course added successfully!";
            } else {
                $message = "Error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = " System error. Please try again later.";
        }
        }
    }

    if (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $name = trim($_POST['name']);
        $code = trim($_POST['code']);
        $duration = trim($_POST['duration']);
        $faculty = trim($_POST['faculty']);
        $intake_limit = (int)$_POST['intake_limit'];

        if (empty($name) || empty($code) || empty($duration) || empty($faculty) || $intake_limit <= 0) {
            $message = " All fields are required and intake limit must be positive!";
        } else {
            $stmt = mysqli_prepare($connection, "UPDATE courses SET name=?, code=?, duration=?, faculty=?, intake_limit=? WHERE course_id=?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssii", $name, $code, $duration, $faculty, $intake_limit, $id);
                
                if (mysqli_stmt_execute($stmt)) {
                    $message = "Course updated successfully!";
                    $messageType = 'success';
                } else {
                    $message = " Error: " . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            } else {
                $message = " System error. Please try again later.";
            }
        }
    }

    if (isset($_POST['delete'])) {
        $id = (int)$_POST['id'];
        $stmt = mysqli_prepare($connection, "DELETE FROM courses WHERE course_id=?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            
            if (mysqli_stmt_execute($stmt)) {
                $message = "Course deleted successfully!";
            } else {
                $message = " Error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "System error. Please try again later.";
        }
    }
}

// Fetch all courses
$courses = [];
$result = mysqli_query($connection, "SELECT * FROM courses ORDER BY name");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }
    mysqli_free_result($result);
}
// Split into Diploma and Bachelor heuristically
$diplomaCourses = [];
$bachelorCourses = [];
foreach ($courses as $c) {
    $durationText = strtolower((string)$c['duration']);
    $codeText = strtolower((string)$c['code']);
    $isDiploma = (strpos($durationText, '2') !== false) || (strpos($codeText, 'dip') !== false) || (strpos($durationText, 'diploma') !== false);
    if ($isDiploma) { $diplomaCourses[] = $c; } else { $bachelorCourses[] = $c; }
}
?>

<?php include '../includes/header.php'; ?>

<main>
    <h1 style="margin-bottom: 23px; text-align:center;"> Manage Courses</h1>

    <?php if ($message): ?>
        <div class="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <!-- Add Course Form -->
    <div style="display:flex; justify-content:center;">
      <div style="width:100%; max-width:560px;">
        <h2 style="text-align:center;"> Add New Course</h2>
    <form method="POST">
      <div class="add-course">
          <input type="hidden" name="add" value="1">
             <input type="text" name="name" placeholder="Course Name" required>
               <input type="text" name="code" placeholder="Course Code (e.g., BSC-CNISE)" required>
                 <input type="text" name="duration" placeholder="Duration (e.g: 4 years)" required>
                <input type="text" name="faculty" placeholder="Faculty" required>
             <input type="number" name="intake_limit" placeholder="Intake Limit" min="1" required>
          <button type="submit"> Add Course</button>
      </div>
    </form>
      </div>
    </div>

    <hr>

    <!-- Course List -->
    <h2 style="text-align:center;"> Current Courses</h2>
    <?php if ($courses): ?>
        <div style="display:flex; justify-content:center;">
        <div style="width:100%; max-width:1200px;">
        <h3 style="margin:20px 0;">Diploma Programs</h3>
        <div class="table-wrap">
        <table class="program-table" style="width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:10px; overflow:hidden; margin-bottom:24px;">
            <thead>
                <tr>
                    <th style="background:#1e6fd9;color:#fff;">S/N</th>
                    <th style="background:#1e6fd9;color:#fff;">Programme Name</th>
                    <th style="background:#1e6fd9;color:#fff;">Code</th>
                    <th style="background:#1e6fd9;color:#fff;">Duration (Years)</th>
                    <th style="background:#1e6fd9;color:#fff;">Entry Qualification</th>
                    <th style="background:#1e6fd9;color:#fff;">Fee (TSH)</th>
                    <th style="background:#1e6fd9;color:#fff;">Entry Requirement</th>
                    <th style="background:#1e6fd9;color:#fff;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $sn=1; foreach ($diplomaCourses as $course): ?>
                    <tr>
                        <td style="border:1px solid #d8e1ee; padding:12px; text-align:center; font-weight:600;"><?= $sn++ ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['name']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['code']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['duration']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['faculty']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px; font-weight:700; color:#1fa252;">—</td>
                        <td style="border:1px solid #d8e1ee; padding:12px;">—</td>
                        <td style="border:1px solid #d8e1ee; padding:12px;">
                            <div style="display:flex; gap:8px; align-items:center;">
                                <button onclick="editCourse(<?= $course['course_id'] ?>, '<?= htmlspecialchars(addslashes($course['name'])) ?>','<?= htmlspecialchars(addslashes($course['code'])) ?>', '<?= htmlspecialchars(addslashes($course['duration'])) ?>','<?= htmlspecialchars(addslashes($course['faculty'])) ?>', <?= $course['intake_limit'] ?>)">Edit</button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $course['course_id'] ?>">
                                    <button type="submit" name="delete" onclick="return confirm('Delete this course?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <h3 style="margin:20px 0;">Bachelor Programs</h3>
        <div class="table-wrap">
        <table class="program-table" style="width:100%; border-collapse:separate; border-spacing:0; background:#fff; border-radius:10px; overflow:hidden;">
            <thead>
                <tr>
                    <th style="background:#1e6fd9;color:#fff;">S/N</th>
                    <th style="background:#1e6fd9;color:#fff;">Programme Name</th>
                    <th style="background:#1e6fd9;color:#fff;">Code</th>
                    <th style="background:#1e6fd9;color:#fff;">Duration (Years)</th>
                    <th style="background:#1e6fd9;color:#fff;">Entry Qualification</th>
                    <th style="background:#1e6fd9;color:#fff;">Fee (TSH)</th>
                    <th style="background:#1e6fd9;color:#fff;">Entry Requirement</th>
                    <th style="background:#1e6fd9;color:#fff;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $sn=1; foreach ($bachelorCourses as $course): ?>
                    <tr>
                        <td style="border:1px solid #d8e1ee; padding:12px; text-align:center; font-weight:600;"><?= $sn++ ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['name']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['code']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['duration']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px;"><?= htmlspecialchars($course['faculty']) ?></td>
                        <td style="border:1px solid #d8e1ee; padding:12px; font-weight:700; color:#1fa252;">—</td>
                        <td style="border:1px solid #d8e1ee; padding:12px;">—</td>
                        <td style="border:1px solid #d8e1ee; padding:12px;">
                            <div style="display:flex; gap:8px; align-items:center;">
                                <button onclick="editCourse(<?= $course['course_id'] ?>, '<?= htmlspecialchars(addslashes($course['name'])) ?>','<?= htmlspecialchars(addslashes($course['code'])) ?>', '<?= htmlspecialchars(addslashes($course['duration'])) ?>','<?= htmlspecialchars(addslashes($course['faculty'])) ?>', <?= $course['intake_limit'] ?>)">Edit</button>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $course['course_id'] ?>">
                                <button type="submit" name="delete" onclick="return confirm('Delete this course?')">Delete</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        </div>
        </div>
    <?php else: ?>
        <p>No courses found.</p>
    <?php endif; ?>
</main>

<!-- Edit Form (Hidden by default) -->
<div id="editForm" style="display:none;margin-top:20px;padding:20px;background:#f0f0f0;border-radius:8px;">
    <h2>Edit Course</h2>
    <form method="POST">
        <input type="hidden" name="edit" value="1">
        <input type="hidden" name="id" id="edit_id">
        <input type="text" name="name" id="edit_name" placeholder="Course Name" required>
        <input type="text" name="code" id="edit_code" placeholder="Course Code" required>
        <input type="text" name="duration" id="edit_duration" placeholder="Duration" required>
        <input type="text" name="faculty" id="edit_faculty" placeholder="Faculty" required>
        <input type="number" name="intake_limit" id="edit_intake_limit" placeholder="Intake Limit" min="1" required>
        <button type="submit">Save Changes</button>
        <button type="button" onclick="document.getElementById('editForm').style.display='none'">Cancel</button>
    </form>
</div>

<script>
function editCourse(id, name, code, duration, faculty, intake_limit) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_code').value = code;
    document.getElementById('edit_duration').value = duration;
    document.getElementById('edit_faculty').value = faculty;
    document.getElementById('edit_intake_limit').value = intake_limit;
    document.getElementById('editForm').style.display = 'block';
    window.location.hash = '#editForm';
}
</script>

<style>
.alert {
    padding: 12px;
    margin: 15px 0;
    border-radius: 4px;
    background: #d4edda;
    color: #24a843ff;
    border: 1px solid #c3e6cb;
}
form input, form button {
    margin: 8px 0;
    padding: 10px 12px;
    width: 100%;
    max-width: 520px;
}
table {
    margin-top: 24px;
    margin-bottom: 40px;
    width: 100%;
    border-collapse: collapse;
}
thead th {
    background: #1e6fd9;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: .5px;
}
th, td { border: 2px solid #d8e1ee; }
tbody tr:nth-child(even) td { background: #f8fbff; }
tbody tr:hover td { background:#eef6ff; }

</style>


<?php include '../includes/footer.php'; ?>