/* PAGE: confirmation - Booking confirmation        Owner: Mohamed
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-confirmation">
  <div class="confirmation-wrap panel">
    <div class="success-mark" id="confirmationMark">
      ✓
    </div>
    <span class="eyebrow">BOOKING UPDATE</span>
    <h1 id="confirmationTitle">You're all set!</h1>
    <p class="muted" id="confirmationText">Your reservation has been confirmed.</p>
    <div class="reference-box">
      <small>BOOKING REFERENCE</small><strong id="bookingReference">CR-000001</strong>
    </div>
    <div id="confirmationDetails">
    </div>
    <div class="confirmation-actions">
      <button class="btn btn-primary" data-page="my-bookings">View my reservations</button>
      <button class="btn btn-outline" data-page="home">Find another court</button>
    </div>
  </div>
</section>
`);
