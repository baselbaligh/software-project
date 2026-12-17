/* PAGE: login - Login        Owner: Yassin
   The HTML of this screen. addPage() (in app.js) adds it to <main>. */

addPage(`
<section class="page" id="page-login">
  <div class="auth-layout">
    <div class="auth-art">
      <span class="eyebrow">WELCOME BACK</span>
      <h1>Your next game<br>is waiting.</h1>
      <p>Sign in to keep your sports plans moving.</p>
      <div class="auth-ball">
        ●
      </div>
    </div>
    <div class="panel auth-panel">
      <span class="eyebrow">COURTLY ACCOUNT</span>
      <h2>Log in</h2>
      <p class="muted">Welcome back. Log in to manage your reservations.</p>
      <form id="loginForm" novalidate>
        <label class="form-label" for="loginEmail">
          Email address
        </label>
        <input class="form-control" id="loginEmail" type="email" placeholder="you@example.com" required>
        <label class="form-label" for="loginPassword">
          Password
        </label>
        <input class="form-control" id="loginPassword" type="password" placeholder="Enter your password" required>
        <div class="error-message hidden" id="loginError"></div>
        <button class="btn btn-primary btn-full" id="loginSubmit" type="submit">Log in →</button>
        <p class="form-foot">Don't have an account?
        <button class="inline-link" type="button" data-page="register">Create one</button></p>
      </form>
    </div>
  </div>
</section>
`);
