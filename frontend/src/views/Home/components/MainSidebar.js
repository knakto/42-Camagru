export function MainSidebar() {
  return `
    <aside class="flex h-full w-full flex-col bg-white p-3 font-sans">

      <!-- Sidebar Header -->
      <div class="mb-10 flex items-center justify-between">
        <div class="sidebar-expanded flex items-center gap-3 px-2">
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-black text-xl font-black text-white">
            C
          </div>
          <span class="text-xl font-bold tracking-tight text-gray-900">
            Camagru
          </span>
        </div>

        <button id="sidebar-toggle"
          class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-900">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>

      <!-- Navigation -->
      <div class="flex flex-col gap-2">

        <p class="sidebar-expanded mb-3 px-4 text-xs font-bold uppercase tracking-wider text-gray-400">
          Menu
        </p>

        <a href="/home" title="Home"
          class="flex items-center gap-4 rounded-xl bg-black px-4 py-3.5 font-medium text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/>
          </svg>
          <span class="sidebar-expanded">Home</span>
        </a>

        <a href="/favorites" title="Favorites"
          class="flex items-center gap-4 rounded-xl px-4 py-3.5 font-medium text-gray-600 transition hover:bg-gray-100">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M20.8 8.8c0 4.2-8.8 10-8.8 10s-8.8-5.8-8.8-10A4.5 4.5 0 0 1 12 6.2a4.5 4.5 0 0 1 8.8 2.6z"/>
          </svg>
          <span class="sidebar-expanded">Favorites</span>
        </a>

        <a href="/profile" title="Profile"
          class="flex items-center gap-4 rounded-xl px-4 py-3.5 font-medium text-gray-600 transition hover:bg-gray-100">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <circle cx="12" cy="8" r="4"/>
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M4 21a8 8 0 0 1 16 0"/>
          </svg>
          <span class="sidebar-expanded">Profile</span>
        </a>

      </div>

      <!-- Bottom User Info -->
      <div class="mt-auto border-t border-gray-100 pt-5">
        <div class="flex items-center gap-3">
          <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-200 font-bold text-gray-600">
            K
          </div>

          <div class="sidebar-expanded min-w-0 flex-1">
            <p class="truncate text-sm font-semibold text-gray-900">Kasichon</p>
            <p class="truncate text-xs text-gray-400">@knakto</p>
          </div>
        </div>
      </div>

    </aside>
  `;
}
