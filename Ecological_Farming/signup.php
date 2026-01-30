<?php
session_start();
require_once ('config.php');
?>

<html>

    <head>
        <title>Sign Up</title> 
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link type="text/css" href="css1.css" rel="stylesheet"/>
        <link type="text/css" href="css/bootstrap.min.css" rel="stylesheet"/>

        <style>
            body{
                background-image: url("Images/Image_4.jpg");  
                margin-top: 10px;
            }
            a:hover{
                color: white;
                text-decoration: none;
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
            <a class="aa" href="#">What we do </a>
        </span>
        <span class="tabSpan">
            <a class="aa" href="#">Contact Us </a>
        </span>
    </div>   
    <!----------------...............................Nav Bar ending.....................................---------------------->

    <br><br>

    <center>
        <div class="one">
            <form action="signup.php" method="post">
                <div class ="container">

                    <div class="row"> 
                        <div class="col-sm-4">
                            <h1>Sign Up</h1>
                            <p><b>Complete all required fields</b></p>
                            <hr class="mb-3">
                            <label for="firstname"><b>First Name</b></label>
                            <input class="form-control" id="firstname"  type="text" name="firstname" required>

                            <label for="lastname"><b>Last Name</b></label>
                            <input class="form-control" id="lastname"  type="text" name="lastname" required>

                            <label for="email"><b>Email</b></label>
                            <input class="form-control" id="email"  type="email" name="email" required>

                            <label for="phonenumber"><b>Phone Number</b></label>
                            <input class="form-control" id="phonenumber"  type="text" name="phonenumber" required>

                            <label for="password"><b>Password</b></label>
                            <input class="form-control" id="password"  type="password" name="password" required>
                            <hr class="mb-3">
                            <input class="btn btn-primary" type="submit" id="register" name="create" value="Sign Up">
                        </div>
                    </div>

                </div>
            </form>
        </div></center>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script type="text/javascript">
        $(function () {
            $('#register').click(function (e) {

                var valid = this.form.checkValidity();

                if (valid) {


                    var firstname = $('#firstname').val();
                    var lastname = $('#lastname').val();
                    var email = $('#email').val();
                    var phonenumber = $('#phonenumber').val();
                    var password = $('#password').val();

                    e.preventDefault();

                    $.ajax({
                        type: 'POST',
                        url: 'uservalidation.php',
                        data: {firstname: firstname, lastname: lastname, email: email, phonenumber: phonenumber, password: password},
                        success: function (data) {
                            Swal.fire({
                                'title': 'Successful',
                                'text': 'Successfully Sign Up',
                                'type': 'sucess'
                            });

                        },
                        error: function (data) {
                            Swal.fire({
                                'title': 'Errors',
                                'text': 'Erroe while Sign Up',
                                'type': 'error'
                            });
                        }
                    });

                } else {

                }
            });

        });
    </script>

</body>

</html>
