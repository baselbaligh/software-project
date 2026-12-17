/* PAGE: availability - Choose a date and time        Owner: Karim
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-availability">
  <div class="subpage-header">
    <button class="back-button" data-page="detail">← Back to facility</button><span class="eyebrow">STEP 1 OF 3 · CHOOSE A TIME</span>
  </div>
  <div class="booking-layout">
    <div class="panel booking-panel">
      <span class="eyebrow">MAKE IT A MATCH</span>
      <h2 id="availabilityTitle">Choose your time</h2>
      <p class="muted">Select a date, then choose 1 to 4 back-to-back hours.</p>
      <label class="form-label" for="bookingDate">
        Booking date
      </label>
      <input class="form-control" type="date" id="bookingDate">
      <div class="slot-heading">
        <strong>Available time slots</strong><span class="muted">1 hour each · up to 4 in a row</span>
      </div>
      <div class="slot-grid" id="slotGrid">
      </div>
    </div>
    <aside class="panel summary-panel" id="availabilitySummary">
    </aside>
  </div>
</section>
`);
