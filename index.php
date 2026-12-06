<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#11110f" />
    <meta
      name="description"
      content="WeDo Collective engineers performance marketing, brand growth and data-driven acceleration for ambitious businesses."
    />
    <title>WeDo Collective — Performance Marketing Engineered for Growth</title>
    <meta name="color-scheme" content="light" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" type="image/png" href="favicon.svg" />
    <link rel="apple-touch-icon" href="favicon.svg" />
    <link
      href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <meta name="google-site-verification" content="hBoEIRkpISp_exRkhgL1trfOrRp3rYuIgKkpWyIrMe">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    />
    <link rel="stylesheet" href="assets/styles.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              ink: "#11110f",
              paper: "#f4f2ed",
              orange: "#fb5c18",
              muted: "#77766f",
            },
            fontFamily: {
              sans: ["DM Sans", "sans-serif"],
              display: ["Space Grotesk", "sans-serif"],
            },
          },
        },
      };
    </script>
    <script
      defer
      src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
    ></script>
  </head>
  <body
    class="bg-paper text-ink antialiased"
    x-data="siteShell()"
    @scroll.window="scrolled = window.scrollY > 24"
  >
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header" :class="{ 'is-scrolled': scrolled }">
      <div
        class="mx-auto flex max-w-[1440px] items-center justify-between px-5 py-4 md:px-10 xl:px-16"
      >
        <a href="#home" class="brand-lockup" aria-label="WeDo Collective home"
          ><img
          src="wedologo.svg"  
          alt="WeDo"
            class="brand-logo"
        /></a>
        <nav
          class="hidden items-center gap-8 lg:flex"
          aria-label="Main navigation"
        >
          <a class="nav-link" href="#home">Home</a
          ><a class="nav-link" href="#about">About</a>
          <a
            class="nav-link"
            target="_Blank"
            href="https://billing.wedocollective.co.za/"
            >Web Hosting</a
          >
          <a class="nav-link" href="#services">Services</a>
          <a class="nav-link" href="#services">Academy</a>
          <a class="nav-link" href="#contact">Contact Us</a>
        </nav>
        <a href="#audit" class="button button-dark hidden lg:inline-flex"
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
          <a href="#home" @click="menuOpen=false">Home</a
          ><a href="#services" @click="menuOpen=false">Services</a
          ><a href="#academy" @click="menuOpen=false">Academy</a
          ><a href="#about" @click="menuOpen=false">About</a
          ><a href="#contact" @click="menuOpen=false">Contact</a>
          <a
            href="#audit"
            class="button button-orange mt-5 justify-center"
            @click="menuOpen=false"
            >Request Audit <span>↗</span></a
          >
        </nav>
      </div>
    </header>

    <main id="main">
      <section
        id="home"
        class="hero-section relative overflow-hidden bg-ink text-white"
      >
        <div class="hero-grid"></div>
        <div class="hero-glow"></div>
        <div
          class="relative mx-auto grid max-w-[1440px] items-center gap-14 px-5 pb-24 pt-24 md:px-10 md:pb-32 md:pt-32 xl:grid-cols-[1.08fr_.92fr] xl:px-16 xl:pt-36"
        >
          <div class="hero-copy" data-reveal>
            <div class="eyebrow eyebrow-light">
              <span class="eyebrow-dot"></span> PERFORMANCE · STRATEGY · GROWTH
            </div>
            <h1 class="hero-title mt-7 font-display">
              Performance marketing
              <span class="text-orange">engineered</span> for scalable
              revenue<span class="text-orange">.</span>
            </h1>
            <p
              class="mt-7 max-w-[610px] text-base leading-8 text-white/65 md:text-lg"
            >
              Master the next generation of digital marketing. From generative
              engine optimization to algorithmic growth frameworks, our
              executive modules transform ambitious teams into industry leaders.
            </p>
            <div class="mt-10 flex flex-wrap items-center gap-5">
              <a href="#academy" class="button button-orange"
                >View Courses <span>↗</span></a
              ><a href="#services" class="text-link text-white"
                >Explore what we do <span>↓</span></a
              >
            </div>
            <div class="hero-footnote mt-16">
              <span class="tiny-line"></span
              ><span>Built for ambitious brands ready to move forward.</span>
            </div>
          </div>
          <!-- <div
            class="hero-visual"
            data-reveal
            data-delay="160"
            aria-label="Abstract performance growth visual"
            >
            <canvas id="hero-canvas" aria-hidden="true"></canvas>
            <div class="visual-topline">
              <span>GROWTH SYSTEM / 001</span><span>WE DO MORE</span>
            </div>
            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="orbit orbit-three"></div>
            <div class="visual-cross cross-a"></div>
            <div class="visual-cross cross-b"></div>
            <div class="visual-core">
              <span class="core-star">✳</span
              ><span class="core-label">GROWTH<br />ENGINE</span>
            </div>
            <div class="visual-tag tag-one"><i></i><span>PAID MEDIA</span></div>
            <div class="visual-tag tag-two"><i></i><span>ORGANIC</span></div>
            <div class="visual-tag tag-three">
              <i></i><span>CONVERSION</span>
            </div>
            <div class="visual-bottomline">
              <span>STRATEGY × EXECUTION</span
              ><span class="text-orange">● LIVE SYSTEMS</span>
            </div>
          </div> -->

          <div
            class="form-panel"
            data-reveal
            data-delay="100"
            x-data="auditForm()"
          >
            <form
              @submit.prevent="handleSubmit"
              x-data="{
                step: 1,
                totalSteps: 3,
                sending: false,
                message: '',
                messageType: '',

                nextStep() {
                    const currentStep = this.$refs.form.querySelector(
                        `[data-step='${this.step}']`
                    );

                    const fields = currentStep.querySelectorAll(
                        'input[required], select[required], textarea[required]'
                    );

                    for (const field of fields) {
                        if (!field.reportValidity()) return;
                    }

                    if (this.step < this.totalSteps) {
                        this.step++;
                        this.message = '';
                    }
                },

                previousStep() {
                    if (this.step > 1) {
                        this.step--;
                        this.message = '';
                    }
                },

                async handleSubmit() {
                    const currentStep = this.$refs.form.querySelector(
                        `[data-step='${this.step}']`
                    );

                    const fields = currentStep.querySelectorAll(
                        'input[required], select[required], textarea[required]'
                    );

                    for (const field of fields) {
                        if (!field.reportValidity()) return;
                    }

                    this.sending = true;
                    this.message = '';

                    try {
                        const response = await fetch('send-inquiry.php', {
                            method: 'POST',
                            body: new FormData(this.$refs.form),
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            this.messageType = 'error';
                            throw new Error(result.message || 'Unable to submit your enquiry.');
                        }

                        this.$refs.form.reset();
                        this.step = 1;
                        this.messageType = 'success';
                        this.message = result.message;

                        } catch (error) {
                            this.messageType = 'error';
                            this.message = error.message || 'Something went wrong. Please try again.';
                        } finally {
                        this.sending = false;
                    }
                }
            }"
              x-ref="form"
              novalidate
            >
              <!-- Progress -->
              <div class="mb-10">
                <div class="flex items-center justify-between mb-3">
                  <span class="text-sm font-semibold text-gray-900">
                    <span
                      x-text="['About You', 'Digital Presence', 'Growth Goals'][step - 1]"
                    ></span>
                  </span>

                  <span class="text-sm text-gray-500">
                    Step <span x-text="step"></span> of 3
                  </span>
                </div>

                <!-- <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                  <div
                    class="h-full bg-black rounded-full transition-all duration-500"
                    :style="`width: ${(step / totalSteps) * 100}%`"
                  ></div>
                </div> -->

                <div class="grid grid-cols-3 gap-2 mt-4">
                  <template x-for="number in totalSteps" :key="number">
                    <div
                      class="h-1 rounded-full transition-colors"
                      :class="step >= number ? 'bg-black' : 'bg-gray-200'"
                    ></div>
                  </template>
                </div>
              </div>

              <!-- STEP 01: ABOUT YOU -->
              <div x-show="step === 1" x-transition.opacity data-step="1">
                <div class="mb-7">
                  <h3 class="text-2xl font-semibold text-gray-900">
                    Let's get to know you.
                  </h3>
                  <p class="text-sm text-gray-500 mt-2">
                    Start with your contact details and business website.
                  </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <label class="field">
                    <span>First Name <b>*</b></span>
                    <input
                      type="text"
                      name="first_name"
                      autocomplete="given-name"
                      placeholder="Your first name"
                      required
                    />
                  </label>

                  <label class="field">
                    <span>Last Name <b>*</b></span>
                    <input
                      type="text"
                      name="last_name"
                      autocomplete="family-name"
                      placeholder="Your last name"
                      required
                    />
                  </label>

                  <label class="field">
                    <span>Work Email <b>*</b></span>
                    <input
                      type="email"
                      name="email"
                      autocomplete="email"
                      placeholder="you@company.com"
                      required
                    />
                  </label>

                  <label class="field">
                    <span>Phone Number</span>
                    <input
                      type="tel"
                      name="phone"
                      autocomplete="tel"
                      placeholder="+27 00 000 0000"
                    />
                  </label>

                  <label class="field md:col-span-2">
                    <span>Website URL <b>*</b></span>
                    <input
                      type="url"
                      name="website"
                      placeholder="https://yourwebsite.com"
                      required
                    />
                  </label>
                </div>
              </div>

              <!-- STEP 02: DIGITAL PRESENCE -->
              <div
                x-show="step === 2"
                x-transition.opacity
                data-step="2"
                x-cloak
              >
                <div class="mb-7">
                  <h3 class="text-2xl font-semibold text-gray-900">
                    Your digital presence.
                  </h3>
                  <p class="text-sm text-gray-500 mt-2">
                    Help us understand where your business exists online and who
                    you're competing with.
                  </p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                  <label class="field">
                    <span>Social Media Links</span>
                    <textarea
                      name="social_links"
                      rows="4"
                      placeholder="Paste your social media profile links here. One link per line."
                    ></textarea>
                    <small>
                      Instagram, Facebook, LinkedIn, TikTok, X, YouTube, etc.
                    </small>
                  </label>

                  <label class="field">
                    <span>Top 5 Competitors</span>
                    <textarea
                      name="competitors"
                      rows="4"
                      placeholder="https://competitor1.com&#10;https://competitor2.com&#10;https://competitor3.com&#10;https://competitor4.com&#10;https://competitor5.com"
                    ></textarea>
                    <small>
                      Share up to 5 competitor website URLs to help us
                      understand your competitive landscape.
                    </small>
                  </label>
                </div>
              </div>

              <!-- STEP 03: GROWTH GOALS -->
              <div
                x-show="step === 3"
                x-transition.opacity
                data-step="3"
                x-cloak
              >
                <div class="mb-7">
                  <h3 class="text-2xl font-semibold text-gray-900">
                    Where do you want to grow?
                  </h3>
                  <p class="text-sm text-gray-500 mt-2">
                    Tell us what you're looking to achieve and where you need
                    support.
                  </p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                  <label class="field">
                    <span>Primary Growth Goal <b>*</b></span>

                    <select name="growth_goal" required>
                      <option value="" selected disabled>
                        Select your primary growth goal
                      </option>
                      <option value="Increase brand awareness">
                        Increase brand awareness
                      </option>
                      <option value="Generate more leads">
                        Generate more leads
                      </option>
                      <option value="Increase sales and revenue">
                        Increase sales and revenue
                      </option>
                      <option value="Improve online presence">
                        Improve online presence
                      </option>
                      <option value="Launch a new product or service">
                        Launch a new product or service
                      </option>
                      <option value="Improve customer engagement">
                        Improve customer engagement
                      </option>
                      <option value="Expand into new markets">
                        Expand into new markets
                      </option>
                      <option value="Other">Other</option>
                    </select>
                  </label>

                  <label class="field">
                    <span>Monthly Marketing Budget <b>*</b></span>
                    <select name="budget" required>
                      <option value="" selected disabled>
                        Select your monthly marketing budget
                      </option>
                      <option value="Below R5,000">Below R5,000</option>
                      <option value="R5,000 – R10,000">R5,000 – R10,000</option>
                      <option value="R10,000 – R20,000">
                        R10,000 – R20,000
                      </option>
                      <option value="R20,000 – R35,000">
                        R20,000 – R35,000
                      </option>
                      <option value="R35,000 – R50,000">
                        R35,000 – R50,000
                      </option>
                      <option value="R50,000 – R100,000">
                        R50,000 – R100,000
                      </option>
                      <option value="Above R100,000">Above R100,000</option>
                      <option value="Not yet determined">
                        Not yet determined
                      </option>
                    </select>
                  </label>

                  <label class="field">
                    <span>Current Biggest Growth Challenge</span>
                    <textarea
                      name="challenge"
                      rows="4"
                      placeholder="Tell us what's holding your growth back..."
                    ></textarea>
                  </label>
                </div>
              </div>
              <p class="form-legal mt-5">
                Fields marked * are required. Your information will only be used
                to respond to your enquiry.
              </p>

              <div
                x-show="message"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak
                class="form-feedback mt-6"
                :class="messageType === 'success' ? 'is-success' : 'is-error'"
                role="status"
                aria-live="polite"
              >
                <div class="feedback-icon">
                  <template x-if="messageType === 'success'">
                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M20 6 9 17l-5-5" />
                    </svg>
                  </template>

                  <template x-if="messageType === 'error'">
                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M12 9v4" />
                      <path d="M12 17h.01" />
                      <circle cx="12" cy="12" r="10" />
                    </svg>
                  </template>
                </div>

                <div class="feedback-content">
                  <h4
                    x-text="messageType === 'success' ? 'Enquiry received!' : 'Something went wrong'"
                  ></h4>

                  <p x-text="message"></p>
                </div>
              </div>

              <!-- Navigation -->
              <div
                class="flex items-center justify-between gap-4 mt-10 pt-6 border-t border-gray-200"
              >
                <!-- Feedback -->

                <button
                  type="button"
                  x-show="step > 1"
                  @click="previousStep()"
                  class="button button-light"
                >
                  ← Back
                </button>

                <span x-show="step === 1"></span>

                <button
                  type="button"
                  x-show="step < totalSteps"
                  @click="nextStep()"
                  class="button button-dark"
                >
                  Continue <span>↗</span>
                </button>

                <button
                  type="submit"
                  x-show="step === totalSteps"
                  :disabled="sending"
                  class="button button-dark form-submit"
                >
                  <span x-text="sending ? 'Submitting…' : 'Submit Enquiry'">
                    Submit Enquiry
                  </span>
                  <span>↗</span>
                </button>
              </div>
            </form>
          </div>
        </div>
        <div class="hero-bottom-bar">
          <span>INDEPENDENT THINKING.</span><span>MEASURABLE OUTCOMES.</span
          ><span>BUILT TO SCALE.</span>
        </div>
      </section>

      <section id="services" class="services-section section-pad bg-white">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
          <div class="section-heading-row" data-reveal>
            <div>
              <div class="eyebrow">
                <span class="eyebrow-dot"></span> WHAT WE DO
              </div>
              <h2 class="section-title mt-6">
                Our <span class="text-orange">Capabilities</span>
              </h2>
            </div>
            <a href="#audit" class="text-link hidden md:inline-flex"
              >Explore All <span>↗</span></a
            >
          </div>

          <div class="services-grid mt-16">
            <article class="service-card" data-reveal>
              <div class="service-art art-hosting">
                <div class="server-stack"><i></i><i></i><i></i></div>
                <span class="art-label">01 / INFRASTRUCTURE</span>
                <span class="art-arrow">↗</span>
              </div>
              <div class="service-meta">
                <span>01</span><span>RELIABILITY</span>
              </div>
              <h3>Web Hosting</h3>
              <p>
                Secure, high-performance hosting solutions built for speed,
                reliability, and the growth of your digital presence.
              </p>
            </article>

            <article class="service-card" data-reveal data-delay="80">
              <div class="service-art art-design">
                <div class="design-window">
                  <div class="window-dots"><i></i><i></i><i></i></div>
                  <div class="design-layout"><i></i><i></i><i></i></div>
                </div>
                <span class="art-label">02 / DIGITAL EXPERIENCE</span>
                <span class="art-arrow">↗</span>
              </div>
              <div class="service-meta">
                <span>02</span><span>CREATIVITY</span>
              </div>
              <h3>Web Design</h3>
              <p>
                Beautiful, conversion-focused websites that communicate your
                brand, engage audiences, and turn visitors into customers.
              </p>
            </article>

            <article class="service-card" data-reveal data-delay="160">
              <div class="service-art art-paid">
                <div class="art-bars">
                  <i></i><i></i><i></i><i></i><i></i><i></i>
                </div>
                <span class="art-label">03 / ACQUISITION</span>
                <span class="art-arrow">↗</span>
              </div>
              <div class="service-meta">
                <span>03</span><span>PERFORMANCE</span>
              </div>
              <h3>Paid Media & Marketing</h3>
              <p>
                Strategic Google and Meta campaigns, digital marketing, and
                audience targeting designed to increase visibility and drive
                measurable growth.
              </p>
            </article>

            <article class="service-card" data-reveal data-delay="240">
              <div class="service-art art-development">
                <div class="code-window">
                  <div class="window-dots"><i></i><i></i><i></i></div>
                  <div class="code-lines"><i></i><i></i><i></i><i></i></div>
                </div>
                <span class="art-label">04 / ENGINEERING</span>
                <span class="art-arrow">↗</span>
              </div>
              <div class="service-meta">
                <span>04</span><span>INNOVATION</span>
              </div>
              <h3>Development</h3>
              <p>
                Custom web applications, business systems, and digital solutions
                engineered to automate operations and solve complex challenges.
              </p>
            </article>

            <article class="service-card" data-reveal data-delay="320">
              <div class="service-art art-search">
                <div class="search-ring"><span>GEO</span></div>
                <span class="art-label">05 / DISCOVERY</span>
                <span class="art-arrow">↗</span>
              </div>
              <div class="service-meta">
                <span>05</span><span>VISIBILITY</span>
              </div>
              <h3>SEO & GEO Growth</h3>
              <p>
                Search engine optimization and generative engine strategies that
                improve rankings, strengthen discoverability, and expand organic
                reach.
              </p>
            </article>

            <article class="service-card" data-reveal data-delay="400">
              <div class="service-art art-commerce">
                <div class="commerce-window">
                  <div class="window-dots"><i></i><i></i><i></i></div>
                  <div class="window-product"></div>
                  <div class="window-lines"><i></i><i></i><i></i></div>
                </div>
                <span class="art-label">06 / COMMERCE</span>
                <span class="art-arrow">↗</span>
              </div>
              <div class="service-meta">
                <span>06</span><span>CONVERSION</span>
              </div>
              <h3>E-Commerce</h3>
              <p>
                Powerful online storefronts, seamless shopping experiences, and
                integrated payment solutions built to turn products into sales.
              </p>
            </article>
          </div>

          <a href="#audit" class="text-link mt-10 inline-flex md:hidden"
            >Explore All <span>↗</span></a
          >
        </div>
      </section>

      <section class="statement-section bg-orange text-ink">
        <div
          class="mx-auto grid max-w-[1440px] gap-10 px-5 py-24 md:px-10 md:py-32 lg:grid-cols-[.3fr_1.7fr] xl:px-16"
          data-reveal
        >
          <div class="eyebrow eyebrow-dark">
            <span class="eyebrow-dot"></span> THE WEDO APPROACH
          </div>
          <p class="statement-copy font-display">
            We build scalable marketing engines backed by transparent analytics,
            proprietary optimization models, and
            <span>zero binding long-term contracts.</span>
          </p>
          <div class="statement-mark">✳</div>
        </div>
      </section>

      <!-- Academy -->
      <section id="academy" class="academy-section section-pad">
        <div
          class="mx-auto grid max-w-[1280px] gap-12 px-5 md:px-10 lg:grid-cols-[.8fr_1.2fr] xl:px-0"
        >
          <div data-reveal>
            <div class="eyebrow">
              <span class="eyebrow-dot"></span> LEARN WHAT'S NEXT
            </div>
            <h2 class="section-title mt-6">
              WeDo <span class="text-orange">Academy</span>
            </h2>
            <div
              class="mt-9 flex items-center gap-3 text-xs font-bold uppercase tracking-[.2em] text-muted"
            >
              <span class="text-orange">✦</span> Knowledge that compounds
            </div>
          </div>
          <div class="academy-content" data-reveal data-delay="100">
            <p class="lead-copy">
              Industry-led courses in digital marketing, search visibility,
              software development, and AI built for teams ready to scale.
            </p>
            <p class="mt-6 max-w-[680px] text-base leading-8 text-muted">
              Hands-on cohorts, technical workshops, and battle-tested playbooks
              designed to turn complex digital skills into real business growth.
            </p>
            <div class="mt-9">
              <a href="#contact" class="text-link"
                >Explore the Academy <span>↗</span></a
              >
            </div>
          </div>
        </div>
        <div
          class="academy-strip mx-auto mt-20 max-w-[1440px] px-5 md:px-10 xl:px-16"
          data-reveal
        >
          <span>GENERATIVE ENGINE OPTIMIZATION</span
          ><span class="strip-star">✳</span><span>SEMANTIC BRAND AUTHORITY</span
          ><span class="strip-star">✳</span
          ><span>PREDICTIVE AUDIENCE MAPPING</span>
        </div>
      </section>

      <section id="about" class="why-section section-pad bg-ink text-white">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
          <div class="section-heading-row" data-reveal>
            <div>
              <div class="eyebrow eyebrow-light">
                <span class="eyebrow-dot"></span> THE DIFFERENCE
              </div>
              <h2 class="section-title mt-6">
                Why <span class="text-orange">WeDo</span>
              </h2>
            </div>
            <p class="max-w-[360px] text-sm leading-7 text-white/55">
              Growth is not guesswork. It's a system of clear decisions,
              rigorous execution and measurable progress.
            </p>
          </div>
          <div class="why-grid mt-16">
            <article class="why-item" data-reveal>
              <span class="why-number">01</span>
              <div>
                <h3>Transparent ROI</h3>
                <p>
                  Real-time client dashboards track every dollar spent directly
                  against pipeline revenue and verifiable conversion metrics.
                </p>
              </div>
              <span class="why-symbol">↗</span>
            </article>
            <article class="why-item" data-reveal data-delay="70">
              <span class="why-number">02</span>
              <div>
                <h3>Flexible Retainer Partnerships</h3>
                <p>
                  Retainer solutions tailored to your business needs, with clear
                  deliverables, dedicated support, and the flexibility to scale
                  as your goals evolve.
                </p>
              </div>
              <span class="why-symbol">↗</span>
            </article>
            <article class="why-item" data-reveal data-delay="140">
              <span class="why-number">03</span>
              <div>
                <h3>AI Search Models</h3>
                <p>
                  Dynamic intent mapping and algorithmic semantic optimization
                  capture high-value organic traffic ahead of competitor curves.
                </p>
              </div>
              <span class="why-symbol">↗</span>
            </article>
            <article class="why-item" data-reveal data-delay="210">
              <span class="why-number">04</span>
              <div>
                <h3>Growth Squad</h3>
                <p>
                  Dedicated senior strategists, copywriters, and performance
                  engineers integrated directly into your growth stack.
                </p>
              </div>
              <span class="why-symbol">↗</span>
            </article>
          </div>
          <div class="mt-14" data-reveal>
            <a href="#audit" class="button button-orange"
              >Start scaling <span>↗</span></a
            >
          </div>
        </div>
      </section>

      <section id="results" class="results-section section-pad">
        <div
          class="mx-auto grid max-w-[1440px] gap-14 px-5 md:px-10 lg:grid-cols-[1fr_.9fr] lg:items-center xl:px-16"
        >
          <div data-reveal>
            <div class="eyebrow">
              <span class="eyebrow-dot"></span> EXPERIENCE THAT DELIVERS
            </div>

            <h2 class="section-title mt-4">
              Decades of expertise.
              <span class="text-orange">One shared vision.</span>
            </h2>

            <div class="mt-5 max-w-[620px] space-y-3">
              <p class="text-sm leading-7 text-muted">
                We deploy quantitative growth frameworks that systematically
                maximize ROAS across multi-channel campaigns with rigorous
                conversion tracking and full attribution.
              </p>

              <p class="text-sm leading-7 text-muted">
                Our team brings together decades of experience across
                technology, marketing, commercial strategy and business
                development.
              </p>

              <p class="text-sm leading-7 text-muted">
                Our collective experience spans over digital development,
                business growth, marketing strategy and commercial operations
                across diverse industries.
              </p>

              <p class="text-sm leading-7 text-muted">
                We don't just bring ideas to the table. We bring the experience,
                technical capability and strategic thinking make them happen.
              </p>
            </div>

            <a href="#audit" class="text-link mt-6 inline-flex">
              Request a free AUDIT <span>↗</span>
            </a>
          </div>

          <div class="results-visual" data-reveal data-delay="120">
            <div class="results-visual-top">
              <span>WEDO / PERFORMANCE INDEX</span><span>GLOBAL</span>
            </div>

            <div class="revenue-number">
              <span>$</span>45<span class="million">M+</span>
            </div>

            <div class="revenue-caption">
              TRACKED REVENUE GENERATED FOR CLIENTS WORLDWIDE
            </div>

            <div class="chart-visual" aria-hidden="true">
              <div class="chart-gridlines"><i></i><i></i><i></i><i></i></div>
              <svg viewBox="0 0 600 180" preserveAspectRatio="none">
                <path
                  class="chart-fill"
                  d="M0 155 C50 150 55 120 105 128 S170 116 205 105 S270 125 315 85 S385 100 420 55 S480 65 520 28 S570 40 600 8 L600 180 L0 180Z"
                />
                <path
                  class="chart-line"
                  d="M0 155 C50 150 55 120 105 128 S170 116 205 105 S270 125 315 85 S385 100 420 55 S480 65 520 28 S570 40 600 8"
                />
              </svg>
            </div>

            <div class="results-visual-bottom">
              <span>STRATEGY</span>
              <span>OPTIMIZATION</span>
              <span>ACCELERATION</span>
            </div>
          </div>
        </div>
      </section>

      <section id="audit" class="audit-section bg-[#e9e6df] section-pad">
        <div
          class="mx-auto grid max-w-[1280px] gap-14 px-5 md:px-10 lg:grid-cols-[.85fr_1.15fr] xl:px-0"
        >
          <div data-reveal>
            <div class="eyebrow">
              <span class="eyebrow-dot"></span> PERFORMANCE AUDIT
            </div>
            <h2 class="section-title mt-6">
              Request Your <span class="text-orange">Free Growth Audit</span>
            </h2>
            <p class="mt-7 max-w-[420px] text-base leading-8 text-muted">
              Submit your website details and primary business goals below. Our
              growth strategists will analyze your acquisition funnel, SEO
              visibility, and conversion bottlenecks.
            </p>
            <div class="audit-aside mt-12">
              <span class="audit-aside-icon">✳</span>
              <p>
                Clarity before commitment.<br /><strong
                  >Let's find your next growth lever.</strong
                >
              </p>
            </div>
          </div>
          <div
            class="form-panel"
            data-reveal
            data-delay="100"
            x-data="auditForm()"
          >
            <form
              @submit.prevent="handleSubmit"
              x-data="{
                step: 1,
                totalSteps: 3,
                sending: false,
                message: '',
                messageType: '',

                nextStep() {
                    const currentStep = this.$refs.form.querySelector(
                        `[data-step='${this.step}']`
                    );

                    const fields = currentStep.querySelectorAll(
                        'input[required], select[required], textarea[required]'
                    );

                    for (const field of fields) {
                        if (!field.reportValidity()) return;
                    }

                    if (this.step < this.totalSteps) {
                        this.step++;
                        this.message = '';
                    }
                },

                previousStep() {
                    if (this.step > 1) {
                        this.step--;
                        this.message = '';
                    }
                },

                async handleSubmit() {
                    const currentStep = this.$refs.form.querySelector(
                        `[data-step='${this.step}']`
                    );

                    const fields = currentStep.querySelectorAll(
                        'input[required], select[required], textarea[required]'
                    );

                    for (const field of fields) {
                        if (!field.reportValidity()) return;
                    }

                    this.sending = true;
                    this.message = '';

                    try {
                        const response = await fetch('send-inquiry.php', {
                            method: 'POST',
                            body: new FormData(this.$refs.form),
                            headers: {
                                'Accept': 'application/json'
                            }
                        });

                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            this.messageType = 'error';
                            throw new Error(result.message || 'Unable to submit your enquiry.');
                        }

                        this.$refs.form.reset();
                        this.step = 1;
                        this.messageType = 'success';
                        this.message = result.message;

                        } catch (error) {
                            this.messageType = 'error';
                            this.message = error.message || 'Something went wrong. Please try again.';
                        } finally {
                        this.sending = false;
                    }
                }
            }"
              x-ref="form"
              novalidate
            >
              <!-- Progress -->
              <div class="mb-10">
                <div class="flex items-center justify-between mb-3">
                  <span class="text-sm font-semibold text-gray-900">
                    <span
                      x-text="['About You', 'Digital Presence', 'Growth Goals'][step - 1]"
                    ></span>
                  </span>

                  <span class="text-sm text-gray-500">
                    Step <span x-text="step"></span> of 3
                  </span>
                </div>

                <!-- <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                  <div
                    class="h-full bg-black rounded-full transition-all duration-500"
                    :style="`width: ${(step / totalSteps) * 100}%`"
                  ></div>
                </div> -->

                <div class="grid grid-cols-3 gap-2 mt-4">
                  <template x-for="number in totalSteps" :key="number">
                    <div
                      class="h-1 rounded-full transition-colors"
                      :class="step >= number ? 'bg-black' : 'bg-gray-200'"
                    ></div>
                  </template>
                </div>
              </div>

              <!-- STEP 01: ABOUT YOU -->
              <div x-show="step === 1" x-transition.opacity data-step="1">
                <div class="mb-7">
                  <h3 class="text-2xl font-semibold text-gray-900">
                    Let's get to know you.
                  </h3>
                  <p class="text-sm text-gray-500 mt-2">
                    Start with your contact details and business website.
                  </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <label class="field">
                    <span>First Name <b>*</b></span>
                    <input
                      type="text"
                      name="first_name"
                      autocomplete="given-name"
                      placeholder="Your first name"
                      required
                    />
                  </label>

                  <label class="field">
                    <span>Last Name <b>*</b></span>
                    <input
                      type="text"
                      name="last_name"
                      autocomplete="family-name"
                      placeholder="Your last name"
                      required
                    />
                  </label>

                  <label class="field">
                    <span>Work Email <b>*</b></span>
                    <input
                      type="email"
                      name="email"
                      autocomplete="email"
                      placeholder="you@company.com"
                      required
                    />
                  </label>

                  <label class="field">
                    <span>Phone Number</span>
                    <input
                      type="tel"
                      name="phone"
                      autocomplete="tel"
                      placeholder="+27 00 000 0000"
                    />
                  </label>

                  <label class="field md:col-span-2">
                    <span>Website URL <b>*</b></span>
                    <input
                      type="url"
                      name="website"
                      placeholder="https://yourwebsite.com"
                      required
                    />
                  </label>
                </div>
              </div>

              <!-- STEP 02: DIGITAL PRESENCE -->
              <div
                x-show="step === 2"
                x-transition.opacity
                data-step="2"
                x-cloak
              >
                <div class="mb-7">
                  <h3 class="text-2xl font-semibold text-gray-900">
                    Your digital presence.
                  </h3>
                  <p class="text-sm text-gray-500 mt-2">
                    Help us understand where your business exists online and who
                    you're competing with.
                  </p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                  <label class="field">
                    <span>Social Media Links</span>
                    <textarea
                      name="social_links"
                      rows="4"
                      placeholder="Paste your social media profile links here. One link per line."
                    ></textarea>
                    <small>
                      Instagram, Facebook, LinkedIn, TikTok, X, YouTube, etc.
                    </small>
                  </label>

                  <label class="field">
                    <span>Top 5 Competitors</span>
                    <textarea
                      name="competitors"
                      rows="4"
                      placeholder="https://competitor1.com&#10;https://competitor2.com&#10;https://competitor3.com&#10;https://competitor4.com&#10;https://competitor5.com"
                    ></textarea>
                    <small>
                      Share up to 5 competitor website URLs to help us
                      understand your competitive landscape.
                    </small>
                  </label>
                </div>
              </div>

              <!-- STEP 03: GROWTH GOALS -->
              <div
                x-show="step === 3"
                x-transition.opacity
                data-step="3"
                x-cloak
              >
                <div class="mb-7">
                  <h3 class="text-2xl font-semibold text-gray-900">
                    Where do you want to grow?
                  </h3>
                  <p class="text-sm text-gray-500 mt-2">
                    Tell us what you're looking to achieve and where you need
                    support.
                  </p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                  <label class="field">
                    <span>Primary Growth Goal <b>*</b></span>

                    <select name="growth_goal" required>
                      <option value="" selected disabled>
                        Select your primary growth goal
                      </option>
                      <option value="Increase brand awareness">
                        Increase brand awareness
                      </option>
                      <option value="Generate more leads">
                        Generate more leads
                      </option>
                      <option value="Increase sales and revenue">
                        Increase sales and revenue
                      </option>
                      <option value="Improve online presence">
                        Improve online presence
                      </option>
                      <option value="Launch a new product or service">
                        Launch a new product or service
                      </option>
                      <option value="Improve customer engagement">
                        Improve customer engagement
                      </option>
                      <option value="Expand into new markets">
                        Expand into new markets
                      </option>
                      <option value="Other">Other</option>
                    </select>
                  </label>

                  <label class="field">
                    <span>Monthly Marketing Budget <b>*</b></span>
                    <select name="budget" required>
                      <option value="" selected disabled>
                        Select your monthly marketing budget
                      </option>
                      <option value="Below R5,000">Below R5,000</option>
                      <option value="R5,000 – R10,000">R5,000 – R10,000</option>
                      <option value="R10,000 – R20,000">
                        R10,000 – R20,000
                      </option>
                      <option value="R20,000 – R35,000">
                        R20,000 – R35,000
                      </option>
                      <option value="R35,000 – R50,000">
                        R35,000 – R50,000
                      </option>
                      <option value="R50,000 – R100,000">
                        R50,000 – R100,000
                      </option>
                      <option value="Above R100,000">Above R100,000</option>
                      <option value="Not yet determined">
                        Not yet determined
                      </option>
                    </select>
                  </label>

                  <label class="field">
                    <span>Current Biggest Growth Challenge</span>
                    <textarea
                      name="challenge"
                      rows="4"
                      placeholder="Tell us what's holding your growth back..."
                    ></textarea>
                  </label>
                </div>
              </div>
              <p class="form-legal mt-5">
                Fields marked * are required. Your information will only be used
                to respond to your enquiry.
              </p>

              <div
                x-show="message"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-cloak
                class="form-feedback mt-6"
                :class="messageType === 'success' ? 'is-success' : 'is-error'"
                role="status"
                aria-live="polite"
              >
                <div class="feedback-icon">
                  <template x-if="messageType === 'success'">
                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M20 6 9 17l-5-5" />
                    </svg>
                  </template>

                  <template x-if="messageType === 'error'">
                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M12 9v4" />
                      <path d="M12 17h.01" />
                      <circle cx="12" cy="12" r="10" />
                    </svg>
                  </template>
                </div>

                <div class="feedback-content">
                  <h4
                    x-text="messageType === 'success' ? 'Enquiry received!' : 'Something went wrong'"
                  ></h4>

                  <p x-text="message"></p>
                </div>
              </div>

              <!-- Navigation -->
              <div
                class="flex items-center justify-between gap-4 mt-10 pt-6 border-t border-gray-200"
              >
                <!-- Feedback -->

                <button
                  type="button"
                  x-show="step > 1"
                  @click="previousStep()"
                  class="button button-light"
                >
                  ← Back
                </button>

                <span x-show="step === 1"></span>

                <button
                  type="button"
                  x-show="step < totalSteps"
                  @click="nextStep()"
                  class="button button-dark"
                >
                  Continue <span>↗</span>
                </button>

                <button
                  type="submit"
                  x-show="step === totalSteps"
                  :disabled="sending"
                  class="button button-dark form-submit"
                >
                  <span x-text="sending ? 'Submitting…' : 'Submit Enquiry'">
                    Submit Enquiry
                  </span>
                  <span>↗</span>
                </button>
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
            <a href="#services">Hosting</a>
            <a href="#services">Web Design</a
            ><a href="#services">Paid Media + Marketing</a
            ><a href="#services">Development</a
            ><a href="#services">SEO + GEO Growth</a>
            <a href="#services">E-Commerce</a>
          </div>
          <div class="footer-column">
            <h3>Academy</h3>
            <a href="#academy">Growth Masterclass</a
            ><a href="#academy">Analytics & Attribution</a
            ><a href="#academy">Creative Strategy</a
            ><a href="#academy">Workshops & Certs</a
            ><a href="#academy">Executive Advisory</a>
          </div>
          <div class="footer-column">
            <h3>Company</h3>
            <a href="#about">About WeDo</a><a href="#results">Case Studies</a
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
          <a href="#home" class="back-top">BACK TO TOP ↑</a>
        </div>
      </div>
    </footer>

    
    <?php include 'popup-template.php'; ?>
    <script>
      // Alpine.js state: intentionally small and easy to extend.
      function siteShell() {
        return { menuOpen: false, scrolled: false };
      }
      function auditForm() {
        return {
          sending: false,
          message: "",
          handleSubmit(event) {
            const form = event.target;
            this.message = "";
            if (!form.reportValidity()) return;
            this.message =
              "Your details are ready, but the growth audit form is not connected to a submission service yet. Connect the approved WeDo lead endpoint before accepting enquiries.";
          },
        };
      }
    </script>
    <script
      defer
      src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"
    ></script>
    <script src="assets/scripts.js" defer></script>
  </body>
</html>
