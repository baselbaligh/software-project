/* PAGE: owner-bookings - Reservations        Owner: Basel / Youssef
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-owner-bookings">
  <div class="subpage-header">
    <button class="back-button" data-page="owner-dashboard">← Dashboard</button><span class="eyebrow">OWNER PORTAL</span>
  </div>
  <div class="page-title-row">
    <div>
      <h1>Facility reservations</h1>
      <p class="muted">Review the bookings made at your facilities.</p>
    </div>
    <div class="owner-controls-row">
      <select class="form-control compact-select" id="ownerBookingFacilityFilter" aria-label="Filter by facility">
        <option value="">All facilities</option>
      </select>
      <select class="form-control compact-select" id="ownerBookingStatusFilter" aria-label="Filter by status">
        <option value="All">All statuses</option>
        <option value="Confirmed">Confirmed</option>
        <option value="Cancelled">Cancelled</option>
        <option value="Pending">Pending</option>
      </select>
    </div>
  </div>
  <div class="panel table-panel">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>REFERENCE</th>
            <th>CUSTOMER</th>
            <th>FACILITY</th>
            <th>DATE &amp; TIME</th>
            <th>PRICE</th>
            <th>STATUS</th>
          </tr>
        </thead>
        <tbody id="ownerBookingTable">
        </tbody>
      </table>
    </div>
  </div>
</section>
`);
