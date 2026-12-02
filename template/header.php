<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Preline Sidebar Test</title>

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