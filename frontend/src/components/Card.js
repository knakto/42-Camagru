import Popup from "./Popup";

function bindEvent(eventBind)
{
  eventBind.forEach(element => {
    element.on.addEventListener('click', (event) => {
      event.preventDefault();
      element.trigger(element.parent);
    })
  });
}

function showPopup(parent)
{
  const img = parent.querySelector('img');
  const popup = Popup(img.imageData);
  console.log(img.imageData);

  document.body.appendChild(popup);
}

function showCardMenu(parent)
{
  parent = null;
  console.log("use dot menu");
}

export default function Card({image, data})
{
  const card = document.createElement('div');
  card.className = "flex w-56 flex-col items-end";

  const imageFrame = document.createElement('div');
  imageFrame.className = 'w-56 relative bg-white group flex flex-col items-end';

  const img = document.createElement('img');
  img.imageData = data;
  img.src = image;
  img.id = data.id;
  img.className = "rounded-2xl border border-gray-300";

  const blackblur = document.createElement('div');
  blackblur.className = `absolute top-0 left-0 w-full h-full bg-linear-to-t from-black/80
  via-black/20 rounded-2xl z-10 hidden group-hover:block opacity-50`;

  const dotmenu = document.createElement('img');
  dotmenu.src = "/dot-menu.svg";
  dotmenu.width = 15;
  dotmenu.className = "m-3";

  const event = [
    {on: imageFrame, trigger: showPopup, parent: card},
    {on: dotmenu, trigger: showCardMenu, parent: card},
  ];
  bindEvent(event);

  card.replaceChildren(imageFrame, dotmenu);
  imageFrame.replaceChildren(blackblur, img);

  return card;

}

