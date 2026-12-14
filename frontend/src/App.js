import router from './services/router.js';

function init()
{
  const list = [
    {item: "#logo", route: "/"},
    {item: "#home", route: "/"},
    {item: "#new", route: "/new"},
    {item: "#catalog", route: "/catalog"},
    {item: "#likes", route: "/likes"},
    {item: "#setting", route: "/setting"},
  ];

  for (const elem of list)
  {
    const bt = document.querySelector(elem.item);
    bt.addEventListener('click', (event) => {
      event.preventDefault();
      router.navigate(elem.route);
    });
  }
}

init();

router.navigate(window.location.pathname + window.location.search + window.location.hash);
