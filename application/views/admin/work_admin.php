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

<style>
    .main-menu ul li a {
        color: black;
        /* Change text color to black */
    }

</style>


<body>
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
                                <a class="d-block" href="index.html"><img src="<?php echo base_url() ?>assets/images/logo/raseel.png" alt="HIBRO"></a>
                            </div>
                        </div><!-- /col -->
                        <div class="col-xl-10 col-lg-10 col-md-9 col-sm-8 col-7 d-flex justify-content-end">
                            <div class="main-menu">
                                <nav id="mobile-menu">
                                    <ul class="d-block">
                                        <li>
                                            <a class="active" href="<?php echo base_url() ?>admin/index">Contact</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url() ?>admin/work">Works</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url() ?>admin/service">Services</a>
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
    <!--  Body-area  -->

    <div class="about-area mt-170 mb-105">
        <div class="about-content-wrapper position-relative">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 mx-auto">
                        <div class="contact-form-style-one">
                            <form action="<?php echo base_url() ?>admin/add_work" method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Project Type : </label>
                                            <select id="dropdown" name="project_type" class="form-control">
                                                <option value="1">Graphic design</option>
                                                <option value="2">Web Devolopment</option>
                                                <option value="3">Mobile apps</option>
                                            </select>
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Client name: </label>
                                            <input class="form-control" id="client" name="client" placeholder="client name" type="text" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Duration of work: </label>
                                            <input class="form-control" id="duration" name="duration" placeholder="Duration" type="text" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Budget of work: </label>
                                            <input class="form-control" id="budget" name="budget" placeholder="Budget" type="text" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Tasks: </label>
                                            <input class="form-control" id="task" name="task" placeholder="task" type="text" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">URL of work: </label>
                                            <input class="form-control" id="url" name="url" placeholder="URL of work" type="text" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Image: </label>
                                            <input class="form-control" id="image" name="image" placeholder="Add Image" type="file" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group">
                                            <label for="dropdown">Title: </label>
                                            <input class="form-control" id="title" name="title" placeholder="Title" type="text" value="">
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="dropdown">About work: </label>
                                            <textarea class="form-control" id="about" name="about" placeholder="About work"></textarea>
                                            <span class="alert-error"></span>
                                        </div>
                                    </div>
                                </div><br>
                                <div class="row">
                                    <div class="col-lg-3">
                                        <button type="submit" class="btn btn-primary">
                                            Submit
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <br><br>
                <div class="row">
                    <div class="col-md-12  mx-auto ">
                        <table id="example" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Project Type</th>
                                    <th>Client</th>
                                    <th>Duretion</th>
                                    <th>Budget</th>
                                    <th>Url</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $i=1;
                      if(!empty($work_list)){foreach($work_list as $list){?>
                                <tr>
                                    <td><?php echo $i; ?> </td>
                                    <td><?php echo $list->project_type; ?> </td>
                                    <td><?php echo $list->client; ?> </td>
                                    <td><?php echo $list->duration; ?> </td>
                                    <td><?php echo $list->budget; ?> </td>
                                    <td><?php echo $list->url; ?> </td>

                                </tr>

                                <?php $i++; }} ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('about');

    </script>
    <script>
        new DataTable('#example', {
            info: false,
            paging: false,
            ordering: false,

        });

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
     <script src="<?php echo base_url() ?>assets/js/app.js"></script>



</body>

</html>
