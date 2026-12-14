import Home from "../controller/Home";

class Router
{
  constructor(){
    this.route = [
      {path: "/", login: false, class: new Home()},
      {path: "/new", login: true, class: new Home()},
      {path: "/catalog", login: true, class: new Home()},
      {path: "/likes", login: true, class: new Home()},
      {path: "/setting", login: true, class: new Home()},
    ]

    this.backwardHandle();
  }

  backwardHandle()
  {
    window.addEventListener("popstate", async () => {
      const callback = await this.selecpath(window.location.pathname);

      callback.init();
    });
  }

  historyHandle(path, type)
  {
    if (type == "normal")
      history.pushState({}, "", path);
    else
      history.replaceState({}, "", path);
  }
  
  startLoading()
  {
    if (document.querySelector('#global-loading')) return;

    const loader = document.createElement('div');
    loader.id = 'global-loading';

    loader.className = `
    fixed inset-0 z-9999
    flex items-center justify-center
    bg-black/50 backdrop-blur-sm
    cursor-wait
  `;

    loader.innerHTML = `
    <div class="flex flex-col items-center gap-4">
      <div class="
        w-12 h-12
        border-4 border-white/30
        border-t-white
        rounded-full
        animate-spin
      "></div>

      <span class="text-white text-sm font-medium">
        Loading...
      </span>
    </div>
  `;

    document.body.appendChild(loader);
  }

  endLoading()
  {
    document.querySelector('#global-loading')?.remove();
  }

  async navigate(path, type="normal")
  {
    const url = new URL(path, window.location.origin);
    this.historyHandle(url.href, type);
    const callback = await this.selecpath(url.pathname);
    this.startLoading();
    if (callback !== null)
      await callback.init();
    else
      this.navigate('/');
    this.endLoading();
  }

  async authCheck()
  {
    // const response = await this.modules.Api.get("/is-auth");
    // if (!response.ok)
    //   return false;
    return true;
  }

  async selecpath(path)
  {
    for (const e of this.route){
      if (path == e.path)
      {
        if (e.auth)
          if (!await this.authCheck())
            return null;
        return e.class;
      }
    };
    return null;
  }
}

export const router = new Router();

export default router;
