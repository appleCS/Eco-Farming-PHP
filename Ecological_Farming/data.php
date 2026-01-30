<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '123', 'eco_far')or die('Unable to connect');
$query = "Select * from service";
$result = mysqli_query($conn, $query);
?>


<html>

    <head>
        <title>Services Data</title> 
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link type="text/css" href="css1.css" rel="stylesheet"/>
        <link ty pe="text/css" href="css/bootstrap.min.css" rel="stylesheet"/>

        <style>
            body{
                background-image: url("Images/main.jpg");
                background-size: cover;
                background-repeat: no-repeat;
                background-color: white;
                padding: 0px;
                margin-left: 0px;
                background-size: 100% 100%;
            }

            h2{
                font-family: Times New Roman;
                color: white;
                font-weight: bold;
                font-size: 25px;
                margin-top: 10px;
                margin-left: 1030px;
            }

            .btn-primary {    
                font-size: 17px;
                font-weight: bold;
                margin-left: 1250px;              
            }   
        </style>

    </head>

    <body>
        <h2>Welcome <?php echo $_SESSION['Email']; ?></h2>
        <a href="logout.php">
            <button class="btn btn-primary">Log Out</button>
        </a>


        <div class="container">
            <div class="row mt-5">
                <div class="col">
                    <div class="card mt-5">
                        <div class="card-header">
                            <h3 class="display-6 text-center">Service Provide List</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered text-center">
                                <tr class="bg-dark text-white">
                                    <td>Service ID</td>
                                    <td>Service</td>
                                    <td>Note</td>
                                    <td>Date Period</td>
                                    <td>Request Yes</td>
                                    <td>Request No</td>
                                </tr>
                                <tr>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        ?> 

                                        <td><?php echo $row['user_id'] ?></td>
                                        <td><?php echo $row['name'] ?></td>
                                        <td><?php echo $row['last'] ?></td>
                                        <td><?php echo $row['email'] ?></td>
                                        <td><a a href="#" class="btn btn-outline-primary">Yes</a></td>
                                        <td><a a href="#" class="btn btn-outline-danger">NO</a></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </body>

</html>


