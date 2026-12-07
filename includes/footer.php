<script src="<?=$url_path?>assets/js/bootstrap.min.js"></script>

<footer>
    <div class="container-fluid">
        <div class="row g-5">
            <div class="col-12 col-lg-6">
                <!-- <picture>
                            <source class="footreimage" media="(max-width: 991px)" srcset="assets/images/nexia-logo.svg">
                            <source class="footreimage" media="(min-width: 992px)" srcset="assets/images/desktop/nexia-logo.svg">
                    <img class="img-fluid mb-16" src="assets/images/nexia-logo.svg">
                </picture> -->
                <img class="footreimage img-fluid mb-16" src="<?=$url_path?>assets/images/rafiki-logo.svg">

                <p class="rfb_Footpara">You focus on trading. We take care of the rest. lorem ipsum soler sit ameet lorem ipsum soler sit ameet lorem ipsum soler sit ameet</p>
                <ul class="rfb_Socialmedia_Wrap">
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-facebook"></i></a></li>
                </ul>
            </div>
            <div class="col-12 col-lg-6">
                <div class="row">
                    <div class="col-6 col-lg-3">
                        <ul class="rfb_Footlist">
                            <li>Company</li>
                            <li><a href="<?=$url_path?>about.php">About</a></li>
                            <li><a href="<?=$url_path?>csr.php">CSR</a></li>
                            <li><a href="<?=$url_path?>resources.php">Insights</a></li>
                            <li><a href="<?=$url_path?>careers.php">Careers</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-3">
                        <ul class="rfb_Footlist">
                            <li>Services</li>
                            <li><a href="<?=$url_path?>services.php#service-post-intro">Buy</a></li>
                            <li><a href="<?=$url_path?>services.php#service-post-0">Sell</a></li>
                            <li><a href="<?=$url_path?>services.php#service-post-1">Agency Banking</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-lg-6">
                        <ul class="rfb_Footlist">
                            <li>Contact</li>
                            <li><strong>Phone</strong></li>
                            <li>Corporate Office: <a href="tel:+255698527676">+255698527676</a></li>
                            <li>Dar es Salaam: <a href="tel:+255714511810">+255 714 511 810</a></li>
                            <li>Zanzibar: <a href="tel:+255715586344">+255 715 586 344</a></li>
                            <li><strong>Email</strong></li>
                            <li><a href="mailto:info@rafikiforex.co.tz">info@rafikiforex.co.tz</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="row">
            <div class="col-12 col-lg-6 order-lg-2">
                
            </div>
            <div class="col-12 col-lg-6 order-lg-1">
                <h3 class="rfb_Footertitle">Let’s Create <span class="rfb_Bluetext">Digital Brilliance</span></h3>
                <a class="rfb_Custombtn" href="#"> Get in touch</a>

            </div>
        </div> -->
        <div class="row">
            <div class="col-12">
                <hr class="rfb_Footrow">
            </div>
            <div class="col-12 col-lg-6 text-center text-lg-start">
                <p class="rfb_Rightreserv">© 2027 Rafiki All Rights Reserved</p>
            </div>
            <div class="col-12 col-lg-6 d-flex flex-wrap justify-content-center justify-content-lg-end gap-3">
                <a class="rfb_Privacylink" href="<?=$url_path?>privacy-policy.php">Privacy Policy</a>
                <a class="rfb_Privacylink" href="<?=$url_path?>terms-and-conditions.php">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>

<script type="text/javascript">
    var swiper = new Swiper(".mySwiper", {
        slidesPerView: 1,
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
    });

    var $swiperSelector1 = $('.rfb_Testimonial_Slider');
       
        $swiperSelector1.each(function(index) {
          var $this = $(this);
          $this.addClass('swiper-slider-' + index);
          
          var dragSize = $this.data('drag-size') ? $this.data('drag-size') : 50;
          var freeMode = $this.data('free-mode') ? $this.data('free-mode') : false;
          var loop = $this.data('loop') ? $this.data('loop') : false;
          var slidesDesktop = $this.data('slides-desktop') ? $this.data('slides-desktop') : 1.13;
          var slidesTablet = $this.data('slides-tablet') ? $this.data('slides-tablet') : 1.35;
          var slidesTabMob = $this.data('slides-tab-mob') ? $this.data('slides-tab-mob') : 1.35;
          var slidesMobile = $this.data('slides-mobile') ? $this.data('slides-mobile') : 1.35;
          var spaceBetween = $this.data('space-between') ? $this.data('space-between'): 16;
       
          var swiper4 = new Swiper('.swiper4 .swiper-slider-' + index, {
            direction: 'horizontal',
            loop: loop,
            freeMode: freeMode,
            spaceBetween: spaceBetween,
            breakpoints: {
              1199: {
                slidesPerView: slidesDesktop
              },
              992: {
                slidesPerView: slidesTablet
              },
              768: {
                 slidesPerView: slidesTabMob
              },
              320: {
                 slidesPerView: slidesMobile
              }
            },
            scrollbar: {
              el: '.swiper-scrollbar',
              draggable: true,
              dragSize: dragSize,
            }
         });
       });

        var $swiperSelector4 = $('.rfb_Ourteam_Slider');

        $swiperSelector4.each(function(index) {
          var $this = $(this);
          $this.addClass('swiper-slider-' + index);
          
          var dragSize = $this.data('drag-size') ? $this.data('drag-size') : 50;
          var freeMode = $this.data('free-mode') ? $this.data('free-mode') : false;
          var loop = $this.data('loop') ? $this.data('loop') : false;
          var slidesDesktop = $this.data('slides-desktop') ? $this.data('slides-desktop') : 4;
          var slidesTablet = $this.data('slides-tablet') ? $this.data('slides-tablet') : 3;
          var slidesTabMob = $this.data('slides-tab-mob') ? $this.data('slides-tab-mob') : 2.15;
          var slidesMobile = $this.data('slides-mobile') ? $this.data('slides-mobile') : 'auto';
          var spaceBetween = $this.data('space-between') ? $this.data('space-between'): 20;

          var swiper1 = new Swiper('.swiper1 .swiper-slider-' + index, {
            direction: 'horizontal',
            loop: loop,
            freeMode: freeMode,
            spaceBetween: spaceBetween,
            slidesPerGroup: 2,
            slidesPerView: 1.3,
            navigation: {
              prevEl: '.rfb_TeamCarouselPrev',
              nextEl: '.rfb_TeamCarouselNext',
            },
            breakpoints: {
              1199: {
                slidesPerView: slidesDesktop
              },
              992: {
                slidesPerView: slidesTablet
              },
              768: {
                 slidesPerView: slidesTabMob
              },
              320: {
                 slidesPerView: slidesMobile
              }
            },
            scrollbar: {
              el: '.swiper-scrollbar',
              draggable: true,
              dragSize: dragSize,
            }
          });
        });

        const infiniteSlider = new Swiper(".infinite-slider .swiper", {
            speed: 5000,
            slidesPerView: "auto",
            spaceBetween: 8,
            loop: true,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            },
            allowTouchMove: false,
            loopAdditionalSlides: 5,
        });

</script>
    </body>
</html>