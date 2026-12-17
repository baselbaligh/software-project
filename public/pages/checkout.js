/* PAGE: checkout - Review booking        Owner: Mohamed
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-checkout">
  <div class="subpage-header">
    <button class="back-button" data-page="availability">← Change time</button><span class="eyebrow">STEP 2 OF 3 · REVIEW</span>
  </div>
  <div class="booking-layout">
    <div class="panel booking-panel">
      <span class="eyebrow">ALMOST THERE</span>
      <h2>Review your booking</h2>
      <p class="muted">Make sure everything looks right before continuing.</p>
      <div id="checkoutDetails">
      </div>
      <div class="notice">
        <span>ⓘ</span>
        <p>You can cancel this reservation any time from My reservations.</p>
      </div>
      <button class="btn btn-primary btn-full" data-page="payment">Continue to payment →</button>
    </div>
    <aside class="panel summary-panel" id="checkoutSummary">
    </aside>
  </div>
</section>
`);
