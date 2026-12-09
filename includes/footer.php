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
                <a href="<?=$url_path?>index.php" aria-label="Rafiki home">
                    <img class="footreimage img-fluid mb-16" src="<?=$url_path?>assets/images/rafiki-logo.svg" alt="Rafiki">
                </a>

                <p class="rfb_Footpara">Your trusted partner for currency exchange and money transfer services across Tanzania.</p>
                <ul class="rfb_Socialmedia_Wrap">
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                    <li><a class="rfb_Socialmedia_Link" href="#"><i class="fa-brands fa-facebook"></i></a></li>
                </ul>
            </div>
            <div class="col-12 col-lg-6">
                <div class="rfb_FootQuickLinks">
                    <strong class="rfb_FootSectionTitle">Quick Links</strong>
                    <div class="rfb_FootQuickLinks__grid">
                        <a href="<?=$url_path?>about.php">About</a>
                        <a href="<?=$url_path?>services.php">Services</a>
                        <a href="<?=$url_path?>resources.php">Insights</a>
                        <a href="<?=$url_path?>csr.php">CSR</a>
                        <a href="<?=$url_path?>careers.php">Careers</a>
                        <a href="<?=$url_path?>contact.php">Contact Us</a>
                    </div>
                </div>
                <div class="rfb_FootContact">
                    <strong class="rfb_FootSectionTitle">Rafiki Forex Bureau Limited</strong>
                    <div class="rfb_FootContact__locations">
                        <div class="rfb_FootContact__location">
                            <strong>Dar es Salaam</strong>
                            <p>2098/05, Sea View, Obama Drive, Dar Es Salaam, Tanzania</p>
                            <p><a class="rfb_FootContact__phone" href="tel:+255714511810"><i class="fa-solid fa-phone" aria-hidden="true"></i><span>+255 714 511 810</span></a></p>
                        </div>
                        <div class="rfb_FootContact__location">
                            <strong>Zanzibar</strong>
                            <p>Muzzamil Centre, Zanzibar, Tanzania</p>
                            <p><a class="rfb_FootContact__phone" href="tel:+255715586344"><i class="fa-solid fa-phone" aria-hidden="true"></i><span>+255 715 586 344</span></a></p>
                        </div>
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

        document.querySelectorAll('.contact-form').forEach(function (form) {
          function field(id) { return form.querySelector('#' + id); }
          function err(id) { return form.querySelector('#' + id + '-error'); }
          function setError(id, msg) {
            var e = err(id), f = field(id);
            if (e) { e.textContent = msg; e.classList.toggle('show', !!msg); }
            if (f && f.classList) f.classList.toggle('is-invalid', !!msg);
            if (id === 'service') {
              var sb = field('service_btn');
              if (sb && sb.classList) sb.classList.toggle('is-invalid', !!msg);
            }
          }
          function clearError(id) { setError(id, ''); }
          function val(id) { var f = field(id); return f ? f.value.trim() : ''; }

          var phoneCode = field('phone_code');
          var phoneCodeBtn = field('phone_code_btn');
          var phoneCodeList = field('phone_code_list');
          var syncFlag = function () {};
          if (phoneCode && phoneCodeBtn && phoneCodeList) {
            var setCode = function (val) {
              phoneCode.value = val;
              phoneCodeBtn.textContent = val;
              phoneCodeList.querySelectorAll('li[data-value]').forEach(function (li) {
                li.classList.toggle('is-selected', li.getAttribute('data-value') === val);
              });
            };
            syncFlag = function () { setCode(phoneCode.value || '+255'); };
            phoneCodeBtn.addEventListener('click', function (e) {
              e.preventDefault();
              var open = phoneCodeList.classList.toggle('show');
              phoneCodeBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            phoneCodeList.querySelectorAll('li[data-value]').forEach(function (li) {
              li.addEventListener('click', function () {
                setCode(li.getAttribute('data-value'));
                phoneCodeList.classList.remove('show');
                phoneCodeBtn.setAttribute('aria-expanded', 'false');
              });
            });
            document.addEventListener('click', function (e) {
              if (!phoneCodeList.classList.contains('show')) return;
              if (phoneCodeBtn.contains(e.target) || phoneCodeList.contains(e.target)) return;
              phoneCodeList.classList.remove('show');
              phoneCodeBtn.setAttribute('aria-expanded', 'false');
            });
            syncFlag();
          }

          var serviceInput = field('service');
          var serviceBtn = field('service_btn');
          var serviceList = field('service_list');
          var serviceValue = field('service_value');
          var syncService = function () {};
          if (serviceInput && serviceBtn && serviceList && serviceValue) {
            var serviceWrap = serviceBtn.closest('.rfb_ServiceSelectWrap');
            var setService = function (val, label) {
              serviceInput.value = val || '';
              serviceValue.textContent = label || '';
              if (serviceWrap) serviceWrap.classList.toggle('is-filled', !!val);
              serviceList.querySelectorAll('li[data-value]').forEach(function (li) {
                li.classList.toggle('is-selected', li.getAttribute('data-value') === val);
              });
              clearError('service');
            };
            syncService = function () {
              var selected = serviceList.querySelector('li.is-selected[data-value]') || serviceList.querySelector('li[data-value="' + (serviceInput.value || '') + '"]');
              if (selected) setService(selected.getAttribute('data-value'), selected.textContent.trim());
              else setService('', '');
              serviceList.classList.remove('show');
              serviceBtn.setAttribute('aria-expanded', 'false');
              if (serviceWrap) serviceWrap.classList.remove('is-open');
              serviceBtn.classList.remove('is-invalid');
            };
            serviceBtn.addEventListener('click', function (e) {
              e.preventDefault();
              var open = serviceList.classList.toggle('show');
              serviceBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
              if (serviceWrap) serviceWrap.classList.toggle('is-open', open);
            });
            serviceList.querySelectorAll('li[data-value]').forEach(function (li) {
              li.addEventListener('click', function () {
                setService(li.getAttribute('data-value'), li.textContent.trim());
                serviceList.classList.remove('show');
                serviceBtn.setAttribute('aria-expanded', 'false');
                if (serviceWrap) serviceWrap.classList.remove('is-open');
              });
            });
            document.addEventListener('click', function (e) {
              if (!serviceList.classList.contains('show')) return;
              if (serviceBtn.contains(e.target) || serviceList.contains(e.target)) return;
              serviceList.classList.remove('show');
              serviceBtn.setAttribute('aria-expanded', 'false');
              if (serviceWrap) serviceWrap.classList.remove('is-open');
            });
            syncService();
          }

          function validate() {
            var ok = true;
            var name = field('name');
            if (name && name.hasAttribute('required')) {
              if (val('name').length < 2) { setError('name', 'Please enter your full name.'); ok = false; } else clearError('name');
            }
            var phone = field('phone');
            if (phone && phone.hasAttribute('required')) {
              var p = val('phone');
              if (!p) { setError('phone', 'Please enter your phone number.'); ok = false; }
              else if (!/^[0-9+\-\s()]{7,20}$/.test(p)) { setError('phone', 'Please enter a valid phone number.'); ok = false; }
              else clearError('phone');
            }
            var email = field('email');
            if (email && email.hasAttribute('required')) {
              var em = val('email');
              if (!em) { setError('email', 'Please enter your email address.'); ok = false; }
              else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)) { setError('email', 'Please enter a valid email address.'); ok = false; }
              else clearError('email');
            }
            var service = field('service');
            if (service && service.hasAttribute('required')) {
              if (!val('service')) { setError('service', 'Please select a service.'); ok = false; } else clearError('service');
            }
            var message = field('message');
            if (message && message.hasAttribute('required')) {
              if (val('message').length < 5) { setError('message', 'Please enter your message.'); ok = false; } else clearError('message');
            }
            return ok;
          }

          form.addEventListener('submit', function (e) {
            if (!validate()) {
              e.preventDefault();
              var firstInvalid = form.querySelector('.is-invalid');
              if (firstInvalid) firstInvalid.focus();
              return;
            }
            e.preventDefault();
            var existing = form.querySelector('.rfb_FormSuccess');
            if (existing) existing.remove();
            var alert = document.createElement('div');
            alert.className = 'alert alert-success mt-3 mb-0 rfb_FormSuccess';
            alert.setAttribute('role', 'alert');
            alert.textContent = 'Thank you. Your submission has been received.';
            form.appendChild(alert);
            var btn = form.querySelector('button[type="submit"]');
            var btnText = btn ? btn.textContent : '';
            form.reset();
            if (btn) { btn.disabled = true; btn.textContent = btnText.indexOf('Apply') > -1 ? 'Submit application' : 'Submit'; }
            form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
            form.querySelectorAll('.error.show').forEach(function (el) { el.classList.remove('show'); el.textContent = ''; });
            if (typeof syncFlag === 'function') syncFlag();
            if (typeof syncService === 'function') syncService();
          });
          form.addEventListener('reset', function () {
            setTimeout(function () { if (typeof syncFlag === 'function') syncFlag(); if (typeof syncService === 'function') syncService(); }, 0);
          });

          form.querySelectorAll('input, select, textarea').forEach(function (el) {
            var handler = function () {
              var id = el.id;
              if (!id) return;
              var e = err(id);
              if (e && e.classList.contains('show')) validate();
            };
            el.addEventListener('input', handler);
            el.addEventListener('change', handler);
          });
        });

</script>
    </body>
</html>