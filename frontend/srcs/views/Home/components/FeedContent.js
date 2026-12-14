export function FeedContent() {
  return `
    <section class="min-h-full w-full bg-gray-50 px-5 py-8 font-sans md:px-10">

      <div class="mx-auto max-w-5xl">

        <!-- Page Heading -->
        <div class="mb-8">
          <h2 class="text-2xl font-bold tracking-tight text-gray-900">
            Discover
          </h2>
          <p class="mt-1 text-sm text-gray-500">
            Explore what people are sharing today.
          </p>
        </div>

        <!-- Create Post -->
        <a href="/create-post"
          class="group mb-8 flex items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 transition hover:border-gray-300 hover:shadow-sm md:p-6">

          <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-black text-white transition group-hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-7 w-7" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 5v14m-7-7h14"/>
            </svg>
          </div>

          <div class="min-w-0 flex-1">
            <h3 class="text-base font-bold text-gray-900">
              Create something new
            </h3>
            <p class="mt-1 text-sm text-gray-500">
              Capture a moment and share it with everyone.
            </p>
          </div>

          <svg xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-gray-900"
            fill="none" viewBox="0 0 24 24"
            stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M5 12h14m-7-7 7 7-7 7"/>
          </svg>

        </a>

        <!-- Feed Header -->
        <div class="mb-5 flex items-center justify-between">
          <div>
            <h3 class="text-lg font-bold text-gray-900">
              Latest posts
            </h3>
            <p class="mt-1 text-xs text-gray-400">
              Moments from the community
            </p>
          </div>

          <span class="rounded-full bg-white px-3 py-1.5 text-xs font-medium text-gray-500">
            Community feed
          </span>
        </div>

        <!-- Feed -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

          <!-- Post 1 -->
          <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white">

            <div class="flex items-center gap-3 p-4">
              <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-100 font-bold text-orange-600">
                J
              </div>

              <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900">John Doe</p>
                <p class="text-xs text-gray-400">2 hours ago</p>
              </div>

              <span class="text-gray-400">•••</span>
            </div>

            <div class="flex h-64 items-center justify-center bg-gradient-to-br from-orange-200 via-amber-100 to-yellow-200">
              <span class="text-7xl">🌅</span>
            </div>

            <div class="p-5">
              <div class="mb-3 flex items-center gap-4">
                <span class="text-xl text-gray-600">♡</span>
                <span class="text-xl text-gray-600">♧</span>
              </div>

              <p class="text-sm font-semibold text-gray-900">
                128 likes
              </p>

              <p class="mt-2 text-sm text-gray-600">
                <span class="font-semibold text-gray-900">John Doe</span>
                Beautiful sunset today!
              </p>

              <p class="mt-3 text-xs text-gray-400">
                View all 24 comments
              </p>
            </div>

          </article>

          <!-- Post 2 -->
          <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white">

            <div class="flex items-center gap-3 p-4">
              <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-600">
                S
              </div>

              <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-gray-900">Sarah Smith</p>
                <p class="text-xs text-gray-400">5 hours ago</p>
              </div>

              <span class="text-gray-400">•••</span>
            </div>

            <div class="flex h-64 items-center justify-center bg-gradient-to-br from-blue-200 via-cyan-100 to-teal-200">
              <span class="text-7xl">🏞️</span>
            </div>

            <div class="p-5">
              <div class="mb-3 flex items-center gap-4">
                <span class="text-xl text-gray-600">♡</span>
                <span class="text-xl text-gray-600">♧</span>
              </div>

              <p class="text-sm font-semibold text-gray-900">
                86 likes
              </p>

              <p class="mt-2 text-sm text-gray-600">
                <span class="font-semibold text-gray-900">Sarah Smith</span>
                Nature is the best therapy.
              </p>

              <p class="mt-3 text-xs text-gray-400">
                View all 12 comments
              </p>
            </div>

          </article>

        </div>

      </div>
    </section>
  `;
}
