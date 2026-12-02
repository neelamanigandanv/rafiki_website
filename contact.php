<?php
 include 'includes/header.php'; ?>

<section class="rfb_Blogbanner contact">
	<div class="container-fluid">
		<div class="row g-5 align-items-center">
			<div class="col-12 col-lg-6 order-lg-2">
				<img class="img-fluid rfb_Aboutbanner_Img w-100" src="assets/images/contact-banner.png">
			</div>
			<div class="col-12 col-lg-6 order-lg-1">
				<h1>Talk to our experts.</h1>
			</div>
		</div>
	</div>
</section>

<section class="bg-fffbf5">
	<div class="container-fluid">
		<div class="row g-5 align-items-center">
			<div class="col-12 col-lg-9 col-xl-8">
                <!-- <span class="rfb_Highlighter">Our Mission</span> -->
                <p class="rfb_Largepara">
                    Lorem ipsum dolor sit amet <span class="rfb_Bluetext"> <i>flexible, trading solutions</i></span> Duis aute irure dolor in reprehenderit in velit esse cillum dolore eu fugiat nulla pariatur.
                </p>
            </div>
		</div>
	</div>
</section>

<section class="bg-fffbf5 rfb_Contactwrap pt-0">
    <div class="container-fluid">
        <div class="row justify-content-between">
            <div class="col-12 col-lg-6">
                <div class="rfb_Contactwrapitem">

                    <form class="white contact-form" id="contactForm">
                            <div class="row">
                                
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control" name="name" id="name" placeholder="Jhon">
                                        <div class="error" id="name-error"></div>
                                      <label for="name">Name<span class="important">*</span></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control" id="phone" placeholder="9656832156">
                                        <div class="error" id="phone-error"></div>
                                      <label for="phone">Phone<span class="important">*</span></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-3">
                                      <input type="text" class="form-control" name="email" id="email" placeholder="name@example.com">
                                        <div class="error" id="email-error"></div>
                                      <label for="email">Email address<span class="important">*</span></label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-floating mb-4">
                                      <input type="text" class="form-control" id="message" placeholder="your message">
                                        <div class="error" id="message-error"></div>
                                      <label for="message">Tell us more about your idea</label>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-check mb-4">
                                      <input class="form-check-input" type="checkbox" value="" id="privacyEnable" onchange="document.getElementById('submitButton').disabled = !this.checked;">
                                      <label class="form-check-label" for="privacyEnable">
                                        I have read, understood and agree with the <a href="<?=$url_path?>privacy-policy" target="_blank">privacy and data processing policy</a>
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
            <div class="col-12 col-lg-5">
                <div class="rfb_Contactwrapitem ">
                    <img style="height: 260px; object-fit: cover;" class="w-100 mb-16" src="assets/images/rafiki-office.webp">
                    <h3>Rafiki Forex Bureau</h3>
                    <ul>
                        <li>
                            <img class="icon" src="assets/images/address-ico.svg">
                             Tanzania, Africa <br>
                            Lorem ipsum <br>
                            dolor sit amet
                        </li>
                        <li>
                            <img class="icon" src="assets/images/phone-ico.svg">
                            0123456789
                        </li>
                        <li>
                            <img class="icon" src="assets/images/mail-ico.svg">
                            example@gmail.com
                        </li>
                    </ul>
                </div>
                
            </div>
            

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>