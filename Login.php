<?php
include("Connect.php");
session_start();

if (array_key_exists('usersession', $_SESSION))
if (isset($_SESSION['usersession'])) {
    header("location:MyProfile.php");
}

if (isset($_POST['login'])) {
    $Username = $_POST['Username2'];
    $Password = $_POST['Password2'];
    $sql = "SELECT * FROM user WHERE Username='$Username' AND Password='$Password';";
    $page = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($page);
    if ($row) {
        $_SESSION['usersession'] = $Username;
        header("location:MyProfile.php");
    } else {
        $message="Invalid username or password please try again";
        echo "<script>alert('$message');</script>";
        
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="The first organization of its kind in the Arab world, it is also the first non-governmental
                    organization to provide
                    sustainable food support by distributing food parcels to families that fall below the food poverty
                    line, providing hot
                    meals to passers-by at its headquarters, and providing humanitarian food aid to the poor and needy
                    in Jordan. In this
                    regard, it relies on continuous and increasing charitable donations to continue providing food
                    support to beneficiary
                    families.">
    <meta name="keywords" content="harmony hands, harmony, hands, charity, nonprofit social good, humanitarian, education, health, poverty, environment, volunteer, donate, community, support giving, empowerment, change, sustainable development, awareness compassion, outreach, aid, altruism, empowerment, children, elderly, relief, humanitarian aid, sustainable living, global impact">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Log In</title>
    <link rel="shortcut icon" href="Images/Logo.jpg">
    <link rel="stylesheet" href="Styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans&family=Montserrat&display=swap" rel="stylesheet">
    <script src="Javascript.js"></script>

</head>

<body id="login_signup">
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
                <a href="ContactUs.php" class="nav contact">
                    <h4>CONTACT US</h4>
                </a>
            </div>
        </nav>
    </div>
    <main>
        <div>
            <form action="" method="post" id="formlogin">
                <div>
                    <h1 class="title"> Welcome back!</h1>
                </div>
                <div>
                    <h4 class="subtitle"> Log In in to your account </h4>
                </div>
                <div>
                    <input type="text" id="Username" class="input" placeholder="Username" name='Username2' required>
                </div>
                <div>
                    <input type="password" id="Password" class="input" placeholder="Password" name='Password2' required>
                </div>
                <div class="questionbox">
                    <input type="checkbox"> Remember me
                    <a href="#" class="question"> Having trouble logging in? </a>
                </div>
                <div>
                    <button type="submit" id="login" class='login' name='login'> Log In </button>
                </div>
                <div class="questionbox">
                    <h4>Don't have an account?</h4>
                    <a href="Signup.php" class="question">Create an account</a>
                </div>
            </form>
        </div>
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