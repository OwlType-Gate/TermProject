<?php
$title = "Sign up Received";
require_once './includes/header.php';
require_once './db/conn.php';

If($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $postal_code = $_POST['postal_code'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);

    $username = mysqli_real_escape_string($conn, $username);
    $firstName = mysqli_real_escape_string($conn, $firstName);
    $lastName = mysqli_real_escape_string($conn, $lastName);
    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);
    $city = mysqli_real_escape_string($conn, $city);
    $province = mysqli_real_escape_string($conn, $province);
    $postal_code = mysqli_real_escape_string($conn, $postal_code);
    $password = mysqli_real_escape_string($conn, $password);
    $confirmPassword = mysqli_real_escape_string($conn, $confirmPassword);
    $hashPassword = mysqli_real_escape_string($conn, $hashPassword);

    

    $conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);
    

    if($password !== $confirmPassword){
    echo "Error: Password and Confirm Password don't match";
    } else{
    $sql = "INSERT INTO client_info (username, firstName, LastName, email, address, city, province, postalcode, password) VALUES ('$username','$firstName','$lastName','$email', '$address', '$city', '$province', '$postal_code','$hashPassword')";
    if (mysqli_query($conn, $sql)) {
    
    echo "Signed Up Successfully";
    

    
    echo $_POST['username'];
    echo $_POST['firstName'];
    echo $_POST['lastName'];
    echo $_POST['email'];
    echo $_POST['address'];
    echo $_POST['city'];
    echo $_POST['province'];
    echo $_POST['postal_code'];
    echo $_POST['password'];
    }
    else {
    echo "Error: " . mysqli_error($conn);
    }
    }
}



?>


<?php
require_once './includes/footer.php';
?>