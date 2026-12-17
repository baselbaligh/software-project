/* PAGE: owner-facilities - Facilities and pricing        Owner: Basel
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-owner-facilities">
  <div class="subpage-header">
    <button class="back-button" data-page="owner-dashboard">← Dashboard</button><span class="eyebrow">OWNER PORTAL</span>
  </div>
  <div class="page-title-row">
    <div>
      <h1>Facilities &amp; pricing</h1>
      <p class="muted">Add or update the details customers see.</p>
    </div>
    <button class="btn btn-primary" id="newFacilityButton">+ Add facility</button>
  </div>
  <div class="owner-management-layout">
    <div class="panel">
      <div class="panel-heading">
        <h2>Your facilities</h2>
      </div>
      <div id="manageFacilityList">
      </div>
    </div>
    <div class="panel form-panel">
      <span class="eyebrow">FACILITY DETAILS</span>
      <h2 id="facilityFormTitle">Add a facility</h2>
      <form id="facilityForm" novalidate>
        <input type="hidden" id="editFacilityId">
        <label class="form-label" for="facilityName">
          Facility name
        </label>
        <input class="form-control" id="facilityName" required placeholder="e.g. Greenfield Padel Club">
        <label class="form-label" for="facilitySport">
          Sport
        </label>
        <select class="form-control" id="facilitySport">
          <option>Football</option>
          <option>Padel</option>
          <option>Tennis</option>
          <option>Basketball</option>
        </select>
        <label class="form-label" for="facilityLocation">
          Location
        </label>
        <input class="form-control" id="facilityLocation" required placeholder="Area or city">
        <label class="form-label" for="facilityPrice">
          Price per hour (EGP)
        </label>
        <input class="form-control" id="facilityPrice" type="number" min="1" step="any" required placeholder="350">
        <label class="form-label" for="facilityAmenities">
          Amenities (comma-separated)
        </label>
        <input class="form-control" id="facilityAmenities" placeholder="Floodlights, Changing rooms, Parking">
        <label class="form-label" for="facilityDescription">
          Description
        </label>
        <textarea class="form-control" id="facilityDescription" rows="3" placeholder="Surface, lighting, seating..."></textarea>
        <div class="error-message hidden" id="facilityFormError"></div>
        <button class="btn btn-primary btn-full" id="saveFacilityBtn" type="submit">Save facility</button>
        <button class="btn btn-outline btn-full hidden" type="button" id="cancelEditFacility">Cancel edit</button>
      </form>
    </div>
  </div>
</section>
`);
