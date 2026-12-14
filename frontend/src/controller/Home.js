import HomeModel from "../model/Home";
import api from "../services/api";
import masonry from "./Masonry";

export default class Home
{
  constructor()
  {
    this.model = new HomeModel(this);
  }

  async init()
  {
    masonry.append((await api.getGellary())?.catalog);
    await masonry.resizeTable();
    masonry.getImages();
    const profile = document.querySelector("#profile-image");
    profile.addEventListener('click', () => {
      const seen = new Set();
      const duplicates = new Set();

      document.querySelectorAll('[id]').forEach(el => {
        if (seen.has(el.id)) {
          duplicates.add(el.id);
        } else {
          seen.add(el.id);
        }
      });

      console.log('Duplicate IDs:', [...duplicates]);
    })
  }

  fillProfile({profileImage})
  {
    const profile = document.querySelector("#profile-image");

    profile.src = profileImage;
  }

}

