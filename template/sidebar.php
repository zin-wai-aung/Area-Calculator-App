<aside
  id="app-sidebar"
  class="hs-overlay hs-overlay-open:translate-x-0
        -translate-x-full fixed top-0 start-0 z-80
        h-full w-72 bg-white border-e border-gray-200
        transition-all duration-300 transform hidden"
  role="dialog"
  tabindex="-1"
  aria-label="Main navigation">

  <div class="flex h-full flex-col">

    <!-- Sidebar Header -->
    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">

      <a href="#" class="flex items-center gap-3">

        <div class="flex size-9 items-center justify-center rounded-xl bg-blue-600 text-white font-bold">
          M
        </div>

        <span class="text-lg font-bold text-gray-900">
          My Project
        </span>

      </a>

      <!-- Close Button -->
      <button
        type="button"
        class="flex size-8 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-900"
        aria-label="Close sidebar"
        data-hs-overlay="#app-sidebar">
        <svg class="size-5" fill="none" stroke="currentColor"
          viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>

    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6">

      <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
        Main Menu
      </p>

      <div class="space-y-1">

        <!-- Area Calculator -->
        <a href="area.php"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition
      <?= basename($_SERVER['PHP_SELF']) === 'area.php'
        ? 'bg-blue-50 text-blue-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>">

          <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
              d="M4 4h16v16H4z M4 9h16 M9 4v16" />
          </svg>

          <span>Area Calculator</span>
        </a>


        <!-- Record Lists -->
        <a href="record-list.php"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition
      <?= basename($_SERVER['PHP_SELF']) === 'record-list.php'
        ? 'bg-blue-50 text-blue-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>">

          <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
              d="M8 6h13 M8 12h13 M8 18h13 M3 6h.01 M3 12h.01 M3 18h.01" />
          </svg>

          <span>Record Lists</span>
        </a>


        <!-- Exchange Calculator -->
        <a href="exchange.php"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition
      <?= basename($_SERVER['PHP_SELF']) === 'exchange.php'
        ? 'bg-blue-50 text-blue-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>">

          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-7.5-6.75h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V13.5Zm0 2.25h.008v.008H8.25v-.008Zm0 2.25h.008v.008H8.25V18Zm2.498-6.75h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V13.5Zm0 2.25h.007v.008h-.007v-.008Zm0 2.25h.007v.008h-.007V18Zm2.504-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5Zm0 2.25h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V18Zm2.498-6.75h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V13.5ZM8.25 6h7.5v2.25h-7.5V6ZM12 2.25c-1.892 0-3.758.11-5.593.322C5.307 2.7 4.5 3.65 4.5 4.757V19.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V4.757c0-1.108-.806-2.057-1.907-2.185A48.507 48.507 0 0 0 12 2.25Z" />
          </svg>


          <span>Exchange Calculator</span>
        </a>

        <!-- Gallery -->
        <a href="gallery.php"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition
      <?= basename($_SERVER['PHP_SELF']) === 'gallery.php'
        ? 'bg-blue-50 text-blue-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>">

          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
          </svg>


          <span>Gallery</span>
        </a>

        <!-- Product -->
        <a href="product.php"
          class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition
      <?= basename($_SERVER['PHP_SELF']) === 'product.php'
        ? 'bg-blue-50 text-blue-600'
        : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>">

          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z" />
          </svg>



          <span>Product</span>
        </a>

      </div>

    </nav>


  </div>

</aside>