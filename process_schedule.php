<?php
include("db.php");

$code = mysqli_real_escape_string($conn, $_POST["course_code"]);
$section = mysqli_real_escape_string($conn, $_POST["section_number"]);
$day = mysqli_real_escape_string($conn, $_POST["day"]);
$time = mysqli_real_escape_string($conn, $_POST["class_time"]);





if ($code == "" || $section == "" || $day == "" || $time == "") {
    die("Please complete all fields.");
}





$sql = "INSERT INTO schedules
(course_code, section_number, class_day, class_time)
VALUES ('$code', '$section', '$day', '$time')";

mysqli_query($conn, $sql);

$id = mysqli_insert_id($conn);

$sql = "SELECT * FROM schedules WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>







<!DOCTYPE html>
<html>

<head>
    <title>Schedule Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>






<body>

    <div class="container-fluid bg-secondary text-white text-center">
        <img src="images/logo.png" width="120" alt="Student Hub Logo">
        <h1>Schedule Generator</h1>
    </div>





    <div class="container bg-warning p-4 my-4">

        <h2>Course Schedule</h2>

        <table class="table table-bordered">
            <tr>
                <th>Course Code</th>
                <th>Section Number</th>
                <th>Day</th>
                <th>Class Time</th>
            </tr>

            <tr>
                <td><?php echo htmlspecialchars($row["course_code"]); ?></td>
                <td><?php echo htmlspecialchars($row["section_number"]); ?></td>
                <td><?php echo htmlspecialchars($row["class_day"]); ?></td>
                <td><?php echo htmlspecialchars($row["class_time"]); ?></td>
            </tr>
        </table>

        <a href="schedule.html" class="btn btn-secondary">Back</a>

    </div>






    <footer class="container-fluid bg-secondary text-white text-center py-3 fw-bold">
        Student Hub 2026 - Sultan Qaboos University
    </footer>

</body>
</html>

<?php mysqli_close($conn); ?>
