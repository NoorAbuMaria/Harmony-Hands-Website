<?php
include 'Connect.php';  
session_start();
        if (!array_key_exists('usersession', $_SESSION)) {
            header("location:Login.php");
        }
        
        if (isset($_SESSION['usersession'])) {
            $user = $_SESSION['usersession'];
        } else {
            header("location:Login.php");
        }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>My Profile</title>
    <link rel="shortcut icon" href="Images/Logo.jpg">
    <link rel="stylesheet" href="Styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans&family=Montserrat&display=swap" rel="stylesheet">
    <script src="Javascript.js"></script>

    <style>
    #myprofile table {
    background-color: #20212B;
    color: white;
    border: solid 2px orange;
    padding: 10px;
    text-align: center;
    }

    table th, table tr{
    padding: 10px;
    border-bottom: solid 2px orange;
    }

    .updatebutton, .deletebutton{
    background: none;
    border: 2px solid orange;
    color: white;
    height: 30px;
    width: 80%;
    font-size: 12px;
    margin-top: 10px;
    }   
    .deletebutton a{
    text-decoration: none;
    color: white;
    }

    .deletebutton:hover {
    background: orange;
    opacity: 0.60;
    }
    .updatebutton:hover {
    background: orange;
    opacity: 0.60;
    }

    table .input {
    border: 1px solid orange;
    border-top: 5px;
    border-right: 5px;
    border-left: 5px;
    background: none;
    height: 30px;
    width: 80%;
    font-size: 12px;
    color: white;
    }

    table .input::placeholder {
    color: white;
    }


        </style>
</head>


<body id="myprofile">
    <div id="head">
        <div class="mainhead">
            <header>
                <div class="headerdiv1">
                    <a href="#" class="phone"><i class="fa-solid fa-phone"></i>
                        + (962) 795222355
                    </a>
                    <a href="#" class="email"><i class="fa-regular fa-envelope"></i>
                        harmonyhands@gmail.com
                    </a>
                    <a href="#" class="location"><i class="fa-solid fa-location-dot"></i>
                        Amman, Jordan
                    </a>
                </div>
                <div class="headerdiv2">
                    <a href="#" id="social-media"><i class="fab fa-facebook-square"></i></a>
                    <a href="#" id="social-media"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" id="social-media"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#" id="social-media"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" id="social-media"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </header>
            <div class="hline"> </div>
            <nav>
                <div>
                    <a href="Home.php"><img src="Images/Logo NOBACKGROUND.png" alt="Logo" class="logo" height="80px"
                            width="150px"></a>
                </div>
                <div class="navdiv1">
                    <a href="Home.php" class="nav home">
                        <h4> HOME </h4>
                    </a>
                    <a href="AboutUs.php" class="nav about">
                        <h4>ABOUT US</h4>
                    </a>
                    <a href="Volunteer.php" class="nav join">
                        <h4>VOLUNTEER</h4>
                    </a>
                    <a href="ContactUs.php" class="nav contact">
                        <h4>CONTACT US</h4>
                    </a>
                    <a href="Login.php" class="nav login">
                        <h4>LOG IN</h4>
                    </a>
                    <a href="Donate.php" class="nav donate">
                        <h4>DONATE</h4>
                    </a>
                    <a href="MyProfile.php" class="nav myprofile" id="thispage">
                        <h4>MY PROFILE</h4>
                    </a>
                          <a href="Signout.php" class="nav signout">
                        <h4>SIGN OUT</h4>
                    </a>
                </div>
            </nav>

        </div>
        <div class="headimage">
            <h1 class="title"> My Profile </h1>
        </div>
    </div>
    <main>
        <?php
        if ($user === 'Admin') {
            echo '
        <div class="container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Country</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Birthday</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody> ';
                $sql = "SELECT * FROM volunteer";
                $res = mysqli_query($connect, $sql);
                if ($res) {
                    while ($row = mysqli_fetch_array($res)) {
                    $ID = $row['ID'];
                    $FName = $row['FName'];
                    $LName = $row['LName'];
                    $Country = $row['Country'];
                    $Email = $row['Email'];
                    $Phone = $row['PhoneNumber'];
                    $Birthday = $row['Birthday'];
                    $Date = $row['Request_Date'];
                    $Status = $row['Status'];
                 
                        echo '
                        <tr>
                            <td>' . $ID . '</td>
                            <td>' . $FName . '</td>
                            <td>' . $LName . '</td>
                            <td>' . $Country . '</td>
                            <td>' . $Email . '</td>
                            <td>' . $Phone . '</td>
                            <td>' . $Birthday. '</td>
                            <td>' . $Date . '</td>
                            
                            <td>
                                <form action="UpdateVolunteer.php" method="get">
                                <input type="text" name="Status" value= ' . $Status . ' class="input" >
                                <input type="hidden" name="VolunteerID" value= ' . $ID . '>
                                <button type="submit" class="updatebutton"> Update </button>
                                </form>
                            </td>
                           
                            <td>
                            <button class="deletebutton"><a href="DeleteVolunteer.php?ID=' . $ID . '">Delete</a></button>
                            </td>
                            </tr>';

                    }

                }
            }
               echo '</tbody>
                </table>';
        
            ?>
    </main>
    <footer>
        <div id="footer">
            <div class="section one">
                <h4> Our Head Office </h4>
                <p> <a href="#"><i class="fa-solid fa-location-dot"></i> </a> Circle, Amman, Jordan </p>
                <p> <a href="#"><i class="fa-solid fa-phone"></i> </a> + (962) 795222355 </p>
                <p> <a href="#"><i class="fa-solid fa-fax"></i> </a> +1-907-555-1234 </p>
                <p> <a href="#"><i class="fa-regular fa-envelope"></i> </a> harmonyhands@gmail.com </p>
            </div>
            <div class="section two">
                <h4> Useful Links </h4>
                <a href="Home.php"> <i class="fa-solid fa-arrow-right"></i> Home </a>
                <a href="AboutUs.php"> <i class="fa-solid fa-arrow-right"></i> About us </a>
                <a href="ContactUs.php"> <i class="fa-solid fa-arrow-right"></i> Contact us </a>
                <a href="Donate.php"> <i class="fa-solid fa-arrow-right"></i> Donate </a>
            </div>
            <div class="section three">
                <h4> Supported by</h4>
                <a href="https://www.htu.edu.jo/#/"><img src="Images/htu.png" alt="htu logo" height="100px"
                        width="150px"></a>
            </div>
            <div class="section four">
                <a href="Home.php"> <img src="Images/Logo NOBACKGROUND.png" alt="Logo" height="80px" width="150px"> </a>

            </div>
        </div>
        <div id="footerend">
            <div class="four">
                <a href="#" id="social-media"><i class="fab fa-facebook-square"></i></a>
                <a href="#" id="social-media"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" id="social-media"><i class="fa-brands fa-linkedin"></i></a>
                <a href="#" id="social-media"><i class="fa-brands fa-youtube"></i></a>
                <a href="#" id="social-media"><i class="fa-brands fa-instagram"></i></a>
            </div>
            <div class="hline"> </div>

        </div>
        <div id="end">
            <p> © Harmony Hands, All Right Reserved.</p>
            <p> Designed By Noor Abu Maria </p>
        </div>


    </footer>

</body>

</html>