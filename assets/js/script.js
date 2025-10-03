document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".submenu-toggle").forEach(function (submenu) {
    submenu.addEventListener("click", function (e) {
      e.preventDefault();
      e.stopPropagation();
      let submenuParent = this.parentElement;
      submenuParent.classList.toggle("show");
    });
  });

  document.addEventListener("click", function (e) {
    document
      .querySelectorAll(".dropdown-submenu.show")
      .forEach(function (submenu) {
        if (!submenu.contains(e.target)) {
          submenu.classList.remove("show");
        }
      });
  });
});

/* Removed loading effect that causes fade */
