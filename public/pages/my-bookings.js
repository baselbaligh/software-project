/* PAGE: my-bookings - My reservations        Owner: Yassin
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-my-bookings">
  <div class="page-title-row">
    <div>
      <span class="eyebrow">YOUR GAME PLAN</span>
      <h1>My reservations</h1>
      <p class="muted">Keep track of your upcoming matches and past bookings.</p>
    </div>
    <button class="btn btn-primary" data-page="home">+ Book a court</button>
  </div>
  <div class="filter-tabs">
    <button class="tab active" data-booking-filter="All">All reservations</button>
    <button class="tab" data-booking-filter="Upcoming">Upcoming</button>
    <button class="tab" data-booking-filter="Cancelled">Cancelled</button>
  </div>
  <div class="panel table-panel">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>FACILITY</th>
            <th>DATE &amp; TIME</th>
            <th>PRICE</th>
            <th>STATUS</th>
            <th>ACTION</th>
          </tr>
        </thead>
        <tbody id="bookingTableBody">
        </tbody>
      </table>
    </div>
  </div>
</section>
`);
