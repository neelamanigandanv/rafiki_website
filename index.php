<?php
 include 'includes/header.php'; ?>
<section class="rfb_Homebanner">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<h1><span class="rfb_Homebanner__headlineLine">Where Foreign Exchange</span><br>means <span class="rfb_Homebanner__highlightWord">Convenience</span></h1>
				
                <div class="rfb_Btngrp_Wrapper">
                    <a class="btn rfb_Custombtn" href="services.php">Learn more</a>
                    <!-- <a class="btn rfb_Border_Custombtn" href="#platform">View offices</a> -->
                </div>
			</div>
			<div class="col-12">                
				<video class="homevideo" id="videoPlayer" src="assets/images/home-banner.mp4" autoplay="" loop="" muted=""></video>
			</div>
		</div>
	</div>
</section>
<section class="bg-fffbf5 rfb_HomeIntro">
    <div class="container-fluid">
        <div class="row justify-content-between">
            <div class="col-12 col-lg-9 col-xl-8">
                <!-- <span class="ndl_Highlighter">Our Mission</span> -->
                <p class="rfb_Largepara rfb_HomeIntro__paragraph">
                    Through its innovative approach, Rafiki is redefining the world of currency trading by creating <span class="rfb_Bluetext"> <i>smarter, faster, and transparent</i></span> trading experiences that empower investors, brokers, and institutions to thrive in the dynamic global financial market.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="rfb_HomeServices rfb_HomeServices--light rfb_OfferScroll" id="rfbOfferScroll">
	<div class="container-fluid rfb_OfferScroll__intro">
		<div class="row rfb_HomeServicesIntro rfb_OfferScroll__head" id="rfbOfferScrollHead">
			<div class="col-12">
				<h2 class="rfb_Customtitle">What We Offer</h2>
			</div>
			<div class="col-12">
				<p class="f-18 mb-20">Explore Rafiki's foreign exchange, agency banking and advisory services. All transactions are subject to applicable identification, due diligence, currency availability and regulatory requirements.</p>
				<!-- <a class="btn rfb_Border_Custombtn" href="#">View all</a> -->
			</div>
		</div>
	</div>
	<div class="rfb_OfferScroll__pin">
		<div class="rfb_OfferScroll__track" id="rfbOfferScrollTrack">
			<div class="rfb_OfferScroll__item">
				<a class="rfb_Servicecard__link" href="services.php#service-post-intro" aria-label="Explore Corporate Forex Account-to-Account">
					<div class="rfb_Servicecard h-100">
						<img class="rfb_Servicecard__image" src="assets/images/corporate-forex-account-to-account-2.png" alt="Corporate forex account-to-account service illustration" width="444" height="592">
						<div class="rfb_Servicecard__content">
							<h3>Corporate Forex Account-to-Account</h3>
							<p>Direct foreign currency buying and selling between eligible corporate accounts.</p>
						</div>
					</div>
				</a>
			</div>
			<div class="rfb_OfferScroll__item">
				<a class="rfb_Servicecard__link" href="services.php#service-post-0" aria-label="Explore Cash at the Counter">
					<div class="rfb_Servicecard h-100">
						<img class="rfb_Servicecard__image" src="assets/images/digital-and-cash-currency-exchange.png" alt="Digital and cash currency exchange service illustration" width="444" height="592">
						<div class="rfb_Servicecard__content">
							<h3>Cash at the Counter</h3>
							<p>Foreign currency exchange for tourists and other eligible visitors at our branches.</p>
						</div>
					</div>
				</a>
			</div>
			<div class="rfb_OfferScroll__item">
				<a class="rfb_Servicecard__link" href="services.php#service-post-2" aria-label="Explore Digital and Cash Currency Exchange">
					<div class="rfb_Servicecard h-100">
						<img class="rfb_Servicecard__image" src="assets/images/cash-at-the-counter.png" alt="Cash at the counter service illustration" width="444" height="592">
						<div class="rfb_Servicecard__content">
							<h3>Digital and Cash Currency Exchange</h3>
							<p>Currency exchange options for local residents and business customers.</p>
						</div>
					</div>
				</a>
			</div>
			<div class="rfb_OfferScroll__item">
				<a class="rfb_Servicecard__link" href="services.php#service-post-1" aria-label="Explore Agency Banking (Wakala)">
					<div class="rfb_Servicecard h-100">
						<img class="rfb_Servicecard__image" src="assets/images/foreign-exchange-advisory.png" alt="Foreign exchange advisory service illustration" width="444" height="592">
						<div class="rfb_Servicecard__content">
							<h3>Agency Banking (Wakala)</h3>
							<p>Agency banking services available through Rafiki branches.</p>
						</div>
					</div>
				</a>
			</div>
			<div class="rfb_OfferScroll__item">
				<a class="rfb_Servicecard__link" href="services.php#service-post-3" aria-label="Explore Foreign Exchange Advisory">
					<div class="rfb_Servicecard h-100">
						<img class="rfb_Servicecard__image" src="assets/images/foreign-exchange-advisory%20%282%29.png" alt="Foreign exchange advisory service illustration" width="444" height="592">
						<div class="rfb_Servicecard__content">
							<h3>Foreign Exchange Advisory</h3>
							<p>Corporate relationship support and assistance with transaction enquiries.</p>
						</div>
					</div>
				</a>
			</div>
			<div class="rfb_OfferScroll__item">
				<a class="rfb_Servicecard__link" href="services.php#service-post-4" aria-label="Explore Proposed Services">
					<div class="rfb_Servicecard h-100">
						<img class="rfb_Servicecard__image" src="assets/images/proposed-services.jpg" alt="Proposed services illustration" width="444" height="592">
						<div class="rfb_Servicecard__content">
							<h3>Proposed Services</h3>
							<p>Payment Service Provider, Forex Travel Card and Bank Assurance services are coming soon, subject to regulatory approval.</p>
						</div>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
<script>
(function(){
	var sec=document.getElementById('rfbOfferScroll'),track=document.getElementById('rfbOfferScrollTrack'),head=document.getElementById('rfbOfferScrollHead'),intro=document.querySelector('.rfb_OfferScroll__intro'),pin=document.querySelector('.rfb_OfferScroll__pin');
	if(!sec||!track||!head||!intro||!pin) return;
	var mq=window.matchMedia('(max-width:760px)'),rm=window.matchMedia('(prefers-reduced-motion:reduce)');
	var T=0,startX=0,pinStart=0,ticking=false;
	function pinned(){return !(mq.matches||rm.matches)}
	function measure(){
		sec.classList.toggle('is-static',!pinned());
		if(!pinned()){sec.style.height='';track.style.transform='';track.style.removeProperty('--rfb-offer-card-width');pinStart=0;return}
		var pinW=pin.clientWidth;
		startX=0;
		var pinStyles=getComputedStyle(pin),trackStyles=getComputedStyle(track);
		var availableHeight=pin.clientHeight-(parseFloat(pinStyles.paddingTop)||0)-(parseFloat(pinStyles.paddingBottom)||0);
		var trackGutters=(parseFloat(trackStyles.paddingLeft)||0)+(parseFloat(trackStyles.paddingRight)||0)+(parseFloat(trackStyles.columnGap)||0);
		var cardWidth=Math.min(availableHeight*0.75,Math.max(0,(pinW-trackGutters)/2))*0.8;
		track.style.setProperty('--rfb-offer-card-width',cardWidth+'px');
		pinStart=intro.offsetHeight;
		var endShift=Math.max(0,track.scrollWidth - pinW);
		T=startX+endShift;
		sec.style.height=(pinStart+pin.offsetHeight+T)+'px';
		update();
	}
	function update(){
		ticking=false;
		if(!pinned())return;
		var top=sec.getBoundingClientRect().top+pinStart;
		var p=Math.min(1,Math.max(0,-top/Math.max(T,1)));
		track.style.transform='translate3d('+(startX-p*T).toFixed(1)+'px,0,0)';
	}
	window.addEventListener('scroll',function(){if(!ticking){ticking=true;requestAnimationFrame(update)}},{passive:true});
	window.addEventListener('resize',measure);
	if(mq.addEventListener) mq.addEventListener('change',measure);
	head.classList.add('will-animate');
	if('IntersectionObserver' in window){
		var io=new IntersectionObserver(function(es){es.forEach(function(e){head.classList.toggle('is-in',e.isIntersecting)})},{threshold:0.5});
		io.observe(head);
	}else{head.classList.add('is-in')}
	measure();
	window.addEventListener('load',measure);
})();
</script>
<script>
(function(){
	var cards=document.querySelectorAll('#rfbOfferScroll .rfb_Servicecard');
	if(!cards.length||window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	cards.forEach(function(card){
		card.addEventListener('pointermove',function(event){
			if(event.pointerType==='touch') return;
			var rect=card.getBoundingClientRect();
			if(!rect.width||!rect.height) return;
			var x=event.clientX-rect.left,y=event.clientY-rect.top;
			var nx=x/rect.width-.5,ny=y/rect.height-.5;
			card.style.setProperty('--rfb-pointer-x',x+'px');
			card.style.setProperty('--rfb-pointer-y',y+'px');
			card.style.setProperty('--rfb-card-tilt-x',(-ny*2).toFixed(2)+'deg');
			card.style.setProperty('--rfb-card-tilt-y',(nx*2).toFixed(2)+'deg');
		});
		card.addEventListener('pointerleave',function(){
			card.style.removeProperty('--rfb-pointer-x');
			card.style.removeProperty('--rfb-pointer-y');
			card.style.removeProperty('--rfb-card-tilt-x');
			card.style.removeProperty('--rfb-card-tilt-y');
		});
	});
})();
</script>

<section class="bg-fffbf5 position-relative rfb_HomeTrust">
    <div class="container-fluid">
        <div class="row justify-content-between mb-lg-32">
            <div class="col-12 col-lg-6 col-xl-6">
                <h2 class="rfb_Customtitle mb-20"> <span class="rfb_Bluetext">A Forex Agency</span> you can trust</h2>
            </div>
        </div>
        <div class="row g-5 align-items-center">
            <div class="col-12 col-lg-6">
                <ul class="rfb_Customlist rfb_HomeTrustList">
                    <li>
                        <span class="icon">
                            <img src="assets/images/enjoy-fast-icon.svg">
                        </span>
                        <p><strong>Competitive Rates &amp; Transparency</strong> — Fair and up-to-date exchange rates, clear communication, real-time rate displays and proper receipts.</p>
                    </li>
                    <li>
                        <span class="icon">
                            <img src="assets/images/trade-effortlessly.svg">
                        </span>
                        <p><strong>Safe &amp; Secure</strong> — Compliant with BoT regulations and strict due diligence, with direct money transfers to accounts for foreign exchange transactions.</p>
                    </li>
                    <li>
                        <span class="icon">
                            <img src="assets/images/operate-confidence.svg">
                        </span>
                        <p><strong>Convenient Locations &amp; Professional Staff</strong> — Easily accessible branches with clear directions, supported by friendly, knowledgeable and customer-focused staff.</p>
                    </li>
                    <li>
                        <span class="icon" aria-hidden="true">
                            <i class="fa-solid fa-headset"></i>
                        </span>
                        <p><strong>Customer-First Guidance</strong> — Our team can explain the process and applicable requirements to help you make informed decisions.</p>
                    </li>
                    <li>
                        <span class="icon" aria-hidden="true">
                            <i class="fa-solid fa-receipt"></i>
                        </span>
                        <p><strong>Clear Transaction Records</strong> — Get proper receipts and clear transaction information for your records.</p>
                    </li>
                </ul>
            </div>
            <div class="col-12 col-lg-6">
                <div class="rfb_HomeTrust__visual">
                    <img class="img-fluid" src="assets/images/trust-section2.svg" alt="Your Trust. Our Priority." width="773" height="650">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-fffbf5">
	<div class="container-fluid">
        <div class="row mb-32">
            <div class="col-12 col-lg-8">
                <h2 class="rfb_Customtitle">Our Competitive Advantage</h2>
                <p class="rfb_AdvantageIntro mb-0">We compete not only on rates, but on the overall value we deliver to our customers.</p>
            </div>
        </div>
        <div class="rfb_AdvantageGrid" aria-label="Our competitive advantages">
            <article class="rfb_AdvantageSlide">
                <img src="assets/images/trust%20before%20price.svg" alt="">
                <div class="rfb_AdvantageSlide__content">
                    <h3>Trust Before Price</h3>
                </div>
            </article>
            <article class="rfb_AdvantageSlide">
                <img src="assets/images/consistent%20service.svg" alt="">
                <div class="rfb_AdvantageSlide__content">
                    <h3>Consistent Service</h3>
                </div>
            </article>
            <article class="rfb_AdvantageSlide">
                <img src="assets/images/easy%20to%20find%20and%20contact.svg" alt="">
                <div class="rfb_AdvantageSlide__content">
                    <h3>Easy to Find and Contact</h3>
                </div>
            </article>
            <article class="rfb_AdvantageSlide">
                <img src="assets/images/relationship%2Cnot%20just%20walk%20in.svg" alt="">
                <div class="rfb_AdvantageSlide__content">
                    <h3>Relationships, Not Just Walk-ins</h3>
                </div>
            </article>
            <article class="rfb_AdvantageSlide">
                <img src="assets/images/local%20knowledge.svg" alt="">
                <div class="rfb_AdvantageSlide__content">
                    <h3>Local Knowledge</h3>
                </div>
            </article>
        </div>
    </div>
</section>
<section class="bg-fffbf5 rfb_HomeBlogs">
	<div class="container-fluid">
		<div class="row mb-32">
			<div class="col-12 col-lg-6">
				<h2 class="rfb_Customtitle">News &amp; Insights</h2>
				<p class="rfb_HomeBlogs__intro">Get practical guidance on currency exchange, travel planning and transactions with Rafiki.</p>
			</div>
		</div>
		<div class="row g-4 rfb_NewsGrid">
			<div class="col-12 col-md-6 col-lg-4">
				<article class="rfb_NewsCard rfb_NewsCard--short">
					<div class="rfb_NewsCard__imageStage">
						<img src="assets/images/blog-1.png" alt="Customer being assisted at a currency exchange counter">
					</div>
					<h3>A Simpler Way to Exchange Foreign Currency</h3>
					<p>Find out what to expect when exchanging foreign currency at a Rafiki counter, including clear steps and guidance.</p>
					<a href="insights/buying-foreign-currency.php" class="rfb_NewsCard__link">Learn more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
				</article>
			</div>
			<div class="col-12 col-md-6 col-lg-4">
				<article class="rfb_NewsCard rfb_NewsCard--medium">
					<div class="rfb_NewsCard__imageStage">
						<img src="assets/images/blog-2.png" alt="Traveler walking through a city">
					</div>
					<h3>Plan Your Foreign Currency Before You Travel</h3>
					<p>Plan ahead by checking currency availability, identification needs and transaction requirements before you travel.</p>
					<a href="insights/selling-foreign-currency.php" class="rfb_NewsCard__link">Learn more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
				</article>
			</div>
			<div class="col-12 col-md-6 col-lg-4">
				<article class="rfb_NewsCard rfb_NewsCard--tall">
					<div class="rfb_NewsCard__imageStage">
						<img src="assets/images/blog-3.png" alt="Hands exchanging a US dollar bill">
					</div>
					<h3>Know What to Check Before You Exchange</h3>
					<p>Learn what to review during a currency exchange and how to keep transaction details for your records.</p>
					<a href="insights/international-money-transfer.php" class="rfb_NewsCard__link">Learn more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
				</article>
			</div>
		</div>
	</div>
</section>

<section class="rfb_HomeCareer">
	<div class="container-fluid">
		<div class="row align-items-center justify-content-between g-4 rfb_HomeCareer__row">
			<div class="col-12 col-lg-6">
				<span class="rfb_Highlighter">Careers</span>
				<h2 class="rfb_Customtitle mb-8 mb-lg-20">Join the Team. <span class="rfb_Bluetext">Shape the Future.</span></h2>
				<div class="rfb_HomeCareerGallery d-lg-none mb-24">
					<img class="rfb_HomeCareerGallery__image" src="assets/images/career-section.svg" alt="Rafiki team collaborating at work" width="2243" height="1916" loading="lazy">
				</div>
				<p>Explore career opportunities and help us make foreign exchange services more convenient for customers across Tanzania.</p>
				<a class="rfb_HomeCareer__link" href="careers.php">
					Explore Open Positions <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
				</a>
			</div>
			<div class="col-12 col-lg-6 d-none d-lg-block">
				<div class="rfb_HomeCareerGallery">
					<img class="rfb_HomeCareerGallery__image" src="assets/images/career-section.svg" alt="Rafiki team collaborating at work" width="2243" height="1916" loading="lazy">
				</div>
			</div>
		</div>
	</div>
</section>

<!-- <section class="bg-fffbf5">
	<div class="container-fluid">
		<div class="row mb-lg-64">
			<div class="col-12 col-lg-6">
				<h2 class="rfb_Customtitle mb-12">Revolutionizing the Forex Trading Industry</h2>
			</div>
			<div class="col-12 col-lg-6">
				<p class="mb-32 pt-lg-12">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,</p>
			</div>
		</div>

		<div class="row g-4">
			<div class="col-12">
				<div class="rfb_Casestudy_Wrapper rfb_Casestudy-1">
					<div class="rfb_Col50">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/seed-capital.webp">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/desktop/seed-capital.webp">
							<img class="img-fluid w-100" src="assets/images/seed-capital.webp">
						</picture>
					</div>
					<div class="rfb_Col50 rfb_Casestudy_Content">
						<span class="rfb_Casestudy_Highlighter">Featured</span>
						<h3>Advanced Trading Technology</h3>
						<p>Experience lightning-fast executions, real-time analytics, and seamless integration across all your devices — ensuring every trade counts.</p>						
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-6 col-xl-6">
				<div class="rfb_Casestudy_Wrapper rfb_Casestudy-2">
					<div class="rfb_Col50">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/selective-potfolio.webp">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/desktop/selective-potfolio.webp">
							<img class="img-fluid w-100" src="assets/images/selective-potfolio.webp">
						</picture>
					</div>
					<div class="rfb_Col50 rfb_Casestudy_Content">
						<span class="rfb_Casestudy_Highlighter">Featured</span>
						<h3>Transparency You Can Trust</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
						
					</div>
				</div>
			</div>
			<div class="col-12 col-lg-6 col-xl-6">
				<div class="rfb_Casestudy_Wrapper rfb_Casestudy-2">
                    <div class="rfb_Col50">
                        <picture>
                            <source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/global-network.webp">
                            <source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/desktop/global-network.webp">
                            <img class="img-fluid w-100" src="assets/images/global-network.webp">
                        </picture>
                    </div>
                    <div class="rfb_Col50 rfb_Casestudy_Content">
                        <span class="rfb_Casestudy_Highlighter">Featured</span>
                        
                        <h3>Empowering Every Trader</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        
                    </div>
                </div>
			</div>
		</div>
	</div>
</section> -->

<section class="bg-292a2b position-relative rfb_HomeFooterCta">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-12 col-lg-6 rfb_HomeFooterCta__content">
                <h2 class="rfb_Customtitle rfb_HomeFooterCta__title">Talk to Our Team</h2>
                <p class="rfb_HomeFooterCta__copy">Contact our team today to learn how we can help you make better forex decisions.</p>
                <a class="btn rfb_Border_Custombtn rfb_HomeFooterCta__button" href="contact.php">Contact us</a>
            </div>
			<div class="col-12 col-lg-6 rfb_HomeFooterCta__media">
                    <img class="img-fluid invisible d-none d-lg-block" src="assets/images/service-bank-agency-detail.png">
                    <img class="img-fluid w-100 rfb_HomeFooterCta__mobileBanner d-lg-none" src="assets/images/footer-cta-banner-mobile1.svg" alt="Talk to our team">
                    <img class="right-aligned d-none d-lg-block" src="assets/images/agency-trust2.png" alt="Talk to our team">
            </div>
            
        </div>
    </div>
</section>

<!-- <section class="bg-fffbf5">
	<div class="container-fluid">
		<div class="row align-items-center justify-content-between">
			<div class="col-12 col-lg-6 d-none d-lg-block">
				<img class="img-fluid w-100" src="assets/images/about-career.png">
			</div>
			<div class="col-12 col-lg-5">
				<span class="rfb_Highlighter">Careers</span>
				<h2 class="rfb_Customtitle mb-8 mb-lg-20">Join the Team. <span class="rfb_Bluetext"> Shape the Future.</span></h2>

				<img class="img-fluid d-lg-none w-100 mb-24 mb-lg-40" src="assets/images/about-career.png">
				<p class="mb-32 mb-lg-40">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>

				<a class="btn rfb_Border_Custombtn" href="<?=$url_path?>careers.php"> Explore Open Positions</a>

			</div>
		</div>
	</div>
</section> -->

<!-- <section class="bg-fffbf5">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12 col-lg-6">
				<span class="rfb_Highlighter">What our clients say...</span>
				<h2 class="rfb_Customtitle mb-24 mb-lg-64">Our Work, <span class="rfb_Bluetext">Their Words.</span></h2>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="swiper4 swiper overflow-visible">
				    <div class="rfb_Testimonial_Slider rfb_Pb36">
				        <div class="swiper-wrapper justify-content-between">
				            <div class="swiper-slide">
				            	<div class="rfb_Testimonialcard">
				            		<span class="rfb_Testimonial_Highlighter">CEO of DGI</span>
				            		<h3>Victor Saviour</h3>
				            		<p>“Lorem ipsum dolor sit amet consectetur. Augue amet pellentesque turpis varius”</p>
				            		<img class="rfb_Testimonial_Client" src="assets/images/casestudy-client-dgi.png">
									<img class="rfb_Arrowcircletestimonial" src="assets/images/icons/arrow-circle-rotated.svg">

				            			<picture>
											<source class="img-fluid invisible" media="(max-width: 1199px)" srcset="assets/images/casestudy-bearded-man.png">
											<source class="img-fluid invisible" media="(min-width: 1200px)" srcset="assets/images/desktop/casestudy-bearded-man.png">
				            				<img class="img-fluid invisible" src="assets/images/casestudy-bearded-man.png">
										</picture>
				            		<div class="rfb_Authorimage">
				            			<picture>
											<source class="bannerimage2" media="(max-width: 1199px)" srcset="assets/images/casestudy-bearded-man.png">
											<source class="bannerimage2" media="(min-width: 1200px)" srcset="assets/images/desktop/casestudy-bearded-man.png">
				            				<img src="assets/images/casestudy-bearded-man.png">
										</picture>
				            		</div>
				            	</div>
				            </div>
				            <div class="swiper-slide">
				            	<div class="rfb_Testimonialcard bg-FFFADC">
				            		<span class="rfb_Testimonial_Highlighter">CEO of DGI</span>
				            		<h3>Sudha Moorthi</h3>
				            		<p>“Lorem ipsum dolor sit amet consectetur. Augue amet pellentesque turpis varius”</p>
				            		<img class="rfb_Testimonial_Client" src="assets/images/casestudy-client-dgi.png">
									<img class="rfb_Arrowcircletestimonial" src="assets/images/icons/arrow-circle-rotated.svg">

				            			<picture>
											<source class="img-fluid invisible" media="(max-width: 1199px)" srcset="assets/images/casestudy-woman.png">
											<source class="img-fluid invisible" media="(min-width: 1200px)" srcset="assets/images/desktop/casestudy-woman.png">
				            				<img class="img-fluid invisible" src="assets/images/casestudy-woman.png">
										</picture>
				            		<div class="rfb_Authorimage">
				            			<picture>
											<source class="bannerimage2" media="(max-width: 1199px)" srcset="assets/images/casestudy-woman.png">
											<source class="bannerimage2" media="(min-width: 1200px)" srcset="assets/images/desktop/casestudy-woman.png">
				            				<img src="assets/images/casestudy-woman.png">
										</picture>
				            		</div>
				            	</div>
				            </div>
				            <div class="swiper-slide">
				            	<div class="rfb_Testimonialcard bg-FFE9DF">
				            		<span class="rfb_Testimonial_Highlighter">CEO of DGI</span>
				            		<h3>Kiran Kumar</h3>
				            		<p>“Lorem ipsum dolor sit amet consectetur. Augue amet pellentesque turpis varius”</p>
				            		<img class="rfb_Testimonial_Client" src="assets/images/casestudy-client-dgi.png">
									<img class="rfb_Arrowcircletestimonial" src="assets/images/icons/arrow-circle-rotated.svg">

				            			<picture>
											<source class="img-fluid invisible" media="(max-width: 1199px)" srcset="assets/images/casestudy-coat-man.png">
											<source class="img-fluid invisible" media="(min-width: 1200px)" srcset="assets/images/desktop/casestudy-coat-man.png">
					            			<img class="img-fluid invisible" src="assets/images/casestudy-coat-man.png">
										</picture>
				            		<div class="rfb_Authorimage">
				            			<picture>
											<source class="bannerimage2" media="(max-width: 1199px)" srcset="assets/images/casestudy-coat-man.png">
											<source class="bannerimage2" media="(min-width: 1200px)" srcset="assets/images/desktop/casestudy-coat-man.png">
					            			<img src="assets/images/casestudy-coat-man.png">
										</picture>
				            		</div>
				            	</div>
				            </div>
				            
				        </div>
				        <div class="swiper-scrollbar"></div>
				    </div>
				</div>

			</div>
		</div>
	</div>
</section> -->
<!-- <section class="bg-dde2da">
	<div class="container-fluid">
		<div class="row mb-lg-64">
			<div class="col-12 col-lg-6">
				<span class="rfb_Highlighter">Our Clients</span>
				<h2 class="rfb_Customtitle mb-16">Trusted by <br class="d-none d-lg-block"> <span class="rfb_Bluetext">Leading Brands.</span></h2>
			</div>
			<div class="col-12 col-lg-6">
				<p class="mb-32 pt-lg-38">From startups to global enterprises, we partner with brands that push boundaries and redefine industries.</p>
			</div>
		</div>
		<div class="row">
			<div class="col-12">
				<div class="rfb_Client_Wrapper">
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/flipkart.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/flipkart.svg">
				            <img src="assets/images/client/flipkart.svg">
						</picture>
						
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/cloudfuze.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/cloudfuze.svg">
				            <img src="assets/images/client/cloudfuze.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/planet.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/planet.svg">
				            <img src="assets/images/client/planet.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/twid.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/twid.svg">
				            <img src="assets/images/client/twid.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/fashalot.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/fashalot.svg">
				            <img src="assets/images/client/fashalot.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/karomi.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/karomi.svg">
				            <img src="assets/images/client/karomi.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/chumbak.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/chumbak.svg">
				            <img src="assets/images/client/chumbak.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/knowlarity.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/knowlarity.svg">
				            <img src="assets/images/client/knowlarity.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/groupm.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/groupm.svg">
				            <img src="assets/images/client/groupm.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/hachidori.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/hachidori.svg">
				            <img src="assets/images/client/hachidori.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/fashalot.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/fashalot.svg">
				            <img src="assets/images/client/fashalot.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/flipkart.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/flipkart.svg">
				            <img src="assets/images/client/flipkart.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/groupm.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/groupm.svg">
				            <img src="assets/images/client/groupm.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/planet.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/planet.svg">
				            <img src="assets/images/client/planet.svg">
						</picture>
					</div>
					<div class="item">
						<picture>
							<source class="bannerimage2" media="(max-width: 991px)" srcset="assets/images/client/hachidori.svg">
							<source class="bannerimage2" media="(min-width: 992px)" srcset="assets/images/client/desktop/hachidori.svg">
				            <img src="assets/images/client/hachidori.svg">
						</picture>
					</div>

				</div>
			</div>
		</div>
	</div>
</section> -->

<?php include 'includes/footer.php'; ?>