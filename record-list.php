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

    <li class="inline-flex items-center">
      <a class="flex items-center text-sm text-muted-foreground-1 hover:text-primary-focus focus:outline-hidden focus:text-primary-focus" href="/">
        Area Calculator

      </a>
      <svg class="shrink-0 mx-2 size-4 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="m9 18 6-6-6-6" />
      </svg>
    </li>

    <li class="inline-flex items-center text-sm font-semibold text-foreground truncate" aria-current="page">
      Record List
    </li>
  </ol>

  <hr class="border-white my-5">


  <?php

  $fileName = "saveRecord.txt";

  if (!file_exists($fileName)) {
    touch($fileName);
  }

  $fileStream = fopen($fileName, "r");

  while (!feof($fileStream)):
    $content = fgets($fileStream);
    if ($content === "\n") continue;
  ?>

    <p class="font-mono text-gray-700 bg-white mb-2 p-5 rounded-md">
      <?= $content ?>
    </p>

  <?php endwhile  ?>

</section>

<?php include("./template/footer.php"); ?>