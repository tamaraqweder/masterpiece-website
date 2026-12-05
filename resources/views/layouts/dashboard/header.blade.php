<header class="nx-topbar">

    <div class="nx-topbar__left">

        <button type="button"
                id="sidebarToggle"
                class="nx-btn nx-btn--ghost"
                aria-label="Toggle sidebar">

            <svg width="24"
                 height="24"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">

                <path d="M4 6h16M4 12h16M4 18h16"/>

            </svg>

        </button>

        <strong>
            {{ ucfirst(auth()->user()->role) }} Dashboard
        </strong>

    </div>

    <div class="nx-topbar__right">

        <button type="button"
                id="languageToggle"
                aria-label="Change language">

            AR

        </button>

        <div class="nx-avatar">

            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

        </div>

        <div>

            <strong>{{ auth()->user()->name }}</strong>

            <small>

                @if (auth()->user()->role === 'admin')

                    Administrator

                @elseif (auth()->user()->role === 'visitor')

                    Visitor

                @else

                    Staff

                @endif

            </small>

        </div>

    </div>

</header>