<?php include("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>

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

    <li class="inline-flex items-center text-sm font-semibold text-foreground truncate" aria-current="page">
      Area Calculator
    </li>
  </ol>

  <hr class="border-white my-5">

  <form action="./area.php" method="post" class="w-2/3 mx-auto p-5">

    <div class="w-full space-y-3">
      <label for="home_width" class="block mb-2 text-sm font-medium text-foreground">Home Width</label>
      <input id="home_width" name="home_width" type="number" class="py-2.5 sm:py-3 px-4 rounded-lg block w-full bg-gray-100 border-layer-line sm:text-sm text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none">
    </div>

    <div class="w-full space-y-3 my-3">
      <label for="home_breadth" class="block mb-2 text-sm font-medium text-foreground">Home Breadth</label>
      <input id="home_breadth" name="home_breadth" type="number" class="py-2.5 sm:py-3 px-4 rounded-lg block w-full bg-gray-100 border-layer-line sm:text-sm text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none">
    </div>

    <button type="submit" class="w-full text-center py-3 px-4 font-medium rounded-lg bg-blue-700 text-white hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
      Calculate
    </button>
  </form>
</section>

<?php include("./template/footer.php"); ?>