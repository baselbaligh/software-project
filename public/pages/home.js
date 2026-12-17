/* PAGE: home - Find a court        Owner: Youssef
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page active" id="page-home">
  <div class="hero">
    <div class="hero-content">
      <span class="eyebrow"><span class="eyebrow-dot"></span> YOUR GAME STARTS HERE</span>
      <h1>Find your court.<br><em>Play your game.</em></h1>
      <p>Discover local sports facilities, compare prices, and reserve your next match in a few clicks.</p>
      <div class="hero-stats">
        <div>
          <strong>4+</strong><span>Sports</span>
        </div>
        <div>
          <strong>Easy</strong><span>Booking</span>
        </div>
        <div>
          <strong>Anytime</strong><span>Play your way</span>
        </div>
      </div>
    </div>
    <div class="hero-art">
      <div class="court court-back">
      </div>
      <div class="court court-front">
        <span class="center-circle"></span><span class="court-line"></span>
      </div>
      <div class="floating-card">
        <span class="float-icon">✓</span>
        <div>
          <strong>Your next match</strong><small>Just a few clicks away</small>
        </div>
      </div>
      <div class="ball">
      </div>
    </div>
  </div>
  <section class="content-section">
    <div class="section-heading">
      <div>
        <span class="eyebrow">PICK YOUR SPORT</span>
        <h2>What are we playing?</h2>
      </div>
      <button class="text-button" id="clearFilters">View all courts <span>↗</span></button>
    </div>
    <div class="sport-grid">
      <button class="sport-card selected" data-sport="All"><span class="sport-symbol">✦</span><strong>All sports</strong><small>Explore everything</small></button>
      <button class="sport-card" data-sport="Football"><span class="sport-symbol">⚽</span><strong>Football</strong><small>Team up and play</small></button>
      <button class="sport-card" data-sport="Padel"><span class="sport-symbol">⌁</span><strong>Padel</strong><small>Own the court</small></button>
      <button class="sport-card" data-sport="Tennis"><span class="sport-symbol">◉</span><strong>Tennis</strong><small>Serve something good</small></button>
      <button class="sport-card" data-sport="Basketball"><span class="sport-symbol">🏀</span><strong>Basketball</strong><small>Bring your A-game</small></button>
    </div>
    <div class="search-panel">
      <div class="search-field">
        <label for="searchInput">
          LOCATION OR VENUE
        </label>
        <input id="searchInput" type="text" placeholder="Search by venue name or area">
      </div>
      <div class="search-field">
        <label for="sportFilter">
          SPORT
        </label>
        <select id="sportFilter">
          <option>All</option>
          <option>Football</option>
          <option>Padel</option>
          <option>Tennis</option>
          <option>Basketball</option>
        </select>
      </div>
      <div class="search-field">
        <label for="priceFilter">
          MAX PRICE / HOUR
        </label>
        <select id="priceFilter">
          <option value="9999">Any price</option>
          <option value="250">Up to EGP 250</option>
          <option value="400">Up to EGP 400</option>
          <option value="600">Up to EGP 600</option>
        </select>
      </div>
      <button class="btn btn-primary search-button" id="searchButton">Search courts <span>→</span></button>
    </div>
    <div class="section-heading results-heading">
      <div>
        <span class="eyebrow">HANDPICKED FOR YOU</span>
        <h2>Explore facilities</h2>
      </div>
      <span class="result-count" id="resultCount">4 facilities</span>
    </div>
    <div class="facility-grid" id="facilityGrid">
    </div>
  </section>
  <section class="owner-cta">
    <div>
      <span class="eyebrow">OWN A SPORTS FACILITY?</span>
      <h2>Bring your courts to the game.</h2>
      <p>Manage your schedule, prices, and bookings in one simple place.</p>
    </div>
    <button class="btn btn-light" data-page="owner-dashboard">Explore owner portal ↗</button>
  </section>
</section>
`);
