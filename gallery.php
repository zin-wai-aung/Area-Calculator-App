<?php include("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>


<section class="bg-gray-200 p-5 rounded-lg">
  <form enctype="multipart/form-data" action="./gallery-process.php" method="POST" class="w-2/3 mx-auto">
    <label for="upload" class="sr-only">Choose file</label>
    <input type="file" multiple name="upload[]" id="upload" class="block w-full bg-gray-100 border border-layer-line rounded-lg text-sm text-foreground placeholder:text-muted-foreground-1 focus:z-10 focus:outline-hidden focus:border-primary-focus focus:ring-1 focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none
    file:bg-gray-300 file:border-0
    file:me-4
    file:py-3 file:px-4">

    <button type="submit" class="w-full mt-5 text-center py-3 px-4 font-medium rounded-lg bg-blue-700 text-white hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
      Upload
    </button>
  </form>

  <hr class="my-5">
  <?php
  $photos = array_filter(scandir("photos"), fn($el) => $el != "." && $el != "..");
  ?>

  <div class=" columns-3 gap-3 mt-5">
    <?php foreach($photos as $photo) : ?>
      <img src="photos/<?= $photo ?>" alt="" class="mb-3">
    <?php endforeach ?>
  </div>

</section>

<?php include("./template/footer.php"); ?>