/* ==========================================================
   FIND A COURT (home page)            Owner: Youssef
   Loads active facilities from /api/facilities with filters.
   ========================================================== */

let browseSearchTimer = null;
let browseRequestSeq = 0;

function selectSport(sport) {
  selectedSport = sport;
  $("sportFilter").value = sport;
  document.querySelectorAll(".sport-card").forEach((card) => {
    card.classList.toggle("selected", card.dataset.sport === sport);
  });
  renderFacilities();
}

function clearFilters() {
  $("searchInput").value = "";
  $("priceFilter").value = "9999";
  selectSport("All");
}

function facilityCard(f) {
  const amenities = (Array.isArray(f.amenities) ? f.amenities : []).slice(0, 3)
    .map((a) => `<span class="amenity">${escapeHtml(a)}</span>`).join("");
  return `
    <article class="facility-card">
      ${facilityVisual(f)}
      <div class="facility-body">
        <div class="facility-title-row">
          <h3>${escapeHtml(f.name)}</h3>
          <span class="facility-rating">★ ${Number(f.rating || 4.8).toFixed(1)}</span>
        </div>
        <p class="facility-location">⌖ ${escapeHtml(f.location)} · ${escapeHtml(f.sport)}</p>
        <div class="facility-amenities">${amenities}</div>
        <div class="facility-card-footer">
          <div class="price"><strong>${money(f.price)}</strong><small>per hour</small></div>
          <button class="btn btn-primary small-btn" data-open-facility="${f.id}">View court →</button>
        </div>
      </div>
    </article>`;
}

async function renderFacilities() {
  const grid = $("facilityGrid");
  const countEl = $("resultCount");
  if (!grid) return;

  const q = ($("searchInput").value || "").trim();
  const maxPrice = Number($("priceFilter").value || 9999);

  const params = new URLSearchParams();
  if (selectedSport && selectedSport !== "All") params.set("sport", selectedSport);
  if (q) params.set("q", q);
  if (maxPrice < 9999) params.set("maxPrice", String(maxPrice));

  const seq = ++browseRequestSeq;
  grid.innerHTML = `<div class="loading-state">Loading facilities...</div>`;

  try {
    const qs = params.toString();
    const res = await api.get("/api/facilities" + (qs ? "?" + qs : ""));
    if (seq !== browseRequestSeq) return;

    const results = Array.isArray(res) ? res : (res.facilities || []);
    cachedFacilities = results;

    if (countEl) {
      countEl.textContent = `${results.length} ${results.length === 1 ? "facility" : "facilities"}`;
    }

    grid.innerHTML = results.length ? results.map(facilityCard).join("") : `
      <div class="panel empty-state" style="grid-column:1/-1">
        <h3>No facilities found</h3>
        <p>Try a different sport, location, or price range.</p>
        <button class="btn btn-outline" id="clearFiltersEmpty">Clear filters</button>
      </div>`;
  } catch (err) {
    if (seq !== browseRequestSeq) return;
    grid.innerHTML = `
      <div class="panel empty-state" style="grid-column:1/-1">
        <h3>Unable to load facilities</h3>
        <p>${escapeHtml(formatApiError(err))}</p>
      </div>`;
  }
}

document.querySelectorAll(".sport-card").forEach((card) => {
  card.addEventListener("click", () => selectSport(card.dataset.sport));
});
$("sportFilter").addEventListener("change", () => selectSport($("sportFilter").value));
$("priceFilter").addEventListener("change", renderFacilities);
$("searchInput").addEventListener("input", () => {
  clearTimeout(browseSearchTimer);
  browseSearchTimer = setTimeout(renderFacilities, 300);
});
$("searchButton").addEventListener("click", () => {
  clearTimeout(browseSearchTimer);
  renderFacilities();
});
$("clearFilters").addEventListener("click", clearFilters);

$("facilityGrid").addEventListener("click", (e) => {
  if (e.target.id === "clearFiltersEmpty") return clearFilters();
  const button = e.target.closest("[data-open-facility]");
  if (!button) return;
  const id = Number(button.dataset.openFacility);
  selectedFacility = cachedFacilities.find((f) => Number(f.id) === id) || { id };
  selectedSlots = [];
  showPage("detail");
});
