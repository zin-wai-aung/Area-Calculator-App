<?php include("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>


<section class="bg-gray-200 p-5 rounded-lg">
  <div class=" flex justify-end mb-5">
    <a href="./product-create.php" class="mt-5 inline-flex justify-center text-center py-3 px-4 font-medium rounded-lg bg-blue-700 text-white hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
      Create Product
    </a>
  </div>
  <!-- Table -->
  <div class="min-w-full">
    <div class="overflow-x-auto [&::-webkit-scrollbar]:h-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb">
      <table class="min-w-full divide-y divide-table-line">
        <thead>
          <tr>
            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase"> Image</th>
            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Product Name</th>
            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Price</th>
            <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-muted-foreground-1 uppercase">Rating</th>
            <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-muted-foreground-1 uppercase">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php

          $productFolder = "products";

          $products = array_filter(scandir($productFolder), fn($el) => $el != "." && $el != "..");

          foreach ($products as $product):
            $data = file_get_contents($productFolder . "/" . $product);
            $obj = json_decode($data);

          ?>
            <tr class="odd:bg-layer even:bg-surface">
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-foreground">
                <img src="<?= $obj->product_photo ?>" alt="" class=" w-20 h-20 object-contain object-center rounded-xl">
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-foreground"> <?= $obj->product_name ?> </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground"> <?= $obj->product_price ?> </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-foreground">
                <div class="flex gap-1">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 <?= $i<=$obj->product_rating?'fill-yellow-500':'fill-yellow-200' ?> ">
                      <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                    </svg>
                  <?php endfor ?>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                <a href="./product-delete.php?file_name=<?= $product ?>" class="inline-flex pointer-cursor items-center gap-x-2 text-sm font-semibold rounded-lg text-primary hover:text-primary-hover focus:outline-hidden focus:text-primary-focus disabled:opacity-50 disabled:pointer-events-none">Delete</a>
              </td>
            </tr>

          <?php endforeach ?>

        </tbody>
      </table>
    </div>
  </div>
  <!-- End Table -->

</section>

<?php include("./template/footer.php"); ?>