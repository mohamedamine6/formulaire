<?php
session_start();
if (isset($_SESSION["user"])){
    header("Location: index.php");
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="containers">
        <?php
        if (isset($_POST['submit'])){

            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $passwordRepeat = $_POST['repeat_password'];

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $erreurs = array();

            if (empty($fullname) OR empty($email) OR empty($password) OR empty($passwordRepeat)){
                array_push($erreurs, "All fields are required");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
                array_push($erreurs, "Email is not valid");
            }
            if (strlen($password) < 8){
                array_push($erreurs, "Password must be at least 8 characters");
            }
            if ($password !== $passwordRepeat){
                array_push($erreurs, "Passwords do not match");
            }

            require_once "database.php";
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn,$sql);
            $rowCount = mysqli_num_rows($result);
            if ($rowCount > 0){
                array_push($erreurs, "Email already exists");
            }
            if (count($erreurs) > 0){
                foreach ($erreurs as $error){
                    echo "<div class='alert alert-danger'>$error</div>";
                }
            } else {
               
                $sql = "INSERT INTO users (full_name, email, passwords) VALUES 
                (?, ?, ?)";
                $stmt = mysqli_stmt_init($conn);
                $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
                if ($prepareStmt){
                    mysqli_stmt_bind_param($stmt, "sss", $fullname, $email, $passwordHash);
                    mysqli_stmt_execute($stmt);
                    echo "<div class='alert alert-success'>You are registered successfully.</div>";
                } else {
                    die("Something went wrong");
                }
            }
        }
        ?>

        <h2 class="text-center">Registration Form</h2>
        <form action="registration.php" method="post">

            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" name="fullname" class="form-control" placeholder="Full Name:">
            </div>

            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" name="email" class="form-control" placeholder="Email Address:">
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" class="form-control" placeholder="Password:">
            </div>

            <div class="form-group">
                <label for="repeat_password">Repeat Password:</label>
                <input type="password" name="repeat_password" class="form-control" placeholder="Repeat Password:">
            </div>

            <div class="form-btn">
                <input type="submit" value="Register" name="submit" class="btn btn-primary">
            </div>

            <div>
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>

        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>