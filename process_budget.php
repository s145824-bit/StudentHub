<?php
include("db.php");

$costs = $_POST["itemCost"];
$quantities = $_POST["itemQuantity"];

$total = 0;
$student = "No";





// Calculate total budget
for ($i = 0; $i < count($costs); $i++) {
    $total += $costs[$i] * $quantities[$i];
}





// Student discount
if (isset($_POST["student"])) {
    $total = $total * 0.80;
    $student = "Yes";
}





$sql = "INSERT INTO budgets (total, student_discount)
        VALUES ($total, '$student')";

mysqli_query($conn, $sql);

$id = mysqli_insert_id($conn);

$sql = "SELECT * FROM budgets WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>







<!DOCTYPE html>
<html>

<head>
    <title>Budget Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>






<body>

    <div class="container-fluid bg-secondary text-white text-center">
        <img src="images/logo.png" width="120" alt="Student Hub Logo">
        <h1>Event Budget Calculator</h1>
    </div>





    <div class="container bg-warning p-4 my-4">

        <h2>Budget Result</h2>

        <table class="table table-bordered">
            <tr>
                <th>Student Discount</th>
                <td><?php echo $row["student_discount"]; ?></td>
            </tr>

            <tr>
                <th>Total Budget</th>
                <td><?php echo $row["total"]; ?> OMR</td>
            </tr>
        </table>

        <a href="calculator.html" class="btn btn-secondary">Back</a>

    </div>






    <footer class="container-fluid bg-secondary text-white text-center py-3 fw-bold">
        Student Hub 2026 - Sultan Qaboos University
    </footer>

</body>
</html>

<?php mysqli_close($conn); ?>
