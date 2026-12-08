<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <?php
          $server_hostname = $_SERVER['HTTP_HOST'];
          $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
          
          if ($server_hostname == 'localhost') {
              $url_path = 'http://localhost/rafiki/'; // Local server
          } else {
              $url_path = $scheme . '://' . $server_hostname . '/rafiki/web/';
          }
        ?>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title>Rafiki</title>

    <link rel='shortcut icon' href='assets/images/favicon.png' type='image/x-icon'/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <script src=https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js></script>
<link rel=stylesheet href="<?=$url_path?>assets/css/swiper-bundle.min.css" defer>
<script src="<?=$url_path?>assets/js/swiper-bundle.min.js"></script>
<link rel=stylesheet href="<?=$url_path?>assets/css/all.min.css" async>
    <link href="<?=$url_path?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?=$url_path?>assets/css/style.css?v=<?=filemtime(__DIR__ . '/../assets/css/style.css')?>">


<?php $rfb_base = basename($_SERVER['PHP_SELF']); $rfb_nav_light = in_array($rfb_base, ['privacy-policy.php', 'terms-and-conditions.php', 'insight-details.php', 'careers.php']) || strpos($rfb_base, 'career-') === 0 || strpos($rfb_base, 'insight-') === 0 || strpos(str_replace('\\', '/', $_SERVER['PHP_SELF']), '/insights/') !== false; ?>
<nav class="navbar navbar-expand-lg rfb_Navbar_Main fixed-top<?= $rfb_nav_light ? ' rfb_Navbar_Main--light' : '' ?>">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?=$url_path?>index.php">
      <img class="img-fluid rfb_Navbar_Main__logo rfb_Navbar_Main__logo--light-bg" src="<?=$url_path?>assets/images/rafiki-logo-dark.svg" alt="Rafiki">
      <img class="img-fluid rfb_Navbar_Main__logo rfb_Navbar_Main__logo--dark-bg" src="<?=$url_path?>assets/images/rafiki-logo.svg" alt="Rafiki">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav ms-auto mb-2 me-4 mb-md-0">
        <!-- <li class="nav-item dropdown">
          <a class="nav-link" href="#">Services
            <div class="arrow dropdown-toggle" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false"> <i class="fa-solid fa-angle-down"></i> </div>
          </a>
          <ul class="dropdown-menu">
              <div class="row">
                  <div class="col-lg-3">
                      <ul class="rfb_Dropdown_List">
                          <li> 
                            UI/UX Designing </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">User Research & Insights </a> </li>
                          <li>
                            <a class="dropdown-item" href="<?=$url_path?>services">Wireframing & Prototyping </a>
                          </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">Interaction Design </a>
                          </li>
                      </ul>
                  </div>
                  <div class="col-lg-3">
                    <ul class="rfb_Dropdown_List">
                          <li> 
                            Development </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">Frontend Development </a> </li>
                          <li>
                            <a class="dropdown-item" href="<?=$url_path?>services">Backend Integration </a>
                          </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">Responsive Design </a>
                          </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">Performance Optimization </a>
                          </li>
                      </ul>
                  </div>
                  <div class="col-lg-3">
                    <ul class="rfb_Dropdown_List">
                          <li> 
                            Marketing </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">Social Media Marketing </a> </li>
                          <li>
                            <a class="dropdown-item" href="<?=$url_path?>services">Content Strategy </a>
                          </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">SEO & Analytics </a>
                          </li>
                          <li> 
                            <a class="dropdown-item" href="<?=$url_path?>services">Brand Development </a>
                          </li>
                      </ul>
                  </div>
                  <div class="col-lg-3">
                    <div class="rfb_Processcard">
                        <picture>
                          <source class="img-fluid" media="(max-width: 1199px)" srcset="<?=$url_path?>assets/images/service/process-planning.png">
                          <source class="img-fluid" media="(min-width: 1200px)" srcset="<?=$url_path?>assets/images/desktop/service/process-planning.png">
                                <img class="img-fluid" src="<?=$url_path?>assets/images/service/process-planning.png">
                        </picture>
                            <h3>Lorem ipsum dolor sit</h3>
                            <p>Lorem ipsum dolor sit amet consectetur. Augue amet </p>
                            
                          </div>
                  </div>
              </div>
          </ul>
        </li> -->
        <li class="nav-item">
          <a class="nav-link" href="<?=$url_path?>about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?=$url_path?>services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?=$url_path?>csr.php">CSR</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?=$url_path?>careers.php">Careers</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?=$url_path?>resources.php">Insights</a>
        </li>
      </ul>
          <a class="nav-link-button" href="<?=$url_path?>contact.php"> Contact Us</a>
      
    </div>
  </div>
</nav>

<script type="text/javascript">
  $('.dropdown').hover(function() {
        $(this).addClass('show');
        $(this).find('.dropdown-menu').addClass('show');
        
    }, function() {
        $(this).removeClass('show');
        $(this).find('.dropdown-menu').removeClass('show');
        
    });

    window.onscroll = function () {
        var header_navbar = document.querySelector(".rfb_Navbar_Main");
        var sticky = header_navbar.offsetTop + 200;

        if (window.pageYOffset > sticky) {
            header_navbar.classList.add("sticky");
            // logoImage1.addClass('d-none');
            // logoImage2.removeClass('d-none');
        } else {
            header_navbar.classList.remove("sticky");
            // logoImage1.removeClass('d-none');
            // logoImage2.addClass('d-none');
        }
    };
</script>