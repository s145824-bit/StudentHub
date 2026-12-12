<?php
include("db.php");

$message = "";

if (isset($_POST["submit"])) {

    $id = intval($_POST["id"]);

    if ($id <= 0) {
        $message = "Please enter a valid ID.";
    } else {

        $sql = "DELETE FROM events WHERE event_id = $id";

        if (mysqli_query($conn, $sql)) {

            if (mysqli_affected_rows($conn) > 0) {
                $message = "Event deleted successfully!";
            } else {
                $message = "Event not found.";
            }

        } else {
            $message = "Error deleting event.";
        }
    }
}









mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Event</title>

    <link rel="stylesheet" href="css/style.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
</head>





  
<body>

    <div class="container-fluid bg-secondary">
        <img src="images/logo.png" width="120" alt="Student Hub Logo" />
        <h1 class="text-white text-center">Delete Event</h1>
    </div>

    <div class="text-center p-3">
        <a href="index.html">Home</a> |
        <a href="events.php">Events</a>
    </div>

    <div class="container bg-warning p-4 my-4">

        <h2>Delete Event</h2>

        <form action="delete_event.php" method="post"
              onsubmit="return confirm('Are you sure you want to delete this event?');">

            <label>Event ID:</label>

            <input type="number" name="id" min="1"
                   class="form-control" required />

            <br />

            <input type="submit" name="submit"
                   value="Delete Event" class="btn btn-danger" />

        </form>

        <p><?php echo $message; ?></p>

    </div>







  
    <footer class="bg-secondary text-white text-center py-3">
        Student Hub 2026 - Sultan Qaboos University
    </footer>

</body>
</html>
