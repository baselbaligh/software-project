/* PAGE: payment - Payment        Owner: Mohamed
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-payment">
  <div class="subpage-header">
    <button class="back-button" data-page="checkout">← Back to review</button><span class="eyebrow">STEP 3 OF 3 · PAYMENT</span>
  </div>
  <div class="booking-layout">
    <div class="panel booking-panel">
      <span class="eyebrow">SECURE CHECKOUT</span>
      <h2>Choose payment method</h2>
      <p class="muted">Choose how you would like to pay. Payments are simulated and no card details are collected.</p>
      <label class="payment-option">
        <input type="radio" name="paymentMethod" value="Card" checked><span class="payment-icon">▤</span><span><strong>Card payment</strong><small>Instant confirmation (marked Paid)</small></span><span class="radio-dot"></span>
      </label>
      <label class="payment-option">
        <input type="radio" name="paymentMethod" value="Pay at venue"><span class="payment-icon">◎</span><span><strong>Pay at venue</strong><small>Pay when you arrive (marked Unpaid)</small></span><span class="radio-dot"></span>
      </label>
      <div class="payment-note">Final price is calculated and confirmed by the server when you click Confirm booking.</div>
      <div class="pay-actions">
        <button class="btn btn-primary btn-full" id="confirmBooking" type="button">Confirm booking</button>
      </div>
      <div class="error-message hidden" id="paymentError"></div>
    </div>
    <aside class="panel summary-panel" id="paymentSummary">
    </aside>
  </div>
</section>
`);
