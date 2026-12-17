/* ==========================================================
   OWNER PORTAL                              Owner: Basel / Youssef
   Dashboard, facilities, blocked slots, reservations, analytics.
   ========================================================== */

let pendingDeactivateId = null;

// ---------- Dashboard ----------
async function renderOwnerDashboard() {
  const listEl = $("ownerFacilityList");
  if (!listEl) return;
  listEl.innerHTML = `<div class="loading-state">Loading dashboard...</div>`;

  try {
    const [facRes, stats] = await Promise.all([
      api.get("/api/owner/facilities"),
      api.get("/api/owner/stats")
    ]);

    const myFacilities = facRes.facilities || [];
    ownerFacilitiesCache = myFacilities;

    $("statBookings").textContent = stats.totalBookings ?? 0;
    $("statUpcoming").textContent = stats.upcoming ?? 0;
    if ($("statCancelled")) $("statCancelled").textContent = stats.cancelledThisMonth ?? 0;
    $("statRevenue").textContent = money(stats.revenueThisMonth ?? 0);

    listEl.innerHTML = myFacilities.length ? myFacilities.map((f) => `
      <div class="owner-facility-row">
        <span class="mini-venue-icon">${sportEmoji[f.sport] || "✦"}</span>
        <span class="venue-text">
          <strong>${escapeHtml(f.name)} ${f.isActive ? "" : statusPill("Inactive")}</strong>
          <small>${escapeHtml(f.sport)} · ${escapeHtml(f.location)}</small>
        </span>
        <strong>${money(f.price)}<small class="table-sub">per hour</small></strong>
      </div>`).join("") : `<div class="empty-state"><p>You have not added any facilities yet.</p></div>`;
  } catch (err) {
    if (err.status === 401) return;
    listEl.innerHTML = `<div class="empty-state"><p>${escapeHtml(formatApiError(err, "Unable to load dashboard."))}</p></div>`;
  }
}

// ---------- Facilities + pricing ----------
function resetFacilityForm() {
  $("facilityForm").reset();
  $("editFacilityId").value = "";
  $("facilityFormTitle").textContent = "Add a facility";
  $("cancelEditFacility").classList.add("hidden");
  showFormError("facilityFormError", "");
}

function startEditFacility(f) {
  $("editFacilityId").value = f.id;
  $("facilityName").value = f.name || "";
  $("facilitySport").value = f.sport || "Football";
  $("facilityLocation").value = f.location || "";
  $("facilityPrice").value = f.price ?? "";
  $("facilityAmenities").value = Array.isArray(f.amenities) ? f.amenities.join(", ") : "";
  $("facilityDescription").value = f.description || "";
  $("facilityFormTitle").textContent = "Edit facility";
  $("cancelEditFacility").classList.remove("hidden");
  showFormError("facilityFormError", "");
  $("facilityName").focus();
}

function facilityRowActions(f) {
  const id = Number(f.id);
  if (!f.isActive) {
    return `<button class="btn btn-outline" type="button" data-edit-facility="${id}">Edit</button>
            ${statusPill("Inactive")}`;
  }
  if (pendingDeactivateId === id) {
    return `<span class="table-sub">Deactivate?</span>
            <button class="btn btn-danger" type="button" data-confirm-deactivate="${id}">Yes</button>
            <button class="btn btn-outline" type="button" data-keep-facility="1">Keep</button>`;
  }
  return `<button class="btn btn-outline" type="button" data-edit-facility="${id}">Edit</button>
          <button class="btn btn-danger" type="button" data-ask-deactivate="${id}">Deactivate</button>`;
}

async function renderManageFacilities() {
  const listEl = $("manageFacilityList");
  if (!listEl) return;
  pendingDeactivateId = null;
  listEl.innerHTML = `<div class="loading-state">Loading facilities...</div>`;

  try {
    const res = await api.get("/api/owner/facilities");
    const myFacilities = res.facilities || [];
    ownerFacilitiesCache = myFacilities;

    drawManageFacilitiesList();
  } catch (err) {
    if (err.status === 401) return;
    listEl.innerHTML = `<div class="empty-state"><p>${escapeHtml(formatApiError(err, "Unable to load facilities."))}</p></div>`;
  }
}

function drawManageFacilitiesList() {
  const listEl = $("manageFacilityList");
  if (!listEl) return;
  listEl.innerHTML = ownerFacilitiesCache.length ? ownerFacilitiesCache.map((f) => `
    <div class="manage-row">
      <span class="mini-venue-icon">${sportEmoji[f.sport] || "✦"}</span>
      <span class="venue-text">
        <strong>${escapeHtml(f.name)} ${f.isActive ? "" : statusPill("Inactive")}</strong>
        <small>${escapeHtml(f.sport)} · ${escapeHtml(f.location)} · ${money(f.price)}/hr</small>
      </span>
      <div class="manage-actions">${facilityRowActions(f)}</div>
    </div>`).join("") : `<div class="empty-state"><p>No facilities yet. Add your first facility using the form.</p></div>`;
}

$("newFacilityButton").addEventListener("click", () => {
  resetFacilityForm();
  $("facilityName").focus();
});

$("cancelEditFacility").addEventListener("click", resetFacilityForm);

$("manageFacilityList").addEventListener("click", async (e) => {
  const editBtn = e.target.closest("[data-edit-facility]");
  if (editBtn) {
    const f = ownerFacilitiesCache.find((x) => Number(x.id) === Number(editBtn.dataset.editFacility));
    if (f) startEditFacility(f);
    return;
  }

  const askBtn = e.target.closest("[data-ask-deactivate]");
  if (askBtn) {
    pendingDeactivateId = Number(askBtn.dataset.askDeactivate);
    drawManageFacilitiesList();
    return;
  }

  if (e.target.closest("[data-keep-facility]")) {
    pendingDeactivateId = null;
    drawManageFacilitiesList();
    return;
  }

  const yesBtn = e.target.closest("[data-confirm-deactivate]");
  if (yesBtn) {
    const id = Number(yesBtn.dataset.confirmDeactivate);
    yesBtn.disabled = true;
    try {
      await api.del(`/api/owner/facilities/${encodeURIComponent(id)}`);
      toast("Facility deactivated.");
      if ($("editFacilityId").value === String(id)) resetFacilityForm();
    } catch (err) {
      toast(formatApiError(err, "Unable to deactivate facility."));
    }
    await renderManageFacilities();
  }
});

$("facilityForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  showFormError("facilityFormError", "");

  const id = $("editFacilityId").value;
  const amenities = ($("facilityAmenities").value || "")
    .split(",")
    .map((s) => s.trim())
    .filter(Boolean);

  const payload = {
    name: $("facilityName").value.trim(),
    sport: $("facilitySport").value,
    location: $("facilityLocation").value.trim(),
    price: $("facilityPrice").value === "" ? "" : Number($("facilityPrice").value),
    description: $("facilityDescription").value.trim(),
    amenities
  };

  const saveBtn = $("saveFacilityBtn");
  saveBtn.disabled = true;
  saveBtn.textContent = "Saving...";

  try {
    if (id) {
      await api.put(`/api/owner/facilities/${encodeURIComponent(id)}`, payload);
      toast("Facility updated.");
    } else {
      await api.post("/api/owner/facilities", payload);
      toast("Facility added.");
    }
    resetFacilityForm();
    await renderManageFacilities();
  } catch (err) {
    showFormError("facilityFormError", formatApiError(err, "Could not save facility."));
  } finally {
    saveBtn.disabled = false;
    saveBtn.textContent = "Save facility";
  }
});

// ---------- Availability (block / unblock any date from today onward) ----------
async function renderOwnerAvailability() {
  const select = $("ownerAvailabilityFacility");
  const dateInput = $("ownerAvailabilityDate");
  const grid = $("ownerSlotGrid");
  if (!select || !dateInput || !grid) return;

  const today = dateOffset(0);
  dateInput.min = today;
  if (!dateInput.value || dateInput.value < today) dateInput.value = today;

  grid.innerHTML = `<div class="loading-state">Loading facilities...</div>`;

  try {
    const res = await api.get("/api/owner/facilities");
    ownerFacilitiesCache = res.facilities || [];
    const active = ownerFacilitiesCache.filter((f) => f.isActive);

    if (!active.length) {
      select.innerHTML = `<option value="">No active facilities</option>`;
      grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><p>Add an active facility first to manage availability.</p></div>`;
      return;
    }

    const previous = select.value;
    select.innerHTML = active.map((f) => `<option value="${f.id}">${escapeHtml(f.name)}</option>`).join("");
    if (active.some((f) => String(f.id) === previous)) select.value = previous;

    await renderOwnerSlots();
  } catch (err) {
    if (err.status === 401) return;
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><p>${escapeHtml(formatApiError(err))}</p></div>`;
  }
}

async function renderOwnerSlots() {
  const fid = $("ownerAvailabilityFacility").value;
  const date = $("ownerAvailabilityDate").value || dateOffset(0);
  const grid = $("ownerSlotGrid");
  if (!fid || !grid) return;

  const titleEl = $("ownerAvailabilityScheduleTitle");
  const badgeEl = $("ownerAvailabilityDateBadge");
  if (titleEl) titleEl.textContent = prettyDate(date);
  if (badgeEl) badgeEl.textContent = date === dateOffset(0) ? "Today" : date;

  grid.innerHTML = `<div class="loading-state">Loading schedule...</div>`;

  try {
    const res = await api.get(`/api/owner/facilities/${encodeURIComponent(fid)}/slots?date=${encodeURIComponent(date)}`);
    const slots = res.slots || [];

    grid.innerHTML = slots.map((s) => {
      if (s.status === "booked") {
        return `<button type="button" class="owner-slot booked" disabled>
          <strong>${escapeHtml(s.time)} – ${endTime(s.time)}</strong>
          <small>● Booked · ${escapeHtml(s.customerName || "Customer")}</small>
        </button>`;
      }
      if (s.status === "past") {
        return `<button type="button" class="owner-slot past" disabled>
          <strong>${escapeHtml(s.time)} – ${endTime(s.time)}</strong>
          <small>● Past</small>
        </button>`;
      }
      const blocked = s.status === "blocked";
      return `<button type="button" class="owner-slot ${blocked ? "blocked" : "available"}" data-toggle-slot="${escapeHtml(s.time)}">
        <strong>${escapeHtml(s.time)} – ${endTime(s.time)}</strong>
        <small>${blocked ? "● Blocked" : "● Available"} · Click to toggle</small>
      </button>`;
    }).join("");
  } catch (err) {
    if (err.status === 401) return;
    grid.innerHTML = `<div class="empty-state" style="grid-column:1/-1"><p>${escapeHtml(formatApiError(err, "Unable to load slots."))}</p></div>`;
  }
}

$("ownerAvailabilityFacility").addEventListener("change", renderOwnerSlots);
$("ownerAvailabilityDate").addEventListener("change", renderOwnerSlots);

$("ownerSlotGrid").addEventListener("click", async (e) => {
  const button = e.target.closest("[data-toggle-slot]");
  if (!button || button.disabled) return;

  const facilityId = Number($("ownerAvailabilityFacility").value);
  const date = $("ownerAvailabilityDate").value;
  const time = button.dataset.toggleSlot;

  button.disabled = true;
  try {
    const res = await api.post("/api/owner/slots/toggle", { facilityId, date, time });
    toast(res.status === "blocked" ? `Slot ${time} blocked.` : `Slot ${time} marked available.`);
  } catch (err) {
    toast(formatApiError(err, "Could not update slot."));
  }
  await renderOwnerSlots();
});

// ---------- Reservations table ----------
async function renderOwnerBookings() {
  const tbody = $("ownerBookingTable");
  const facFilter = $("ownerBookingFacilityFilter");
  const statusFilter = $("ownerBookingStatusFilter");
  if (!tbody) return;

  tbody.innerHTML = `<tr><td colspan="6" class="loading-state">Loading reservations...</td></tr>`;

  try {
    const facRes = await api.get("/api/owner/facilities");
    ownerFacilitiesCache = facRes.facilities || [];
    if (facFilter) {
      const currentVal = facFilter.value;
      facFilter.innerHTML = `<option value="">All facilities</option>` +
        ownerFacilitiesCache.map((f) => `<option value="${f.id}">${escapeHtml(f.name)}</option>`).join("");
      facFilter.value = currentVal;
    }

    const params = new URLSearchParams();
    if (statusFilter && statusFilter.value && statusFilter.value !== "All") {
      params.set("status", statusFilter.value);
    }
    if (facFilter && facFilter.value) {
      params.set("facilityId", facFilter.value);
    }

    const qs = params.toString();
    const res = await api.get("/api/owner/bookings" + (qs ? "?" + qs : ""));
    const list = res.bookings || [];

    tbody.innerHTML = list.length ? list.map((b) => `
      <tr>
        <td><strong>${escapeHtml(b.reference)}</strong></td>
        <td>${escapeHtml(b.customerName)}<span class="table-sub">${escapeHtml(b.customerEmail || "Customer")}</span></td>
        <td>${escapeHtml(b.facility)}</td>
        <td>${prettyDate(b.date)}<span class="table-sub">${bookingRange(b)} · ${hoursLabel(bookingHours(b))}</span></td>
        <td>${money(b.price)}</td>
        <td>${statusPill(b.status)}</td>
      </tr>`).join("") : `
      <tr><td colspan="6"><div class="empty-state">No bookings found.</div></td></tr>`;
  } catch (err) {
    if (err.status === 401) return;
    tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state">${escapeHtml(formatApiError(err, "Unable to load reservations."))}</div></td></tr>`;
  }
}

$("ownerBookingFacilityFilter").addEventListener("change", renderOwnerBookings);
$("ownerBookingStatusFilter").addEventListener("change", renderOwnerBookings);

// ---------- Analytics ----------
async function renderOwnerAnalytics() {
  const sportBox = $("analyticsBySport");
  if (!sportBox) return;
  sportBox.innerHTML = `<div class="loading-state">Loading analytics...</div>`;

  try {
    const stats = await api.get("/api/owner/stats");

    $("analyticsBookingsMonth").textContent = stats.bookingsThisMonth ?? 0;
    const changeEl = $("analyticsChangePercent");
    if (changeEl) {
      if (stats.changePercent === null || stats.changePercent === undefined) {
        changeEl.textContent = "No bookings last month";
      } else {
        const sign = stats.changePercent > 0 ? "+" : "";
        changeEl.textContent = `${sign}${stats.changePercent}% vs. last month`;
      }
    }

    $("analyticsOccupancy").textContent = `${stats.occupancyPercent ?? 0}%`;
    $("analyticsPopularSport").textContent = stats.popularSport || "None yet";
    $("analyticsRevenue").textContent = money(stats.revenueThisMonth ?? 0);

    const bySport = Array.isArray(stats.bySport) ? stats.bySport : [];
    sportBox.innerHTML = bySport.length ? bySport.map((row) => `
      <div class="bar-row">
        <div>
          <span>${escapeHtml(row.sport)} (${row.bookings})</span><strong>${row.percent}%</strong>
        </div>
        <div class="bar">
          <span style="width:${row.percent}%"></span>
        </div>
      </div>`).join("") : `<div class="empty-state"><p>No confirmed bookings this month yet.</p></div>`;
  } catch (err) {
    if (err.status === 401) return;
    sportBox.innerHTML = `<div class="empty-state"><p>${escapeHtml(formatApiError(err, "Unable to load analytics."))}</p></div>`;
  }
}
