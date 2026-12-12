<?php
include("db.php");

$message = "";






if (isset($_POST["submit"])) {

    $title = mysqli_real_escape_string($conn, trim($_POST["title"]));
    $college = mysqli_real_escape_string($conn, trim($_POST["college"]));
    $date = mysqli_real_escape_string($conn, $_POST["date"]);
    $location = mysqli_real_escape_string($conn, trim($_POST["location"]));

    if ($title == "" || $college == "" || $date == "" || $location == "") {
        $message = "Please complete all fields.";
    } else {

        $sql = "INSERT INTO events (event_title, college, event_date, location)
                VALUES ('$title', '$college', '$date', '$location')";

        if (mysqli_query($conn, $sql)) {
            $message = "Event added successfully!";
        } else {
            $message = "Error adding event.";
        }
    }
}






mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>

    <link rel="stylesheet" href="css/style.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
</head>



  
<body>

    <div class="container-fluid bg-secondary">
        <img src="images/logo.png" width="120" alt="Student Hub Logo" />
        <h1 class="text-white text-center">Add Event</h1>
    </div>

    <div class="text-center p-3">
        <a href="index.html">Home</a> |
        <a href="events.php">Events</a>
    </div>

    <div class="container bg-warning p-4 my-4">

        <h2>Add New Event</h2>

        <form action="add_event.php" method="post">

            <label>Event Name:</label>
            <input type="text" name="title" class="form-control" required />

            <label>College:</label>
            <input type="text" name="college" class="form-control" required />

            <label>Date:</label>
            <input type="date" name="date" class="form-control" required />

            <label>Location:</label>
            <input type="text" name="location" class="form-control" required />

            <br />

            <input type="submit" name="submit" value="Add Event" class="btn btn-primary" />

            <input type="reset" value="Reset" class="btn btn-secondary" />

        </form>

        <p><?php echo $message; ?></p>

    </div>








  
    <footer class="bg-secondary text-white text-center py-3">
        Student Hub 2026 - Sultan Qaboos University
    </footer>

</body>
</html>
