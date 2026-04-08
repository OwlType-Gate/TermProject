<?php
$title = "Received";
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

    $username = mysqli_real_escape_string($conn, $username);
    $firstName = mysqli_real_escape_string($conn, $firstName);
    $lastName = mysqli_real_escape_string($conn, $lastName);
    $email = mysqli_real_escape_string($conn, $email);
    $address = mysqli_real_escape_string($conn, $address);
    $city = mysqli_real_escape_string($conn, $city);
    $province = mysqli_real_escape_string($conn, $province);
    $postal_code = mysqli_real_escape_string($conn, $postal_code);
    $password = mysqli_real_escape_string($conn, $password);

    

    $conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);
    $sql = "INSERT INTO client_info (usernane, firstName, LastName, email, address, city, province, postalcode, password) VALUES ('$username','$firstName','$lastName','$email', '$address', '$city', '$province', '$postal_code','$password')";

    
    if (mysqli_query($conn, $sql)) {
    echo "Record added successfully!";
    } else {
    echo "Error: " . mysqli_error($conn);
    }
}



?>

<?php echo $_POST['email']; ?>
<?php echo $_POST['address']; ?>
<?php echo $_POST['city']; ?>
<?php echo $_POST['province']; ?>
<?php echo $_POST['postal_code']; ?>

<?php
require_once './includes/footer.php';
?>