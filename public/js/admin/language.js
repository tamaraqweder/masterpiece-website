(function () {

    const translations = {

        "Update Time Slot": "تحديث الموعد",
        "No time slots found.": "لا توجد مواعيد.",
        "Time slot added successfully.": "تمت إضافة الموعد بنجاح.",
        "Time slot updated successfully.": "تم تعديل الموعد بنجاح.",
        "Time slot deleted successfully.": "تم حذف الموعد بنجاح.",
        "Cannot delete a time slot with bookings.": "لا يمكن حذف موعد مرتبط بحجوزات.",
        "This slot spans multiple dates and cannot be edited using this form.": "لا يمكن تعديل موعد يمتد لأكثر من يوم باستخدام هذا النموذج.",
        "This booking cannot be cancelled.": "لا يمكن إلغاء هذا الحجز.",
        "Booking cancelled successfully.": "تم إلغاء الحجز بنجاح.",
        "Visitor Name": "اسم الزائر",
        "Visitor Count": "عدد الزوار",
        "End Date": "تاريخ النهاية",
        "Check-in Time": "وقت تسجيل الوصول",
        "Entry Time": "وقت الدخول",
        "Completion Time": "وقت الإكمال",
        "Cancellation Time": "وقت الإلغاء",
        "The slot date field is required.": "تاريخ الموعد مطلوب.",
        "The start time field is required.": "وقت البداية مطلوب.",
        "The end time field is required.": "وقت النهاية مطلوب.",
        "The end time field must be a date after start time.": "يجب أن يكون وقت النهاية بعد وقت البداية.",
        "The capacity field is required.": "السعة مطلوبة.",
        "The capacity field must be at least 1.": "يجب ألا تقل السعة عن واحد.",


        "No users found.": "لا يوجد مستخدمون.",
        "User deleted successfully": "تم حذف المستخدم بنجاح",
        "Inactive": "غير نشط",


        "Welcome to Children's Museum Jordan!": "أهلاً بكم في متحف الأطفال الأردن!",
        "Manage visits, monitor bookings, and create joyful experiences.": "إدارة الزيارات ومتابعة الحجوزات وصناعة تجارب ممتعة.",

        "Date Range": "الفترة الزمنية",
        "Today": "اليوم",
        "Last 7 Days": "آخر 7 أيام",
        "Last 14 Days": "آخر 14 يوماً",
        "Last 30 Days": "آخر 30 يوماً",
        "This Month": "هذا الشهر",
        "All Time": "جميع الأوقات",

        "Registered Visitors": "الزوار المسجلون",
        "Total Bookings": "إجمالي الحجوزات",
        "Total Revenue": "إجمالي الإيرادات",
        "Waiting Visitors": "الزوار المنتظرون",
        "Pending Reviews": "التقييمات قيد المراجعة",

        "Revenue Overview": "نظرة عامة على الإيرادات",
        "No revenue available.": "لا توجد إيرادات متاحة.",
        "Completion Rate": "نسبة إكمال الحجوزات",
        "Completed bookings / Total bookings": "الحجوزات المكتملة / إجمالي الحجوزات",
        "Bookings Overview": "نظرة عامة على الحجوزات",
        "Number of bookings by status": "عدد الحجوزات حسب الحالة",
        "Booking Distribution": "توزيع الحجوزات",
        "Share of bookings in selected period": "نسبة الحجوزات خلال الفترة المحددة",

        "Recent Bookings": "الحجوزات الأخيرة",
        "Reservations in selected period": "الحجوزات خلال الفترة المحددة",
        "Visitor name or booking number": "اسم الزائر أو رقم الحجز",
        "No bookings on this page.": "لا توجد حجوزات في هذه الصفحة.",
        "No bookings found.": "لا توجد حجوزات.",
        "Booking Number": "رقم الحجز",
        "Amount": "المبلغ",
        "Visit Time": "وقت الزيارة",

        "Admin Dashboard": "لوحة الإدارة",
        "Administrator": "مدير النظام",
        "Children's Museum Jordan": "متحف الأطفال الأردن",
        "Smart Queue": "نظام الدور الذكي",
        "Dashboard": "لوحة التحكم",
        "Users": "المستخدمون",
        "Staff Requests": "طلبات الموظفين",
        "Bookings": "الحجوزات",
        "Ticket Types": "أنواع التذاكر",
        "Time Slots": "المواعيد",
        "Payments": "المدفوعات",
        "Reviews": "التقييمات",
        "Rewards": "المكافآت",
        "AI Campaign Studio": "استوديو الحملات الذكية",
        "Logout": "تسجيل الخروج",

        "Manage Users": "إدارة المستخدمين",
        "Manage visitors and staff accounts.": "إدارة حسابات الزوار والموظفين.",
        "Manage Time Slots": "إدارة المواعيد",
        "Manage museum visiting times and capacity.": "إدارة أوقات زيارة المتحف والسعة الاستيعابية.",
        "Manage Bookings": "إدارة الحجوزات",
        "View and manage museum visitor bookings.": "عرض وإدارة حجوزات زوار المتحف.",

        "Search": "بحث",
        "Search by name": "البحث بالاسم",
        "Booking number or visitor name": "رقم الحجز أو اسم الزائر",
        "Role": "الدور",
        "All Roles": "جميع الأدوار",
        "Visitor": "زائر",
        "Staff": "موظف",
        "Status": "الحالة",
        "All Statuses": "جميع الحالات",
        "Active": "نشط",
        "Pending": "قيد الانتظار",
        "Rejected": "مرفوض",
        "Sort By": "الترتيب حسب",
        "Created Date": "تاريخ الإنشاء",
        "Direction": "اتجاه الترتيب",
        "Descending": "تنازلي",
        "Ascending": "تصاعدي",
        "Apply": "تطبيق",
        "Reset": "إعادة ضبط",
        "Filter": "تصفية",
        "Name": "الاسم",
        "Email": "البريد الإلكتروني",
        "Phone": "رقم الهاتف",
        "Created At": "تاريخ الإنشاء",
        "Actions": "الإجراءات",
        "Delete": "حذف",
        "Edit": "تعديل",
        "View": "عرض",
        "Loading...": "جاري التحميل...",

        "Add Time Slot": "إضافة موعد",
        "Edit Time Slot": "تعديل الموعد",
        "All Time Slots": "جميع المواعيد",
        "Date": "التاريخ",
        "Start Time": "وقت البداية",
        "End Time": "وقت النهاية",
        "Capacity": "السعة",
        "Available": "متاح",
        "Closed": "مغلق",
        "Cancel": "إلغاء",
        "Save": "حفظ",
        "Update": "تحديث",
        "Newest First": "الأحدث أولاً",
        "Oldest First": "الأقدم أولاً",

        "All Bookings": "جميع الحجوزات",
        "Visit Date": "تاريخ الزيارة",
        "Booking No.": "رقم الحجز",
        "Visitors": "الزوار",
        "Total Price": "السعر الإجمالي",
        "Confirmed": "مؤكد",
        "Waiting": "بالانتظار",
        "Inside": "داخل المتحف",
        "Completed": "مكتمل",
        "Cancelled": "ملغى",
        "Absent": "لم يحضر",
        "Booking Details": "تفاصيل الحجز",
        "Close": "إغلاق",
        "Previous": "السابق",
        "Next": "التالي"
    };

    const reverse = Object.fromEntries(
        Object.entries(translations).map(
            ([en, ar]) => [ar, en]
        )
    );

    let language = localStorage.getItem('sq_lang') === 'ar'
        ? 'ar' : 'en';

    const originals = new WeakMap();

    function translateValue(value) {

        const totalSlots = value.trim()
            .match(/^Total time slots:\s*(\d+)$/);

        if (totalSlots) {
            return 'إجمالي المواعيد: ' + totalSlots[1];
        }

        const totalBookings = value.trim()
            .match(/^Total bookings:\s*(\d+)$/);

        if (totalBookings) {
            return 'إجمالي الحجوزات: ' + totalBookings[1];
        }


        // MVC users pagination
        const usersMatch = value.trim().replace(/\s+/g, ' ')
            .match(/^Showing (\d+)\s*-\s*(\d+) of (\d+) users$/);

        if (usersMatch) {
            return 'عرض ' + usersMatch[1] + ' إلى '
                + usersMatch[2] + ' من أصل '
                + usersMatch[3] + ' مستخدم';
        }


        if (translations[value]) {
            return translations[value];
        }

        const text = value.replace(/\s+/g, ' ').trim();

        if (text.startsWith('Daily paid revenue')) {

            const period = text.split(/[·\u00B7]/).pop().trim();

            return 'الإيرادات اليومية المدفوعة - '
                + (translations[period] || period);
        }

        let match = text.match(/^(\d+) of (\d+) bookings$/);

        if (match) {
            return match[1] + ' من أصل ' + match[2] + ' حجز';
        }

        match = text.match(/^(\d+) bookings$/);

        if (match) {
            return match[1] + ' حجز';
        }

        match = text.match(/^Showing (\d+)\s*[-–—]\s*(\d+) of (\d+) bookings$/);

        if (match) {
            return 'عرض ' + match[1] + ' إلى '
                + match[2] + ' من أصل ' + match[3] + ' حجز';
        }

        if (text.endsWith(' JOD')) {
            return text.replace(' JOD', ' د.أ');
        }

        return value;
    }

    function translateText(element) {

        if (!element || element.children.length) return;

        const current = element.textContent.trim();

        if (!current) return;

        let record = originals.get(element);

        if (!record || current !== record.rendered) {
            record = {
                original: current,
                rendered: current
            };
        }

        const translated = language === 'ar'
            ? translateValue(record.original)
            : record.original;

        if (current !== translated) {
            element.textContent = translated;
        }

        record.rendered = translated;
        originals.set(element, record);
    }

    function applyLanguage() {

        document.documentElement.lang = language;

        document.documentElement.dir =
            language === 'ar' ? 'rtl' : 'ltr';

        const selectors = [

            '.mvc-success',
            '.mvc-error p',
            '.mvc-error',
            '.mvc-price',
            '.mvc-translate',
            '.slots-page .reset-btn',
            '.bookings-page .reset-btn',
            '.slots-page #paginationInfo',
            '.bookings-page #paginationInfo',


            '.user-role',
            '.users-success',
            '.users-page .reset-btn',
            '.users-page #paginationLinks a',
            '.users-page #paginationInfo',


            '.museum-kpi-label',
            '.museum-kpi-value',
            '.museum-bar-label',
            '.museum-progress-label span',
            '.museum-css-ring-inner span',
            '.museum-result-count',
            '.museum-pagination-info',
            '.museum-filter-reset',
            '.museum-status',
            '.museum-empty',

            '.nx-sidebar__link span',
            '.nx-sidebar__footer button',
            '.museum-brand-text span',
            '.nx-topbar__left strong',
            '.nx-topbar__right small',
            '.nx-dashboard__main h1',
            '.nx-dashboard__main h2',
            '.nx-dashboard__main h3',
            '.nx-dashboard__main p',
            '.nx-dashboard__main label',
            '.nx-dashboard__main th',
            '.nx-dashboard__main button',
            '.nx-dashboard__main option',
            '.user-status',
            '.booking-status',
            '.slot-status',
            '.booking-detail-item span',
            'td[colspan]'
        ];

        document.querySelectorAll(selectors.join(','))
            .forEach(translateText);

        document.querySelectorAll('input[placeholder]')
            .forEach(input => {

                const original = input.dataset.originalPlaceholder
                    || input.placeholder;

                input.dataset.originalPlaceholder = original;

                input.placeholder = language === 'ar'
                    ? translations[original] || original
                    : original;
            });

        const button = document.getElementById('languageToggle');

        if (button) {
            button.textContent = language === 'ar' ? 'EN' : 'AR';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {

        const button = document.getElementById('languageToggle');

        if (button) {

            button.addEventListener('click', function () {

                language = language === 'en' ? 'ar' : 'en';

                localStorage.setItem('sq_lang', language);

                applyLanguage();
            });
        }

        applyLanguage();

        const main = document.getElementById('nx-main');

        if (main) {

            const observer = new MutationObserver(function () {
                applyLanguage();
            });

            observer.observe(main, {
                childList: true,
                subtree: true,
                characterData: true
            });
        }
    });

})();