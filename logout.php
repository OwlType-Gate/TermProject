
<?php
session_start();
$_SESSION['user_name'] = 'John';
session_destroy();
// $_SESSION = array();
echo $_SESSION['user_name'];
// header('Location: /final/cookie_examples/newpage.php');
?>
