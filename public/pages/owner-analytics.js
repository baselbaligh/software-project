/* PAGE: owner-analytics - Analytics        Owner: Basel
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-owner-analytics">
  <div class="subpage-header">
    <button class="back-button" data-page="owner-dashboard">← Dashboard</button><span class="eyebrow">OWNER PORTAL</span>
  </div>
  <div class="page-title-row">
    <div>
      <h1>Performance overview</h1>
      <p class="muted">Live statistics from confirmed bookings across your facilities.</p>
    </div>
  </div>
  <div class="dashboard-stats">
    <div class="stat-card">
      <span>Bookings this month</span><strong id="analyticsBookingsMonth">&mdash;</strong><small id="analyticsChangePercent">&mdash;</small>
    </div>
    <div class="stat-card">
      <span>Occupancy</span><strong id="analyticsOccupancy">&mdash;</strong><small>Across available slots</small>
    </div>
    <div class="stat-card">
      <span>Popular sport</span><strong id="analyticsPopularSport">&mdash;</strong><small>Most booked this month</small>
    </div>
    <div class="stat-card">
      <span>Revenue</span><strong id="analyticsRevenue">&mdash;</strong><small>This month</small>
    </div>
  </div>
  <div class="analytics-grid">
    <div class="panel">
      <span class="eyebrow">BOOKINGS BY SPORT</span>
      <h2>Activity breakdown</h2>
      <div id="analyticsBySport"></div>
    </div>
    <div class="panel">
      <span class="eyebrow">NEXT STEPS</span>
      <h2>Keep your courts busy</h2>
      <p class="muted">Track bookings, revenue and your most popular sports, then adjust availability to keep your courts busy.</p>
      <button class="btn btn-primary" data-page="owner-availability">Manage availability →</button>
    </div>
  </div>
</section>
`);
