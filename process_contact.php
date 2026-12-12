<?php
$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];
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

        <p>Thank you for contacting us!</p>

        <a href="contact.html">Back</a>

    </div>

</body>
</html>
