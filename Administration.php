<?php
session_start(); // Start the session

// Include database connection
include 'includes/db.php';

// Check if the user is logged in (authentication)
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php'); // Redirect to login page if not logged in
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_student'])) {
        // Add student logic
        $name = $_POST['name'];
        $email = $_POST['email'];
        $course = $_POST['course'];
        $year = $_POST['year'];

        $stmt = $conn->prepare("INSERT INTO students (name, email, course, year) VALUES (:name, :email, :course, :year)");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'course' => $course,
            'year' => $year
        ]);
        $success = "Student added successfully!";
    }

    if (isset($_POST['add_teacher'])) {
        // Add teacher logic
        $name = $_POST['name'];
        $email = $_POST['email'];
        $department = $_POST['department'];

        $stmt = $conn->prepare("INSERT INTO teachers (name, email, department) VALUES (:name, :email, :department)");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'department' => $department
        ]);
        $success = "Teacher added successfully!";
    }

    if (isset($_POST['add_activity'])) {
        // Add activity logic
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date = $_POST['date'];

        $stmt = $conn->prepare("INSERT INTO activities (title, description, date) VALUES (:title, :description, :date)");
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'date' => $date
        ]);
        $success = "Activity added successfully!";
    }

    if (isset($_POST['add_update'])) {
        // Add update logic
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date = $_POST['date'];

        $stmt = $conn->prepare("INSERT INTO updates (title, description, date) VALUES (:title, :description, :date)");
        $stmt->execute([
            'title' => $title,
            'description' => $description,
            'date' => $date
        ]);
        $success = "Update added successfully!";
    }
}

// Fetch data for display
$students = $conn->query("SELECT * FROM students")->fetchAll();
$teachers = $conn->query("SELECT * FROM teachers")->fetchAll();
$activities = $conn->query("SELECT * FROM activities")->fetchAll();
$updates = $conn->query("SELECT * FROM updates")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration Dashboard</title>
    <link rel="stylesheet" href="css/administration.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="administration-header">
        <nav>
            <a href="index.php"><img src="images/logo.png" alt="College Logo"></a>
            <div class="nav-links">
                <ul>
                    <li><a href="Administration.php" class="active">Dashboard</a></li>
                    <li><a href="manage-students.php">Manage Students</a></li>
                    <li><a href="manage-teachers.php">Manage Teachers</a></li>
                    <li><a href="activities.php">College Activities</a></li>
                    <li><a href="updates.php">College Updates</a></li>
                    <li><a href="logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="administration-main">
        <h1>Administration Dashboard</h1>

        <!-- Display Success Message -->
        <?php if (isset($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Manage Students Section -->
        <section>
            <h2>Manage Students</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Student Name" required>
                <input type="email" name="email" placeholder="Student Email" required>
                <input type="text" name="course" placeholder="Course" required>
                <input type="number" name="year" placeholder="Year" required>
                <button type="submit" name="add_student">Add Student</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Year</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo $student['name']; ?></td>
                            <td><?php echo $student['email']; ?></td>
                            <td><?php echo $student['course']; ?></td>
                            <td><?php echo $student['year']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- Manage Teachers Section -->
        <section>
            <h2>Manage Teachers</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Teacher Name" required>
                <input type="email" name="email" placeholder="Teacher Email" required>
                <input type="text" name="department" placeholder="Department" required>
                <button type="submit" name="add_teacher">Add Teacher</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($teachers as $teacher): ?>
                        <tr>
                            <td><?php echo $teacher['name']; ?></td>
                            <td><?php echo $teacher['email']; ?></td>
                            <td><?php echo $teacher['department']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- College Activities Section -->
        <section>
            <h2>College Activities</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Activity Title" required>
                <textarea name="description" placeholder="Activity Description" required></textarea>
                <input type="date" name="date" required>
                <button type="submit" name="add_activity">Add Activity</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activities as $activity): ?>
                        <tr>
                            <td><?php echo $activity['title']; ?></td>
                            <td><?php echo $activity['description']; ?></td>
                            <td><?php echo $activity['date']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- College Updates Section -->
        <section>
            <h2>College Updates</h2>
            <form method="POST">
                <input type="text" name="title" placeholder="Update Title" required>
                <textarea name="description" placeholder="Update Description" required></textarea>
                <input type="date" name="date" required>
                <button type="submit" name="add_update">Add Update</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($updates as $update): ?>
                        <tr>
                            <td><?php echo $update['title']; ?></td>
                            <td><?php echo $update['description']; ?></td>
                            <td><?php echo $update['date']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer class="administration-footer">
        <p>&copy; 2023 College Name. All rights reserved.</p>
    </footer>
</body>
</html>