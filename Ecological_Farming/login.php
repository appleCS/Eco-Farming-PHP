<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '123', 'eco_far');
?>
<html>

    <head>
        <title>Log In</title> 
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link type="text/css" href="css1.css" rel="stylesheet"/>
        <link type="text/css" href="css/bootstrap.min.css" rel="stylesheet"/>

        <style>
            body{
                background-image: url("Images/Image_3.jpg"); 
                margin-top: 10px;
            }
            a:hover{
                color: #4ef037;
                text-decoration: none;
            }

            p {
                color: white;
                font-size: 20px;
                font-weight: bold;
            }
        </style>
    </head>

    <body>

        <div class="tabdiv">
            <span class="tabSpan">
                <a class="aa" href="index.php">Home </a>
            </span>
            <span class="tabSpan">
                <a class="aa" href="signup.php">Sign Up </a>
            </span>
            <span class="tabSpan">
                <a class="aa" href="login.php">Log In </a>
            </span>
            <span class="tabSpan">
                <a class="aa" href="aboutus.php">About Us </a>
            </span>
            <span class="tabSpan">
                <a class="aa" href="contactus.php">Contact Us </a>
            </span>
        </div>   

        <br><br><br>

    <center>
        <div class="one">
            <form action= "login.php" method="post">
                <div class ="container">

                    <div class="row"> 
                        <div class="col-sm-4">
                            <h1>Please Login</h1>
                            <hr class="mb-4">
                            <input class="form-control" type="text" class= "filed" name="Email" placeholder="Email" required=""><br>
                            <input class="form-control" type="password" class= "filed" name="Pass" placeholder="Password" required="">
                            <hr class="mb-4">
                            <input class="btn btn-primary"  type="submit" class= "filed" name="login" value="Login">
                        </div>
                    </div>
            </form>
        </div>
    </div>
</center>

<?php
if (isset($_POST['login'])) {
    $Email = $_POST['Email'];
    $Pass = $_POST['Pass'];

    $select = mysqli_query($conn, "SELECT * FROM users WHERE email = '" . $Email . "' AND password = '" . $Pass . "'");
    $row = mysqli_fetch_array($select);

    if (is_array($row)) {
        $_SESSION['Email'] = $row['email'];
        $_SESSION['Password'] = $row['password'];

        header("Location:data.php");
    } else {
        echo "<center><p>Please Enter Correct Email & Password!</p></center>";
//         header("Location:login.php");
    }
}
?>

</body>

</html>

