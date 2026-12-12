<?php
include("db.php");

$code = mysqli_real_escape_string($conn, $_POST["course_code"]);
$hours = intval($_POST["credit_hours"]);
$grade = mysqli_real_escape_string($conn, $_POST["grade"]);

$grades = array(
    "A" => 4.0,
    "A-" => 3.7,
    "B+" => 3.3,
    "B" => 3.0,
    "B-" => 2.7,
    "C+" => 2.3,
    "C" => 2.0,
    "C-" => 1.7,
    "D+" => 1.3,
    "D" => 1.0,
    "F" => 0.0
);

if (!isset($grades[$grade]) || $hours < 1 || $hours > 6 ||
    !preg_match("/^[A-Za-z]{3,5}[0-9]{4}$/", $code)) {
    die("Invalid course information.");
}





$points = $grades[$grade] * $hours;

$sql = "INSERT INTO course_results
(course_code, credit_hours, grade, grade_points)
VALUES ('$code', $hours, '$grade', $points)";

mysqli_query($conn, $sql);

$id = mysqli_insert_id($conn);

$sql = "SELECT * FROM course_results WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$gpa = $row["grade_points"] / $row["credit_hours"];
?>






<!DOCTYPE html>
<html>
<head>
    <title>GPA Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>







  

<body>

    <div class="container bg-warning p-4 my-4">

        <h2>GPA Result</h2>

        <table class="table table-bordered">
            <tr>
                <th>Course Code</th>
                <td><?php echo htmlspecialchars($row["course_code"]); ?></td>
            </tr>

            <tr>
                <th>Credit Hours</th>
                <td><?php echo $row["credit_hours"]; ?></td>
            </tr>

            <tr>
                <th>Grade</th>
                <td><?php echo htmlspecialchars($row["grade"]); ?></td>
            </tr>

            <tr>
                <th>GPA</th>
                <td><?php echo round($gpa, 2); ?></td>
            </tr>
        </table>

        <a href="gpa.html">Back</a>

    </div>

</body>
</html>

<?php mysqli_close($conn); ?>
