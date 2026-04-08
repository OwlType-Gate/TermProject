<?php $title = "Log in"; require_once "./includes/header.php" ?>
    <div class="w-75 mx-auto mt-5">
        <form class="row g-3" method="POST" action="receive.php">
            <div class="col-md-6">
            <label for="inputZip" class="form-label">Email</label>
            </div>

            <div class="col-md-2">
            <input type="text" class="form-control" id="inputEmail" name="email">
            </div>

            <div class="col-md-6">
            <label for="inputZip" class="form-label">Password</label>
            </div>

            <div class="col-md-2">
            <input type="text" class="form-control" id="inputPassword" name="password">
            </div>

            <div class="col-md-5">
            <button type="submit" class="btn btn-primary">Sign in</button>
            </div>
        </form>
    </div>

<?php require_once "./includes/footer.php" ?>