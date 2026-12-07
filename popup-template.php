
<div
    x-data="chatGPTPopup()"
    x-init="init()"
    x-cloak
>
    <!-- Popup overlay -->
    <div
        x-show="open"
        x-transition.opacity.duration.300ms
        class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        @keydown.escape.window="closePopup()"
        @click.self="closePopup()"
    >
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl"
        >
            <!-- Close button -->
            <button
                type="button"
                @click="closePopup()"
                aria-label="Close popup"
                class="absolute right-4 top-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-gray-800 shadow transition hover:bg-[#E87536] hover:text-white"
            >
                &times;
            </button>

            <div class="grid md:grid-cols-2">

                <!-- Promotional image -->
                <div class="relative min-h-[260px] bg-[#171717]">
                    <img
                        src="assets/images/wedo-ad.jpeg"
                        alt="ChatGPT verification service"
                        class="absolute inset-0 h-full w-full object-cover"
                    >

                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>

                    <div class="absolute bottom-6 left-6 right-6 text-white">
                        <span class="mb-3 inline-block bg-[#E87536] px-3 py-1 text-xs font-bold uppercase tracking-wider">
                            WeDo Collective
                        </span>

                        <h2 class="text-3xl font-bold leading-tight">
                            Get your business verified on ChatGPT.
                        </h2>
                    </div>
                </div>

                <!-- Form -->
                <div class="p-6 sm:p-8">
                    <p class="mb-2 text-sm font-bold uppercase tracking-wider text-[#E87536]">
                        Our services
                    </p>

                    <h3 class="mb-3 text-2xl font-bold text-[#171717]">
                        Is your business visible on ChatGPT?
                    </h3>

                    <p class="mb-6 text-sm leading-relaxed text-gray-600">
                        Make it easier for people to discover your business
                        through AI-powered search. Get in touch with our team
                        about ChatGPT business verification.
                    </p>

                    <form @submit.prevent="submitForm" class="space-y-4">

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">
                                    First name *
                                </label>
                                <input
                                    type="text"
                                    name="first_name"
                                    x-model="form.first_name"
                                    required
                                    autocomplete="given-name"
                                    class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-[#E87536] focus:ring-2 focus:ring-[#E87536]/20"
                                    placeholder="First name"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">
                                    Surname *
                                </label>
                                <input
                                    type="text"
                                    name="last_name"
                                    x-model="form.last_name"
                                    required
                                    autocomplete="family-name"
                                    class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-[#E87536] focus:ring-2 focus:ring-[#E87536]/20"
                                    placeholder="Surname"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">
                                    Business Name *
                                </label>
                                <input
                                    type="text"
                                    name="business_name"
                                    x-model="form.business_name"
                                    required
                                    autocomplete="organization"
                                    class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-[#E87536] focus:ring-2 focus:ring-[#E87536]/20"
                                    placeholder="Business Name"
                                >
                            </div>

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">
                                    Website Address 
                                </label>
                                <input
                                    type="text"
                                    name="website"
                                    x-model="form.website"
                                    autocomplete="url"
                                    class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-[#E87536] focus:ring-2 focus:ring-[#E87536]/20"
                                    placeholder="https://yourwebsite.com"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">
                                Email address *
                            </label>
                            <input
                                type="email"
                                name="email"
                                x-model="form.email"
                                required
                                autocomplete="email"
                                class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-[#E87536] focus:ring-2 focus:ring-[#E87536]/20"
                                placeholder="you@example.com"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">
                                Contact number *
                            </label>
                            <input
                                type="tel"
                                name="phone"
                                x-model="form.phone"
                                required
                                autocomplete="tel"
                                class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-[#E87536] focus:ring-2 focus:ring-[#E87536]/20"
                                placeholder="+27 00 000 0000"
                            >
                        </div>

                        <!-- Honeypot -->
                        <div class="hidden" aria-hidden="true">
                            <input
                                type="text"
                                name="website"
                                x-model="form.website"
                                tabindex="-1"
                                autocomplete="off"
                            >
                        </div>

                        <p
                            x-show="message"
                            x-text="message"
                            :class="success ? 'text-green-700' : 'text-red-600'"
                            class="text-xs"
                            role="status"
                        ></p>

                        <button
                            type="submit"
                            :disabled="loading"
                            class="button button-orange"
                        >
                            <span x-show="!loading">I'm interested — Get in touch</span>
                            <span x-show="loading">Submitting...</span>
                        </button>

                    </form>

                    <p class="mt-4 text-center text-[11px] text-gray-400">
                        Your details will only be used to contact you about this service.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<script>
    function chatGPTPopup() {
        return {
            open: false,
            loading: false,
            success: false,
            message: '',

            form: {
                first_name: '',
                last_name: '',
                email: '',
                phone: '',
                website: ''
            },

            init() {
                const submitted = localStorage.getItem('wedo_chatgpt_submitted');
                const lastDismissed = Number(
                    localStorage.getItem('wedo_chatgpt_dismissed') || 0
                );

                if (submitted) return;

                // Reappear 24 hours after dismissal.
                if (Date.now() - lastDismissed < 86400000) return;

                // First visit: show immediately.
                this.open = true;
            },

            closePopup() {
                this.open = false;

                localStorage.setItem(
                    'wedo_chatgpt_dismissed',
                    Date.now().toString()
                );
            },

            async submitForm() {
                if (this.loading) return;

                this.loading = true;
                this.message = '';
                this.success = false;

                try {
                    const response = await fetch('popup.php', {
                        method: 'POST',
                        body: new URLSearchParams(this.form),
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        }
                    });

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Something went wrong.');
                    }

                    this.success = true;
                    this.message = result.message;

                    localStorage.setItem('wedo_chatgpt_submitted', 'true');

                    this.form = {
                        first_name: '',
                        last_name: '',
                        email: '',
                        phone: '',
                        website: ''
                    };

                    setTimeout(() => {
                        this.open = false;
                    }, 3000);

                } catch (error) {
                    this.message = error.message || 'Unable to submit your enquiry.';
                } finally {
                    this.loading = false;
                }
            }
        };
    }
</script>
