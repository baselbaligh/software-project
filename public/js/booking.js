/* ==========================================================
   FACILITY DETAILS + CHOOSE A TIME          Owner: Karim
   Loads facility details and live slot availability from API.
   ========================================================== */

let lastSlotsData = [];

async function renderDetail() {
  const container = $("detailContent");
  if (!container) return;
  if (!selectedFacility || !selectedFacility.id) return showPage("home");

  container.innerHTML = `<div class="panel loading-state">Loading facility details...</div>`;

  try {
    const f = await api.get("/api/facilities/" + encodeURIComponent(selectedFacility.id));
    selectedFacility = f;
    const amenities = (Array.isArray(f.amenities) ? f.amenities : [])
      .map((a) => `<span class="amenity">✓ ${escapeHtml(a)}</span>`).join("");

    container.innerHTML = `
      <div class="detail-layout">
        <div>
          <div class="detail-hero">${facilityVisual(f)}</div>
          <div class="detail-info">
            <span class="eyebrow">${escapeHtml(String(f.sport || "").toUpperCase())} FACILITY</span>
            <h1>${escapeHtml(f.name)}</h1>
            <p>⌖ ${escapeHtml(f.location)} · <span class="facility-rating">★ ${Number(f.rating || 4.8).toFixed(1)}</span></p>
            <p>${escapeHtml(f.description || "A great place to play your favorite sport.")}</p>
            <div class="detail-amenities">${amenities || `<span class="muted">Standard amenities included.</span>`}</div>
            <h3>About this facility</h3>
            <p>Opening hours are 08:00 to 22:00. Choose your preferred date and time to see live available slots.</p>
          </div>
        </div>
        <aside class="panel detail-price-card">
          <span class="eyebrow">BOOK THIS FACILITY</span>
          <div class="price-big">${money(f.price)} <small>/ hour</small></div>
          <p class="muted">Simple booking, clear pricing.</p>
          <ul>
            <li>Live database availability</li>
            <li>Book 1 to 4 back-to-back hours</li>
            <li>Review booking before confirming</li>
            <li>Pay by card (simulated) or at venue</li>
          </ul>
          <button class="btn btn-primary btn-full" id="startBooking">Choose a time →</button>
        </aside>
      </div>`;

    $("startBooking").addEventListener("click", () => {
      selectedSlots = [];
      showPage("availability");
    });
  } catch (err) {
    container.innerHTML = `
      <div class="panel empty-state">
        <h3>Facility unavailable</h3>
        <p>${escapeHtml(formatApiError(err, "Facility not found."))}</p>
        <button class="btn btn-outline" data-page="home">Back to facilities</button>
      </div>`;
  }
}

function toggleSlot(time) {
  const index = timeSlots.indexOf(time);
  const first = timeSlots.indexOf(selectedSlots[0]);
  const last = timeSlots.indexOf(selectedSlots[selectedSlots.length - 1]);

  if (selectedSlots.includes(time)) {
    if (index === last) selectedSlots.pop();
    else if (index === first) selectedSlots.shift();
    else selectedSlots = selectedSlots.slice(0, selectedSlots.indexOf(time) + 1);
  } else if (selectedSlots.length && (index === last + 1 || index === first - 1)) {
    if (selectedSlots.length >= maxBookingHours) {
      return toast(`You can book up to ${maxBookingHours} hours at a time.`);
    }
    if (index === last + 1) selectedSlots.push(time);
    else selectedSlots.unshift(time);
  } else {
    if (selectedSlots.length) toast("Hours must be back-to-back, so a new selection was started.");
    selectedSlots = [time];
  }
  paintSlots();
}

function paintSlots() {
  const grid = $("slotGrid");
  const date = $("bookingDate").value;
  if (!grid || !selectedFacility) return;

  grid.innerHTML = lastSlotsData.map((slot) => {
    const unavailable = !slot.available;
    const selected = !unavailable && selectedSlots.includes(slot.time);
    const sub = unavailable ? "Unavailable" : (selected ? "Selected" : money(selectedFacility.price));
    return `<button type="button" class="slot-btn ${unavailable ? "unavailable" : ""} ${selected ? "selected" : ""}"
              data-slot="${escapeHtml(slot.time)}" ${unavailable ? "disabled" : ""}>
              ${escapeHtml(slot.time)}<small>${sub}</small>
            </button>`;
  }).join("");

  renderAvailabilitySummary(date);
}

async function renderAvailability() {
  if (!selectedFacility || !selectedFacility.id) return showPage("home");
  const titleEl = $("availabilityTitle");
  if (titleEl) titleEl.textContent = `${selectedFacility.name} — Choose your time`;

  const dateInput = $("bookingDate");
  const today = dateOffset(0);
  dateInput.min = today;
  if (!dateInput.value || dateInput.value < today) dateInput.value = dateOffset(1);
  selectedSlots = [];
  await drawSlots();
}

async function drawSlots() {
  const date = $("bookingDate").value;
  const grid = $("slotGrid");
  if (!grid || !selectedFacility) return;

  grid.innerHTML = `<div class="loading-state">Loading available slots...</div>`;
  renderAvailabilitySummary(date);

  try {
    const res = await api.get(
      `/api/facilities/${encodeURIComponent(selectedFacility.id)}/availability?date=${encodeURIComponent(date)}`
    );
    lastSlotsData = Array.isArray(res.slots) ? res.slots : [];
    paintSlots();
  } catch (err) {
    lastSlotsData = [];
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><p>${escapeHtml(formatApiError(err, "Could not load availability."))}</p></div>`;
    renderAvailabilitySummary(date);
  }
}

function renderAvailabilitySummary(date) {
  const f = selectedFacility;
  const hours = selectedSlots.length;
  const timeText = hours ? `${selectedSlots[0]} – ${addHours(selectedSlots[0], hours)}` : "Choose a slot";
  $("availabilitySummary").innerHTML = `
    <h3>Booking summary</h3>
    <div class="summary-facility">${escapeHtml(f.name)}</div>
    <div class="muted">${escapeHtml(f.sport)} · ${escapeHtml(f.location)}</div>
    <div class="summary-line"><span>Date</span><strong>${prettyDate(date)}</strong></div>
    <div class="summary-line"><span>Time</span><strong>${timeText}</strong></div>
    <div class="summary-line"><span>Duration</span><strong>${hours ? hoursLabel(hours) : "—"}</strong></div>
    <div class="summary-total"><span>Estimated total</span><strong>${hours ? money(Number(f.price) * hours) : "—"}</strong></div>
    <div class="server-price-note">Final price is confirmed by the server.</div>
    <button class="btn btn-primary btn-full" id="continueBooking" ${hours ? "" : "disabled"}>Continue →</button>`;
}

$("bookingDate").addEventListener("change", () => {
  selectedSlots = [];
  drawSlots();
});

$("slotGrid").addEventListener("click", (e) => {
  const button = e.target.closest("[data-slot]");
  if (!button || button.disabled) return;
  toggleSlot(button.dataset.slot);
});

$("availabilitySummary").addEventListener("click", (e) => {
  if (e.target.id !== "continueBooking") return;
  if (!selectedSlots.length) return toast("Please select an available time slot.");
  const f = selectedFacility;
  const hours = selectedSlots.length;
  currentBooking = {
    facilityId: Number(f.id),
    facility: f.name,
    sport: f.sport,
    date: $("bookingDate").value,
    time: selectedSlots[0],
    hours: hours,
    price: Number(f.price) * hours
  };
  showPage("checkout");
});
