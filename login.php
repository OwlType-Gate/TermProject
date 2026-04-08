<?php require_once "./includes/header.php"; 
$title = "logged in";?>

<?php 
if (password_verify($password, $dbpassword)){
echo "good password";
}
else{
echo "bad password";
}
?>

<?php require_once "./includes/footer.php" ?>
