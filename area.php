<?php
$menus = [
  ['name' => 'Overview', 'icon' => 'home', 'url' => '#overview'],
  ['name' => 'Users', 'icon' => 'users', 'url' => '#users'],
  ['name' => 'Products', 'icon' => 'package', 'url' => '#products'],
  ['name' => 'Settings', 'icon' => 'settings', 'url' => '#settings'],
];

if (empty($_POST["home_width"]) || empty($_POST["home_breadth"])) {
  header("Location:index.php");
  // die("need input value");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Area App</title>

  <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body class="min-h-screen bg-gray-100">

  <main class="max-w-[1000px] p-14 mx-auto">

    <header class="flex items-center gap-x-1 mb-6">
      <!-- Open Sidebar Button -->
      <button
        type="button"
        class="inline-flex items-center rounded-lg px-4 py-2.5 text-sm font-medium text-black transition"
        aria-haspopup="dialog"
        aria-expanded="false"
        aria-controls="app-sidebar"
        data-hs-overlay="#app-sidebar">
        <svg class="size-5" fill="none" stroke="currentColor"
          viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>

      <h1 class=" text-2xl font-bold font-serif">Backend Projects</h1>
    </header>

    <!-- Sidebar -->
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

            <?php foreach ($menus as $index => $menu): ?>

              <a
                href="<?= htmlspecialchars($menu['url']) ?>"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium transition
                            <?= $index === 0
                              ? 'bg-blue-50 text-blue-600'
                              : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' ?>">

                <?php if ($menu['icon'] === 'home'): ?>
                  <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1V10Z" />
                  </svg>
                <?php elseif ($menu['icon'] === 'users'): ?>
                  <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                  </svg>
                <?php elseif ($menu['icon'] === 'package'): ?>
                  <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8m-9 5v9" />
                  </svg>
                <?php else: ?>
                  <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-3a7.4 7.4 0 0 0-.1-1.4l1.5-1.2-1.5-2.6-1.8.7a7.7 7.7 0 0 0-2.4-1.4L14.8 4h-5.6l-.3 2.1a7.7 7.7 0 0 0-2.4 1.4l-1.8-.7-1.5 2.6 1.5 1.2a7.4 7.4 0 0 0 0 2.8l-1.5 1.2 1.5 2.6 1.8-.7a7.7 7.7 0 0 0 2.4 1.4l.3 2.1h5.6l.3-2.1a7.7 7.7 0 0 0 2.4-1.4l1.8.7 1.5-2.6-1.5-1.2a7.4 7.4 0 0 0 .1-1.4Z" />
                  </svg>
                <?php endif; ?>

                <span>
                  <?= htmlspecialchars($menu['name']) ?>
                </span>

              </a>

            <?php endforeach; ?>

          </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="border-t border-gray-100 p-4">

          <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-3">

            <div class="flex size-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-600">
              JD
            </div>

            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-gray-900">
                John Doe
              </p>
              <p class="truncate text-xs text-gray-500">
                admin@example.com
              </p>
            </div>

            <span class="size-2 rounded-full bg-green-500"></span>

          </div>

        </div>

      </div>

    </aside>

    <section class="bg-gray-200 p-5 rounded-lg">
      <ol class="flex items-center whitespace-nowrap ">
        <li class="inline-flex items-center">
          <a class="flex items-center text-sm text-muted-foreground-1 hover:text-primary-focus focus:outline-hidden focus:text-primary-focus" href="/">
            Home
          </a>
          <svg class="shrink-0 mx-2 size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </li>

        <li class="inline-flex items-center">
          <a class="flex items-center text-sm text-muted-foreground-1 hover:text-primary-focus focus:outline-hidden focus:text-primary-focus" href="/">
            Area Calculator

          </a>
          <svg class="shrink-0 mx-2 size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </li>

        <li class="inline-flex items-center text-sm font-semibold text-foreground truncate" aria-current="page">
          Calculate Result
        </li>
      </ol>

      <hr class="border-white my-5">


      <?php

      $width = $_POST["home_width"];
      $breadth = $_POST["home_breadth"];

      $area = $width * $breadth;

      $fileName = "saveRecord.txt";

      if (!file_exists($fileName)) {
        touch($fileName);
      }

      $fileStream = fopen($fileName, "a");
      fwrite($fileStream, "\n $width * $breadth = $area");
      fclose($fileStream);

      ?>

      <div class="w-2/3 mx-auto p-5">
        <p class="text-5xl text-center mb-4">
          <?= $area ?> Sqft
        </p>

        <div class="flex gap-3">
          <a href="/" class="flex-grow inline-flex justify-center text-center py-3 px-4 font-medium rounded-lg bg-blue-700 text-white hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
            Calculate Again
          </a>
          <a href="/record-list.php" class="flex-grow inline-flex justify-center text-center py-3 px-4 font-medium rounded-lg bg-transparent border text-blue-700 border-blue-700 hover:bg-gray-100 focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
            All Record
          </a>
        </div>
      </div>


    </section>
  </main>
  <!-- Preline JavaScript -->
  <script src="./node_modules/preline/dist/preline.js"></script>

</body>

</html>