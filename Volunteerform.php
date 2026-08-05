<?php

include("Connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $FirstName = $_POST['FirstName'];
    $LastName = $_POST['LastName'];
    $Email = $_POST['Email'];
    $PhoneNumber = $_POST['Phone'];
    $Address = $_POST['Address'];
    $City = $_POST['City'];
    $Country = $_POST['Country'];
    $Gender = $_POST['Gender'];
    $DateofBirth = $_POST['Birthday'];
    $Question1 = $_POST['Message1'];
    $Question2 = $_POST['Message2'];

    $sql = "INSERT INTO volunteer (FName,LName,Address,City,Country,Email,PhoneNumber,Birthday,Gender,Question_1,Question_2) values ('$FirstName','$LastName','$Address','$City','$Country','$Email','$PhoneNumber','$DateofBirth','$Gender','$Question1','$Question2')";

    $res = mysqli_query($connect, $sql);
    if ($res) {
       
        header("Location: Volunteer.php");
        $message = "Your Request has been sent";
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
    <title>Volunteer Form</title>
    <link rel="shortcut icon" href="Images/Logo.jpg">
    <link rel="stylesheet" href="Styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans&family=Montserrat&display=swap" rel="stylesheet">
    <script src="Javascript.js"></script>
</head>

<body id="volunteerform">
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
                <a href="Volunteer.php" class="nav join" id="thispage">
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
                   <a href="MyProfile.php" class="nav myprofile">
                        <h4>MY PROFILE</h4>
                    </a>
            </div>
        </nav>
    </div>
    <main>
        <div>
            <form action="" method="post">
                <div>
                    <h1 class="title"> Volunteer </h1>
                </div>
                <div class="Name">
                    <div>
                        <input type="text" id="FName" class="input" placeholder="First Name" name='FirstName' required>
                    </div>
                    <div>
                        <input type="text" id="LName" class="input" placeholder="Last Name" name='LastName' required>
                    </div>
                </div>
                <div>
                    <input type="text" id="Address" class="input" placeholder="Address" name='Address' required>
                </div>
                <div>
                    <input type="text" id="City" class="input" placeholder="City" name='City' required>
                </div>
                <div>
                    <select id="Country" class="input" name='Country'>
                        <option value="Algeria">Algeria</option>
                        <option value="Bahrain">Bahrain</option>
                        <option value="Comoros">Comoros</option>
                        <option value="Djibouti">Djibouti</option>
                        <option value="Egypt">Egypt</option>
                        <option value="Iraq">Iraq</option>
                        <option value="Jordan">Jordan</option>
                        <option value="Kuwait">Kuwait</option>
                        <option value="Lebanon">Lebanon</option>
                        <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                        <option value="Mauritania">Mauritania</option>
                        <option value="Morocco">Morocco</option>
                        <option value="Oman">Oman</option>
                        <option value="Palestine">Palestine</option>
                        <option value="Qatar">Qatar</option>
                        <option value="Saudi Arabia">Saudi Arabia</option>
                        <option value="Somalia">Somalia</option>
                        <option value="Sudan">Sudan</option>
                        <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                        <option value="Tunisia">Tunisia</option>
                        <option value="United Arab Emirates">United Arab Emirates</option>
                        <option value="Yemen">Yemen</option>
                    </select>
                </div>
                <div>
                    <input type="email" id="Mail" class="input" placeholder="Email" name='Email' required>
                </div>
                <div>
                    <input type="tel" id="Phone" class="input" placeholder="Phone Number" name='Phone' required>
                </div>
                <div>
                    <input type="date" id="BDate" class="Birthday" placeholder="" name='Birthday' required>
                </div>
                <div class="questiongender">
                    <label for="Gender"> Gender </label>
                    <input type="radio" id="Gender" name="Gender" value="Male"> Male
                    <input type="radio" id="Gender" name="Gender" value="Female"> Female
                </div>
                <div>
                    <textarea class="input" name="Message1" id="Message1" cols="30" rows="50"
                        placeholder="Please describe your cultural experiences and what strengths you have to offer"></textarea>
                </div>
                <div>
                    <textarea class="input" name="Message2" id="Message2" cols="30" rows="50"
                        placeholder="How did you hear about Harmony Hands?"></textarea>
                </div>
                <div>
                    <button type="submit" class="submit"> Submit </button>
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