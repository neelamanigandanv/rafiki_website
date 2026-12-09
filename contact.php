<?php
 include 'includes/header.php'; ?>

<section class="rfb_Blogbanner contact">
	<div class="container-fluid">
		<div class="row g-5 align-items-center">
			<div class="col-12 col-lg-6 order-lg-2">
				<img class="img-fluid rfb_Aboutbanner_Img w-100" src="assets/images/contact-banner-old.jpg">
			</div>
			<div class="col-12 col-lg-6 order-lg-1">
				<h1>Talk to our experts.</h1>
			</div>
		</div>
	</div>
</section>

<section class="bg-fffbf5 rfb_ContactIntro">
	<div class="container-fluid">
		<div class="row g-5 align-items-center">
			<div class="col-12 col-lg-9 col-xl-8">
                <p class="rfb_Largepara">Our team is here to help with your foreign exchange and agency banking needs. Share your enquiry and we’ll guide you to the right service.</p>
            </div>
		</div>
	</div>
</section>

<section class="bg-fffbf5 rfb_Contactwrap pt-0">
    <div class="container-fluid">
        <div class="row g-4 justify-content-between rfb_ContactLayout">
            <div class="col-12 col-lg-6">
                <div class="rfb_Contactwrapitem rfb_ContactFormCard">

                    <form class="white contact-form rfb_ContactForm" id="contactForm" novalidate>
                            <div class="row">
                                
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control" name="name" id="name" placeholder="Your name" required>
                                        <div class="error" id="name-error"></div>
                                      <label for="name">Name <span class="important">*</span></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <input type="tel" class="form-control" name="phone" id="phone" placeholder="Your phone number" required>
                                        <div class="error" id="phone-error"></div>
                                      <label for="phone">Phone <span class="important">*</span></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                                        <div class="error" id="email-error"></div>
                                      <label for="email">Email address <span class="important">*</span></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3 rfb_ServiceSelectWrap">
                                      <input type="hidden" name="service" id="service" value="" required>
                                      <button type="button" class="form-select rfb_ServiceSelectBtn" id="service_btn" aria-haspopup="listbox" aria-expanded="false">
                                        <span class="rfb_ServiceSelectValue" id="service_value"></span>
                                      </button>
                                      <label for="service_btn" class="rfb_ServiceSelectLabel">Service of interest <span class="important">*</span></label>
                                      <ul class="rfb_ServiceSelectList" id="service_list" role="listbox" aria-label="Service of interest">
                                        <li role="option" data-value="corporate-forex">Corporate Forex: Account-to-Account</li>
                                        <li role="option" data-value="cash-at-counter">Counter Foreign Exchange Services</li>
                                        <li role="option" data-value="digital-cash-exchange">Digital and Cash Currency Exchange</li>
                                        <li role="option" data-value="agency-banking">Agency Banking Services (Wakala)</li>
                                        <li role="option" data-value="fx-advisory">Foreign Exchange (FX) Advisory</li>
                                      </ul>
                                        <div class="error" id="service-error"></div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <textarea class="form-control rfb_ContactMessage" name="message" id="message" placeholder="Tell us more about your enquiry"></textarea>
                                        <div class="error" id="message-error"></div>
                                      <label for="message">Tell us more about your enquiry</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-check mb-4">
                                      <input class="form-check-input" type="checkbox" value="" id="privacyEnable" onchange="document.getElementById('submitButton').disabled = !this.checked;">
                                      <label class="form-check-label" for="privacyEnable">
                                        I have read the <a href="<?=$url_path?>privacy-policy.php" target="_blank" rel="noopener">Privacy Policy</a>
                                      </label>
                                    </div>
                                </div>
                                <!-- <p class="f-10">We will not send mail without your concern.</p> -->
                                <div class="col-lg-12">
                                    <button type="submit" id="submitButton" class="btn rfb_Border_Custombtn" disabled>Submit</button>
                                </div>

                            </div>
                    </form>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <aside class="rfb_ContactGuide">
                    <div class="rfb_ContactGuide__intro">
                        <span class="rfb_ContactGuide__eyebrow">How We Can Help</span>
                        <h3>Let’s find the right solution</h3>
                        <p>We’re here to help with foreign exchange, agency banking and FX advisory enquiries.</p>
                    </div>
                    <ol class="rfb_ContactGuide__steps">
                        <li>
                            <span>01</span>
                            <div>
                                <h4>Corporate forex</h4>
                                <p>Get help with account-to-account foreign exchange enquiries.</p>
                            </div>
                        </li>
                        <li>
                            <span>02</span>
                            <div>
                                <h4>Currency exchange</h4>
                                <p>Ask about counter, digital and cash currency exchange services.</p>
                            </div>
                        </li>
                        <li>
                            <span>03</span>
                            <div>
                                <h4>Agency banking</h4>
                                <p>Get guidance on our agency banking services.</p>
                            </div>
                        </li>
                        <li>
                            <span>04</span>
                            <div>
                                <h4>FX advisory</h4>
                                <p>Discuss your foreign exchange requirements with our team.</p>
                            </div>
                        </li>
                        <li>
                            <span>05</span>
                            <div>
                                <h4>Branch information</h4>
                                <p>Ask about our Dar es Salaam and Zanzibar locations.</p>
                            </div>
                        </li>
                    </ol>
                </aside>
                </div>
                
            </div>
            

        </div>
    </div>
</section>

<section class="bg-fffbf5 rfb_BranchNetwork rfb_BranchNetwork--contact">
	<div class="container-fluid">
		<div class="row g-3 rfb_BranchLocations">
			<div class="col-12 col-md-6">
				<article class="rfb_BranchCard">
					<img src="assets/images/branch-dar-es-salaam.jpg" alt="Dar es Salaam skyline and waterfront">
					<div class="rfb_BranchCardContent">
						<h3>Dar es Salaam</h3>
						<p>2098/05, Sea View, Obama Drive, Dar Es Salaam, Tanzania</p>
						<p><a class="rfb_BranchCardPhone" href="tel:+255714511810"><i class="fa-solid fa-phone" aria-hidden="true"></i><span>+255 714 511 810</span></a></p>
					</div>
				</article>
			</div>
			<div class="col-12 col-md-6">
				<article class="rfb_BranchCard">
					<img src="assets/images/branch-zanzibar.jpg" alt="Zanzibar waterfront and historic buildings">
					<div class="rfb_BranchCardContent">
						<h3>Zanzibar</h3>
						<p>Muzzamil Centre, Zanzibar, Tanzania</p>
						<p><a class="rfb_BranchCardPhone" href="tel:+255715586344"><i class="fa-solid fa-phone" aria-hidden="true"></i><span>+255 715 586 344</span></a></p>
					</div>
				</article>
			</div>
		</div>
		<div class="rfb_BranchExpansion">
			<h3>Planned Expansion <span>(subject to approval and market demand)</span></h3>
			<div class="row g-4 rfb_BranchExpansionLocations">
				<div class="col-12 col-md-4">
					<h4><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Arusha</h4>
					<p>Market research and feasibility study</p>
				</div>
				<div class="col-12 col-md-4">
					<h4><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Mwanza</h4>
					<p>Market research and feasibility study</p>
				</div>
				<div class="col-12 col-md-4">
					<h4><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Tunduma</h4>
					<p>Market research and feasibility study</p>
				</div>
			</div>
		</div>
	</div>
</section>

<?php include 'includes/footer.php'; ?>