<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Please submit the contact form.");
}

$name = mysqli_real_escape_string($conn, trim($_POST["name"]));
$email = mysqli_real_escape_string($conn, trim($_POST["email"]));
$message = mysqli_real_escape_string($conn, trim($_POST["message"]));





if ($name == "" || $email == "" || $message == "") {
    die("Please complete all fields.");
}





$sql = "INSERT INTO contact_messages (name, email, message)
        VALUES ('$name', '$email', '$message')";

mysqli_query($conn, $sql);

$id = mysqli_insert_id($conn);

$sql = "SELECT * FROM contact_messages WHERE id = $id";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>







<!DOCTYPE html>
<html>

<head>
    <title>Contact Information</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>






<body>

    <div class="container-fluid bg-secondary text-white text-center">
        <img src="images/logo.png" width="120" alt="Student Hub Logo">
        <h1>Contact Us</h1>
    </div>





    <div class="container bg-warning p-4 my-4">

        <h2>Contact Information</h2>

        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo htmlspecialchars($row["email"]); ?></td>
            </tr>

            <tr>
                <th>Message</th>
                <td><?php echo htmlspecialchars($row["message"]); ?></td>
            </tr>
        </table>

        <p>Thank you for contacting us!</p>

        <a href="contact.html" class="btn btn-secondary">Back</a>

    </div>






    <footer class="container-fluid bg-secondary text-white text-center py-3 fw-bold">
        Student Hub 2026 - Sultan Qaboos University
    </footer>

</body>
</html>

<?php mysqli_close($conn); ?>
