<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Update</title>
    <link rel="stylesheet" href="../css/header-footer.css">
    <link rel="stylesheet" href="../css/landing-page/welcome-page.css">
    <link rel="stylesheet" href="../css/landing-page/menu-snippet.css">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/reservation.css">
</head>
<body>
<?php
include_once("header.php");
if(isset($_POST['reservation'])){
    $rid=$_POST['rid'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $seats=$_POST['seats'];
    $ddate=$_POST['ddate'];
    $qury="update reservation set name='$name',email='$email',seats='$seats',r_date='$ddate' where id='$rid'";
    $reg=mysqli_query($connection, $qury);
    if($reg)
    echo "<script>window.alert('Reservation Has Been Successfully Updated!');window.location.href = 'reservation_list.php';</script>";
}
if(isset($_GET['id'])){
    $rid=$_GET['id'];
    $query="select * from reservation where id='$rid'";
    $view=mysqli_query($connection,$query);
    $rows=mysqli_fetch_array($view);
}
?>
<main>
    <div id="newsletter" class="reservation-page-container RPC">
        <div class="background-image-container">
            <div class="make-reservation-heading-h1 primary-font">Reservation Update Page</div>
        </div>
        <div class="make-reservation-container MRC">
            <div class="heading-h1 primary-font">Reservation Update</div>
            <form action="reservation_update.php" method="POST">
                <input type="hidden" name="rid" value="<?php echo $rows['id'];?>" required>
                <div class="form-row-1">
                    <div><input type="text" placeholder="Name" name="name" value="<?php echo $rows['name']; ?>" required></div>
                    <div><input type="text" placeholder="Email" name="email" value="<?php echo $rows['email']; ?>" required></div>
                </div>
                <div class="form-row-1">
                    <div><input type="number" placeholder="Number of Seats" name="seats" value="<?php echo $rows['seats']; ?>" required></div>
                    <div><input type="date" placeholder="Date" name="ddate" value="<?php echo $rows['r_date']; ?>" required></div>
                </div>
                <div class="input-button"><input type="submit" value="Update" name="reservation"></div>
            </form>
        </div>
    </div>
</main>
</body>
</html>