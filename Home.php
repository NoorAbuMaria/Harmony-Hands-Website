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
    <title>Home</title>
    <link rel="shortcut icon" href="Images/Logo.jpg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans&family=Montserrat&display=swap" rel="stylesheet">
    <script src="Javascript.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
   

    <link rel="stylesheet" href="Styles.css">
    <style>
        /* code from bootstarp css */
        .d-block {
            display: block !important
        }

        .carousel {
            position: relative
        }

        .carousel-inner {
            position: relative;
            width: 100%;
            overflow: hidden
        }

        .carousel-item {
            position: relative;
            display: none;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            width: 100%;
            transition: -webkit-transform .6s ease;
            transition: transform .6s ease;
            transition: transform .6s ease, -webkit-transform .6s ease;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            -webkit-perspective: 1000px;
            perspective: 1000px
        }

        .carousel-item-next,
        .carousel-item-prev,
        .carousel-item.active {
            display: block
        }

        .carousel-item-next,
        .carousel-item-prev {
            position: absolute;
            top: 0
        }

        .carousel-item-next.carousel-item-left,
        .carousel-item-prev.carousel-item-right {
            -webkit-transform: translateX(0);
            transform: translateX(0)
        }

        @supports ((-webkit-transform-style:preserve-3d) or (transform-style:preserve-3d)) {

            .carousel-item-next.carousel-item-left,
            .carousel-item-prev.carousel-item-right {
                -webkit-transform: translate3d(0, 0, 0);
                transform: translate3d(0, 0, 0)
            }
        }

        .active.carousel-item-right,
        .carousel-item-next {
            -webkit-transform: translateX(100%);
            transform: translateX(100%)
        }

        @supports ((-webkit-transform-style:preserve-3d) or (transform-style:preserve-3d)) {

            .active.carousel-item-right,
            .carousel-item-next {
                -webkit-transform: translate3d(100%, 0, 0);
                transform: translate3d(100%, 0, 0)
            }
        }

        .active.carousel-item-left,
        .carousel-item-prev {
            -webkit-transform: translateX(-100%);
            transform: translateX(-100%)
        }

        @supports ((-webkit-transform-style:preserve-3d) or (transform-style:preserve-3d)) {

            .active.carousel-item-left,
            .carousel-item-prev {
                -webkit-transform: translate3d(-100%, 0, 0);
                transform: translate3d(-100%, 0, 0)
            }
        }

        .carousel-control-next,
        .carousel-control-prev {
            position: absolute;
            top: 0;
            bottom: 0;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            width: 15%;
            color: #fff;
            text-align: center;
            opacity: .5
        }

        .carousel-control-next:focus,
        .carousel-control-next:hover,
        .carousel-control-prev:focus,
        .carousel-control-prev:hover {
            color: #fff;
            text-decoration: none;
            outline: 0;
            opacity: .9
        }

        .carousel-control-prev {
            left: 0
        }

        .carousel-control-next {
            right: 0
        }

        .carousel-control-next-icon,
        .carousel-control-prev-icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            background: transparent no-repeat center center;
            background-size: 100% 100%
        }

        .carousel-control-prev-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23fff' viewBox='0 0 8 8'%3E%3Cpath d='M5.25 0l-4 4 4 4 1.5-1.5-2.5-2.5 2.5-2.5-1.5-1.5z'/%3E%3C/svg%3E")
        }

        .carousel-control-next-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23fff' viewBox='0 0 8 8'%3E%3Cpath d='M2.75 0l-1.5 1.5 2.5 2.5-2.5 2.5 1.5 1.5 4-4-4-4z'/%3E%3C/svg%3E")
        }

        .carousel-indicators {
            position: absolute;
            right: 0;
            bottom: 10px;
            left: 0;
            z-index: 15;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
            padding-left: 0;
            margin-right: 15%;
            margin-left: 15%;
            list-style: none
        }

        .carousel-indicators li {
            position: relative;
            -webkit-box-flex: 0;
            -ms-flex: 0 1 auto;
            flex: 0 1 auto;
            width: 30px;
            height: 3px;
            margin-right: 3px;
            margin-left: 3px;
            text-indent: -999px;
            background-color: rgba(255, 255, 255, .5)
        }

        .carousel-indicators li::before {
            position: absolute;
            top: -10px;
            left: 0;
            display: inline-block;
            width: 100%;
            height: 10px;
            content: ""
        }

        .carousel-indicators li::after {
            position: absolute;
            bottom: -10px;
            left: 0;
            display: inline-block;
            width: 100%;
            height: 10px;
            content: ""
        }

        .carousel-indicators .active {
            background-color: #fff
        }

        .carousel-caption {
            position: absolute;
            right: 15%;
            bottom: 20px;
            left: 15%;
            z-index: 10;
            padding-right: 350px;
            padding-bottom: 50px;
            color: #fff;
            text-align: left;
            font-family: 'Fira Sans', sans-serif;
        }

        .w-100 {
            width: 100% !important
        }

        .d-none {
            display: none !important
        }

        @media (min-width:768px) {

            .d-md-block {
                display: block !important
            }
        }

        /* i added this style */
        .w-100 {
            height: 100vh !important
        }

        .title {
            font-size: 60px;
            font-weight: 100;
            color: orange;
        }
    </style>
</head>

<body id="home">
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
                    <a href="Home.php" class="nav home" id="thispage">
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
                       <a href="MyProfile.php" class="nav myprofile">
                        <h4>MY PROFILE</h4>
                    </a>
                </div>
            </nav>
        </div>
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100" src="Images/children10.jpg" alt="First slide">
                    <div class="carousel-caption d-none d-md-block">
                        <h4> Contribute to make a difference </h4>
                        <h1 class="title">Justice begins where inequality ends.</h1>
                        <p> Let's build the world without child abuse and neglect. </p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="Images/groupofchildren2.jpg" alt="Second slide">
                    <div class="carousel-caption d-none d-md-block">
                        <h4> Contribute to make a difference </h4>
                        <h1 class="title">Small effort make big change.</h1>
                        <p> We can save the future.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="Images/childernhappynew.png" alt="Third slide">
                    <div class="carousel-caption d-none d-md-block">
                        <h4> Contribute to make a difference </h4>
                        <h1 class="title">Help the childern in need.</h1>
                        <p> There is no greater joy than saving lives. Spread love, spread happiness.</p>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>

        </div>
    </div>
    <main>
        <div class="poverty">
            <h1> What is poverty? </h1>
        </div>
        <div class="povertyanswer">
            <p> Poverty is the lack of basic human needs, such as clean water,
                nutrition, health care, education, clothing and shelter,
                because of the inability to afford them.</p>
        </div>
        <div class="human_needs">
            <div class="human_needs_row one">
                <div id="healthyfood" data-hover="2.4 billion people lack healthy food around the world."><i
                        class="fa-solid fa-bowl-food"></i>
                    <p>Healthy<br>Food</p>
                </div>
                <div id="education" data-hover="More than 72 million children lack education around the world."><i
                        class="fa-solid fa-book-open"></i>
                    <p>Education</p>
                </div>
                <div id="water" data-hover="2 billion people lack pure water around the world."><i
                        class="fa-solid fa-droplet"></i>
                    <p>Pure Water </p>
                </div>
                <div id="medical" data-hover="400 Million people lack health care around the world."><i
                        class="fa-solid fa-suitcase-medical"></i>
                    <p>Medical Care</p>
                </div>
                <div id="clothes" data-hover="Millions of people lack clothes around the world."><i
                        class="fa-solid fa-shirt"></i>
                    <p>Clothes </p>
                </div>
                <div id="shelter" data-hover="1.6 billion people lack shelter around the world."><i
                        class="fa-solid fa-tents"></i>
                    <p>Shelter</p>
                </div>

            </div>
        </div>
        <div class="video">
            <video width="50%" height="100%" controls>
                <source src="Video/Can extreme poverty ever be eradicated_.mp4">
            </video>
        </div>
        <div class="programs">
            <h1> Our Programs </h1>
        </div>
        <div class="program_images">
            <div class="image one"></div>
            <div class="image two"> </div>
            <div class="image three"> </div>
        </div>
        <div class="program_cards">
            <div class="card one">
                <h1 class="title"> Education Programs </h1>
                <p> Offering scholarships and educational grants to underprivileged students. Supporting schools with
                    infrastructure development, learning materials, and teacher training.</p>
            </div>
            <div class="card two">
                <h1 class="title"> Healthcare Initiatives </h1>
                <p> Running medical clinics, mobile health units, and health education programs.
                    Organizing vaccination campaigns and health screenings. </p>
            </div>
            <div class="card three">
                <h1 class="title"> Humanitarian Aid and Relief </h1>
                <p> Providing emergency assistance to communities affected by natural disasters, conflicts, or other
                    crises.
                    Distributing food, water, shelter, and medical supplies to those in need.</p>
            </div>
        </div>
        <div class="donatenow">
            <h1> Donate to help us continue saving lives </h1>
            <a href="Donate.html"><button type="submit"> Donate Now </button></a>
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
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>
</body>

</html>