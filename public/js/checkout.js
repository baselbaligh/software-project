/* ==========================================================
   CHECKOUT, PAYMENT + CONFIRMATION         Owner: Mohamed
   Creates bookings safely via POST /api/bookings.
   ========================================================== */

function bookingDetailRows(b) {
  const row = (label, value) =>
    `<div class="booking-detail-row"><span>${label}</span><strong>${value}</strong></div>`;
  return row("Facility", escapeHtml(b.facility)) +
         row("Sport", escapeHtml(b.sport)) +
         row("Date", prettyDate(b.date)) +
         row("Time", bookingRange(b)) +
         row("Duration", hoursLabel(bookingHours(b)));
}

function priceSummary(b) {
  return `
    <h3>Price summary</h3>
    <div class="summary-facility">${escapeHtml(b.facility)}</div>
    <div class="muted">${prettyDate(b.date)} · ${bookingRange(b)}</div>
    <div class="summary-line"><span>Court rental · ${hoursLabel(bookingHours(b))}</span><strong>${money(b.price)}</strong></div>
    <div class="summary-line"><span>Service fee</span><strong>${money(0)}</strong></div>
    <div class="summary-total"><span>Estimated total</span><strong>${money(b.price)}</strong></div>
    <div class="server-price-note">Final price is confirmed by the server.</div>`;
}

function renderCheckout() {
  if (!currentBooking) return showPage("home");
  $("checkoutDetails").innerHTML = bookingDetailRows(currentBooking);
  $("checkoutSummary").innerHTML = priceSummary(currentBooking);
}

function renderPayment() {
  if (!currentBooking) return showPage("home");
  $("paymentSummary").innerHTML = priceSummary(currentBooking);
  const errBox = $("paymentError");
  errBox.classList.add("hidden");
  errBox.innerHTML = "";
}

async function completeBooking() {
  if (!currentBooking) return showPage("home");

  const confirmBtn = $("confirmBooking");
  const errBox = $("paymentError");
  const method = document.querySelector('input[name="paymentMethod"]:checked')?.value || "Card";

  errBox.classList.add("hidden");
  errBox.innerHTML = "";
  confirmBtn.disabled = true;
  confirmBtn.textContent = "Confirming...";

  try {
    const res = await api.post("/api/bookings", {
      facilityId: currentBooking.facilityId,
      date: currentBooking.date,
      startTime: currentBooking.time,
      hours: bookingHours(currentBooking),
      paymentMethod: method
    });

    const booking = res.booking || res;

    $("bookingReference").textContent = booking.reference;
    $("confirmationDetails").innerHTML = `
      <div class="booking-detail-row"><span>Facility</span><strong>${escapeHtml(booking.facility)}</strong></div>
      <div class="booking-detail-row"><span>Date &amp; time</span><strong>${prettyDate(booking.date)} · ${bookingRange(booking)} (${hoursLabel(bookingHours(booking))})</strong></div>
      <div class="booking-detail-row"><span>Payment method</span><strong>${escapeHtml(booking.method)}</strong></div>
      <div class="booking-detail-row"><span>Payment status</span><strong>${statusPill(booking.paymentStatus)}</strong></div>
      <div class="booking-detail-row"><span>Total</span><strong>${money(booking.price)}</strong></div>
      <div class="booking-detail-row"><span>Status</span><strong>${statusPill(booking.status)}</strong></div>`;

    currentBooking = null;
    selectedSlots = [];
    showPage("confirmation");
    toast(`Booking confirmed! Your reference is ${booking.reference}.`);
  } catch (err) {
    if (err.status === 401) {
      return;
    }
    if (err.status === 403) {
      errBox.textContent = "Only customer accounts can create bookings.";
      errBox.classList.remove("hidden");
      return;
    }
    if (err.status === 409) {
      errBox.innerHTML = `${escapeHtml(formatApiError(err, "Those hours are no longer available. Please choose another time."))} <button type="button" class="inline-link" id="backToAvailabilityLink">Choose another time</button>`;
      const link = $("backToAvailabilityLink");
      if (link) link.addEventListener("click", () => showPage("availability"));
      errBox.classList.remove("hidden");
      toast("Those hours are no longer available.");
      return;
    }
    errBox.textContent = formatApiError(err, "Could not complete booking.");
    errBox.classList.remove("hidden");
  } finally {
    confirmBtn.disabled = false;
    confirmBtn.textContent = "Confirm booking";
  }
}

$("confirmBooking").addEventListener("click", completeBooking);
