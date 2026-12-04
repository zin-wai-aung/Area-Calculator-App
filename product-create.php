<?php include("./template/header.php"); ?>
<?php include("./template/sidebar.php"); ?>


<section class="bg-gray-200 p-5 rounded-lg">

  <h3 class="font-bold font-serif text-2xl">Create Product</h3>
  <hr class=" my-5">
  <form action="./product-save.php" class="w-2/3 mx-auto " method="post" enctype="multipart/form-data">

    <div class="w-full space-y-3">
      <label for="product_name" class="block mb-2 text-sm font-medium text-foreground">Product Name</label>
      <input id="product_name" name="product_name" type="text" class="py-2.5 sm:py-3 px-4 rounded-lg block w-full bg-gray-100 border-layer-line sm:text-sm text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none">
    </div>

    <div class="w-full space-y-3 my-5">
      <label for="product_price" class="block mb-2 text-sm font-medium text-foreground">Product Price</label>
      <input id="product_price" name="product_price" type="number" class="py-2.5 sm:py-3 px-4 rounded-lg block w-full bg-gray-100 border-layer-line sm:text-sm text-foreground placeholder:text-muted-foreground-1 focus:border-primary-focus focus:ring-primary-focus disabled:opacity-50 disabled:pointer-events-none">
    </div>

    <div class="w-full space-y-3">
      <label for="product_rating" class="block mb-2 text-sm font-medium text-foreground">User Rating </label>
      <!-- Select -->
      <select id="hs-fixed-position" data-hs-select='{
        "placeholder": "Select Rating ...",
        "toggleTag": "<button type=\"button\" aria-expanded=\"false\"></button>",
        "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative py-3 ps-4 pe-9 flex text-nowrap w-full cursor-pointer bg-gray-100 text-layer-foreground rounded-lg text-start text-sm hover:bg-layer-hover focus:outline-hidden focus:bg-layer-focus",
        "dropdownClasses": "mt-2 z-50 w-full max-h-72 p-1 space-y-0.5 bg-gray-100 border border-select-line rounded-lg shadow-xl overflow-hidden overflow-y-auto focus:outline-hidden [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-none [&::-webkit-scrollbar-track]:bg-scrollbar-track [&::-webkit-scrollbar-thumb]:bg-scrollbar-thumb",
        "dropdownVerticalFixedPlacement": "bottom",
        "optionClasses": "hs-selected:bg-select-item-active py-2 px-4 w-full text-sm text-select-item-foreground cursor-pointer hover:bg-select-item-hover rounded-lg focus:outline-hidden focus:bg-select-item-focus hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50",
        "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><svg class=\"shrink-0 size-3.5 text-primary\" xmlns=\"http:.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><polyline points=\"20 6 9 17 4 12\"/></svg></span></div>",
        "extraMarkup": "<div class=\"absolute top-1/2 inset-e-3 -translate-y-1/2\"><svg class=\"shrink-0 size-3.5 text-muted-foreground-1\" xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"><path d=\"m7 15 5 5 5-5\"/><path d=\"m7 9 5-5 5 5\"/></svg></div>"
        }' class="hidden" name="product_rating">

        <option value="">Rating</option>

        <?php for ($i = 1; $i <= 5; $i++): ?>
          <option value="<?= $i ?>"> <?= $i ?> </option>
        <?php endfor ?>
      </select>
      <!-- End Select -->
    </div>

    <div class="w-full space-y-3 my-5">
      <label for="product_image" class="block mb-2 text-sm font-medium text-foreground">Product Image </label>

      <label class="block">
        <span class="sr-only">Choose profile photo</span>
        <input type="file" name="product_image" class="block w-full text-sm text-muted-foreground-1 focus:outline-hidden
      file:me-4 file:py-2 file:px-4
      file:rounded-lg file:border-0
      file:text-sm file:font-semibold
      file:cursor-pointer
      file:bg-blue-700 file:text-white  hover:file:bg-primary-hover
      disabled:file:opacity-50 disabled:file:pointer-events-none">
      </label>
    </div>


    <div class=" flex justify-end mb-5">
      <button class="mt-5 inline-flex justify-center text-center py-3 px-4 font-medium rounded-lg bg-blue-700 text-white hover:bg-primary-hover focus:outline-hidden focus:bg-primary-hover disabled:opacity-50 disabled:pointer-events-none">
        Save Product
      </button>
    </div>
  </form>


</section>

<?php include("./template/footer.php"); ?>