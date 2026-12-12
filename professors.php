<?php
include("db.php");

$sql = "SELECT * FROM professors";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>






<head>
    <title>Professor Reviews</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>





    <div class="container-fluid bg-secondary text-white fw-bold text-center">
        <img src="images/logo.png" width="120" alt="Student Hub Logo">
        <h1>Professor Reviews</h1>
    </div>






    <div class="text-center">
        <hr>

        <a href="index.html">Home</a> |
        <a href="gpa.html">GPA Calculator</a> |
        <a href="schedule.html">Schedule</a> |
        <a href="resources.html">Resources</a> |
        <a href="professors.php">Professors</a> |
        <a href="events.php">Events</a> |
        <a href="about.html">About Us</a> |
        <a href="contact.html">Contact Us</a>

        <hr>
    </div>






    <div class="container bg-warning mx-auto m-4 p-4">

        <h2>Professor Ratings</h2>

        <table class="table table-striped">
            <tr>
                <th>Professor Name</th>
                <th>Department</th>
                <th>Rating</th>
            </tr>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["professor_name"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["department"]) . "</td>";
                echo "<td>" . $row["rating"] . " / 5</td>";
                echo "</tr>";
            }
            ?>

        </table>

    </div>






    <footer class="container-fluid bg-secondary text-white text-center py-3 fw-bold">
        <p>Student Hub 2026 - Sultan Qaboos University</p>
    </footer>

</body>
</html>

<?php mysqli_close($conn); ?>
