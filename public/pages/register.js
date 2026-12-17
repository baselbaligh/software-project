/* PAGE: register - Register        Owner: Yassin
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-register">
  <div class="auth-layout">
    <div class="auth-art">
      <span class="eyebrow">JOIN THE COMMUNITY</span>
      <h1>More play.<br>Less planning.</h1>
      <p>Create a profile and discover your next favorite court.</p>
      <div class="auth-ball">
        ●
      </div>
    </div>
    <div class="panel auth-panel">
      <span class="eyebrow">GET STARTED</span>
      <h2>Create account</h2>
      <p class="muted">It only takes a moment.</p>
      <form id="registerForm" novalidate>
        <label class="form-label" for="registerName">
          Full name
        </label>
        <input class="form-control" id="registerName" placeholder="Your name" required>
        <label class="form-label" for="registerEmail">
          Email address
        </label>
        <input class="form-control" id="registerEmail" type="email" placeholder="you@example.com" required>
        <label class="form-label" for="registerRole">
          Account type
        </label>
        <select class="form-control" id="registerRole">
          <option value="customer">Customer (Book courts)</option>
          <option value="owner">Facility owner (Manage venues)</option>
        </select>
        <label class="form-label" for="registerPassword">
          Password
        </label>
        <input class="form-control" id="registerPassword" type="password" minlength="6" placeholder="At least 6 characters" required>
        <div class="error-message hidden" id="registerError"></div>
        <button class="btn btn-primary btn-full" id="registerSubmit" type="submit">Create account →</button>
        <p class="form-foot">Already registered?
        <button class="inline-link" type="button" data-page="login">Log in</button></p>
      </form>
    </div>
  </div>
</section>
`);
