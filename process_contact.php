<?php
include("db.php");

$name = "";
$email = "";
$message = "";
$status = "";






if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);

    if ($name == "" || $email == "" || $message == "") {
        $status = "Please complete all fields.";
    } else {
        $n = mysqli_real_escape_string($conn, $name);
        $e = mysqli_real_escape_string($conn, $email);
        $m = mysqli_real_escape_string($conn, $message);

        $sql = "INSERT INTO contact_messages (name, email, message)
                VALUES ('$n', '$e', '$m')";

        if (mysqli_query($conn, $sql)) {
            $status = "Message saved successfully!";
        }
    }
}

mysqli_close($conn);
?>









<!DOCTYPE html>
<html>
<head>
    <title>Contact Information</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
</head>

<body>

    <div class="container bg-warning p-4 my-4">

        <h2>Contact Information</h2>

        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <td><?php echo htmlspecialchars($name); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($email); ?></td>
            </tr>

            <tr>
                <th>Message</th>
                <td><?php echo htmlspecialchars($message); ?></td>
            </tr>
        </table>

        <p><?php echo $status; ?></p>

        <a href="contact.html">Back</a>

    </div>

</body>
</html>
