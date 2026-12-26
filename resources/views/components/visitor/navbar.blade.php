<header class="nav" id="visitor-nav">

    <div class="nav-in">

        <!-- Logo -->

        <a class="brand" href="{{ route('visitor.home') }}">

            <span class="brand-mark">
                <i></i>
                <i></i>
                <i></i>
            </span>

            <span class="mp-brand-txt">
                <b class="mp-script-logo" data-en="Children’s Museum" data-ar="متحف الأطفال">Children’s Museum</b>
                <small data-en="Jordan · CMJ Q" data-ar="الأردن · CMJ Q">Jordan · CMJ Q</small>
            </span>

        </a>


        <!-- Navigation Links -->

        <nav class="nav-links" id="nav-links">

            <a href="{{ route('visitor.home') }}"
               class="{{ request()->routeIs('visitor.home') ? 'on' : '' }}"
               data-en="Home"
               data-ar="الرئيسية">
                Home
            </a>

            <a href="{{ route('visitor.my-bookings.index') }}"
               class="{{ request()->routeIs('visitor.my-bookings.*') ? 'on' : '' }}"
               data-en="My Bookings"
               data-ar="حجوزاتي">
                My Bookings
            </a>

            <a href="{{ route('visitor.passports.index') }}"
               class="{{ request()->routeIs('visitor.passports.*') ? 'on' : '' }}"
               data-en="Adventure Passport"
               data-ar="جواز المغامرات">
                Adventure Passport
            </a>

            <a href="{{ route('visitor.rewards.index') }}"
               class="{{ request()->routeIs('visitor.rewards.*') ? 'on' : '' }}"
               data-en="My Rewards"
               data-ar="مكافآتي">
                My Rewards
            </a>

            <a href="{{ route('visitor.reviews.index') }}"
               class="{{ request()->routeIs('visitor.reviews.*') ? 'on' : '' }}"
               data-en="My Reviews"
               data-ar="تقييماتي">
                My Reviews
            </a>

        </nav>


        <div class="nav-tools">

            <!-- Language -->

            <button type="button"
                    class="lang-btn"
                    id="visitor-language">

                <span class="ar">العربية</span>

            </button>


            <!-- Notifications -->

            <div class="bell">

                <button type="button"
                        class="icon-btn"
                        id="bell-btn"
                        aria-label="Notifications"
                        aria-expanded="false"
                        aria-controls="bell-pop">

                    <svg class="ic" viewBox="0 0 24 24">
                        <path d="M6 8a6 6 0 1 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10 21h4"/>
                    </svg>

                    @if(($unreadNotifications ?? 0) > 0)

                        <i class="dot">
                            {{ $unreadNotifications }}
                        </i>

                    @endif

                </button>


                <!-- Notifications Dropdown -->

                <div class="pop" id="bell-pop">

                    <div class="pop-h">

                        <b data-en="Notifications"
                           data-ar="الإشعارات">
                            Notifications
                        </b>

                        <small>

                            {{ $unreadNotifications ?? 0 }}

                            <span data-en="Unread"
                                  data-ar="غير مقروءة">
                                Unread
                            </span>

                        </small>

                    </div>


                    @forelse(($recentNotifications ?? []) as $notification)

                        <div class="nt {{ !$notification->is_read ? 'unread' : '' }}">

                            <i></i>

                            <div>

                                <b data-en="{{ $notification->title }}"
   data-ar="{{ \App\Services\NotificationTranslationService::title($notification->title) }}">
    {{ $notification->title }}
</b>

                                <span dir="auto"
      data-en="{{ $notification->message }}"
      data-ar="{{ \App\Services\NotificationTranslationService::message($notification->message) }}">
                                    {{ $notification->message }}
                                </span>

                            </div>

                        </div>

                    @empty

                        <div class="pop-empty"
                             data-en="No notifications yet."
                             data-ar="لا توجد إشعارات حتى الآن.">

                            No notifications yet.

                        </div>

                    @endforelse


                    <!-- View All Notifications -->

                    <div style="padding: 12px; text-align: center;">

                        <a href="{{ route('visitor.notifications.index') }}"
                           class="btn primary sm"
                           data-en="View All Notifications"
                           data-ar="عرض جميع الإشعارات">

                            View All Notifications

                        </a>

                    </div>

                </div>

            </div>


            <!-- Book a Visit -->

            <a href="{{ route('visitor.booking.index') }}"
               class="btn primary sm hide-xs"
               data-en="Book a Visit"
               data-ar="احجز زيارة">

                Book a Visit

            </a>


            <!-- User Account -->

            <div class="acct">

                <button type="button"
                        class="avatar"
                        id="acct-btn"
                        aria-expanded="false"
                        aria-controls="acct-pop">

                    {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}

                </button>


                <div class="pop" id="acct-pop">

                    <strong>
                        {{ Auth::user()->name }}
                    </strong>

                    <p>
                        {{ Auth::user()->email }}
                    </p>

                    <hr>

                    @if(Route::has('visitor.profile.index'))

                        <a href="{{ route('visitor.profile.index') }}"
                           data-en="My Profile"
                           data-ar="حسابي">

                            My Profile

                        </a>

                    @endif


                    <!-- Logout -->

                    <form action="{{ route('logout') }}" method="POST">

                        @csrf

                        <button type="submit"
                                class="btn ghost sm"
                                data-en="Logout"
                                data-ar="تسجيل الخروج">

                            Logout

                        </button>

                    </form>

                </div>

            </div>


            <!-- Mobile Menu -->

            <button type="button"
                    class="icon-btn menu-btn"
                    id="visitor-menu"
                    aria-label="Menu"
                    aria-controls="nav-links"
                    aria-expanded="false">

                <svg class="ic" viewBox="0 0 24 24">
                    <path d="M4 7h16M4 12h16M4 17h10"/>
                </svg>

            </button>

        </div>

    </div>

</header>