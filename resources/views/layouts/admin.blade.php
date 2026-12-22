<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex,nofollow" />
    <title>@yield('title', 'Dashboard') — {{ setting('site.name') }} Admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ media_url(setting('site.favicon')) }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="admin-body" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen lg:flex">
        <aside
            class="admin-sidebar admin-scroll fixed inset-y-0 left-0 z-40 flex w-[248px] flex-col overflow-y-auto transition-transform lg:static lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex items-center justify-between px-5 py-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-white">
                    <img src="{{ media_url(setting('site.logo')) }}" alt="{{ setting('site.name') }}" class="h-7 w-auto" />
                    <span class="text-[10px] font-bold uppercase tracking-[.16em] text-white/40">Admin</span>
                </a>
                <button type="button" class="text-white/60 lg:hidden" @click="sidebarOpen = false" aria-label="Close menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="flex-1 px-3 pb-6">
                <div class="admin-nav-section">Overview</div>
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Dashboard
                </a>
                @if (auth()->user()->isAdministrator())
                    <a href="{{ route('admin.analytics') }}" class="admin-nav-link {{ request()->routeIs('admin.analytics') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-chart-line"></i> Analytics
                    </a>
                @endif

                <div class="admin-nav-section">Content</div>
                <a href="{{ route('admin.posts.index') }}" class="admin-nav-link {{ request()->routeIs('admin.posts.*') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-pen-nib"></i> Journal
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-folder"></i> Categories
                </a>
                <a href="{{ route('admin.tags.index') }}" class="admin-nav-link {{ request()->routeIs('admin.tags.*') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-tags"></i> Tags
                </a>
                <a href="{{ route('admin.pages.index') }}" class="admin-nav-link {{ request()->routeIs('admin.pages.*') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i> Pages
                </a>
                <a href="{{ route('admin.media.index') }}" class="admin-nav-link {{ request()->routeIs('admin.media.*') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-images"></i> Media
                </a>
                @if (auth()->user()->isAdministrator())
                    <a href="{{ route('admin.offers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.offers.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-bullhorn"></i> Promotions &amp; Offers
                    </a>
                    <a href="{{ route('admin.offer-categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.offer-categories.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-layer-group"></i> Offer categories
                    </a>
                    <a href="{{ route('admin.questions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.questions.*') ? 'is-active' : '' }}">
                        <i class="fa-regular fa-circle-question"></i> Questions &amp; Answers
                    </a>
                    <a href="{{ route('admin.qa-categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.qa-categories.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-folder-tree"></i> Q&amp;A categories
                    </a>
                @endif

                <div class="admin-nav-section">Leads</div>
                <a href="{{ route('admin.inquiries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'is-active' : '' }}">
                    <i class="fa-solid fa-inbox"></i> Enquiries
                    @php($unread = \App\Models\Inquiry::unread()->count())
                    @if ($unread)
                        <span class="ml-auto rounded-full bg-orange px-2 py-0.5 text-[10px] font-bold text-ink">{{ $unread }}</span>
                    @endif
                </a>

                @if (auth()->user()->isAdministrator())
                    <a href="{{ route('admin.offer-enquiries.index') }}" class="admin-nav-link {{ request()->routeIs('admin.offer-enquiries.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-bullhorn"></i> Offer enquiries
                        @php($offerUnread = \App\Models\OfferEnquiry::query()->new()->count())
                        @if ($offerUnread)
                            <span class="ml-auto rounded-full bg-orange px-2 py-0.5 text-[10px] font-bold text-ink">{{ $offerUnread }}</span>
                        @endif
                    </a>
                @endif

                @if (auth()->user()->isAdministrator())
                    <div class="admin-nav-section">Site</div>
                    <a href="{{ route('admin.settings.edit', 'general') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-sliders"></i> Settings
                    </a>
                    <a href="{{ route('admin.navigation.index') }}" class="admin-nav-link {{ request()->routeIs('admin.navigation.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-bars"></i> Navigation
                    </a>
                    <a href="{{ route('admin.redirects.index') }}" class="admin-nav-link {{ request()->routeIs('admin.redirects.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-arrow-right-arrow-left"></i> Redirects
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-users"></i> Team
                    </a>
                @endif
            </nav>

            <div class="border-t border-white/10 px-5 py-4">
                <div class="text-[11px] font-semibold text-white">{{ auth()->user()->name }}</div>
                <div class="text-[10px] uppercase tracking-wider text-white/40">{{ auth()->user()->role }}</div>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-30 border-b border-black/10 bg-white/85 backdrop-blur">
                <div class="flex items-center justify-between gap-4 px-5 py-3 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button type="button" class="text-ink lg:hidden" @click="sidebarOpen = true" aria-label="Open menu">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div>
                            <h1 class="font-display text-lg font-semibold tracking-tight">@yield('heading', 'Dashboard')</h1>
                            <p class="text-[11px] text-muted">@yield('subheading', setting('site.name').' admin')</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="a-btn a-btn-ghost a-btn-sm">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> <span class="hidden sm:inline">View site</span>
                        </a>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="a-btn a-btn-ghost a-btn-sm"><i class="fa-solid fa-arrow-right-from-bracket"></i> <span class="hidden sm:inline">Sign out</span></button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="px-5 py-6 lg:px-8 lg:py-8">
                @include('admin.partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-30 bg-black/40 lg:hidden" @click="sidebarOpen = false"></div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
