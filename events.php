<?php
include("db.php");
include("Event.php");

$events = array();



// Search for events
if (isset($_GET["search"])) {
    $search = mysqli_real_escape_string($conn, $_GET["search"]);
    $sql = "SELECT * FROM events WHERE event_title LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM events";
}

$result = mysqli_query($conn, $sql);

// Create array of objects
while ($row = mysqli_fetch_assoc($result)) {
    $events[] = new Event(
        $row["event_id"],
        $row["event_title"],
        $row["college"],
        $row["event_date"],
        $row["location"]
    );
}







// Display events
function displayEvents($events) {
    echo '<table class="table table-striped">';

    echo "<tr>
            <th>ID</th>
            <th>Event Name</th>
            <th>College</th>
            <th>Date</th>
            <th>Location</th>
          </tr>";

    foreach ($events as $event) {
        echo "<tr>";
        echo "<td>" . $event->id . "</td>";
        echo "<td>" . htmlspecialchars($event->getTitle()) . "</td>";
        echo "<td>" . htmlspecialchars($event->college) . "</td>";
        echo "<td>" . $event->date . "</td>";
        echo "<td>" . htmlspecialchars($event->location) . "</td>";
        echo "</tr>";
    }

    echo "</table>";

    if (count($events) == 0) {
        echo "<p>No events found.</p>";
    }
}
?>









<!DOCTYPE html>
<html>
<head>
    <title>University Events</title>

    <link rel="stylesheet" href="css/style.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
</head>

<body>

    <div class="container-fluid bg-secondary">
        <img src="images/logo.png" width="120" alt="Student Hub Logo" />

        <h1 class="text-white text-center fw-bold">
            University Events
        </h1>
    </div>

    <div class="text-center p-3">
        <a href="index.html">Home</a>
    </div>

    <div class="container bg-warning p-4 my-4">

        <h2>Upcoming Events</h2>

        <form action="events.php" method="get">
            <label>Event Name:</label>

            <input type="text" name="search" />

            <input type="submit" value="Search" class="btn btn-primary" />

            <a href="events.php" class="btn btn-secondary">
                Show All
            </a>
        </form>

        <hr />

        <a href="add_event.php" class="btn btn-success">
            Add Event
        </a>

        <a href="delete_event.php" class="btn btn-danger">
            Delete Event
        </a>

        <hr />

        <?php displayEvents($events); ?>

    </div>






    
    <footer class="bg-secondary text-white text-center py-3">
        Student Hub 2026 - Sultan Qaboos University
    </footer>

</body>
</html>

<?php mysqli_close($conn); ?>
