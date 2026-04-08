<?php require_once "./includes/header.php"; 
$title = "Sign Up";?>
    <h1>Home Page - Form</h1>

<div class="w-75 mx-auto mt-5">
  <form class="row g-3" method="POST" action="signup.php">
    
    <div class="col-md-6">
      <label for="inputName" class="form-label">First Name</label>
      <input type="text" class="form-control" id="inputFirstName" name="firstName">
    </div>

    <div class="col-md-6">
      <label for="inputName" class="form-label">Last Name</label>
      <input type="text" class="form-control" id="inputLastName" name="lastName">
    </div>

    <div class="col-md-6">
      <label for="inputUsername" class="form-label">Username</label>
      <input type="text" class="form-control" id="inputEmail4" name="username">
    </div>

    <div class="col-md-6">
      <label for="inputEmail4" class="form-label">Email</label>
      <input type="email" class="form-control" id="inputEmail4" name="email">
    </div>
    
    <div class="col-md-6">
      <label for="inputPassword" class="form-label">Password</label>
      <input type="text" class="form-control" id="inputPassword" name="password">
    </div>

    <div class="col-md-6">
      <label for="inputPassword" class="form-label">Confirm Password</label>
      <input type="text" class="form-control" id="inputConfirmPassword" name="confirmPassword">
    </div>

    <div class="col-12">
      <label for="inputAddress" class="form-label">Address</label>
      <input type="text" class="form-control" id="inputAddress" name="address">
    </div>
    
    <div class="col-md-6">
      <label for="inputCity" class="form-label">City</label>
      <input type="text" class="form-control" id="inputCity" name="city">
    </div>
    
    <div class="col-md-4">
      <label for="inputState" class="form-label">Province</label>
      <select id="inputState" class="form-select" name="province">
        <option selected>Choose...</option>
        <option>Alberta</option>
        <option>British Columbia</option>
        <option>Manitoba</option>
        <option>New Brunswick</option>
        <option>Newfoundland and Labrador</option>
        <option>Northwest Territories</option>
        <option>Nova Scotia</option>
        <option>Nunavut</option>
        <option>Ontario</option>
        <option>Prince Edward Island</option>
        <option>Quebec</option>
        <option>Saskatchewan</option>
        <option>Yukon</option>
      </select>
    </div>

    <div class="col-md-2">
      <label for="inputZip" class="form-label">Postal Code</label>
      <input type="text" class="form-control" id="inputZip" name="postal_code">
    </div>

    <div class="col-12">
      <button type="submit" class="btn btn-primary">Sign up</button>
    </div>
  </form>

</div>

<?php require_once "./includes/footer.php" ?>