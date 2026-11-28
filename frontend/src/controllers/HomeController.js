import views from "../views/IndexViews";

export default class HomeController
{
  constructor()
  {
  }

  init()
  {
    views.setupView("home");
    this.test();
    this.NavbarEventBinding();
  }

  test()
  {
    const sidebar = document.querySelector("#sidebar");
    const toggle = document.getElementById("sidebar-toggle");

    if (!sidebar || !toggle)
      return;

    const expandedItems = sidebar.querySelectorAll(".sidebar-expanded");
    const collapsedItems = sidebar.querySelectorAll(".sidebar-collapsed");

    toggle.addEventListener("click", () => {
      const isExpanded = sidebar.classList.contains("w-100");

      sidebar.classList.toggle("w-100", !isExpanded);
      sidebar.classList.toggle("w-16", isExpanded);

      expandedItems.forEach(item => {
        item.classList.toggle("hidden", isExpanded);
      });

      collapsedItems.forEach(item => {
        item.classList.toggle("hidden", !isExpanded);
      });

      sidebar.querySelectorAll("a").forEach(link => {
        link.classList.toggle("justify-center", isExpanded);
        link.classList.toggle("px-4", !isExpanded);
      });
    });
  }
  
  NavbarEventBinding() {
    const toggle = document.getElementById("profile-menu-toggle");
    const menu = document.getElementById("profile-menu");

    if (!toggle || !menu)
      return;

    toggle.addEventListener("click", (event) => {
      event.stopPropagation();
      menu.classList.toggle("hidden");
    });

    document.addEventListener("click", (event) => {
      if (!menu.contains(event.target) && !toggle.contains(event.target))
        menu.classList.add("hidden");
    });
}

}
