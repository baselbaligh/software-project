/* ==========================================================
   ACCOUNTS, DYNAMIC MENU + MY RESERVATIONS   Owner: Yassin
   ========================================================== */

let pendingCancelId = null;

function showFormError(elId, message) {
  const el = $(elId);
  if (!el) return;
  if (!message) {
    el.textContent = "";
    el.classList.add("hidden");
    return;
  }
  el.textContent = message;
  el.classList.remove("hidden");
}

function renderTopActions(guestMenuItems) {
  const container = $("topActions");
  if (!container) return;

  if (currentUser) {
    container.innerHTML = `
      <span class="user-chip" title="${escapeHtml(currentUser.email)}">${escapeHtml(currentUser.name)}</span>
      <button class="btn btn-outline" id="logoutBtn" type="button">Log out</button>
      <button class="mobile-menu" id="mobileMenu" aria-label="Open navigation">☰</button>
    `;
    $("logoutBtn").addEventListener("click", handleLogout);
  } else {
    const loginItem = guestMenuItems.find((i) => i.page === "login") || { label: "Log in", page: "login" };
    const regItem = guestMenuItems.find((i) => i.page === "register") || { label: "Create account", page: "register" };
    container.innerHTML = `
      <button class="btn btn-quiet" data-page="${escapeHtml(loginItem.page)}" type="button">${escapeHtml(loginItem.label)}</button>
      <button class="btn btn-primary" data-page="${escapeHtml(regItem.page)}" type="button">${escapeHtml(regItem.label)}</button>
      <button class="mobile-menu" id="mobileMenu" aria-label="Open navigation">☰</button>
    `;
  }

  const mobileBtn = $("mobileMenu");
  if (mobileBtn) {
    mobileBtn.addEventListener("click", () => {
      const nav = $("mainNav");
      if (nav) nav.classList.toggle("open");
    });
  }
}

async function loadMenu() {
  const nav = $("mainNav");
  if (!nav) return;

  let menu = [];
  try {
    const res = await api.get("/api/menu");
    menu = Array.isArray(res.menu) ? res.menu : [];
  } catch (_) {
    menu = [{ label: "Find a court", page: "home", children: [] }];
  }

  const guestAuthPages = ["login", "register"];
  const navItems = menu.filter((item) => !guestAuthPages.includes(item.page));
  const guestMenuItems = menu.filter((item) => guestAuthPages.includes(item.page));

  nav.innerHTML = navItems.map((item) => {
    if (Array.isArray(item.children) && item.children.length) {
      return `
        <div class="nav-dropdown">
          <button class="nav-link" type="button" data-page="${escapeHtml(item.page)}">${escapeHtml(item.label)} ▾</button>
          <div class="nav-dropdown-menu">
            ${item.children.map((ch) =>
              `<button type="button" data-page="${escapeHtml(ch.page)}">${escapeHtml(ch.label)}</button>`
            ).join("")}
          </div>
        </div>`;
    }
    return `<button class="nav-link" type="button" data-page="${escapeHtml(item.page)}">${escapeHtml(item.label)}</button>`;
  }).join("");

  renderTopActions(guestMenuItems);
}

async function handleLogout() {
  try {
    await api.post("/api/logout", {});
  } catch (_) {
    // Clear UI state regardless
  }
  currentUser = null;
  currentBooking = null;
  pendingCancelId = null;
  await loadMenu();
  toast("You have been logged out.");
  showPage("home");
}

function openBookingsPage() {
  pendingCancelId = null;
  renderBookings();
}

function bookingAction(b) {
  if (b.status !== "Confirmed") return "—";
  const id = Number(b.id);
  if (pendingCancelId === id) {
    return `<span class="table-sub">Cancel this reservation?</span>
            <button class="table-action" type="button" data-confirm-cancel="${id}">Yes, cancel</button>
            <button class="table-action" type="button" data-keep-booking="1">Keep</button>`;
  }
  return `<button class="table-action" type="button" data-cancel-booking="${id}">Cancel</button>`;
}

async function renderBookings() {
  const body = $("bookingTableBody");
  if (!body) return;

  body.innerHTML = `<tr><td colspan="5" class="loading-state">Loading your reservations...</td></tr>`;

  try {
    const res = await api.get("/api/bookings/mine?status=" + encodeURIComponent(bookingFilter));
    const list = res.bookings || [];

    body.innerHTML = list.length ? list.map((b) => `
      <tr>
        <td><strong>${escapeHtml(b.facility)}</strong><span class="table-sub">${escapeHtml(b.sport)} · ${escapeHtml(b.reference)}</span></td>
        <td>${prettyDate(b.date)}<span class="table-sub">${bookingRange(b)} · ${hoursLabel(bookingHours(b))}</span></td>
        <td><strong>${money(b.price)}</strong><span class="table-sub">${escapeHtml(b.method)}</span></td>
        <td>${statusPill(b.status)} ${b.paymentStatus ? statusPill(b.paymentStatus) : ""}</td>
        <td>${bookingAction(b)}</td>
      </tr>`).join("") : `
      <tr><td colspan="5">
        <div class="empty-state">
          <h3>No reservations yet</h3>
          <p>Find a facility and book your first match.</p>
          <button class="btn btn-primary" data-page="home">Explore facilities</button>
        </div>
      </td></tr>`;
  } catch (err) {
    if (err.status === 401) return;
    body.innerHTML = `<tr><td colspan="5"><div class="empty-state"><p>${escapeHtml(formatApiError(err, "Unable to load reservations."))}</p></div></td></tr>`;
  }
}

document.querySelectorAll("[data-booking-filter]").forEach((tab) => {
  tab.addEventListener("click", () => {
    bookingFilter = tab.dataset.bookingFilter;
    pendingCancelId = null;
    document.querySelectorAll("[data-booking-filter]").forEach((t) => t.classList.toggle("active", t === tab));
    renderBookings();
  });
});

$("bookingTableBody").addEventListener("click", async (e) => {
  const button = e.target.closest("button");
  if (!button) return;

  if (button.dataset.cancelBooking) {
    pendingCancelId = Number(button.dataset.cancelBooking);
    renderBookings();
  } else if (button.dataset.keepBooking) {
    pendingCancelId = null;
    renderBookings();
  } else if (button.dataset.confirmCancel) {
    const id = Number(button.dataset.confirmCancel);
    button.disabled = true;
    button.textContent = "Cancelling...";
    try {
      await api.post(`/api/bookings/${encodeURIComponent(id)}/cancel`, {});
      toast("Your reservation has been cancelled.");
    } catch (err) {
      toast(formatApiError(err, "Could not cancel reservation."));
    }
    pendingCancelId = null;
    renderBookings();
  }
});

$("loginForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  showFormError("loginError", "");

  const btn = $("loginSubmit");
  btn.disabled = true;
  btn.textContent = "Logging in...";

  try {
    const res = await api.post("/api/login", {
      email: $("loginEmail").value.trim(),
      password: $("loginPassword").value
    });
    currentUser = res.user;
    await loadMenu();
    $("loginForm").reset();
    toast(`Welcome back, ${currentUser.name}!`);

    if (currentBooking && currentUser.role === "customer") {
      showPage("checkout");
    } else if (currentUser.role === "owner") {
      showPage("owner-dashboard");
    } else {
      showPage("home");
    }
  } catch (err) {
    showFormError("loginError", formatApiError(err, "Invalid email or password."));
  } finally {
    btn.disabled = false;
    btn.textContent = "Log in →";
  }
});

$("registerForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  showFormError("registerError", "");

  const btn = $("registerSubmit");
  btn.disabled = true;
  btn.textContent = "Creating account...";

  try {
    const res = await api.post("/api/register", {
      name: $("registerName").value.trim(),
      email: $("registerEmail").value.trim(),
      role: $("registerRole").value,
      password: $("registerPassword").value
    });
    currentUser = res.user;
    await loadMenu();
    $("registerForm").reset();
    toast(`Your account has been created. Welcome, ${currentUser.name}!`);

    if (currentBooking && currentUser.role === "customer") {
      showPage("checkout");
    } else if (currentUser.role === "owner") {
      showPage("owner-dashboard");
    } else {
      showPage("home");
    }
  } catch (err) {
    showFormError("registerError", formatApiError(err, "Registration failed."));
  } finally {
    btn.disabled = false;
    btn.textContent = "Create account →";
  }
});

api.onUnauthorized = () => {
  currentUser = null;
  loadMenu();
  toast("Please log in");
  showPage("login");
};

async function initApp() {
  try {
    const res = await api.get("/api/me");
    currentUser = res.user || null;
  } catch (_) {
    currentUser = null;
  }
  await loadMenu();
  renderFacilities();
}

initApp();
