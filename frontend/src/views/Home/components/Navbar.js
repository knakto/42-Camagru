export function Navbar() {
  return `
    <nav class="relative flex items-center justify-between border-b border-gray-100 bg-white px-6 py-4">
      <!-- Left Section -->
      <div>
        <h1 class="text-lg font-bold text-gray-900">Welcome back, Kasichon</h1>
        <p class="mt-0.5 text-sm text-gray-500">
          Capture moments. Share your creativity.
        </p>
      </div>

      <!-- Profile Menu -->
      <div class="relative">
        <button
          id="profile-menu-toggle"
          type="button"
          class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-semibold text-blue-600 transition hover:ring-4 hover:ring-blue-50"
        >
          K
        </button>

        <!-- Dropdown Panel -->
        <div
          id="profile-menu"
          class="absolute right-0 top-14 z-50 hidden w-48 overflow-hidden rounded-xl border border-gray-100 bg-white py-2 shadow-lg"
        >
          <a
            href="/settings"
            class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 transition hover:bg-gray-50"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="3"/>
              <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.7 1.7-.06-.06a1.7 1.7 0 0 0-1.88-.34 1.7 1.7 0 0 0-1.03 1.56V20h-2.4v-.2a1.7 1.7 0 0 0-1.03-1.56 1.7 1.7 0 0 0-1.88.34l-.06.06-1.7-1.7.06-.06A1.7 1.7 0 0 0 8.4 15a1.7 1.7 0 0 0-1.56-1.03H6v-2.4h.84A1.7 1.7 0 0 0 8.4 10a1.7 1.7 0 0 0-.34-1.88L8 8.06l1.7-1.7.06.06a1.7 1.7 0 0 0 1.88.34A1.7 1.7 0 0 0 12.67 5.2V5h2.4v.2a1.7 1.7 0 0 0 1.03 1.56 1.7 1.7 0 0 0 1.88-.34l.06-.06 1.7 1.7-.06.06A1.7 1.7 0 0 0 19.34 10a1.7 1.7 0 0 0 1.56 1.03h.1v2.4h-.1A1.7 1.7 0 0 0 19.4 15Z"/>
            </svg>
            Settings
          </a>

          <div class="my-1 border-t border-gray-100"></div>

          <button
            type="button"
            data-action="logout"
            class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm text-red-500 transition hover:bg-red-50"
          >
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
              <path d="M16 17l5-5-5-5"/>
              <path d="M21 12H9"/>
            </svg>
            Logout
          </button>
        </div>
      </div>
    </nav>
  `;
}

