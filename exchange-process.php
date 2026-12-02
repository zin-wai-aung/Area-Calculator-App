<?php

// print_r($_POST);

$amount = $_POST["amount"];

$from_currency_arr = explode("-", $_POST["from_currency"]);
$from_currency_name = $from_currency_arr[0];
$from_currency_rate = str_replace(',', '', $from_currency_arr[1]);

$to_currency_arr = explode("-", $_POST["to_currency"]);
$to_currency_name = $to_currency_arr[0];
$to_currency_rate = str_replace(',', '', $to_currency_arr[1]);

$mmk = $amount * $from_currency_rate;

$to = $mmk / $to_currency_rate;

// echo $to;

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
      <a class="flex items-center text-sm text-muted-foreground-1 hover:text-primary-focus focus:outline-hidden focus:text-primary-focus" href="/exchange.php">
        Exchange Calculator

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

  <p class="text-5xl text-center my-10">
    <?= round($to, 2) ?> <?= $to_currency_name ?>
  </p>

  <div class="flex gap-3">
    <a href="/exchange.php" class="flex-grow inline-flex justify-center text-center py-3 px-4 font-medium rounded-lg bg-blue-700 text-white hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
      Calculate Again
    </a>
    <a href="/record-list.php" class="flex-grow inline-flex justify-center text-center py-3 px-4 font-medium rounded-lg bg-transparent border text-blue-700 border-blue-700 hover:bg-gray-100 focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
      All Record
    </a>
  </div>

</section>

<?php include("./template/footer.php"); ?>