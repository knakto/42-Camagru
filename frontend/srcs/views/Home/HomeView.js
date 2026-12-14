import services from "../../services/IndexServices";
import { FeedContent } from "./components/FeedContent";
import { MainSidebar } from "./components/MainSidebar";
import { Navbar } from "./components/Navbar";

export default class HomeView
{
  constructor()
  {
  }

  home()
  {
    services.layout.setLayout('main');
    const content = document.querySelector("#content");
    const sidebar = document.querySelector("#sidebar");
    const nav = document.querySelector("#navbar");

    content.innerHTML = FeedContent();
    sidebar.innerHTML = MainSidebar();
    nav.innerHTML = Navbar();
  }
}
