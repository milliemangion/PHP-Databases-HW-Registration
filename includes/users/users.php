<?php

require_once $serverRoot."includes/dbh.php";
require_once $serverRoot."includes/functions.php";

$users = loadUsers($conn);

while($row = mysqli_fetch_assoc($users)){
    $userId = $row["id"];

    // print_r($row);
    $userId = $row["id"];
    $username = $row["username"];
    $firstName = $row["firstName"];
    $lastName = $row["lastName"];
    $dob = $row["dob"];
    $email = $row["email"];
    $password = $row["password"];
    $profilePicture = $row["profilePicture"];
    $userType = $row["userTypeId"];

?> 

    <section class="card" style="max-width: 320px">
    <div class="card-body">
    <h4 class="card-title">Username: <?php echo $username?></h4>
    <p class="card-text">Name: <?php echo ($firstName)?></p>
    <p class="card-text">Surname: <?php echo ($lastName)?></p>
    <p class="card-text">Date of Birth: <?php echo ($dob)?></p>
    <a href="user.php?id=<?
  </div>
</section>

<?php }

?>

