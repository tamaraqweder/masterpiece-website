
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('booking-form');

    if (!form) {
        return;
    }

    const slots = form.querySelectorAll(
        'input[name="time_slot_id"]'
    );

    const tickets = form.querySelectorAll('.ticket-input');

    const selectedDate = document.getElementById('selected-date');

    const selectedTime = document.getElementById('selected-time');

    const totalVisitors = document.getElementById('total-visitors');

    const bookingTotal = document.getElementById('booking-total');

    const selectedTickets = document.getElementById('selected-tickets');

    const warning = document.getElementById('capacity-warning');

    const continueButton = document.getElementById('continue-booking');


    // Current Website Language

    function getLanguage() {

        if (window.visitorLanguage) {

            return window.visitorLanguage.get();

        }

        return document.documentElement.lang === 'ar'
            ? 'ar'
            : 'en';

    }


    // Update Booking Summary

    function updateSummary() {

        const language = getLanguage();

        const isArabic = language === 'ar';

        const currency = isArabic ? 'د.أ' : 'JOD';

        let visitors = 0;

        let total = 0;

        let invalidQuantity = false;

        selectedTickets.replaceChildren();

        const selectedSlot = form.querySelector(
            'input[name="time_slot_id"]:checked'
        );


        // Selected Time Slot

        if (selectedSlot) {

            selectedDate.textContent = isArabic
                ? selectedSlot.dataset.dateAr || selectedSlot.dataset.date
                : selectedSlot.dataset.date;

            selectedTime.textContent = isArabic
                ? selectedSlot.dataset.timeAr || selectedSlot.dataset.time
                : selectedSlot.dataset.time;

        } else {

            selectedDate.textContent = '—';

            selectedTime.textContent = '—';

        }


        // Selected Tickets

        tickets.forEach(function (ticket) {

            const quantity = Number(ticket.value);

            const price = Number(ticket.dataset.price);

            if (
                ticket.value === '' ||
                !Number.isInteger(quantity) ||
                quantity < 0
            ) {

                invalidQuantity = true;

                return;

            }

            if (quantity === 0) {

                return;

            }

            const subtotal = quantity * price;

            visitors += quantity;

            total += subtotal;


            // Translate Ticket Name

            const ticketName = isArabic
                ? ticket.dataset.nameAr || ticket.dataset.name
                : ticket.dataset.name;


            // Create Summary Row

            const row = document.createElement('div');

            row.className = 'selected-ticket-row';

            const name = document.createElement('span');

            name.textContent = quantity + ' × ' + ticketName;

            const amount = document.createElement('span');

            amount.textContent = subtotal.toFixed(3) + ' ' + currency;

            row.appendChild(name);

            row.appendChild(amount);

            selectedTickets.appendChild(row);

        });


        // Update Totals

        totalVisitors.textContent = visitors;

        bookingTotal.textContent = total.toFixed(3);


        // Check Available Capacity

        let exceedsCapacity = false;

        if (selectedSlot) {

            const capacity = Number(selectedSlot.dataset.capacity);

            exceedsCapacity = visitors > capacity;

        }

        warning.hidden = !exceedsCapacity;


        // Continue Button

        continueButton.disabled =
            !selectedSlot ||
            visitors === 0 ||
            exceedsCapacity ||
            invalidQuantity ||
            tickets.length === 0;

    }


    // Plus and Minus Buttons

    document.querySelectorAll('.quantity-control').forEach(function (control) {

        const input = control.querySelector('.ticket-input');

        const plus = control.querySelector('.plus');

        const minus = control.querySelector('.minus');


        plus.addEventListener('click', function () {

            const quantity = Math.max(
                0,
                Math.floor(Number(input.value) || 0)
            );

            input.value = quantity + 1;

            updateSummary();

        });


        minus.addEventListener('click', function () {

            const quantity = Math.max(
                0,
                Math.floor(Number(input.value) || 0)
            );

            input.value = Math.max(0, quantity - 1);

            updateSummary();

        });


        input.addEventListener('input', updateSummary);

    });


    // Change Time Slot

    slots.forEach(function (slot) {

        slot.addEventListener('change', updateSummary);

    });


    // Change Website Language

    document.addEventListener(
        'visitorLanguageChanged',
        updateSummary
    );


    // Initial Summary

    updateSummary();

});
