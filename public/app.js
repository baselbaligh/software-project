/* ==========================================================
   COURTLY - SHARED CORE            Owner: Youssef (shared)
   Loaded after api.js. All persistent data lives in MySQL.
   Contains: UI state, helper functions, page switcher.
   ========================================================== */

const timeSlots = ["08:00", "09:00", "10:00", "11:00", "12:00", "13:00", "14:00",
                   "15:00", "16:00", "17:00", "18:00", "19:00", "20:00", "21:00"];

const maxBookingHours = 4;

const sportEmoji = { Football: "⚽", Padel: "⌁", Tennis: "◉", Basketball: "🏀" };

const bookingFlowPages = ["detail", "availability", "checkout", "payment", "confirmation"];

// In-memory UI state only (no localStorage)
let currentUser = null;
let selectedSport = "All";
let selectedFacility = null;
let selectedSlots = [];
let currentBooking = null;
let bookingFilter = "All";
let cachedFacilities = [];
let ownerFacilitiesCache = [];

// ---------- Small helpers ----------
const $ = (id) => document.getElementById(id);

function addPage(html) {
  document.querySelector("main").insertAdjacentHTML("beforeend", html);
}

function dateOffset(days) {
  const d = new Date();
  d.setDate(d.getDate() + days);
  const yyyy = d.getFullYear();
  const mm = String(d.getMonth() + 1).padStart(2, "0");
  const dd = String(d.getDate()).padStart(2, "0");
  return `${yyyy}-${mm}-${dd}`;
}

function money(amount) {
  return `EGP ${Number(amount || 0).toLocaleString("en-US")}`;
}

function prettyDate(value) {
  if (!value) return "";
  const d = new Date(value + "T00:00:00");
  if (Number.isNaN(d.getTime())) return value;
  return d.toLocaleDateString("en-GB", { weekday: "short", day: "numeric", month: "short", year: "numeric" });
}

function addHours(time, hours) {
  const h = Number(String(time || "08:00").split(":")[0]) + Number(hours || 1);
  return `${String(h).padStart(2, "0")}:00`;
}

function endTime(time) {
  return addHours(time, 1);
}

function hoursLabel(hours) {
  const h = Number(hours || 1);
  return `${h} ${h === 1 ? "hour" : "hours"}`;
}

function bookingHours(b) {
  return Number(b && b.hours) || 1;
}

function bookingRange(b) {
  return `${b.time} – ${addHours(b.time, bookingHours(b))}`;
}

function escapeHtml(text) {
  return String(text ?? "").replace(/[&<>"']/g, (m) => ({
    "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"
  }[m]));
}

function toast(message) {
  const el = $("toast");
  if (!el) return;
  el.textContent = message;
  el.classList.add("show");
  clearTimeout(window.toastTimer);
  window.toastTimer = setTimeout(() => el.classList.remove("show"), 2600);
}

function formatApiError(err, fallback = "Something went wrong.") {
  if (!err) return fallback;
  if (Array.isArray(err.errors) && err.errors.length) {
    const msgs = err.errors.map((item) => item && item.message ? item.message : String(item)).filter(Boolean);
    if (msgs.length) return msgs.join(" ");
  }
  return err.message || fallback;
}

function statusPill(status) {
  const s = String(status || "");
  const cls = s === "Confirmed" || s === "Paid" ? "status-confirmed"
    : s === "Cancelled" ? "status-cancelled"
    : s === "Pending" ? "status-pending"
    : s === "Refunded" ? "status-warning"
    : s === "Inactive" ? "status-inactive"
    : "status-info";
  return `<span class="status-pill ${cls}">${escapeHtml(s)}</span>`;
}

function facilityVisual(f) {
  return `<div class="facility-visual ${f.sport.toLowerCase()}">
    <span class="visual-tag">${escapeHtml(f.tag || "AVAILABLE")}</span>
    <span class="visual-shape"></span>
    <span class="sport-emoji">${sportEmoji[f.sport] || "✦"}</span>
  </div>`;
}

// ---------- Page switcher ----------
const pageRenderers = {
  home: () => renderFacilities(),
  detail: () => renderDetail(),
  availability: () => renderAvailability(),
  checkout: () => renderCheckout(),
  payment: () => renderPayment(),
  "my-bookings": () => openBookingsPage(),
  "owner-dashboard": () => renderOwnerDashboard(),
  "owner-facilities": () => renderManageFacilities(),
  "owner-availability": () => renderOwnerAvailability(),
  "owner-bookings": () => renderOwnerBookings(),
  "owner-analytics": () => renderOwnerAnalytics()
};

function showPage(page) {
  if (!page || !$("page-" + page)) page = "home";

  if (page === "my-bookings") {
    if (!currentUser) {
      toast("Please log in");
      page = "login";
    } else if (currentUser.role !== "customer") {
      toast("Customer account required.");
      page = "owner-dashboard";
    }
  } else if (page.startsWith("owner-")) {
    if (!currentUser) {
      toast("Please log in");
      page = "login";
    } else if (currentUser.role !== "owner") {
      toast("Owner account required.");
      page = "home";
    }
  }

  document.querySelectorAll(".page").forEach((p) => p.classList.remove("active"));
  $("page-" + page).classList.add("active");

  const activeNav = bookingFlowPages.includes(page) ? "home"
    : page.startsWith("owner-") ? "owner-dashboard"
    : page;
  document.querySelectorAll(".main-nav button[data-page]").forEach((btn) => {
    btn.classList.toggle("active", btn.dataset.page === activeNav);
  });

  const nav = $("mainNav");
  if (nav) nav.classList.remove("open");

  if (pageRenderers[page]) pageRenderers[page]();
  window.scrollTo({ top: 0, behavior: "smooth" });
}

document.addEventListener("click", (e) => {
  const navBtn = e.target.closest("[data-page]");
  if (!navBtn) return;
  e.preventDefault();
  showPage(navBtn.dataset.page);
});

document.addEventListener("DOMContentLoaded", () => {
  const mobileBtn = $("mobileMenu");
  if (mobileBtn) {
    mobileBtn.addEventListener("click", () => {
      const nav = $("mainNav");
      if (nav) nav.classList.toggle("open");
    });
  }
});
