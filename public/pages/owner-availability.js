/* PAGE: owner-availability - Availability        Owner: Basel
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-owner-availability">
  <div class="subpage-header">
    <button class="back-button" data-page="owner-dashboard">← Dashboard</button><span class="eyebrow">OWNER PORTAL</span>
  </div>
  <div class="page-title-row">
    <div>
      <h1>Availability management</h1>
      <p class="muted">Select a facility and date, then toggle open or blocked hours.</p>
    </div>
    <div class="owner-controls-row">
      <select class="form-control compact-select" id="ownerAvailabilityFacility" aria-label="Facility"></select>
      <input class="form-control compact-select" type="date" id="ownerAvailabilityDate" aria-label="Date">
    </div>
  </div>
  <div class="panel calendar-panel">
    <div class="panel-heading">
      <div>
        <span class="eyebrow">SCHEDULE</span>
        <h2 id="ownerAvailabilityScheduleTitle">Schedule</h2>
      </div>
      <span class="status-pill status-info" id="ownerAvailabilityDateBadge">Today</span>
    </div>
    <div class="owner-slot-grid" id="ownerSlotGrid">
    </div>
    <div class="notice">
      <span>ⓘ</span>
      <p>Blocked slots cannot be booked by customers. Hours with confirmed bookings cannot be blocked.</p>
    </div>
  </div>
</section>
`);
