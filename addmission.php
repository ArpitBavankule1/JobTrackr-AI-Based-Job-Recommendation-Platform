<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "hackfusion";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create "uploads" directory if not exists
$upload_dir = "uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Function to upload files safely
function uploadFile($file, $upload_dir, $field_name) {
    if (isset($file) && $file['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $field_name . "_" . time() . "." . $ext;
        $target_file = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            return $target_file;
        }
    }
    return null;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full-name'] ?? null;
    $email = $_POST['email'] ?? null;
    $phone = $_POST['phone'] ?? null;
    $dob = $_POST['dob'] ?? null;
    $gender = $_POST['gender'] ?? null;
    $address = $_POST['address'] ?? null;
    $password = password_hash($_POST['create-password'] ?? '', PASSWORD_BCRYPT);
    $father_name = $_POST['father-name'] ?? null;
    $mother_name = $_POST['mother-name'] ?? null;
    $guardian_phone = $_POST['guardian-phone'] ?? null;
    $entrance_exam = $_POST['entrance-exam'] ?? null;

    // Ensure exam marks is a number or set it to null
    $exam_marks = $_POST['jee-main-marks'] ?? $_POST['jee-advanced-marks'] ?? $_POST['state-entrance-marks'] ?? $_POST['other-marks'] ?? null;
    $exam_marks = is_numeric($exam_marks) ? (int)$exam_marks : null;

    $course = $_POST['course'] ?? null;

    // Check if files are uploaded before accessing them
    $photo = isset($_FILES['photo']) ? uploadFile($_FILES['photo'], $upload_dir, "photo") : null;
    $marksheet_10th = isset($_FILES['marksheet_10th']) ? uploadFile($_FILES['marksheet_10th'], $upload_dir, "marksheet_10th") : null;
    $marksheet_12th = isset($_FILES['marksheet_12th']) ? uploadFile($_FILES['marksheet_12th'], $upload_dir, "marksheet_12th") : null;
    $jee_scorecard = isset($_FILES['jee_scorecard']) ? uploadFile($_FILES['jee_scorecard'], $upload_dir, "jee_scorecard") : null;
    $aadhar = isset($_FILES['aadhar']) ? uploadFile($_FILES['aadhar'], $upload_dir, "aadhar") : null;

    // Insert query
    $sql = "INSERT INTO admission_form (full_name, email, phone, dob, gender, address, create_password, father_name, mother_name, guardian_phone, entrance_exam, exam_marks, course, photo, marksheet_10th, marksheet_12th, jee_scorecard, aadhar) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssssss", 
        $full_name, $email, $phone, $dob, $gender, $address, $password, 
        $father_name, $mother_name, $guardian_phone, $entrance_exam, 
        $exam_marks, $course, 
        $photo, $marksheet_10th, $marksheet_12th, $jee_scorecard, $aadhar
    );

    if ($stmt->execute()) {
        echo "<script>alert('Application submitted successfully!'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
