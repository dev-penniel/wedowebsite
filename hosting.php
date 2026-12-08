<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#11110f" />
  <meta name="description" content="WeDo Collective web hosting is currently under construction. Register your interest and be among the first to host with us." />
  <title>Web Hosting — WeDo Collective</title>
  <meta name="color-scheme" content="light" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="icon" type="image/png" href="favicon.svg" />
  <link rel="apple-touch-icon" href="favicon.svg" />
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/styles.css" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{ink:'#11110f',paper:'#f4f2ed',orange:'#fb5c18',muted:'#77766f'},fontFamily:{sans:['DM Sans','sans-serif'],display:['Space Grotesk','sans-serif']}}}};</script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
  <style>
    [x-cloak]{display:none!important}
    .hosting-main{min-height:650px;background:#f4f2ed}
    .hosting-wrap{max-width:1440px;margin:auto;padding:82px 20px 110px}
    .hosting-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(360px,.82fr);gap:clamp(38px,7vw,108px);align-items:center}
    .hosting-kicker{display:inline-flex;align-items:center;gap:10px;padding:9px 13px;border:1px solid rgba(17,17,15,.13);border-radius:99px;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
    .hosting-kicker i{color:#fb5c18;font-size:8px}
    .hosting-title{font-family:'Space Grotesk',sans-serif;font-size:clamp(44px,6.2vw,82px);line-height:.99;letter-spacing:-.065em;font-weight:600;margin-top:28px;max-width:720px}
    .hosting-title span{color:#fb5c18}
    .hosting-copy{max-width:590px;margin-top:26px;color:#77766f;font-size:16px;line-height:1.9}
    .hosting-note{display:flex;align-items:center;gap:13px;margin-top:42px;color:#77766f;font-size:13px}
    .hosting-note i{display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#fff;color:#fb5c18}
    .hosting-form-card{background:#fff;border:1px solid rgba(17,17,15,.08);border-radius:18px;padding:clamp(24px,4vw,38px);box-shadow:0 18px 60px rgba(17,17,15,.055)}
    .hosting-form-card h2{font-family:'Space Grotesk',sans-serif;font-size:27px;font-weight:600;letter-spacing:-.04em}
    .hosting-form-card .intro{color:#77766f;font-size:13px;line-height:1.7;margin-top:8px}
    .hosting-fields{display:grid;grid-template-columns:1fr 1fr;gap:17px;margin-top:27px}
    .hosting-field.full{grid-column:1/-1}
    .hosting-field label{display:block;font-size:12px;font-weight:600;margin-bottom:8px}
    .hosting-field input{width:100%;height:48px;border:1px solid #e6e4df;border-radius:7px;background:#fbfaf8;padding:0 13px;font:inherit;font-size:13px;outline:none;transition:border-color .2s,box-shadow .2s}
    .hosting-field input:focus{border-color:#fb5c18;box-shadow:0 0 0 3px rgba(251,92,24,.1)}
    .hosting-submit{width:100%;margin-top:22px;justify-content:center;border:0;cursor:pointer}
    .hosting-submit:disabled{opacity:.65;cursor:wait}
    .hosting-privacy{font-size:11px;color:#929088;text-align:center;margin-top:13px}
    .hosting-feedback{display:flex;gap:13px;align-items:flex-start;padding:15px;border-radius:10px;margin-top:20px;font-size:13px;line-height:1.6}
    .hosting-feedback.success{background:#eff8f0;color:#245b32;border:1px solid #cfe8d2}
    .hosting-feedback.error{background:#fff1ef;color:#9b3025;border:1px solid #f2d0ca}
    .hosting-feedback i{font-size:18px;margin-top:2px}
    .hosting-feedback strong{display:block;font-size:14px;margin-bottom:2px}
    .hp-field{position:absolute!important;left:-10000px!important;width:1px!important;height:1px!important;overflow:hidden!important}
    @media(max-width:900px){.hosting-grid{grid-template-columns:1fr}.hosting-wrap{padding-top:65px}.hosting-copy{max-width:680px}}
    @media(max-width:520px){.hosting-fields{grid-template-columns:1fr}.hosting-field.full{grid-column:auto}.hosting-title{font-size:48px}.hosting-wrap{padding-bottom:75px}}
  </style>
</head>
<body class="bg-paper text-ink antialiased" x-data="siteShell()" @scroll.window="scrolled=window.scrollY>24">
  <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header" :class="{ 'is-scrolled': scrolled }">
      <div
        class="mx-auto flex max-w-[1440px] items-center justify-between px-5 py-4 md:px-10 xl:px-16"
      >
        <a href="index.php" class="brand-lockup" aria-label="WeDo Collective home"
          ><img
          src="wedologo.svg"  
          alt="WeDo"
            class="brand-logo"
        /></a>
        <nav
          class="hidden items-center gap-8 lg:flex"
          aria-label="Main navigation"
        >
          <a class="nav-link" href="index.php">Home</a
          ><a class="nav-link" href="index.php#about">About</a>
          <a
            class="nav-link"
            href="hosting.php" aria-current="page"
            >Web Hosting</a
          >
          <a class="nav-link" href="index.php#services">Services</a>
          <a class="nav-link" href="index.php#academy">Academy</a>
          <a class="nav-link" href="index.php#contact">Contact Us</a>
        </nav>
        <a href="index.php#audit" class="button button-dark hidden lg:inline-flex"
          >Request Audit <span aria-hidden="true">↗</span></a
        >
        <button
          class="menu-toggle lg:hidden"
          @click="menuOpen = !menuOpen"
          :aria-expanded="menuOpen.toString()"
          aria-controls="mobile-menu"
          aria-label="Toggle navigation"
        >
          <span :class="{'rotate-45 translate-y-[6px]':menuOpen}"></span
          ><span :class="{'opacity-0':menuOpen}"></span
          ><span :class="{'-rotate-45 -translate-y-[6px]':menuOpen}"></span>
        </button>
      </div>
      <div
        id="mobile-menu"
        class="mobile-menu lg:hidden"
        x-cloak
        x-show="menuOpen"
        x-transition.opacity.duration.180ms
        @click.outside="menuOpen = false"
      >
        <nav
          class="mx-auto flex max-w-[1440px] flex-col px-5 pb-6 md:px-10"
          aria-label="Mobile navigation"
        >
          <a href="index.php" @click="menuOpen=false">Home</a
          ><a href="hosting.php" @click="menuOpen=false">Web Hosting</a
          ><a href="index.php#services" @click="menuOpen=false">Services</a
          ><a href="index.php#academy" @click="menuOpen=false">Academy</a
          ><a href="index.php#about" @click="menuOpen=false">About</a
          ><a href="index.php#contact" @click="menuOpen=false">Contact</a>
          <a
            href="index.php#audit"
            class="button button-orange mt-5 justify-center"
            @click="menuOpen=false"
            >Request Audit <span>↗</span></a
          >
        </nav>
      </div>
    </header>
  <main id="main" class="hosting-main">
    <section class="hosting-wrap pt-40">
      <div class="hosting-grid">
        <div>
          <div class="hosting-kicker"><i class="fa-solid fa-circle"></i> Web hosting · Coming soon</div>
          <h1 class="hosting-title">Your next home on the <span>web.</span></h1>
          <p class="hosting-copy">We’re preparing our web hosting service to give your website a reliable home. Our hosting platform is currently under construction, but you can register your interest today and our team will get in touch when we’re ready.</p>
          <div class="hosting-note"><i class="fa-solid fa-hourglass-half"></i><span><strong class="text-ink">We’re getting things ready.</strong><br>Leave your details and we’ll contact you with the next steps.</span></div>
        </div>
        <div class="hosting-form-card" x-data="hostingForm()">
          <h2>Ready to host with us?</h2>
          <p class="intro">Tell us a little about yourself and what you’re looking to host. We’ll be in touch.</p>
          <form @submit.prevent="submit($event)" novalidate>
            <div class="hosting-fields">
              <div class="hosting-field"><label for="first_name">First name *</label><input id="first_name" name="first_name" autocomplete="given-name" required maxlength="80" placeholder="Your first name"></div>
              <div class="hosting-field"><label for="last_name">Last name *</label><input id="last_name" name="last_name" autocomplete="family-name" required maxlength="80" placeholder="Your last name"></div>
              <div class="hosting-field full"><label for="business_name">Business name <span class="text-muted font-normal">(optional)</span></label><input id="business_name" name="business_name" autocomplete="organization" maxlength="120" placeholder="Your business or organisation"></div>
              <div class="hosting-field full"><label for="email">Email address *</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="190" placeholder="you@example.com"></div>
              <div class="hosting-field"><label for="phone">Contact number *</label><input id="phone" name="phone" type="tel" autocomplete="tel" required maxlength="30" placeholder="+27 ..."></div>
              <div class="hosting-field"><label for="website">Website <span class="text-muted font-normal">(optional)</span></label><input id="website" name="website" type="url" maxlength="255" placeholder="https://yourwebsite.com"></div>
              <div class="hp-field" aria-hidden="true"><label for="website_check">Leave this field empty</label><input id="website_check" name="website_check" tabindex="-1" autocomplete="off"></div>
            </div>
            <button type="submit" class="button button-orange hosting-submit" :disabled="sending"><span x-text="sending ? 'Submitting…' : 'Register my interest'"></span><span aria-hidden="true">↗</span></button>
            <p class="hosting-privacy">Your details will only be used to respond to your hosting enquiry.</p>
            <div x-cloak x-show="feedback" x-transition class="hosting-feedback" :class="feedbackType" role="status" aria-live="polite">
              <i :class="feedbackType === 'success' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation'"></i>
              <div><strong x-text="feedbackTitle"></strong><span x-text="feedback"></span></div>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>
    <footer id="contact" class="footer-section bg-ink text-white">
      <div
        class="mx-auto max-w-[1440px] px-5 pb-8 pt-20 md:px-10 md:pt-24 xl:px-16"
      >
        <div class="footer-top grid gap-12 lg:grid-cols-[1.2fr_.8fr]">
          <div>
            <img
            src="wedologo-footer.svg"  
            alt="WeDo Collective"
              class="footer-brand"
            />
            <p class="max-w-[460px] text-sm leading-7 text-white/55">
              Performance marketing, brand engineering, and data-driven
              acceleration for high-growth enterprises and ambitious brands
              worldwide.
            </p>
          </div>
          <div class="footer-cta">
            <span class="eyebrow eyebrow-light">LET'S MAKE THE NEXT MOVE</span>
            <h2
              class="mt-5 font-display text-3xl font-semibold tracking-tight md:text-4xl"
            >
              Stay Ahead of the Curve
            </h2>
            <a
              href="mailto:info@wedocollective.co.za?subject=Strategy%20Call"
              class="button button-orange mt-7"
              >Book Strategy Call <span>↗</span></a
            >
          </div>
        </div>
        <div
          class="footer-links mt-20 grid gap-10 border-t border-white/15 pt-10 sm:grid-cols-2 lg:grid-cols-4"
        >
          <div class="footer-column">
            <h3>Services</h3>
            <a href="hosting.php">Hosting</a>
            <a href="#services">Web Design</a
            ><a href="#services">Paid Media + Marketing</a
            ><a href="#services">Development</a
            ><a href="#services">SEO + GEO Growth</a>
            <a href="#services">E-Commerce</a>
          </div>
          <div class="footer-column">
            <h3>Academy</h3>
            <a href="index.php#academy">Growth Masterclass</a
            ><a href="index.php#academy">Analytics & Attribution</a
            ><a href="index.php#academy">Creative Strategy</a
            ><a href="index.php#academy">Workshops & Certs</a
            ><a href="index.php#academy">Executive Advisory</a>
          </div>
          <div class="footer-column">
            <h3>Company</h3>
            <a href="index.php#about">About WeDo</a><a href="index.php#results">Case Studies</a
            ><a href="mailto:info@wedocollective.co.za?subject=Careers"
              >Careers</a
            >
          </div>
          <div class="footer-column">
            <h3>Contact</h3>
            <a href="mailto:info@wedocollective.co.za"
              >info@wedocollective.co.za</a
            >
            <a href="tel:+27620355158">+27 62 035 5158</a>
            <span class="footer-location"
              >South Africa · Working worldwide</span
            >

            <div class="footer-socials">
              <a
                href="https://www.facebook.com/profile.php?id=61596043059388"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Facebook"
              >
                <i class="fab fa-facebook-f"></i>
              </a>
              <a
                href="https://www.instagram.com/wedo.cr8/?__d=1%2F"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Instagram"
              >
                <i class="fab fa-instagram"></i>
              </a>
              <a
                href="https://www.tiktok.com/@wedo.cr8?_r=1&_t=ZS-9BiZaPyFRXY"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="TikTok"
              >
                <i class="fab fa-tiktok"></i>
              </a>
            </div>
          </div>
        </div>
        <div
          class="footer-bottom mt-16 flex flex-col gap-5 border-t border-white/15 pt-7 text-xs text-white/45 md:flex-row md:items-center md:justify-between"
        >
          <span>©2026 WeDo Creative Agency. All rights reserved.</span>
          <div class="flex flex-wrap gap-x-7 gap-y-3">
            <span>Privacy Policy</span><span>Terms & Conditions</span
            ><span>Cookie Settings</span>
          </div>
          <a href="index.php#home" class="back-top">BACK TO TOP ↑</a>
        </div>
      </div>
    </footer>
  <script>
    function siteShell(){return {menuOpen:false,scrolled:false}}
    function hostingForm(){return {sending:false,feedback:'',feedbackType:'',feedbackTitle:'',async submit(event){const form=event.target;this.feedback='';if(!form.reportValidity())return;this.sending=true;try{const response=await fetch('hosting-inquiry.php',{method:'POST',body:new FormData(form),headers:{Accept:'application/json'}});let result;try{result=await response.json()}catch{throw new Error('We couldn’t read the server response. Please try again.')}if(!response.ok||!result.success)throw new Error(result.message||'Your enquiry could not be submitted. Please try again.');form.reset();this.feedbackType='success';this.feedbackTitle='Enquiry received!';this.feedback=result.message||'Thank you. Our team will be in touch soon.';}catch(error){this.feedbackType='error';this.feedbackTitle='Unable to submit enquiry';this.feedback=error.message||'Something went wrong. Please try again.';}finally{this.sending=false;}}}}
  </script>
  <script src="assets/scripts.js" defer></script>
</body>
</html>
