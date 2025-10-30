<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Page</title>
    <link rel="stylesheet" href="../css/header-footer.css">
    <link rel="stylesheet" href="../css/landing-page/welcome-page.css">
    <link rel="stylesheet" href="../css//landing-page/cup-of-coffee-page.css">
    <link rel="stylesheet" href="../css/landing-page/fresh-coffee-banner.css">
    <link rel="stylesheet" href="../css/landing-page/testimonials-banner.css">
    <link rel="stylesheet" href="../css/landing-page/food-tea-coffee-card.css">
    <link rel="stylesheet" href="../css/landing-page/menu-snippet.css">
    <link rel="stylesheet" href="../css/landing-page/read-our-latest-news.css">
    <link rel="stylesheet" href="../css/landing-page/subscibe-to-newsletter.css">
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/our-locations.css">
    <link rel="stylesheet" href="../css/newsletter.css">
    <link rel="stylesheet" href="../css/under-maintenance.css">
    <link rel="stylesheet" href="../css/reservation.css">
</head>
<body>
<?php
include_once("header.php");
if(isset($_POST['reservation'])){
    $id=$_SESSION["id"];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $seats=$_POST['seats'];
    $ddate=$_POST['ddate'];
    $qury="insert into reservation (user_id,name,email,seats,r_date) values ('$id','$name','$email','$seats','$ddate')";
    $reg=mysqli_query($connection, $qury);
    if($reg)
    echo "<script>window.alert('Reservation has been created!');window.location.href = 'reservation.php';</script>";
}
?>
<main>
    <div id="newsletter" class="reservation-page-container RPC">
        <div class="background-image-container">
            <div class="make-reservation-heading-h1 primary-font">
                Reservation Page
            </div>
        </div>
        <div class="make-reservation-container MRC">
            <?php if(isset($_SESSION["id"])): ?>
            <div class="heading-h1 primary-font">Make A Reservation</div>
            <div class="heading-h2">Lorem ipsum dolor sit amet, consectetur adipiscing elito.</div>
            <form action="reservation.php" method="POST">
                <div class="form-row-1">
                    <div><input type="text" placeholder="Name" name="name" required></div>
                    <div><input type="text" placeholder="Email" name="email" required></div>
                </div>
                <div class="form-row-1">
                    <div><input type="number" placeholder="Number of Seats" name="seats" required></div>
                    <div><input type="date" placeholder="Date" name="ddate" required></div>
                </div>
                <div class="input-button"><input type="submit" value="Reserve" name="reservation"></div>
            </form>
            <?php else: ?>
                <a class="heading-h1 primary-font" href="signin.php"><h2>Please Login Before Reservation</h2></a>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>