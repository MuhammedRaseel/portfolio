<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Muhammed Raseel P</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" href="<?php echo base_url() ?>assets/images/logo/favicon-16x16.png" type="image/x-icon">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&amp;family=Play:wght@400;700&amp;display=swap" rel="stylesheet">

    <!-- All css here -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/flaticon.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/animate.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/aos.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/slick.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/leaflet.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/meanmenu.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/default.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/css/responsive.css">
</head>

<body>
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->
    <!--  ====== preloader=============================================  -->
    <div id="preloader">
        <div id="loading">
            <div id="loading-center">
                <div id="loading-center-absolute">
                    <div class="object" id="object_one"></div>
                    <div class="object" id="object_two"></div>
                    <div class="object" id="object_three"></div>
                </div>
            </div>
        </div>
    </div><!-- /preloader -->

    <!--  ====== header-area-start=======================================  -->
    <header>
        <div id="header-sticky" class="transparent-header header-area">
            <div class="header">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-4 col-5">
                            <div class="logo mt-50 mb-50 transition5">
                                <!-- <a class="d-block" href="index.html"><img src="<?php echo base_url() ?>assets/images/logo/raseel.png" alt="HIBRO"></a> -->
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-10 col-lg-10 col-md-9 col-sm-8 col-7 d-flex justify-content-end">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul class="d-block">
                                        <li>
                                            <a class="active" href="#home">Home</a>
                                        </li>
                                        <li>
                                            <a href="#about">About</a>
                                        </li>
                                        <li>
                                            <a href="#work">Works</a>
                                        </li>
                                        <li>
                                            <a href="#service">service</a>
                                        </li>
                                        <li>
                                            <a href="#contact">contact</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div><!-- /main-menu -->
                            <div class="d-block d-lg-none ml-30">
                                <a class="mobile-menubar theme-color primary-hover" href="javascript:void(0);"><i class="far fa-bars"></i></a>
                            </div>
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->
            </div>
        </div><!-- /header-bottom -->
    </header>
    <!--  header-area-end  -->
    <?php if ($this->session->flashdata('popup_message')): ?>
        <script>
            alert('<?php echo $this->session->flashdata('popup_message'); ?>');
        </script>
    <?php endif; ?>
    <!--  ====== header extra info start================================== -->

    <!-- side-mobile-menu start -->
    <div class="side-mobile-menu pt-15 pb-30 pl-30 pr-20 pb-100">
        <div class="d-fle justify-content-between w-100">
            <div class="close-icon d-inline-block float-right clear-both mt-20 mb-15">
                <a href="javascript:void(0);"><span class="icon-clear theme-color"><i class="fa fa-times"></i></span></a>
            </div>
        </div>
        <div class="mobile-menu mt-10"></div>
        <h6 class="text-white text-center mt-35 pb-1 d-inline-block ml-3">Follow me</h6>
        <ul class="social social-bg text-center d-flex mt-10 ml-3">
            <li class="mr-2 rotate-hover">
                <a class="facebook-bg text-center pr-0 text-white d-block transition-3 rotate" href="https://www.facebook.com/share/1BGGBvcGeC/" target="_blank"
                    rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
            </li>
            <li class="mr-2 rotate-hover">
                <a class="twitter-bg text-center pr-0 text-white d-block rotate transition-3" href="https://wa.me/qr/O4OTVB6SZ5KLP1" target="_blank"
                    rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
            </li>
            <li class="mr-2 rotate-hover">
                <a class="linkedin-bg text-center pr-0 text-white d-block rotate transition-3" href="https://www.linkedin.com/in/muhammed-raseel-49aa5b2b9?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"
                    rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
            </li>
            <li class="mr-2 rotate-hover">
                <a class="instagram-bg text-center pr-0 text-white d-block rotate transition-3" href="https://www.instagram.com/_ra_se_el_/profilecard/?igsh=MXF0NnM0ZWlhcXVteA==" target="_blank"
                    rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
            </li>
        </ul><!-- social -->
    </div><!-- /side-mobile-menu -->
    <div class="body-overlay"></div>
    <!-- header extra info end  -->

    <main>
        <div class="over-hidden">
            <!-- ======slider-area-start=========================================== -->
            <div id="home" class="slider-area">
                <div class="single-slider slider-height extra-width position-relative">
                    <div class="slider-bg-img position-absolute right-0 top-0 bottom-0 w-50 no-repeat bg-cover " data-background="<?php echo base_url() ?>assets/images/profile3.jpg">
                        <div class="slider-social-link position-absolute right-0 d-lg-none d-block">
                            <ul class="social pr-25">
                                <li class="mt-10 mb-10 rotate-hover">
                                    <a class="text-white text-center d-inline-block rotate" href="https://www.facebook.com/share/1BGGBvcGeC/"><i class="fab fa-facebook-f" target="_blank"
                                            rel="noopener noreferrer"></i></a>
                                </li>
                                <li class="mt-10 mb-10 rotate-hover">
                                    <a class="text-white text-center d-inline-block rotate" href="https://wa.me/qr/O4OTVB6SZ5KLP1" target="_blank"
                                        rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                                </li>
                                <li class="mt-10 mb-10 rotate-hover">
                                    <a class="text-white text-center d-inline-block rotate" href="https://www.linkedin.com/in/muhammed-raseel-49aa5b2b9?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"
                                        rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                                </li>
                                <li class="mt-10 mb-10 rotate-hover">
                                    <a class="text-white text-center d-inline-block rotate" href="https://www.instagram.com/_ra_se_el_/profilecard/?igsh=MXF0NnM0ZWlhcXVteA==" target="_blank"
                                        rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                                </li>
                            </ul><!-- social -->
                        </div><!-- /slider-social-link -->
                    </div>
                    <div class="container d-flex align-items-center">
                        <div class="row align-items-center slider-content-height">
                            <div class="col-xl-7 col-lg-8 col-md-12 col-sm-12 col-12 d-flex align-items-center">
                                <div class="slider-wrapper position-relative">
                                    <div class="slider-content  text-center text-lg-left mt-45 position-relative z-index11 ">
                                        <h1 class="mb-30" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="800">Muhammed Raseel</h1>
                                        <p data-aos="fade-right" data-aos-duration="2500" data-aos-delay="1000">I'm a passionate Web and App Developer from Kozhikode, Kerala. </p>
                                        <p data-aos="fade-right" data-aos-duration="2500" data-aos-delay="1000">With over a year of hands-on experience, I specialize in creating modern and responsive digital solutions.</p>
                                        <!-- Button Container -->
                                        <div class="slider-btns mt-35">
                                            <a href="#" class="btn position-relative over-hidden theme-bg text-white text-capitalize" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1200">Download CV</a>
                                            <a href="#contact" class="btn position-relative over-hidden theme-bg text-white text-capitalize" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="1400">Contact Me</a>
                                        </div>

                                    </div><!-- /slider-content -->
                                    <div class="slider-content-shape shape shape-up-down-animation position-absolute">
                                        <img src="<?php echo base_url() ?>assets/images/slider/shape/shape1.png" alt="">
                                    </div><!-- /shape -->
                                    <div class="slider-yellow-shadow position-absolute z-index-1">
                                        <img src="<?php echo base_url() ?>assets/images/slider/shape/slider-yellow-shadow.png" alt="">
                                    </div><!-- /yellow-shadow -->
                                    <div class="slider-blue-shadow position-absolute">
                                        <img src="<?php echo base_url() ?>assets/images/slider/shape/slider-blue-shadow.png" alt="">
                                    </div><!-- /blue-shadow -->
                                    <div class="slider-red-shadow position-absolute">
                                        <img src="<?php echo base_url() ?>assets/images/slider/shape/slider-red-shadow.png" alt="">
                                    </div><!-- /red-shadow -->
                                </div><!-- /slider-wrapper -->
                            </div><!-- /col -->

                        </div><!-- /row -->
                    </div><!-- /container -->
                    <div class="slider-social-link position-absolute right-0 d-none d-lg-block">
                        <ul class="social pr-25">
                            <li class="mt-10 mb-10 rotate-hover">
                                <a class="text-white text-center d-inline-block rotate" href="https://www.facebook.com/share/1BGGBvcGeC/" target="_blank"
                                    rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li class="mt-10 mb-10 rotate-hover">
                                <a class="text-white text-center d-inline-block rotate" href="https://wa.me/qr/O4OTVB6SZ5KLP1" target="_blank"
                                    rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                            </li>
                            <li class="mt-10 mb-10 rotate-hover">
                                <a class="text-white text-center d-inline-block rotate" href="https://www.linkedin.com/in/muhammed-raseel-49aa5b2b9?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"
                                    rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                            </li>
                            <li class="mt-10 mb-10 rotate-hover">
                                <a class="text-white text-center d-inline-block rotate" href="https://www.instagram.com/_ra_se_el_/profilecard/?igsh=MXF0NnM0ZWlhcXVteA==" target="_blank"
                                    rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                            </li>
                        </ul><!-- social -->
                    </div><!-- /slider-social-link -->
                </div><!-- /single-slider -->

            </div>
            <!-- slider-area-end  -->

            <!-- ====== about-area-start=========================================== -->
            <div id="about" class="about-area mt-170 mb-105">
                <div class="about-content-wrapper position-relative">
                    <div class="container">
                        <div class="row">
                            <!-- <div class="row flex-column-reverse flex-lg-row"> -->
                            <div class="col-xl-6 col-lg-6 col-md-12 offset-md-0 col-sm-11 offset-sm-1 col-12">
                                <div class="about-img-wrapper position-relative mb-100">
                                    <div class="about-img position-relative z-index11" data-aos="fade-right" data-aos-duration="2000" data-aos-delay="300">
                                        <div class="about-img-over over-hidden transition5 d-inline-block position-relative">
                                            <img class="border-radius12 tilt" src="<?php echo base_url() ?>assets/images/about/IMG_1.jpg" alt="">
                                        </div>
                                    </div><!-- /about-img -->
                                    <div class="about-color-shape-bg theme-bg position-absolute tilt" data-aos="fade-right" data-aos-duration="2500"></div>
                                    <div class="about-color-shape-bg secondary-bg position-absolute z-index-1 tilt" data-aos="fade-right" data-aos-duration="2600"></div>
                                </div><!-- /about-img-wrapper -->
                            </div><!-- /col -->
                            <div class="col-xl-6 col-lg-6  col-md-12 col-sm-12 col-12">
                                <div class="about-content position-relative mb-50">
                                    <div class="position-relative">
                                        <div class="title">
                                            <span class="theme-color f-700 d-block mb-6 mt--5">About Me</span>
                                            <h3 class="f-700 mb-30">I Develop System that Works</h3>
                                        </div><!-- /title -->
                                        <div class="skill-shape shape shape-up-down-animation position-absolute">
                                            <img src="<?php echo base_url() ?>assets/images/slider/shape/shape2.png" alt="">
                                        </div><!-- /skill-shape -->
                                    </div>
                                    <p class="mb-25">
                                        Hi! I'm Raseel, a Web Developer and Designer based in Kerala,India.I specialize in creating user-friendly websites, innovative designs,user-friendly Mobile Apps. My work combines creativity and technical expertise to solve problems and make an impact.
                                    </p>
                                    <p>
                                        When I'm not coding or designing, you can find me for exploring the outdoors,always looking for inspiration and new challenges.
                                    </p>
                                    <p>
                                        Feel free to explore my portfolio and reach out if you'd like to collaborate or just say hi!
                                    </p>
                                </div><!-- /about-content -->
                            </div><!-- /col -->
                        </div><!-- /row -->
                    </div><!-- /container -->
                    <div class="about-yellow-shadow position-absolute right-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/about-yellow-shadow.png" alt="">
                    </div><!-- /yellow-shadow -->
                    <div class="about-blue-shadow position-absolute right-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/about-blue-shadow.png" alt="">
                    </div><!-- /blue-shadow -->
                </div><!-- /about-wrapper -->
            </div>
            <!-- about-area-end -->
            <br><br>
            <!-- ====== education-area-start=========================================== -->
            <div class="education-area">
                <div class="container">
                    <div class="row position-relative">
                        <div class="col-xl-6 col-lg-6  col-md-12 col-sm-12 col-12">
                            <div class="position-relative">
                                <div class="title">
                                    <span class="theme-color f-700 d-block mb-1 mt--8">Education</span>
                                    <h3 class="f-700 mb-20">My Education</h3>
                                    <p>The Education section of my portfolio highlights my academic background and training, showcasing the formal education and certifications that have equipped me with the skills necessary for success in my field.</p>
                                </div><!-- /title -->
                            </div>
                            <div class="education-wrapper mr-20 pt-15 mb-50">
                                <ul class="education-content">
                                    <li class="mb-32 d-flex align-items-start rotate-hover">
                                        <div class="experience-ser-icon theme-bg d-inline-block text-center mt-10 mr-30">
                                            <span class="white-text d-inline-block">
                                                <span class="d-block rotate flat-family flaticon-graduation-cap"></span>
                                            </span>
                                        </div><!-- /education-ser-icon -->
                                        <div class="experience-service-text d-inline-block">
                                            <h5 class="mb-1">Diploma in Graphic Design and UI/UX design</h5>
                                            <h6>Techstoon technoloigy<span class="primary-color"> ( 2023)</span></h6>
                                            <p class="mb-0">I learn basics of graphic design and ui/ux design,I know very well softwares using for graphic design and ui/ux design like photoshop,illustratore,adope xd,figma from techstoon technolegy calicut,kerala,india</p>
                                        </div>
                                    </li>
                                    <li class="mb-32 d-flex align-items-start rotate-hover">
                                        <div class="experience-ser-icon theme-bg d-inline-block text-center mt-10 mr-30">
                                            <span class="white-text d-inline-block">
                                                <span class="d-block rotate flat-family flaticon-graduation-cap"></span>
                                            </span>
                                        </div><!-- /education-ser-icon -->
                                        <div class="experience-service-text d-inline-block">
                                            <h5 class="mb-1">Diploma Fullstack Devolopment</h5>
                                            <h6>Techstoon Technoliogy <span class="primary-color"> (2024 )</span></h6>
                                            <p class="mb-0">I learn Fullstack devolpment from techstoon technolegy calicut,kerala,india.
                                                I can frontend and backend development </p>
                                        </div>
                                    </li>
                                    <li class="mb-32 d-flex align-items-start rotate-hover">
                                        <div class="experience-ser-icon theme-bg d-inline-block text-center mt-10 mr-30">
                                            <span class="white-text d-inline-block">
                                                <span class="d-block rotate flat-family flaticon-graduation-cap"></span>
                                            </span>
                                        </div><!-- /education-ser-icon -->
                                        <div class="experience-service-text d-inline-block">
                                            <h5 class="mb-1">Diploma Flutter devolpment</h5>
                                            <h6>Techstoon Technoliogy <span class="primary-color"> (2024 )</span></h6>
                                            <p class="mb-0">I learn Flutter devolpment from techstoon technolegy calicut,kerala,india.
                                                I can make mobile applications using flutter </p>
                                        </div>
                                    </li>
                                </ul>
                            </div><!-- /education-wrapper -->
                        </div><!-- /col -->
                        <div class="col-xl-5 offset-xl-1 col-lg-6 col-md-12 col-sm-12 col-12">
                            <div class="education-img position-relative text-center" data-aos="fade-left" data-aos-duration="2000">
                                <img class="border-radius12" src="<?php echo base_url() ?>assets/images/education/education-img.jpg" alt="">
                            </div><!-- /education-img -->
                        </div><!-- /col -->
                        <div class="skill-shape shape shape-up-down-animation position-absolute">
                            <img src="<?php echo base_url() ?>assets/images/slider/shape/shape2.png" alt="">
                        </div><!-- /skill-shape -->
                    </div><!-- /row -->
                    <div class="theme-border-bottom pt-70"></div>
                </div><!-- /container -->
            </div>
            <!-- education-area-end -->

            <!-- ====== skill-area-start=========================================== -->
            <div class="skill-area over-hidden pt-135 pb-80">
                <div class="container">
                    <div class="row align-items-start justify-content-center">
                        <div class="col-xl-6 col-lg-5  col-md-12  col-sm-12 col-12">
                            <div class="position-relative">
                                <div class="title mb-50">
                                    <span class="theme-color f-700 d-block mb-6">My Skill</span>
                                    <h3 class="mb-20">Growing Over Times</h3>
                                    <p>Practice make perfect</p>
                                </div><!-- /title -->
                                <div class="skill-shape shape shape-up-down-animation position-absolute">
                                    <img src="<?php echo base_url() ?>assets/images/slider/shape/shape3.png" alt="">
                                </div><!-- /skill-shape -->
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-6 col-lg-7  col-md-12  col-sm-12 col-12" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1400">
                            <div class="row justify-content-center mt-10">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-9 mb-30">
                                    <div class="single-skill mb-15 text-center text-lg-left">
                                        <div class="progress-circular over-hidden">
                                            <div style="display:inline;width:230px;height:230px;">
                                                <input type="text" class="knob" value="0" data-rel="90" data-linecap="" data-width="190" data-height="190" data-bgcolor="#d9e1e2" data-fgcolor="#98c949" data-thickness=".06" data-readonly="true" disabled="" readonly="readonly">
                                            </div>
                                            <h5 class="mt-15 text-center">Software Development</h5>
                                        </div>
                                    </div>
                                </div><!-- /col -->
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-9 mb-30">
                                    <div class="single-skill text-center">
                                        <div class="progress-circular over-hidden">
                                            <div style="display:inline;width:230px;height:230px;">
                                                <input type="text" class="knob" value="0" data-rel="85" data-linecap="" data-width="190" data-height="190" data-bgcolor="#d9e1e2" data-fgcolor="#98c949" data-thickness=".06" data-readonly="true" disabled="" readonly="readonly">
                                            </div>
                                            <h5 class="mt-15 text-center">App devolepment</h5>
                                        </div>
                                    </div>
                                </div><!-- /col -->
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-9 mb-30">
                                    <div class="single-skill text-center text-lg-right">
                                        <div class="progress-circular over-hidden">
                                            <div style="display:inline;width:230px;height:230px;">
                                                <input type="text" class="knob" value="0" data-rel="75" data-linecap="" data-width="190" data-height="190" data-bgcolor="#d9e1e2" data-fgcolor="#98c949" data-thickness=".06" data-readonly="true" disabled="" readonly="readonly">
                                            </div>
                                            <h5 class="mt-15 text-center">Graphic Design and UI/UX</h5>
                                        </div>
                                    </div>
                                </div><!-- /col -->
                            </div><!-- /row -->
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->
            </div>
            <!-- skill-area-end -->

            <!-- ====== portfolio-area-start=========================================== -->
            <div id="work" class="portfolio-area over-hidden pt-55 pb-50">
                <div class="portfolio-wrapper position-relative">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12 col-lg-12  col-md-12  col-sm-12 col-12">
                                <div class="title text-center mb-65">
                                    <span class="theme-color f-700 d-block mb-6">Portfolio</span>
                                    <h3 class="mb-20">My Works</h3>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 text-center">
                                <div class="port-button mb-50 portfolio-menu">
                                    <button data-filter="*" class="active">All</button>
                                    <button data-filter=".design">Graphic Design</button>
                                    <button data-filter=".dev">Web Development</button>
                                    <button data-filter=".mobile">Mobile Apps</button>
                                </div>
                            </div>
                        </div>

                        <div class="row portfolio grid">

                            <!-- ========= PHP LOOP STARTS HERE ========= -->
                            <?php if (!empty($works)): ?>
                                <?php foreach ($works as $work): ?>
                                    <?php
                                    // Determine the filter class and text based on the 'project_type' from the database
                                    $filter_class = '';
                                    $project_type_text = '';
                                    if ($work->project_type == 1) { // Value from your admin form's dropdown
                                        $filter_class = 'design';
                                        $project_type_text = 'Graphic Design';
                                    } elseif ($work->project_type == 2) {
                                        $filter_class = 'dev';
                                        $project_type_text = 'Web Development';
                                    } elseif ($work->project_type == 3) {
                                        $filter_class = 'mobile';
                                        $project_type_text = 'Mobile App';
                                    }
                                    ?>

                                    <!-- Portfolio Grid Item -->
                                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12 grid-item <?php echo $filter_class; ?>">
                                        <div class="single-portfolio position-relative over-hidden mb-24">
                                            <img class="w-100" src="<?php echo base_url('uploads/works/' . $work->image); ?>" alt="<?php echo html_escape($work->title); ?>">
                                            <div class="port-content text-center position-absolute transition5">
                                                <span class="theme-color d-inline-block" data-toggle="modal" data-target="#workModal-<?php echo $work->id; ?>"><i class="far fa-external-link-alt"></i>
                                                </span>
                                            </div>
                                            <div class="port-over-content position-absolute left-0 pl-40 pr-40 pb-30 pt-40">
                                                <h5 class="text-white"><?php echo html_escape($work->title); ?></h5>
                                            </div>
                                        </div>

                                        <!-- Modal for this Item (ID is unique) -->
                                        <div class="modal fade" id="workModal-<?php echo $work->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="close-icon float-right pt-10 pr-10">
                                                        <button type="button" class="close d-inline-block" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true"><i class="fa fa-times"></i></span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-content border-0">
                                                        <div class="modal-body pl-50 pr-50 pt-10 pb-20">
                                                            <div class="blog-modal-img">
                                                                <img class="w-100" src="<?php echo base_url('uploads/works/' . $work->image); ?>" alt="<?php echo html_escape($work->title); ?>">
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-xl-7 col-lg-7 col-md-12">
                                                                    <div class="content-wrapper mt-40">
                                                                        <h4 class="modal-title mb-20 f-700"><?php echo html_escape($work->title); ?></h4>
                                                                        <!-- This will render the HTML from CKEditor correctly -->
                                                                        <?php echo $work->about; ?>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xl-5 col-lg-5 col-md-12">
                                                                    <div class="meta-wrapper form-bg pt-80 pb-100 pr-20 pl-40 mt-40 mb-10">
                                                                        <ul class="item-meta">
                                                                            <li>Project Type : <span class="pl-2 black-color f-700 f-poppins"><?php echo $project_type_text; ?></span></li>
                                                                            <li>Client : <span class="pl-2 black-color f-700 f-poppins"><?php echo html_escape($work->client); ?></span></li>
                                                                            <li>Duration :<span class="pl-2 black-color f-700 f-poppins"><?php echo html_escape($work->duration); ?></span></li>
                                                                            <li>Task : <span class="pl-2 black-color f-700 f-poppins"><?php echo html_escape($work->task); ?></span></li>
                                                                            <li>Budget : <span class="pl-2 black-color f-700 f-poppins"><?php echo html_escape($work->budget); ?></span></li>
                                                                        </ul>
                                                                        <a href="<?php echo $work->url; ?>" target="_blank" class="btn position-relative over-hidden text-white theme-bg theme-border2 text-capitalize mt-40 pt-2 pb-2">View Live</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- Other modal elements like tags/sharing can also be made dynamic if needed -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Modal end -->
                                    </div><!-- /col (grid-item) -->
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12 text-center">
                                    <p>No portfolio items have been added yet.</p>
                                </div>
                            <?php endif; ?>
                            <!-- ========= PHP LOOP ENDS HERE ========= -->

                        </div><!-- /row -->
                    </div><!-- /container -->
                    <!-- Decorative shadow images -->
                    <div class="portfolio-blue-shadow position-absolute z-index-1">...</div>
                    <div class="portfolio-red-shadow position-absolute z-index-1">...</div>
                    <div class="portfolio-yellow-shadow position-absolute z-index-1">...</div>
                </div>
            </div>
            <!-- portfolio-area-end -->

            <!-- ====== experience-area-start=========================================== -->
            <!-- <div class="experience-area pb-165">
                <div class="experience-wrapper extra-width position-relative">
                    <div class="experience-bg-img left-0 top-0 bottom-0 bg-cover no-repeat w-50 position-absolute" data-background="images/work/work-img.jpg"></div>
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 d-none">
                                <div class="experience-img" data-aos="fade-right" data-aos-duration="2000">
                                    <img src="images/work/work-img.jpg" alt="">
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 offset-lg-6 col-md-12 col-sm-12 col-12">
                                <div class="experience-margin mt-160 pb-80 pl-90 mb-50">
                                    <div class="position-relative">
                                        <div class="title">
                                            <span class="theme-color f-700 d-block mb-6 mt--5">Work Experience</span>
                                            <h3 class="f-700 mb-20">My Experience</h3>
                                            <p>Sed ut perspiciatis unde omnis iste natus kobita tumi sopno charini hoye khbor nio na sit voluptatem.</p>
                                        </div>
                                    </div>
                                    <div class="experience-wrapper pt-15">
                                        <ul class="experience-content">
                                            <li class="mb-32 d-flex align-items-start rotate-hover">
                                                <div class="experience-ser-icon theme-bg d-inline-block text-center mt-10 mr-30">
                                                    <span class="white-text d-inline-block">
                                                        <span class="d-block rotate flat-family flaticon-briefcase"></span>
                                                    </span>
                                                </div>
                                                <div class="experience-service-text d-inline-block">
                                                    <h5 class="mb-1">Senior System Engineer</h5>
                                                    <h6>eThemeStudio <span class="primary-color"> ( 2018 - Running )</span></h6>
                                                    <p class="mb-0">Ludantium totam rem aperia meaque ipsa quae ab illo inven tore veritatis et quasi architecto beatae vitae.</p>
                                                </div>
                                            </li>
                                            <li class="mb-32 d-flex align-items-start rotate-hover">
                                                <div class="experience-ser-icon theme-bg d-inline-block text-center mt-10 mr-30">
                                                    <span class="white-text d-inline-block">
                                                        <span class="d-block rotate flat-family flaticon-briefcase"></span>
                                                    </span>
                                                </div>
                                                <div class="experience-service-text d-inline-block">
                                                    <h5 class="mb-1">Data Architect
                                                        Easy Computers</h5>
                                                    <h6>Easy Computers <span class="primary-color"> ( 2015 - 2018 )</span></h6>
                                                    <p class="mb-0">Ludantium totam rem aperia meaque ipsa quae ab illo inven tore veritatis et quasi architecto beatae vitae.</p>
                                                </div>
                                            </li>
                                            <li class="mb-32 d-flex align-items-start rotate-hover">
                                                <div class="experience-ser-icon theme-bg d-inline-block text-center mt-10 mr-30">
                                                    <span class="white-text d-inline-block">
                                                        <span class="d-block rotate flat-family flaticon-briefcase"></span>
                                                    </span>
                                                </div>
                                                <div class="experience-service-text d-inline-block">
                                                    <h5 class="mb-1">Web Developer eThemeStudio</h5>
                                                    <h6>Bangla College <span class="primary-color"> ( 2012 - 2015 )</span></h6>
                                                    <p class="mb-0">Ludantium totam rem aperia meaque ipsa quae ab illo inven tore veritatis et quasi architecto beatae vitae.</p>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="experience-blue-shadow position-absolute z-index-1">
                        <img src="images/slider/shape/experience-blue-shadow.png" alt="">
                    </div>
                    <div class="experience-red-shadow position-absolute right-0 z-index-1">
                        <img src="images/slider/shape/experience-red-shadow.png" alt="">
                    </div>
                    <div class="experience-yellow-shadow position-absolute right-0 z-index-1">
                        <img src="images/slider/shape/experience-yellow-shadow.png" alt="">
                    </div>
                </div>
            </div> -->
            <!-- experience-area-end -->

            <!-- ====== service-area-start=========================================== -->
            <div id="service" class="service-area over-hidden pt-55 pb-50">
                <div class="service-wrapper position-relative">
                    <div class="container">
                        <div class="row align-items-start">
                            <div class="col-xl-12 col-lg-12  col-md-12  col-sm-12 col-12">
                                <div class="title text-center">
                                    <span class="theme-color f-700 d-block mb-6">Service</span>
                                    <h3>What I Do</h3>
                                </div><!-- /title -->
                            </div><!-- /col -->
                        </div><!-- /row -->
                        <div class="row service-wrapper mt-80">
                            <div class="col-xl-6  col-lg-6  col-md-6  col-sm-12 col-12" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1000" data-aos-delay="500">
                                <div class="single-service shadow-hover transition3 white-bg border-radius12 pl-50 pr-50 pt-65 pb-55 mb-25">
                                    <div class="row">
                                        <div class="col-xl-3  col-lg-3  col-md-6  col-sm-4 col-5 text-lg-center">
                                            <div class="service-ser-icon d-inline-block text-center position-relative mb-15">
                                                <img class="position-relative z-index1" src="<?php echo base_url() ?>assets/images/work/service-icon-1.png" alt="">
                                                <div class="service-small-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                                <div class="service-large-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                            </div><!-- /service-ser-icon -->
                                        </div><!-- /col -->
                                        <div class="col-xl-9  col-lg-9  col-md-12  col-sm-12 col-12">
                                            <div class="service-text d-inline-block ml-xl-2">
                                                <h4 class="mb-15">Web Development</h4>
                                                <p class="mb-0">Crafting tailored websites that reflect your brand’s identity and meet your specific needs. Utilizing modern technologies to build responsive, user-friendly designs.</p>
                                            </div>
                                        </div><!-- /col -->
                                    </div>
                                </div><!-- /single-service -->
                            </div><!-- /col -->
                            <div class="col-xl-6  col-lg-6  col-md-6  col-sm-12 col-12" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1200" data-aos-delay="500">
                                <div class="single-service shadow-hover transition3 white-bg border-radius12 pl-50 pr-50 pt-65 pb-55 mb-25">
                                    <div class="row">
                                        <div class="col-xl-3  col-lg-3  col-md-6  col-sm-4 col-5 text-lg-center">
                                            <div class="service-ser-icon d-inline-block text-center position-relative mb-15">
                                                <img class="position-relative z-index1" src="<?php echo base_url() ?>assets/images/work/service-icon-2.png" alt="">
                                                <div class="service-small-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                                <div class="service-large-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                            </div><!-- /service-ser-icon -->
                                        </div><!-- /col -->
                                        <div class="col-xl-9  col-lg-9  col-md-12  col-sm-12 col-12">
                                            <div class="service-text d-inline-block ml-xl-2">
                                                <h4 class="mb-15">Ui/Ux Design</h4>
                                                <p class="mb-0">Conducting research to understand user needs, behaviors, and pain points to inform intuitive and engaging design solutions.Designing aesthetically pleasing and effective user interfaces that enhance usability and align with brand guidelines.</p>
                                            </div>
                                        </div><!-- /col -->
                                    </div>
                                </div><!-- /single-service -->
                            </div><!-- /col -->
                            <div class="col-xl-6  col-lg-6  col-md-6  col-sm-12 col-12" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1000">
                                <div class="single-service shadow-hover transition3 white-bg border-radius12 pl-50 pr-50 pt-65 pb-55 mb-25">
                                    <div class="row">
                                        <div class="col-xl-3  col-lg-3  col-md-6  col-sm-4 col-5 text-lg-center">
                                            <div class="service-ser-icon d-inline-block text-center position-relative mb-15">
                                                <img class="position-relative z-index1" src="<?php echo base_url() ?>assets/images/work/service-icon-3.png" alt="">
                                                <div class="service-small-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                                <div class="service-large-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                            </div><!-- /service-ser-icon -->
                                        </div><!-- /col -->
                                        <div class="col-xl-9  col-lg-9  col-md-12  col-sm-12 col-12">
                                            <div class="service-text d-inline-block ml-xl-2">
                                                <h4 class="mb-15">Flutter Devlopment</h4>
                                                <p class="mb-0">Building high-performance, cross-platform mobile applications using Flutter that provide a native-like experience on both iOS and Android devices. Tailoring apps to meet your unique requirements and business goals.</p>
                                            </div>
                                        </div><!-- /col -->
                                    </div>
                                </div><!-- /single-service -->
                            </div><!-- /col -->
                            <div class="col-xl-6  col-lg-6  col-md-6  col-sm-12 col-12" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="1200">
                                <div class="single-service shadow-hover transition3 white-bg border-radius12 pl-50 pr-50 pt-65 pb-55 mb-25">
                                    <div class="row">
                                        <div class="col-xl-3  col-lg-3  col-md-6  col-sm-4 col-5 text-lg-center">
                                            <div class="service-ser-icon d-inline-block text-center position-relative mb-15">
                                                <img class="position-relative z-index1" src="<?php echo base_url() ?>assets/images/work/service-icon-4.png" alt="">
                                                <div class="service-small-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                                <div class="service-large-circle service-circle rounded-circle transition5 secondary-bg d-inline-block position-absolute"></div>
                                            </div><!-- /service-ser-icon -->
                                        </div><!-- /col -->
                                        <div class="col-xl-9  col-lg-9  col-md-12  col-sm-12 col-12">
                                            <div class="service-text d-inline-block ml-xl-2">
                                                <h4 class="mb-15">Graphic design</h4>
                                                <p class="mb-0">Crafting unique brand identities through logo design, color schemes, typography, and visual elements that reflect your brand’s essence and resonate with your target audience.</p>
                                            </div>
                                        </div><!-- /col -->
                                    </div>
                                </div><!-- /single-service -->
                            </div><!-- /col -->
                        </div><!-- /row -->
                    </div><!-- /container -->
                    <div class="service-blue-shadow position-absolute left-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/service-blue-shadow.png" alt="">
                    </div><!-- /blue-shadow -->
                    <div class="service-red-shadow position-absolute right-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/service-red-shadow.png" alt="">
                    </div><!-- /red-shadow -->
                    <div class="service-yellow-shadow position-absolute left-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/service-yellow-shadow.png" alt="">
                    </div><!-- /yellow-shadow -->
                </div><!-- /service-wrapper -->
            </div>
            <!-- service-area-end -->

            <!-- ====== contact-area-start=============================================== -->
            <div id="contact" class="contact-area mb-165 mt-155">
                <div class="contact-wrapper position-relative">
                    <div class="container">
                        <!-- Title -->
                        <div class="row align-items-start">
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="title text-center">
                                    <span class="theme-color f-700 d-block mb-6">Contact Me</span>
                                    <h3>Let’s Start A New Project</h3>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Contact Info -->
                            <div class="col-xl-6 col-lg-5 col-md-12 col-sm-12 col-12">
                                <div class="contact-wrapper mt-70">
                                    <ul class="contact-info-content">
                                        <li class="contact-location s-contact mb-20 transition-3 d-lg-flex align-items-center">
                                            <div class="contact-icon d-inline-block text-center theme-bg mr-30">
                                                <span class="text-white d-inline-block">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                </span>
                                            </div>
                                            <div class="contact-text d-inline-block">
                                                <h6 class="f-700 mb-2">Location</h6>
                                                <p class="secondary-color mb-0">Calicut, Kerala, India</p>
                                            </div>
                                        </li>

                                        <li class="contact-email s-contact mb-20 transition-3 d-lg-flex align-items-center">
                                            <div class="contact-icon d-inline-block text-center theme-bg mr-30">
                                                <span class="text-white d-inline-block">
                                                    <i class="fas fa-phone-alt"></i>
                                                </span>
                                            </div>
                                            <div class="contact-text">
                                                <h6 class="f-700 mb-2">Phone</h6>
                                                <p class="mb-0">
                                                    <a class="secondary-color2 primary-hover d-block" href="tel:+919188811273">+91 9188811273</a>
                                                </p>
                                            </div>
                                        </li>

                                        <li class="contact-phone s-contact mb-20 transition-3 d-lg-flex align-items-center">
                                            <div class="contact-icon d-inline-block text-center theme-bg mr-30">
                                                <span class="text-white d-inline-block">
                                                    <i class="fas fa-envelope"></i>
                                                </span>
                                            </div>
                                            <div class="contact-text d-inline-block">
                                                <h6 class="f-700 mb-2">Email</h6>
                                                <p class="mb-0">
                                                    <a class="secondary-color2 primary-hover d-block" href="mailto:raseelsalu000@gmail.com">
                                                        raseelsalu000@gmail.com
                                                    </a>
                                                </p>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Contact Form -->
                            <div class="col-xl-6 col-lg-7 col-md-12 col-sm-12 col-12">
                                <div class="contact-wrapper">
                                    <div class="contact-form mt-45">

                                        <!-- Flash Messages -->
                                        <?php if ($this->session->flashdata('success')): ?>
                                            <div class="alert alert-success">
                                                <?php echo $this->session->flashdata('success'); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($this->session->flashdata('error')): ?>
                                            <div class="alert alert-danger">
                                                <?php echo $this->session->flashdata('error'); ?>
                                            </div>
                                        <?php endif; ?>

                                        <form action="<?php echo base_url('home/contact_form'); ?>" method="POST">
                                            <div class="contact-info pt-20">
                                                <div class="row">
                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 pr6 mb-12">
                                                        <input class="w-100 theme-border pl-20 pt-15 pb-15 pr-10 form-color border-radius5"
                                                            type="text" name="name" id="name" placeholder="Your Name" required>
                                                        <small class="text-danger"><?php echo form_error('name'); ?></small>
                                                    </div>

                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 pl6 pr-12 mb-12">
                                                        <input class="w-100 theme-border pl-20 pt-15 pb-15 pr-10 form-color border-radius5"
                                                            type="email" name="email" id="email" placeholder="Your Email" required>
                                                        <small class="text-danger"><?php echo form_error('email'); ?></small>
                                                    </div>

                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 pr6 mb-12">
                                                        <input class="w-100 theme-border pl-20 pt-15 pb-15 pr-10 form-color border-radius5"
                                                            type="text" name="phone" id="phone" placeholder="Your Phone" required pattern="[0-9]+">
                                                        <small class="text-danger"><?php echo form_error('phone'); ?></small>
                                                    </div>

                                                    <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12 pl6 pr-12 mb-12">
                                                        <input class="w-100 theme-border pl-20 pt-15 pb-15 pr-10 form-color border-radius5"
                                                            type="text" name="subject" id="subject" placeholder="Your Subject" required>
                                                        <small class="text-danger"><?php echo form_error('subject'); ?></small>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-12 mb-12">
                                                        <textarea class="w-100 theme-border pl-20 pt-15 pr-10 border-radius5"
                                                            name="message" id="message" placeholder="Start writing message here" required></textarea>
                                                        <small class="text-danger"><?php echo form_error('message'); ?></small>
                                                    </div>
                                                </div>

                                                <button class="btn position-relative over-hidden text-white d-inline-block theme-bg white-text"
                                                    type="submit" name="submit" data-aos="fade-up" data-aos-anchor-placement="top-bottom" data-aos-duration="2500">
                                                    Submit Now</button>
                                            </div>
                                        </form>

                                        <p class="form-message mt-20"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shapes -->
                    <div class="contact-blue-shadow position-absolute left-0 top-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/contact-blue.png" alt="">
                    </div><!-- /blue-shadow -->
                    <div class="contact-red-shadow position-absolute left-0 top-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/contact-red.png" alt="">
                    </div><!-- /red-shadow -->
                    <div class="contact-yellow-shadow position-absolute left-0 z-index-1">
                        <img src="<?php echo base_url() ?>assets/images/slider/shape/contact-yellow.png" alt="">
                    </div>
                </div>
            </div>

            <!-- contact-area-end  -->

        </div>
    </main>
    <!-- ====== footer-area-start ============================================ -->
    <footer>
        <div class="footer-area over-hidden pt-80 mb-80">
            <div class="footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-4  col-lg-5  col-md-6  col-sm-7 col-12">
                            <div class="footer-widget pb-40">
                                <div class="foot-logo mb-30">
                                    <img src="images/logo/logo.png" alt="">
                                </div>
                                <div class="copyright-text">
                                    <p class="mb-0">All rights reserved
                                        <a href="https://themeforest.net/user/ethemestudio" class="c-theme primary-color f-700">Muhammed Raseel P</a>
                                        © 2025
                                    </p>
                                </div>
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-3 offset-xl-2 col-lg-3  col-md-5 col-sm-4 col-12 d-none d-sm-block d-lg-none">
                            <div class="footer-widget pb-40">
                                <h5 class="mb-28 mt-2">Follow Me</h5>
                                <ul class="social social-bg text-center d-flex">
                                    <li class="mr-2 rotate-hover">
                                        <a class="facebook-bg text-center pr-0 text-white d-block transition-3 rotate" href="https://www.facebook.com/share/1BGGBvcGeC/" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li class="mr-2 rotate-hover">
                                        <a class="twitter-bg text-center pr-0 text-white d-block rotate transition-3" href="https://wa.me/qr/O4OTVB6SZ5KLP1" target="blank"
                                            rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                                    </li>
                                    <li class="mr-2 rotate-hover">
                                        <a class="linkedin-bg text-center pr-0 text-white d-block rotate transition-3" href="https://www.linkedin.com/in/muhammed-raseel-49aa5b2b9?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                                    </li>
                                    <li class="mr-2 rotate-hover">
                                        <a class="instagram-bg text-center pr-0 text-white d-block rotate transition-3" href="https://www.instagram.com/_ra_se_el_/profilecard/?igsh=MXF0NnM0ZWlhcXVteA==" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul><!-- social -->
                            </div>
                        </div><!-- /col -->
                        <!-- <div class="col-xl-3  col-lg-4  col-md-10  col-sm-12 col-12">
                            <div class="footer-widget pb-40">
                                <h5 class="mb-28 mt-2">Newsletter</h5>
                                <div class="newsletter-form">
                                    <form action="#">
                                        <div class="subscribe-info position-relative">
                                            <input class="sub-name theme-border pl-25 pt-15 pb-15 pr-10 w-100 secondary-color2 border-radius5 bg-white" type="email" name="email" id="Email" placeholder="Submit your email">
                                            <span class="d-block position-absolute theme-color cursor-pointer"><i class="fal fa-envelope"></i></span>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>/col -->
                        <div class="col-xl-3 offset-xl-2 col-lg-3  col-md-4 col-sm-4 col-12  d-sm-none d-lg-block">
                            <div class="footer-widget pb-40">
                                <h5 class="mb-28 mt-2">Follow Me</h5>
                                <ul class="social social-bg text-center d-flex">
                                    <li class="mr-2 rotate-hover">
                                        <a class="facebook-bg text-center pr-0 text-white d-block transition-3 rotate" href="https://www.facebook.com/share/1BGGBvcGeC/" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-facebook-f"></i></a>
                                    </li>
                                    <li class="mr-2 rotate-hover">
                                        <a class="twitter-bg text-center pr-0 text-white d-block rotate transition-3" href="https://wa.me/qr/O4OTVB6SZ5KLP1" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
                                    </li>
                                    <li class="mr-2 rotate-hover">
                                        <a class="linkedin-bg text-center pr-0 text-white d-block rotate transition-3" href="https://www.linkedin.com/in/muhammed-raseel-49aa5b2b9?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-linkedin-in"></i></a>
                                    </li>
                                    <li class="mr-2 rotate-hover">
                                        <a class="instagram-bg text-center pr-0 text-white d-block rotate transition-3" href="https://www.instagram.com/_ra_se_el_/profilecard/?igsh=MXF0NnM0ZWlhcXVteA==" target="_blank"
                                            rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
                                    </li>
                                </ul><!-- social -->
                            </div>
                        </div><!-- /col -->
                    </div><!-- /row -->
                </div><!-- /container -->
            </div>
        </div>
    </footer>

    <!-- back top -->
    <div id="scroll" class="scrollTop text-right">
        <a href="#" class="theme-bg white-text text-center d-inline-block mr-10 transition5">
            <span><i class="fal fa-angle-double-up"></i></span>
        </a>
    </div>

    <script>
        document.getElementById("contactForm").addEventListener("submit", function(event) {
            let valid = true;

            // Clear old errors
            document.querySelectorAll("small.text-danger").forEach(el => {
                el.innerText = "";
            });

            // Name
            let name = document.getElementById("name").value.trim();
            if (name === "") {
                document.getElementById("name").nextElementSibling.innerText = "Name is required";
                valid = false;
            }

            // Email
            let email = document.getElementById("email").value.trim();
            let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === "") {
                document.getElementById("email").nextElementSibling.innerText = "Email is required";
                valid = false;
            } else if (!emailPattern.test(email)) {
                document.getElementById("email").nextElementSibling.innerText = "Enter a valid email";
                valid = false;
            }

            // Phone
            let phone = document.getElementById("phone").value.trim();
            if (phone === "") {
                document.getElementById("phone").nextElementSibling.innerText = "Phone is required";
                valid = false;
            } else if (!/^[0-9]+$/.test(phone)) {
                document.getElementById("phone").nextElementSibling.innerText = "Phone must be numeric";
                valid = false;
            }

            // Subject
            let subject = document.getElementById("subject").value.trim();
            if (subject === "") {
                document.getElementById("subject").nextElementSibling.innerText = "Subject is required";
                valid = false;
            }

            // Message
            let message = document.getElementById("message").value.trim();
            if (message === "") {
                document.getElementById("message").nextElementSibling.innerText = "Message is required";
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
        F
    </script>

    <!-- All js here -->
    <script src="<?php echo base_url() ?>assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/popper.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/bootstrap.min.js"></script>
    <!-- knob-js -->
    <script src="<?php echo base_url() ?>assets/js/jquery-appear.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery-knob.js"></script>
    <script src="<?php echo base_url() ?>assets/js/aos.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.fancybox.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/waypoint.js"></script>
    <script src="<?php echo base_url() ?>assets/js/isotope.pkgd.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/counterup-min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/tilt.jquery.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/one-page-nav-min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/slick.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/leaflet.js"></script>
    <script src="<?php echo base_url() ?>assets/js/plugins.js"></script>
    <script src="<?php echo base_url() ?>assets/js/ajax-form.js"></script>
    <script src="<?php echo base_url() ?>assets/js/jquery.meanmenu.min.js"></script>
    <script src="<?php echo base_url() ?>assets/js/main.js"></script>


</body>

</html>