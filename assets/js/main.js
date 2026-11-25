document.addEventListener("DOMContentLoaded", function () {
    const today = new Date().toISOString().split("T")[0];

    // 1. Set minimum date to today on Search & Booking inputs
    const checkInInputs = document.querySelectorAll("#search_check_in, #book_check_in");
    const checkOutInputs = document.querySelectorAll("#search_check_out, #book_check_out");

    checkInInputs.forEach(input => input.setAttribute("min", today));
    checkOutInputs.forEach(input => input.setAttribute("min", today));

    // 2. Live Price & Night Calculator on booking.php
    const bookCheckIn = document.getElementById("book_check_in");
    const bookCheckOut = document.getElementById("book_check_out");
    const roomSelect = document.getElementById("room_select");
    const nightsDisplay = document.getElementById("nights_display");
    const totalDisplay = document.getElementById("total_display");
    const dateError = document.getElementById("date_error");

    function calculateBooking() {
        if (!bookCheckIn || !bookCheckOut || !roomSelect) return;

        // Ensure check-out cannot be before or equal to check-in
        if (bookCheckIn.value) {
            const nextDay = new Date(bookCheckIn.value);
            nextDay.setDate(nextDay.getDate() + 1);
            bookCheckOut.setAttribute("min", nextDay.toISOString().split("T")[0]);
        }

        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        const pricePerNight = parseFloat(selectedOption.getAttribute("data-price")) || 0;

        if (bookCheckIn.value && bookCheckOut.value) {
            const start = new Date(bookCheckIn.value);
            const end = new Date(bookCheckOut.value);
            const diffTime = end - start;
            const nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (nights <= 0) {
                dateError.textContent = "Check-out date must be after check-in date.";
                nightsDisplay.textContent = "0";
                totalDisplay.textContent = "0.00";
            } else {
                dateError.textContent = "";
                const total = nights * pricePerNight;
                nightsDisplay.textContent = nights;
                totalDisplay.textContent = total.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }
        }
    }

    if (bookCheckIn && bookCheckOut && roomSelect) {
        bookCheckIn.addEventListener("change", calculateBooking);
        bookCheckOut.addEventListener("change", calculateBooking);
        roomSelect.addEventListener("change", calculateBooking);
        calculateBooking();
    }
});
