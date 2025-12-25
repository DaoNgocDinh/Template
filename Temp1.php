<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Tailwind + Bootstrap Demo 1</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous"
  >
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

  <!-- HEADER -->
  <header class="text-gray-600 body-font bg-white shadow">
    <div class="container mx-auto flex items-center justify-between p-5">

      <!-- <nav class="flex lg:w-2/5 flex-wrap items-center text-base md:ml-auto">
        <a class="mr-5 hover:text-gray-900 cursor-pointer">First Link</a>
        <a class="mr-5 hover:text-gray-900 cursor-pointer">Second Link</a>
        <a class="mr-5 hover:text-gray-900 cursor-pointer">Third Link</a>
        <a class="hover:text-gray-900 cursor-pointer">Fourth Link</a>
      </nav> -->

      <a class="flex order-first lg:order-none lg:w-1/5 title-font font-medium items-center text-gray-900 lg:justify-center mb-4 md:mb-0">
        <span class="ml-3 text-xl font-bold">ĐÀO NGỌC ĐÌNH</span>
      </a>

      <div class="lg:w-2/5 inline-flex lg:justify-end ml-5 lg:ml-0">
        <button type="button" class="btn btn-primary d-flex align-items-center gap-1 px-3 py-2">
          <span class="fw-bold">+</span>
          <span>Add Item</span>
        </button>
      </div>

    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="flex-grow">
    <section class="text-gray-600 body-font">
      <div class="container px-5 py-24 mx-auto">

        <div class="flex flex-col text-center w-full mb-20">
          <h1 class="sm:text-3xl text-2xl font-medium title-font text-gray-900">
            Model card
          </h1>
        </div>

        <div class="flex flex-wrap -m-4">

          <!-- CARD -->
          <div class="p-4 md:w-1/3">
            <div class="flex rounded-lg h-full bg-gray-100 p-8 flex-col shadow">

              <div class="flex items-center mb-3">
                <h2 class="text-gray-900 text-lg title-font font-medium">
                  Item 1
                </h2>
              </div>

              <div class="flex-grow">
                <p class="leading-relaxed text-base mb-4">
                  Information
                </p>

                <div class="flex gap-2">
                  <button type="button" class="btn btn-danger btn-sm">
                    Delete
                  </button>
                  <button type="button" class="btn btn-success btn-sm">
                    Edit
                  </button>
                </div>
              </div>

            </div>
          </div>
          <!-- END CARD -->

        </div>
      </div>
      
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="mt-auto text-gray-600 body-font bg-white border-t">
    <div class="container px-5 py-8 mx-auto flex items-center sm:flex-row flex-col">

      <a class="flex title-font font-medium items-center md:justify-start justify-center text-gray-900">
        <span class="ml-3 text-xl">Footer</span>
      </a>

      <p class="text-sm text-gray-500 sm:ml-4 sm:pl-4 sm:border-l-2 sm:border-gray-200 sm:py-2 sm:mt-0 mt-4">
        © Đào Ngọc Đình —
        <a class="text-gray-600 ml-1" target="_blank">
          @dinhdaongoc18@gmail.com
        </a>
      </p>

    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
