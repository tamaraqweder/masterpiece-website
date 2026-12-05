<footer class="foot">

    <div class="wrap foot-in">

        <!-- Logo -->

        <a class="brand" href="{{ route('visitor.home') }}">

            <span class="brand-mark">
                <i></i>
                <i></i>
                <i></i>
            </span>

            <span>
                <b>CMJ Q</b>

                <small data-en="Smart Queue for Children's Museum Jordan"
                       data-ar="الطابور الذكي لمتحف الأطفال الأردن">

                    Smart Queue for Children's Museum Jordan

                </small>
            </span>

        </a>


        <!-- Footer Links -->

        <nav>

            <a href="{{ route('visitor.my-bookings.index') }}"
               data-en="My Bookings"
               data-ar="حجوزاتي">

                My Bookings

            </a>

            <a href="{{ route('visitor.passports.index') }}"
               data-en="Adventure Passport"
               data-ar="جواز المغامرات">

                Adventure Passport

            </a>

            <a href="{{ route('visitor.home') }}#campaigns"
               data-en="What's happening"
               data-ar="الفعاليات">

                What's happening

            </a>

        </nav>


        <!-- Copyright -->

        <span>

            © {{ date('Y') }}

            <span data-en="Children's Museum Jordan"
                  data-ar="متحف الأطفال الأردن">

                Children's Museum Jordan

            </span>

        </span>

    </div>

</footer>