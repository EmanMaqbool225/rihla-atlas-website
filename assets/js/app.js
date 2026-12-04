/**
 * Rihla Atlas — Auto-Rotating 7-Slide Hero, Filters & Tour Booking Controller
 */
(function () {
  "use strict";

  const isEn = window.APP_LANG === "en";
  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  }

  // 1. Auto-Rotating 7-Slide Hero Carousel (Zero Arrows)
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const dots = Array.from(document.querySelectorAll(".line-dot"));

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4200", 10) : 4200;

  function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlideIdx = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === currentSlideIdx));
    dots.forEach((d, i) => d.classList.toggle("active", i === currentSlideIdx));
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    if (sliderTimer) clearInterval(sliderTimer);
    sliderTimer = setInterval(() => goToSlide(currentSlideIdx + 1), intervalMs);
  }

  if (slides.length > 0) {
    startAutoSlide();
    dots.forEach((dot) => {
      dot.addEventListener("click", () => {
        goToSlide(parseInt(dot.dataset.slide, 10));
        startAutoSlide();
      });
    });
  }

  // 2. Region Filter Pills
  const filterBar = document.getElementById("homeRegionFilters");
  const destGrid = document.getElementById("destinationsGrid");
  if (filterBar && destGrid) {
    filterBar.addEventListener("click", (e) => {
      const btn = e.target.closest(".reg-pill");
      if (!btn) return;
      filterBar.querySelectorAll(".reg-pill").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      const reg = btn.dataset.region;
      destGrid.querySelectorAll(".landmark-card").forEach((card) => {
        card.style.display = (reg === "all" || card.dataset.region === reg) ? "" : "none";
      });
    });
  }

  // 3. Tour Booking Form & Live Fee Calculation (book-tour.php)
  const bookingForm = document.getElementById("tourBookingForm");
  const landmarkSel = document.getElementById("bookLandmarkSelect");
  const guestsInput = document.getElementById("bookGuestsInput");
  const totalDisplay = document.getElementById("bookingTotalDisplay");

  function updateBookingTotal() {
    if (!landmarkSel || !guestsInput || !totalDisplay) return;
    const selectedOpt = landmarkSel.options[landmarkSel.selectedIndex];
    const unitPrice = parseInt(selectedOpt?.dataset.price || "150", 10);
    const guests = Math.max(1, parseInt(guestsInput.value || "1", 10));
    totalDisplay.textContent = "$" + (unitPrice * guests).toLocaleString("en-US") + " USD";
  }

  if (guestsInput) {
    guestsInput.addEventListener("input", updateBookingTotal);
  }

  if (bookingForm) {
    bookingForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(bookingForm);
      const res = await fetch("api/bookings.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "create",
          landmark_code: fd.get("landmark_code"),
          tour_date: fd.get("tour_date"),
          tour_time: fd.get("tour_time"),
          guests_count: fd.get("guests_count"),
          guide_language: fd.get("guide_language"),
          visitor_name: fd.get("visitor_name"),
          visitor_phone: fd.get("visitor_phone"),
          notes: fd.get("notes")
        })
      });
      const data = await res.json();
      if (data.success) {
        document.getElementById("ticketRefDisplay").textContent = data.booking_ref;
        document.getElementById("ticketSummaryDisplay").textContent = data.summary;
        document.getElementById("bookingTicketCard").hidden = false;
        showToast(isEn ? "Tour appointment confirmed!" : "تم تأكيد حجز موعد جولتك بنجاح!");
      } else {
        showToast(data.message || "Error");
      }
    });
  }

  // Cancel Tour Booking (my-bookings.php)
  document.querySelectorAll(".cancel-tour-btn").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const msg = isEn ? "Cancel this tour appointment?" : "هل تريد إلغاء هذا الموعد؟";
      if (!confirm(msg)) return;
      const res = await fetch("api/bookings.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "cancel", id: btn.dataset.id })
      });
      const data = await res.json();
      if (data.success) location.reload();
    });
  });

  // 4. Login Form
  const userLoginForm = document.getElementById("userLoginForm");
  if (userLoginForm) {
    userLoginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userLoginForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "my-bookings.php";
      else showToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();
