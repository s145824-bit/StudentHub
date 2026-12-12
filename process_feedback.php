<?php
include("db.php");

$name = mysqli_real_escape_string($conn, $_POST["name"]);
$email = mysqli_real_escape_string($conn, $_POST["email"]);
$code = mysqli_real_escape_string($conn, $_POST["code"]);
$service = mysqli_real_escape_string($conn, $_POST["service"]);
$useful = mysqli_real_escape_string($conn, $_POST["useful"]);
$comments = mysqli_real_escape_string($conn, $_POST["comments"]);

$sql = "INSERT INTO feedback
(student_name, email, course_code, service, usefulness, comments)
VALUES ('$name', '$email', '$code', '$service', '$useful', '$comments')";

if (mysqli_query($conn, $sql)) {

    $id = mysqli_insert_id($conn);

    $sql = "SELECT * FROM feedback WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

} else {
    die("Error saving feedback.");
}
?>












<!DOCTYPE html>
<html>
<head>
    <title>Student Feedback</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
</head>

<body>

<div class="container bg-warning p-4 my-4">

    <h2>Thank you for your feedback!</h2>

    <table class="table table-bordered">
        <tr>
            <th>Name</th>
            <td><?php echo htmlspecialchars($row["student_name"]); ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
        </tr>
        <tr>
            <th>Course Code</th>
            <td><?php echo htmlspecialchars($row["course_code"]); ?></td>
        </tr>
        <tr>
            <th>Service</th>
            <td><?php echo htmlspecialchars($row["service"]); ?></td>
        </tr>
        <tr>
            <th>Usefulness</th>
            <td><?php echo htmlspecialchars($row["usefulness"]); ?></td>
        </tr>
        <tr>
            <th>Comments</th>
            <td><?php echo htmlspecialchars($row["comments"]); ?></td>
        </tr>
    </table>

    <a href="questionnaire.html">Back</a>

</div>

</body>
</html>

<?php mysqli_close($conn); ?>
