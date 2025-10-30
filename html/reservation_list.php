<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation List Page</title>
    <link rel="stylesheet" href="../css/header-footer.css">
    <link rel="stylesheet" href="../css/landing-page/welcome-page.css">
    <link rel="stylesheet" href="../css/landing-page/menu-snippet.css">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/reservation.css">
</head>
<body>
<?php
include_once("header.php");
if(isset($_GET['id'])){
    $id=$_GET['id'];
    $qury="delete from reservation where id='$id'";
    $reg=mysqli_query($connection, $qury);
    if($reg) echo "<script>window.alert('Reservation Has Been Successfully Cancelled!');window.location.href = 'reservation_list.php';</script>";
}
?>
<main>
    <div id="reservation-list" class="reservation-page-container RPC">
        <div class="background-image-container">
            <div class="make-reservation-heading-h1 primary-font">Your Reservation List</div>
        </div>
        <div class="make-reservation-container MRC">
            <?php
            $user_id = $_SESSION["id"];
            $query = "select * from reservation where user_id='$user_id'";
            echo"<center><table class='table'><thead> <tr><th>Name</th><th>Email</th><th>Seats</th><th>Date</th><th>Update</th><th>Delete</th></tr></thead>";
            $view = mysqli_query($connection, $query);
            echo "<tbody><tr>";
            while($rows = mysqli_fetch_array($view)){
                $id = $rows['id'];
                $name = $rows['name'];
                $email = $rows['email'];
                $seats = $rows['seats'];
                $date = $rows['r_date'];
                echo "<th>". $name."</th><th>". $email."</th><th>".$seats."</th><th>".$date."</th><th><a href='reservation_update.php?id=$id' class='btn btn-danger'> Update </a></th><th><a href='reservation_list.php?id=$id' class='btn btn-danger'> Delete </a></th></tr>";
            }
            echo "</tbody></table></center>";
            ?>
        </div>
    </div>
</main>
</body>
</html>