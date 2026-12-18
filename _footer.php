<style>
  
/* ==========================================
   AMERICAN FLY FOOTER
   Clean navy layout - no background image
========================================== */

.footer {
  --footer-bg: #031b38;
  --footer-cyan: #00b9f2;
  background: #031b38;
  color: #fff;
  font-family: inherit;
  overflow: hidden;
  position: relative;
}

.footer .container {
  width: 100%;
  max-width: 1400px;
  margin-inline: auto;
  padding-inline: 30px;
}

/* MAIN SECTION */

.footer__main {
  padding: 30px 0 24px;
  background: linear-gradient(110deg, #03172f, #06264a 55%, #031b38);
}

.footer__top {
  display: grid;
  grid-template-columns: minmax(205px, 1.65fr) repeat(5, minmax(0, 1fr));
  gap: 25px;
  align-items: start;
}

/* BRAND */

.footer__brand {
  min-width: 0;
  padding-right: 20px;
  border-right: 1px solid rgba(0, 185, 242, .22);
}

.footer__logo {
  display: inline-block;
  max-width: 100%;
}

.footer__logo-img {
  display: block;
  width: 235px;
  max-width: 100%;
  height: 94px;
  object-fit: contain;
  object-position: left center;
}

.footer__tagline {
  margin: 3px 0 18px;
  color: #b8cbe0;
  font-size: 10px;
  letter-spacing: 2.6px;
}

.footer__contact {
  display: flex;
  flex-direction: column;
  gap: 11px;
}

.footer__contact-item {
  display: flex;
  align-items: flex-start;
  gap: 11px;
  min-width: 0;
}

.footer__contact-item > i {
  flex: 0 0 20px;
  width: 20px;
  margin-top: 3px;
  color: var(--footer-cyan);
  font-size: 17px;
  text-align: center;
}

.footer__contact-item div {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}

.footer__contact-item span {
  color: #c1d0e1;
  font-size: 10px;
  line-height: 1.45;
}

.footer__contact-item a {
  color: #fff;
  font-size: 12px;
  font-weight: 700;
  text-decoration: none;
  overflow-wrap: anywhere;
}

.footer__contact-item a:hover {
  color: var(--footer-cyan);
}

/* NAVIGATION COLUMNS */

.footer__links {
  min-width: 0;
}

.footer__links h4 {
  position: relative;
  display: block;
  width: fit-content;
  max-width: 100%;
  margin: 17px 0 20px;
  padding-bottom: 12px;
  color: #fff;
  font-size: 11px;
  font-weight: 800;
  line-height: 1.35;
  text-transform: uppercase;
}

.footer__links h4::after {
  content: "";
  position: absolute;
  bottom: 0;
  left: 0;
  width: 26px;
  height: 4px;
  background: var(--footer-cyan);
}

.footer__links:nth-child(2) h4::after,
.footer__links:nth-child(4) h4::after,
.footer__links:nth-child(6) h4::after {
  background: #ff294b;
}

.footer__links ul {
  display: flex;
  flex-direction: column;
  gap: 11px;
  margin: 0;
  padding: 0;
  list-style: none;
}

.footer__links li {
  margin: 0;
  padding: 0;
}

.footer__links li a {
  display: inline-block;
  color: #c3d1e2;
  font-size: 10px;
  line-height: 1.5;
  text-decoration: none;
  overflow-wrap: anywhere;
  transition: color .2s ease;
}

.footer__links li a:hover {
  color: var(--footer-cyan);
}

/* TRUST STRIP */

.footer__trust {
  background: #04172f;
  border-top: 1px solid rgba(255, 255, 255, .06);
  border-bottom: 1px solid rgba(0, 185, 242, .55);
}

.footer__trust-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  align-items: center;
  padding: 19px 0;
}

.footer__trust-item {
  display: flex;
  align-items: center;
  gap: 12px;
  min-width: 0;
  padding: 0 16px;
  border-right: 1px solid rgba(0, 185, 242, .3);
}

.footer__trust-item:first-child {
  padding-left: 0;
}

.footer__trust-item:last-child {
  padding-right: 0;
  border-right: 0;
}

.footer__trust-item > i {
  flex: 0 0 auto;
  color: var(--footer-cyan);
  font-size: 29px;
}

.footer__trust-item h5 {
  margin: 0 0 4px;
  color: #fff;
  font-size: 10px;
  font-weight: 800;
  line-height: 1.4;
}

.footer__trust-item p {
  margin: 0;
  color: #c0cee0;
  font-size: 9px;
  line-height: 1.5;
}

/* BOTTOM INFORMATION */

.footer__bottom {
  padding: 20px 0 12px;
  background: #031a35;
}

.footer__bottom-grid {
  display: grid;
  grid-template-columns: minmax(130px, .85fr) minmax(230px, 1.3fr) minmax(0, 2fr);
  gap: 20px;
  align-items: center;
}

.footer__certifications {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 12px;
  min-width: 0;
  min-height: 65px;
  padding-right: 16px;
  border-right: 1px solid rgba(0, 185, 242, .3);
}

.footer__cert-logo {
  display: block;
  width: auto;
  max-width: 48%;
  height: 52px;
  object-fit: contain;
}

.footer__payments {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  justify-content: center;
  gap: 10px;
  min-width: 0;
  min-height: 65px;
  padding-right: 16px;
  border-right: 1px solid rgba(255, 255, 255, .3);
}

.footer__secure {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  color: #d4dfed;
  font-size: 10px;
}

.footer__secure i {
  color: #fff;
  font-size: 15px;
}

.footer__cards-img {
  display: block;
  width: 100%;
  max-width: 220px;
  max-height: 34px;
  object-fit: contain;
  object-position: left center;
}

.footer__summary {
  min-width: 0;
}

.footer__summary p {
  margin: 0 0 8px;
  color: #b8c9dd;
  font-size: 9px;
  line-height: 1.55;
}

.footer__summary p:last-child {
  margin-bottom: 0;
}

.footer__summary a {
  color: var(--footer-cyan);
  text-decoration: none;
}

.footer__summary a:hover {
  text-decoration: underline;
}

/* COPYRIGHT */

.footer__copyright {
  /* margin-top: 12px; */
  padding-top: 10px;
  border-top: 1px solid rgba(255, 255, 255, .08);
}

.footer__copyright p {
  margin: 0;
  color: #a9bed5;
  font-size: 9px;
}

/* ==========================================
   TABLET
========================================== */

@media (max-width: 1100px) {
  .footer .container {
    padding-inline: 22px;
  }

  .footer__top {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 28px 22px;
  }

  .footer__brand {
    grid-column: 1 / -1;
    padding: 0 0 22px;
    border-right: 0;
    border-bottom: 1px solid rgba(0, 185, 242, .25);
  }

  .footer__contact {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px 20px;
  }

  .footer__trust-item {
    padding-inline: 10px;
    gap: 8px;
  }

  .footer__trust-item > i {
    font-size: 24px;
  }

  .footer__bottom-grid {
    grid-template-columns: 1fr 1fr;
    gap: 20px;
  }

  .footer__summary {
    grid-column: 1 / -1;
    padding-top: 14px;
    border-top: 1px solid rgba(255, 255, 255, .08);
  }
}

/* ==========================================
   MOBILE
========================================== */

@media (max-width: 600px) {
  .footer .container {
    padding-inline: 18px;
  }

  .footer__main {
    padding: 25px 0;
  }

  .footer__top {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 25px 18px;
  }

  .footer__brand {
    grid-column: 1 / -1;
  }

  .footer__logo-img {
    width: 220px;
    height: 60px;
  }

  .footer__tagline {
    font-size: 9px;
    letter-spacing: 2px;
  }

  .footer__contact {
    grid-template-columns: 1fr;
    gap: 12px;
  }

  .footer__links h4 {
    margin-top: 0;
    margin-bottom: 17px;
    font-size: 10px;
  }

  .footer__links ul {
    gap: 10px;
  }

  .footer__links li a {
    font-size: 11px;
  }

  .footer__trust-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    padding: 8px 0;
  }

  .footer__trust-item {
    min-height: 72px;
    padding: 12px 8px;
    border-right: 0;
  }

  .footer__trust-item:nth-child(odd) {
    padding-left: 0;
  }

  .footer__trust-item:last-child {
    grid-column: 1 / -1;
  }

  .footer__trust-item h5 {
    font-size: 10px;
  }

  .footer__trust-item p {
    font-size: 9px;
  }

  .footer__bottom-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .footer__certifications {
    min-height: auto;
    padding: 0 0 14px;
    border-right: 0;
    border-bottom: 1px solid rgba(0, 185, 242, .25);
  }

  .footer__payments {
    min-height: auto;
    padding: 0 0 14px;
    border-right: 0;
    border-bottom: 1px solid rgba(0, 185, 242, .25);
  }

  .footer__summary {
    grid-column: auto;
    padding-top: 0;
    border-top: 0;
  }

  .footer__summary p {
    font-size: 10px;
  }
}

/* EXTRA SMALL SCREENS */

@media (max-width: 360px) {
  .footer .container {
    padding-inline: 14px;
  }

  .footer__top {
    column-gap: 12px;
  }

  .footer__links h4 {
    font-size: 9px;
  }

  .footer__links li a {
    font-size: 10px;
  }

  .footer__trust-item {
    gap: 6px;
  }

  .footer__trust-item > i {
    font-size: 21px;
  }
}
  
/* ==========================================
   FOOTER TYPOGRAPHY - NORMAL FONT SIZES
   Add this at the END of your CSS
========================================== */

/* Main navigation headings */
.footer__links h4 {
  font-size: 14px;
  line-height: 1.5;
  margin-bottom: 22px;
}

/* Navigation links */
.footer__links li a {
  font-size: 13px;
  line-height: 1.6;
}

/* Brand tagline */
.footer__tagline {
  font-size: 12px;
  line-height: 1.6;
  letter-spacing: 2px;
}

/* Contact information */
.footer__contact-item span {
  font-size: 12px;
  line-height: 1.6;
}

.footer__contact-item a {
  font-size: 14px;
  line-height: 1.5;
}

/* Trust strip headings and descriptions */
.footer__trust-item h5 {
  font-size: 13px;
  line-height: 1.5;
}

.footer__trust-item p {
  font-size: 12px;
  line-height: 1.5;
}

/* Secure payment label */
.footer__secure {
  font-size: 12px;
}

/* Company information */
.footer__summary p {
  font-size: 12px;
  line-height: 1.7;
}

/* Copyright */
.footer__copyright p {
  font-size: 12px;
  line-height: 1.6;
}

/* Tablet */
@media (max-width: 1100px) {
  .footer__links h4 {
    font-size: 14px;
  }

  .footer__links li a {
    font-size: 13px;
  }

  .footer__trust-item h5 {
    font-size: 12px;
  }

  .footer__trust-item p {
    font-size: 11px;
  }
}

/* Mobile */
@media (max-width: 600px) {
    .footer__links h4 {
      font-size: 14px;
      margin-bottom: 16px;
    }

    .footer__links li a {
      font-size: 13px;
    }

    .footer__contact-item span {
      font-size: 12px;
    }

    .footer__contact-item a {
      font-size: 14px;
    }

    .footer__trust-item h5 {
      font-size: 12px;
    }

    .footer__trust-item p {
      font-size: 11px;
    }

    .footer__summary p {
      font-size: 12px;
    }

    .footer__copyright p {
      font-size: 12px;
    }
  }

    /* ==========================================
      MOBILE STICKY ACTION BAR (Mobile Only)
    ========================================== */
    .mobile-sticky-bar {
      display: none;
    }

    @media (max-width: 767.98px) {
      /* 1. Hide floating WhatsApp icon on mobile */
      .nz-wa-float {
        display: none !important;
      }

      /* Prevent fixed bottom bar from covering footer copyright */
      body {
        padding-bottom: 72px;
      }

      /* Fixed bottom bar */
      .mobile-sticky-bar {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 1040;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        padding: 8px;
        background: #03172f;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.35);
      }

      .mobile-sticky-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 9px 6px;
        border-radius: 6px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s ease;
      }

      .mobile-sticky-btn i {
        font-size: 16px;
      }

      .mobile-sticky-btn:hover,
      .mobile-sticky-btn:active {
        color: #fff;
        opacity: 0.9;
      }

      .mobile-sticky-btn--call {
        background: #031b38;
        border: 1px solid rgba(255, 255, 255, 0.85);
      }

      .mobile-sticky-btn--quote {
        background: #d91e2b;
      }

      .mobile-sticky-btn--wa {
        background: #0c8c51;
      }
    }

    /* Modal Form Styling */
    #mobileQuoteModal .modal-content {
      border-radius: 10px;
      overflow: hidden;
      border: none;
    }

    #mobileQuoteModal .modal-header {
      background: #031b38;
      color: #fff;
      border-bottom: 2px solid #00b9f2;
    }

    #mobileQuoteModal .btn-close {
      filter: invert(1) grayscale(100%) brightness(200%);
    }

    #mobileQuoteModal .dest-form-field {
      margin-bottom: 14px;
    }

    #mobileQuoteModal .dest-form-label {
      display: block;
      margin-bottom: 5px;
      font-size: 13px;
      font-weight: 600;
      color: #031b38;
    }

    #mobileQuoteModal .dest-form-input-wrap {
      position: relative;
    }

    #mobileQuoteModal .dest-form-icon {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #6c7a89;
      font-size: 14px;
    }

    #mobileQuoteModal .dest-form-input {
      width: 100%;
      padding: 10px 12px 10px 36px;
      border: 1px solid #ced4da;
      border-radius: 6px;
      font-size: 14px;
      outline: none;
    }

    #mobileQuoteModal .dest-form-input:focus {
      border-color: #00b9f2;
      box-shadow: 0 0 0 0.15rem rgba(0, 185, 242, 0.25);
    }

    #mobileQuoteModal .dest-form-consent {
      display: flex;
      align-items: flex-start;
      gap: 8px;
      margin-bottom: 14px;
      font-size: 12px;
      line-height: 1.4;
      color: #495057;
    }

    #mobileQuoteModal .dest-form-consent input {
      margin-top: 3px;
    }

    #mobileQuoteModal .dest-form-btn {
      width: 100%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px 16px;
      border: none;
      border-radius: 6px;
      background: #d91e2b;
      color: #fff;
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
    }

    #mobileQuoteModal .dest-form-btn:disabled {
      background: #9aa5b1;
      cursor: not-allowed;
      opacity: 0.75;
    }

    #mqFormStatus {
      font-size: 12px;
      margin-bottom: 10px;
      color: #031b38;
      min-height: 16px;
    }

  </style>
<footer class="footer">
  <!-- Main footer -->
  <div class="footer__main">
    <div class="container">

      <div class="footer__top">

        <!-- Brand and contact -->
        <div class="footer__brand">
          <a href="index.php" class="footer__logo">
            <img src="assets/logo-new.png" alt="AmericanFly.co.uk" class="footer__logo-img">
          </a>

          <!-- <p class="footer__tagline">YOUR JOURNEY. OUR PRIORITY</p> -->

          <div class="footer__contact">
            <div class="footer__contact-item">
              <i class="fa-solid fa-headset"></i>
              <div>
                <span>Need help? Our travel experts are here for you.</span>
              </div>
            </div>

            <div class="footer__contact-item">
              <i class="fa-solid fa-phone"></i>
              <div>
                <span>Call us</span>
                <a href="tel:02031375177">0203 137 5177</a>
              </div>
            </div>

            <div class="footer__contact-item">
              <i class="fa-brands fa-whatsapp"></i>
              <div>
                <span>WhatsApp us</span>
                <a href="https://wa.me/447446512247">07446512247</a>
              </div>
            </div>

            <div class="footer__contact-item">
              <i class="fa-solid fa-envelope"></i>
              <div>
                <span>Email us</span>
                <a href="mailto:info@americanfly.co.uk">info@americanfly.co.uk</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Company -->
        <div class="footer__links">
          <h4>Company</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about-us.php">About Us</a></li>
            <li><a href="privacy-policy.php">Privacy Policy</a></li>
            <li><a href="terms-and-conditions.php">Terms &amp; Conditions</a></li>
            <li><a href="contact-us.php">Contact Us</a></li>
          </ul>
        </div>

        <!-- Flights -->
        <div class="footer__links">
          <h4>Flights</h4>
          <ul>
            <li><a href="#">USA Flights</a></li>
            <li><a href="#">Business Class</a></li>
            <li><a href="#">Premium Economy</a></li>
            <li><a href="#">Economy Class</a></li>
            <li><a href="#">Multi-City Flights</a></li>
          </ul>
        </div>

        <!-- Holidays -->
        <div class="footer__links">
          <h4>Holidays</h4>
          <ul>
            <li><a href="#">USA Holidays</a></li>
            <li><a href="#">Canada Holidays</a></li>
            <li><a href="#">Caribbean Holidays</a></li>
            <li><a href="#">Europe Holidays</a></li>
            <li><a href="#">Worldwide Holidays</a></li>
          </ul>
        </div>

        <!-- Car hire -->
        <div class="footer__links">
          <h4>Car Hire</h4>
          <ul>
            <li><a href="#">USA Car Hire</a></li>
            <li><a href="#">Canada Car Hire</a></li>
            <li><a href="#">Airport Transfers</a></li>
            <li><a href="#">Self Drive</a></li>
            <li><a href="#">Popular Destinations</a></li>
          </ul>
        </div>

        <!-- Top destinations -->
        <div class="footer__links">
          <h4>Top Destinations</h4>
          <ul>
            <li><a href="#">New York</a></li>
            <li><a href="#">Los Angeles</a></li>
            <li><a href="#">Orlando</a></li>
            <li><a href="#">Miami</a></li>
            <li><a href="#">San Francisco</a></li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- Trust features -->
  <div class="footer__trust">
    <div class="container">
      <div class="footer__trust-grid">

        <div class="footer__trust-item">
          <i class="fa-solid fa-shield-halved"></i>
          <div>
            <h5>ATOL Protected</h5>
            <p>Your money is safe</p>
          </div>
        </div>

        <div class="footer__trust-item">
          <i class="fa-solid fa-plane"></i>
          <div>
            <h5>Great Value Fares</h5>
            <p>Best deals, always</p>
          </div>
        </div>

        <div class="footer__trust-item">
          <i class="fa-solid fa-headset"></i>
          <div>
            <h5>Dedicated Support</h5>
            <p>Real people, real help</p>
          </div>
        </div>

        <div class="footer__trust-item">
          <i class="fa-solid fa-car-side"></i>
          <div>
            <h5>Car Hire Worldwide</h5>
            <p>Drive your adventure</p>
          </div>
        </div>

        <div class="footer__trust-item">
          <i class="fa-solid fa-earth-americas"></i>
          <div>
            <h5>Trusted Travel Partner</h5>
            <p>Your journey, our priority</p>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Legal, certifications and payments -->
  <div style="background: #04172f;">
    <div class="container">

      <div class="footer__copyright">
        <p>&copy; 2026 AmericanFly.co.uk. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>
<!-- WhatsAPP Widget Start -->
  <a href="https://api.whatsapp.com/send?phone=447446512247&text=Hi%20%F0%9F%91%8B%20I%E2%80%99m%20interested%20in%20booking%20a%20trip."
    class="nz-wa-float"
    target="_blank">
    <i class="fa-brands fa-whatsapp"></i>
  </a>
<!-- WhatsAPP Widget End  -->
 <!-- Mobile Sticky Bottom Bar (Mobile Only) -->
<div class="mobile-sticky-bar" aria-label="Quick contact actions">
  <a href="tel:02031375177" class="mobile-sticky-btn mobile-sticky-btn--call">
    <i class="fa-solid fa-phone"></i>
    <span>Call Now</span>
  </a>

  <button
    type="button"
    class="mobile-sticky-btn mobile-sticky-btn--quote"
    data-bs-toggle="modal"
    data-bs-target="#mobileQuoteModal"
  >
    <i class="fa-solid fa-paper-plane"></i>
    <span>Get Free Quote</span>
  </button>

  <a
    href="https://api.whatsapp.com/send?phone=447446512247&text=Hi%20%F0%9F%91%8B%20I%E2%80%99m%20interested%20in%20booking%20a%20trip."
    class="mobile-sticky-btn mobile-sticky-btn--wa"
    target="_blank"
    rel="noopener noreferrer"
  >
    <i class="fa-brands fa-whatsapp"></i>
    <span>WhatsApp</span>
  </a>
</div>

<!-- Mobile Get Free Quote Modal -->
<div
  class="modal fade"
  id="mobileQuoteModal"
  tabindex="-1"
  aria-labelledby="mobileQuoteModalLabel"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="mobileQuoteModalLabel">Get a Free Quote</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form
          method="post"
          action="https://script.google.com/macros/s/AKfycbylLx1ziaTlcCnzoG6MkCYfnjh7cF12VbZf9h2OE2gZmoAm0xH6KK6dqyoeDE91fwM/exec"
          target="mqGoogleSheetResponseFrame"
          id="mobileQuoteForm"
          novalidate
        >
          <!-- Google Sheets fields -->
          <input type="hidden" name="formGoogleSheetName" value="AmericanFly Lead Sheet">
          <input type="hidden" name="formName" value="Mobile Quick Quote">
          <input type="hidden" name="page_url" id="mqPageUrl" value="">

          <!-- Honeypot: genuine visitors should leave this empty -->
          <div
            aria-hidden="true"
            style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;"
          >
            <label for="mqWebsiteUrl">Leave this field empty</label>
            <input
              type="text"
              id="mqWebsiteUrl"
              name="honeypot"
              tabindex="-1"
              autocomplete="off"
            >
          </div>

          <!-- Full Name -->
          <div class="dest-form-field">
            <label class="dest-form-label" for="mqName">Full Name *</label>
            <div class="dest-form-input-wrap">
              <i class="fa-solid fa-user dest-form-icon"></i>
              <input
                type="text"
                id="mqName"
                name="first_name"
                class="dest-form-input"
                placeholder="e.g. John Smith"
                autocomplete="name"
                required
              >
            </div>
          </div>

          <!-- Contact Number -->
          <div class="dest-form-field">
            <label class="dest-form-label" for="mqPhone">Contact Number *</label>
            <div class="dest-form-input-wrap">
              <i class="fa-solid fa-phone dest-form-icon"></i>
              <input
                type="tel"
                id="mqPhone"
                name="phone"
                class="dest-form-input"
                placeholder="e.g. 07123 456789"
                autocomplete="tel"
                required
              >
            </div>
          </div>

          <!-- Email Address -->
          <div class="dest-form-field">
            <label class="dest-form-label" for="mqEmail">Email Address *</label>
            <div class="dest-form-input-wrap">
              <i class="fa-solid fa-envelope dest-form-icon"></i>
              <input
                type="email"
                id="mqEmail"
                name="email"
                class="dest-form-input"
                placeholder="e.g. john@example.com"
                autocomplete="email"
                required
              >
            </div>
          </div>

          <!-- Mandatory consent -->
          <div class="dest-form-consent">
            <input
              type="checkbox"
              id="mqConsent"
              name="contact_consent"
              value="yes"
              required
              checked
            >
            <label for="mqConsent">
              I agree to be contacted by an American Fly specialist via phone,
              email, or WhatsApp regarding this inquiry. *
            </label>
          </div>

          <!-- Form status -->
          <p id="mqFormStatus" role="status" aria-live="polite"></p>

          <!-- Submit (disabled until all fields are filled) -->
          <button type="submit" class="dest-form-btn" id="mqSubmitBtn" disabled>
            <i class="fa-solid fa-paper-plane"></i>
            <span>Get Free Quote</span>
          </button>
        </form>

        <!-- Hidden iframe receives the Google Apps Script response -->
        <iframe
          name="mqGoogleSheetResponseFrame"
          id="mqGoogleSheetResponseFrame"
          title="Mobile quote form submission response"
          style="display:none;"
        ></iframe>
      </div>
    </div>
  </div>
</div>
     <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/66cd98b5ea492f34bc0a8992/1i69hp1jq';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
    </script>
    <!--End of Tawk.to Script-->


    <!-- SNOWFALL -->
     <script>
  document.addEventListener("DOMContentLoaded", function () {
    const snowContainer = document.querySelector(".snow-container");

    const particlesPerThousandPixels = 0.1;
    const fallSpeed = 1.25;
    const pauseWhenNotActive = true;
    const maxSnowflakes = 200;
    const snowflakes = [];

    let snowflakeInterval;
    let isTabActive = true;

    function resetSnowflake(snowflake) {
        const size = Math.random() * 5 + 1;
        const viewportWidth = window.innerWidth - size; // Adjust for snowflake size
        const viewportHeight = window.innerHeight;

        snowflake.style.width = `${size}px`;
        snowflake.style.height = `${size}px`;
        snowflake.style.left = `${Math.random() * viewportWidth}px`; // Constrain within viewport width
        snowflake.style.top = `-${size}px`;

        const animationDuration = (Math.random() * 3 + 2) / fallSpeed;
        snowflake.style.animationDuration = `${animationDuration}s`;
        snowflake.style.animationTimingFunction = "linear";
        snowflake.style.animationName =
            Math.random() < 0.5 ? "fall" : "diagonal-fall";

        setTimeout(() => {
            if (parseInt(snowflake.style.top, 10) < viewportHeight) {
                resetSnowflake(snowflake);
            } else {
                snowflake.remove(); // Remove when it goes off the bottom edge
            }
        }, animationDuration * 1000);
    }

    function createSnowflake() {
        if (snowflakes.length < maxSnowflakes) {
            const snowflake = document.createElement("div");
            snowflake.classList.add("snowflake");
            snowflakes.push(snowflake);
            snowContainer.appendChild(snowflake);
            resetSnowflake(snowflake);
        }
    }

    function generateSnowflakes() {
        const numberOfParticles =
            Math.ceil((window.innerWidth * window.innerHeight) / 1000) *
            particlesPerThousandPixels;
        const interval = 5000 / numberOfParticles;

        clearInterval(snowflakeInterval);
        snowflakeInterval = setInterval(() => {
            if (isTabActive && snowflakes.length < maxSnowflakes) {
                requestAnimationFrame(createSnowflake);
            }
        }, interval);
    }

    function handleVisibilityChange() {
        if (!pauseWhenNotActive) return;

        isTabActive = !document.hidden;
        if (isTabActive) {
            generateSnowflakes();
        } else {
            clearInterval(snowflakeInterval);
        }
    }

    generateSnowflakes();

    window.addEventListener("resize", () => {
        clearInterval(snowflakeInterval);
        setTimeout(generateSnowflakes, 1000);
    });

    document.addEventListener("visibilitychange", handleVisibilityChange);
});
</script>
     <!-- SNOWFALL END  -->

     <script>
(function () {
  const form = document.getElementById('mobileQuoteForm');
  if (!form) return;

  const nameInput = document.getElementById('mqName');
  const phoneInput = document.getElementById('mqPhone');
  const emailInput = document.getElementById('mqEmail');
  const consentInput = document.getElementById('mqConsent');
  const honeypot = document.getElementById('mqWebsiteUrl');
  const pageUrl = document.getElementById('mqPageUrl');
  const status = document.getElementById('mqFormStatus');
  const submitButton = document.getElementById('mqSubmitBtn');
  const responseFrame = document.getElementById('mqGoogleSheetResponseFrame');

  let submitting = false;
  let submissionStarted = false;
  let redirectTimer = null;

  pageUrl.value = window.location.href;

  // Enable submit button only when all required fields are filled & valid
  function toggleSubmitButton() {
    if (submitting) {
      submitButton.disabled = true;
      return;
    }

    const allFilled =
      nameInput.value.trim() !== '' &&
      phoneInput.value.trim() !== '' &&
      emailInput.value.trim() !== '' &&
      consentInput.checked;

    submitButton.disabled = !allFilled;
  }

  [nameInput, phoneInput, emailInput].forEach(function (input) {
    input.addEventListener('input', toggleSubmitButton);
  });
  consentInput.addEventListener('change', toggleSubmitButton);

  // Initial check
  toggleSubmitButton();

  form.addEventListener('submit', function (event) {
    pageUrl.value = window.location.href;

    if (!form.checkValidity()) {
      event.preventDefault();
      form.reportValidity();
      return;
    }

    // Honeypot filled: block submission
    if (honeypot.value.trim() !== '') {
      event.preventDefault();
      status.textContent = 'Unable to submit this form. Please try again.';
      return;
    }

    if (submitting) {
      event.preventDefault();
      return;
    }

    submitting = true;
    submissionStarted = true;
    submitButton.disabled = true;
    submitButton.querySelector('span').textContent = 'Submitting...';
    status.textContent = 'Submitting your enquiry. Please wait.';

    redirectTimer = window.setTimeout(function () {
      if (submissionStarted) {
        submitting = false;
        submissionStarted = false;
        submitButton.querySelector('span').textContent = 'Get Free Quote';
        toggleSubmitButton();
        status.textContent = 'We could not confirm submission. Please try again.';
      }
    }, 15000);
  });

  responseFrame.addEventListener('load', function () {
    if (!submissionStarted) return;

    submissionStarted = false;
    if (redirectTimer) {
      window.clearTimeout(redirectTimer);
    }

    window.location.href = 'thank-you.php';
  });
})();
</script>