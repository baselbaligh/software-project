/* PAGE: owner-dashboard - Owner dashboard        Owner: Basel
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-owner-dashboard">
  <div class="page-title-row">
    <div>
      <span class="eyebrow">FACILITY MANAGEMENT</span>
      <h1>Owner dashboard</h1>
      <p class="muted">Manage your facilities, schedules, and reservations.</p>
    </div>
    <button class="btn btn-primary" data-page="owner-facilities">+ Add facility</button>
  </div>
  <div class="dashboard-stats">
    <div class="stat-card">
      <span>Total bookings</span><strong id="statBookings">&mdash;</strong><small>Across your facilities</small>
    </div>
    <div class="stat-card">
      <span>Upcoming</span><strong id="statUpcoming">&mdash;</strong><small>Future reservations</small>
    </div>
    <div class="stat-card">
      <span>Cancelled</span><strong id="statCancelled">&mdash;</strong><small>This month</small>
    </div>
    <div class="stat-card">
      <span>Revenue</span><strong id="statRevenue">&mdash;</strong><small>Confirmed this month</small>
    </div>
  </div>
  <div class="dashboard-grid">
    <div class="panel">
      <div class="panel-heading">
        <div>
          <span class="eyebrow">YOUR VENUES</span>
          <h2>Facility overview</h2>
        </div>
        <button class="text-button" data-page="owner-facilities">Manage all ↗</button>
      </div>
      <div id="ownerFacilityList">
      </div>
    </div>
    <div class="panel">
      <div class="panel-heading">
        <div>
          <span class="eyebrow">QUICK ACCESS</span>
          <h2>Manage your venue</h2>
        </div>
      </div>
      <button class="quick-link" data-page="owner-facilities"><span>▦</span><span><strong>Facilities &amp; pricing</strong><small>Add venues or update prices</small></span><b>→</b></button>
      <button class="quick-link" data-page="owner-availability"><span>◷</span><span><strong>Availability calendar</strong><small>Set hours and blocked slots</small></span><b>→</b></button>
      <button class="quick-link" data-page="owner-bookings"><span>▤</span><span><strong>Reservations</strong><small>Review upcoming bookings</small></span><b>→</b></button>
      <button class="quick-link" data-page="owner-analytics"><span>↗</span><span><strong>Analytics</strong><small>View performance</small></span><b>→</b></button>
    </div>
  </div>
</section>
`);
