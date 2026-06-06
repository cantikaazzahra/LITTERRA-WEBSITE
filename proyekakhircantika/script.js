(function () {
  document.documentElement.classList.add("js-ready");

  const bootstrapEnhancements = [
    [".site-header", "navbar navbar-expand-lg"],
    [".brand", "navbar-brand"],
    [".nav-links", "navbar-nav"],
    [".nav-links a", "nav-link"],
    [".search-form input, .search-page-form input, .admin-search input", "form-control"],
    [".auth-card input, .profile-setup input, .review-compose-form textarea, .admin-form input, .admin-form select, .admin-form textarea", "form-control"],
    [".book-grid", "container-fluid"],
    [".book-card", "card border-0"],
    [".genre-card", "card border-0"],
    [".more-button, .top-button, .floating-top-button, .add-review-button", "btn"],
    [".auth-card button, .profile-setup button, .review-form button, .review-compose-form button", "btn"],
    [".admin-message", "alert"],
    [".admin-edit, .admin-delete, .admin-small-link, .admin-add-link", "btn"],
    [".detail-tags span", "badge rounded-pill"],
    [".review-card", "card border-0"],
    [".admin-stats article, .admin-form, .admin-confirm, .admin-review-panel, .admin-book-table, .admin-list", "card border-0"]
  ];

  bootstrapEnhancements.forEach(function (entry) {
    const selector = entry[0];
    const classNames = entry[1].split(" ");
    document.querySelectorAll(selector).forEach(function (element) {
      element.classList.add.apply(element.classList, classNames);
    });
  });

  document.querySelectorAll(".book-card > .book-card-link > img").forEach(function (image) {
    if (image.parentElement.querySelector(".book-img-wrap")) return;
    const wrap = document.createElement("span");
    wrap.className = "book-img-wrap";
    image.parentNode.insertBefore(wrap, image);
    wrap.appendChild(image);
  });

  document.querySelectorAll(".search-form").forEach(function (form) {
    if (form.querySelector(".search-icon")) return;
    const icon = document.createElement("i");
    icon.className = "bi bi-search search-icon";
    icon.setAttribute("aria-hidden", "true");
    form.insertBefore(icon, form.firstChild);
  });

  const user = JSON.parse(localStorage.getItem("litterraUser") || "null");
  const icon = document.querySelector("[data-profile-icon]");
  const categoryTitle = document.getElementById("categoryTitle");
  const signupForm = document.getElementById("signupForm");
  const loginForm = document.getElementById("loginForm");
  const reviewForm = document.getElementById("reviewForm");
  const ratingWidget = document.querySelector("[data-rating-widget]");
  const floatingTop = document.querySelector("[data-floating-top]");
  const openReview = document.querySelector("[data-open-review]");
  const reviewCompose = document.getElementById("reviewCompose");
  const composeRatingInputs = document.querySelectorAll(".rating-input input");
  const logoutLink = document.querySelector("[data-logout-link]");

  if (icon && user) {
    icon.classList.add("is-logged-in");
    icon.innerHTML = '<img src="' + user.avatar + '" alt="">';
    icon.parentElement.href = "login.php";
  }

  if (categoryTitle) {
    const params = new URLSearchParams(window.location.search);
    const genre = params.get("genre") || "fiksi";
    categoryTitle.textContent = genre.replace("-", " ").toUpperCase();
  }

  if (signupForm) {
    signupForm.addEventListener("submit", function (event) {
      if (signupForm.dataset.phpSubmit === "true" || signupForm.hasAttribute("data-php-submit")) {
        return;
      }

      event.preventDefault();
      window.location.href = "login.php";
    });
  }

  if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
      event.preventDefault();
      const formData = new FormData(loginForm);
      localStorage.setItem("litterraUser", JSON.stringify({
        username: formData.get("username"),
        avatar: formData.get("avatar")
      }));
      window.location.href = "index.html";
    });
  }

  function requireLogin(event) {
    const loginState = event.target.closest("[data-login]") || document.querySelector("[data-login]");
    if (loginState) {
      if (loginState.dataset.login === "1") {
        return true;
      }

      event.preventDefault();
      alert("Kamu harus login dulu untuk memberikan review dan rating.");
      return false;
    }

    if (localStorage.getItem("litterraUser")) {
      return true;
    }

    event.preventDefault();
    alert("Kamu harus login dulu untuk memberikan review dan rating.");
    return false;
  }

  if (reviewForm) {
    reviewForm.addEventListener("submit", function (event) {
      if (!requireLogin(event)) return;
      event.preventDefault();
      alert("Review berhasil disimpan sementara. Nanti bisa diganti dengan database.");
      reviewForm.reset();
    });
  }

  if (ratingWidget) {
    ratingWidget.addEventListener("click", function (event) {
      const button = event.target.closest("[data-rating]");
      if (!button || !requireLogin(event)) return;
      ratingWidget.querySelector("span").textContent = button.dataset.rating + ",0";
    });
  }

  if (openReview && reviewCompose) {
    openReview.addEventListener("click", function (event) {
      if (!requireLogin(event)) return;

      reviewCompose.hidden = !reviewCompose.hidden;

      if (!reviewCompose.hidden) {
        reviewCompose.scrollIntoView({ behavior: "smooth", block: "start" });
        const firstRating = reviewCompose.querySelector(".rating-input input");
        if (firstRating) firstRating.focus();
      }
    });
  }

  function updateComposeRating(selectedInput) {
    const selectedValue = Number(selectedInput.value);
    const ratingGroup = selectedInput.closest(".rating-input");

    if (!ratingGroup) return;

    ratingGroup.querySelectorAll("label").forEach(function (label) {
      const input = label.querySelector("input");
      const star = label.querySelector("span");
      const isActive = input && Number(input.value) <= selectedValue;

      if (star) {
        star.textContent = isActive ? "\u2605" : "\u2606";
        star.classList.toggle("is-active", isActive);
      }
    });
  }

  composeRatingInputs.forEach(function (input) {
    input.addEventListener("change", function () {
      updateComposeRating(input);
    });
  });

if (floatingTop) {
  function toggleFloatingTop() {
    floatingTop.classList.toggle(
      "is-visible",
      window.scrollY > 220
    );
  }

  toggleFloatingTop();

  window.addEventListener(
    "scroll",
    toggleFloatingTop,
    { passive: true }
  );

  floatingTop.addEventListener("click", function (event) {
    event.preventDefault();

    window.scrollTo({
      top: 0,
      behavior: "smooth"
    });
  });
}
}());
