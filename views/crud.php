<?php
ob_start();
include 'db.php';
ob_clean();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action == 'upload_pic') {
    $uploadDir = __DIR__ . '/../public/images/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $file = $_FILES['profile_pic'];
    $ext  = pathinfo($file['name'], PATHINFO_EXTENSION);

    $newName = 'student_' . time() . '.' . $ext;
    $dest    = $uploadDir . $newName;

    $allowed = ['jpg', 'jpeg', 'png'];
    if (!in_array(strtolower($ext), $allowed)) {
        echo json_encode(['status' => 'error', 'message' => 'Only image files are allowed.']);
        exit;
    }

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        echo json_encode(['status' => 'success', 'filename' => $newName]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to upload image.']);
    }
    exit;
}

if ($action == 'add_student') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $course      = mysqli_real_escape_string($conn, $_POST['course']);
    $profile_pic = mysqli_real_escape_string($conn, $_POST['profile_pic'] ?? '');

    $check = mysqli_query($conn, "SELECT id FROM students WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'That email is already registered!']);
        exit;
    }

    $sql = "INSERT INTO students (name, email, course, profile_pic) VALUES ('$name', '$email', '$course', '$profile_pic')";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Student added successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add student.']);
    }
    exit;
}

if ($action == 'get_students') {
    $search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
    $sql = "SELECT * FROM students";
    if ($search) {
        $sql .= " WHERE name LIKE '%$search%' OR email LIKE '%$search%'";
    }
    $sql .= " ORDER BY id ASC";

    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

if ($action == 'update_student') {
    $id     = intval($_POST['id']);
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Student info updated!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed.']);
    }
    exit;
}

if ($action == 'delete_student') {
    $id = intval($_POST['id']);

    mysqli_query($conn, "DELETE FROM enrollments WHERE student_id = $id");

    if (mysqli_query($conn, "DELETE FROM students WHERE id = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Student deleted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Delete failed.']);
    }
    exit;
}

if ($action == 'add_faculty') {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check = mysqli_query($conn, "SELECT id FROM faculty WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'That email is already registered!']);
        exit;
    }

    $sql = "INSERT INTO faculty (name, email) VALUES ('$name', '$email')";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Faculty added!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add faculty.']);
    }
    exit;
}

if ($action == 'get_faculty') {
    $sql = "SELECT f.*, COUNT(s.id) AS subject_count
            FROM faculty f
            LEFT JOIN subjects s ON f.id = s.faculty_id
            GROUP BY f.id
            ORDER BY f.name ASC";

    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

if ($action == 'update_faculty') {
    $id    = intval($_POST['id']);
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE faculty SET name='$name', email='$email' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Faculty info updated!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed.']);
    }
    exit;
}

if ($action == 'delete_faculty') {
    $id = intval($_POST['id']);

    mysqli_query($conn, "UPDATE subjects SET faculty_id = NULL WHERE faculty_id = $id");

    if (mysqli_query($conn, "DELETE FROM faculty WHERE id = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Faculty deleted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Delete failed.']);
    }
    exit;
}

if ($action == 'add_subject') {
    $code      = mysqli_real_escape_string($conn, $_POST['code']);
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $sched     = mysqli_real_escape_string($conn, $_POST['sched']);
    $facultyId = intval($_POST['faculty_id']);

    $check = mysqli_query($conn, "SELECT id FROM subjects WHERE code = '$code'");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Subject code already exists.']);
        exit;
    }

    $sql = "INSERT INTO subjects (code, name, schedule, faculty_id) VALUES ('$code', '$name', '$sched', $facultyId)";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Subject added!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add subject.']);
    }
    exit;
}

if ($action == 'get_subjects') {
    $sql = "SELECT s.*, COALESCE(f.name, 'Not Assigned') AS faculty_name
            FROM subjects s
            LEFT JOIN faculty f ON s.faculty_id = f.id
            ORDER BY s.code ASC";

    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

if ($action == 'update_subject') {
    $id        = intval($_POST['id']);
    $name      = mysqli_real_escape_string($conn, $_POST['name']);
    $sched     = mysqli_real_escape_string($conn, $_POST['sched']);
    $facultyId = intval($_POST['faculty_id']);

    $sql = "UPDATE subjects SET name='$name', schedule='$sched', faculty_id=$facultyId WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Subject updated!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Update failed.']);
    }
    exit;
}

if ($action == 'delete_subject') {
    $id = intval($_POST['id']);

    mysqli_query($conn, "DELETE FROM enrollments WHERE subject_id = $id");

    if (mysqli_query($conn, "DELETE FROM subjects WHERE id = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Subject deleted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Delete failed.']);
    }
    exit;
}

if ($action == 'enroll') {
    $studentId = intval($_POST['student_id']);
    $subjectId = intval($_POST['subject_id']);

    $check = mysqli_query($conn, "SELECT id FROM enrollments WHERE student_id=$studentId AND subject_id=$subjectId");
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Student is already enrolled in this subject!']);
        exit;
    }

    $sql = "INSERT INTO enrollments (student_id, subject_id) VALUES ($studentId, $subjectId)";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success', 'message' => 'Student enrolled successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Enrollment failed.']);
    }
    exit;
}

if ($action == 'get_enrollments') {
    $sql = "SELECT e.id,
                   st.name AS student_name, st.course,
                   sub.code, sub.name AS subject_name, sub.schedule,
                   COALESCE(f.name, 'Not Assigned') AS faculty_name
            FROM enrollments e
            JOIN students st  ON e.student_id = st.id
            JOIN subjects sub ON e.subject_id  = sub.id
            LEFT JOIN faculty f ON sub.faculty_id = f.id
            ORDER BY e.id DESC";

    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

if ($action == 'remove_enrollment') {
    $id = intval($_POST['id']);

    if (mysqli_query($conn, "DELETE FROM enrollments WHERE id = $id")) {
        echo json_encode(['status' => 'success', 'message' => 'Enrollment removed.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to remove enrollment.']);
    }
    exit;
}