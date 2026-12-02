<?php
if (empty($_POST["home_width"]) || empty($_POST["home_breadth"])) {
  header("Location:index.php");
  // die("need input value");
}
?>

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

<?php include("./template/footer.php"); ?>