<nav class="site-navbar mt-0 position-sticky top-0" style="padding-top:1.5rem;padding-bottom:1.5rem;">

    <div class="site-navbar-content d-flex justify-content-between align-items-center align-middle">

        <a target="_blank" href="{{ Request::is('/') || Request::is('login')  ? route('home') : route('dashboard') }}" target="#" class="text-decoration-none d-flex align-items-center align-middle gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#0866ff" class="bi bi-facebook align-middle" viewBox="0 0 16 16">
            <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
            </svg>
            <b class="fg-primary align-middle" style="font-size:1.5rem; color-scheme:#0866ff">otobook</b>
        </a>

        @if(Request::is('/') || Request::is('login'))

            <!-- light/dark theme -->
            <button
                type="button"
                id="themeToggle"
                class="btn btn-sm theme-toggle-btn btn-lg align-middle"
                aria-label="Switch to light theme"
                title="Switch theme"
            >
                <i class="bi bi-sun-fill" id="themeIcon"></i>
            </button>

        @else

            <!-- Search and light/dark theme toggle -->
            <div class="d-flex align-items-center align-middle gap-5">
                <form class="d-flex align-items-center align-middle mb-0 docs-search" role="search">
                    <button type="button" class="docs-search-trigger" aria-label="Open search" title="Search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>

                    <input type="search"
                        autocomplete="search"
                        placeholder="Search anything..."
                        aria-label="Search anything">

                    <kbd>Ctrl K</kbd>
                </form>

                <div class="d-flex align-items-center align-middle gap-2">
                    <button
                        type="button"
                        id="themeToggle"
                        class="btn btn-sm theme-toggle-btn btn-lg align-middle"
                        aria-label="Switch to light theme"
                        title="Switch theme"
                    >
                        <i class="bi bi-sun-fill" id="themeIcon"></i>
                    </button>

                    <!-- logout -->
                    <form method="post" action="{{ route('logout') }}" data-page-transition="Signing you out…" data-page-transition-caption="Ending your session securely">
                        @csrf
                        <button type="submit" id="logoutButton" class="btn btn-sm logout-btn align-middle pb-3">
                            Log out
                        </button>
                    </form>
                </div>

            </div>

        @endif

    </div>

</nav>

<script>
    // Ctrl + K focuses the search field
    document.addEventListener("keydown", function (event) {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "k") {
            const searchInput = document.querySelector(".docs-search input");
            if (!searchInput) return;

            event.preventDefault();
            searchInput.focus();
        }
    });

    document.querySelectorAll('.docs-search-trigger').forEach((button) => {
        button.addEventListener('click', () => button.closest('.docs-search')?.querySelector('input')?.focus());
    });
</script>
