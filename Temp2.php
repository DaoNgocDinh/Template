<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Tailwind + Bootstrap Demo 2</title>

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
  <header class="bg-white shadow">
  <div class="container mx-auto flex items-center justify-between p-5">

    <!-- LOGO / NAME -->
    <div class="flex items-center">
      <span class="text-xl font-bold text-gray-900">
        ĐÀO NGỌC ĐÌNH
      </span>
    </div>

    <!-- ADD BUTTON -->
    <button
      type="button"
      class="btn btn-primary d-flex align-items-center gap-1 px-3 py-2">
      <span class="fw-bold">+</span>
      <span>Add Item</span>
    </button>

  </div>
</header>


  <!-- MAIN CONTENT -->
  <main class="flex-grow">
  <section class="text-gray-600 body-font">
    <div class="container px-5 py-24 mx-auto">

      <!-- WRAPPER 2 CỘT -->
      <div class="flex flex-wrap -mx-4">

        <!-- ================= LEFT: CARD LIST ================= -->
        <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">

          <div class="flex flex-col text-center w-full mb-10">
            <h1 class="sm:text-3xl text-2xl font-medium title-font text-gray-900">
              Model card
            </h1>
          </div>

          <div class="flex flex-wrap -m-4">

            <!-- CARD -->
            <div class="p-4 md:w-1/2">
              <div class="flex rounded-lg h-full bg-gray-100 p-6 flex-col shadow">

                <h2 class="text-gray-900 text-lg font-medium mb-3">
                  Item 1
                </h2>

                <p class="leading-relaxed text-base mb-4">
                  Information
                </p>

                <div class="flex gap-2 mt-auto">
                  <button class="btn btn-danger btn-sm">Delete</button>
                  <button class="btn btn-success btn-sm">Edit</button>
                </div>

              </div>
            </div>
            <!-- END CARD -->

          </div>
        </div>

        <!-- ================= RIGHT: CREATE FORM ================= -->
        <div class="w-full lg:w-1/2 px-4 flex justify-center">

          <div class="w-full max-w-md bg-gray-100 rounded-lg p-8 shadow">

            <h2 class="text-gray-900 text-lg font-medium title-font mb-5">
              Create New Item
            </h2>

            <div class="mb-4">
              <label class="text-sm text-gray-600">Full Name</label>
              <input type="text"
                class="w-full bg-white rounded border border-gray-300 py-2 px-3
                       focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <div class="mb-4">
              <label class="text-sm text-gray-600">Email</label>
              <input type="email"
                class="w-full bg-white rounded border border-gray-300 py-2 px-3
                       focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500">
            </div>

            <div class="mb-4">
              <label class="text-sm text-gray-600">Combox</label>
              <select
                class="w-full rounded border border-gray-300 py-2 px-3
                       focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500">
                <option>Item 1</option>
                <option>Item 2</option>
                <option>Item 3</option>
              </select>
            </div>

            <div class="mb-4 space-x-4">
              <label>
                <input type="radio" name="plan"> Plan A
              </label>
              <label>
                <input type="radio" name="plan"> Plan B
              </label>
            </div>

            <div class="flex gap-4 mt-6">
        <button
            class="flex-1 text-white bg-indigo-500 py-2 rounded
                hover:bg-indigo-600 text-lg">
            Create
        </button>

        <button
            class="flex-1 text-gray-700 bg-gray-200 py-2 rounded
                hover:bg-gray-300 text-lg">
            Back
        </button>
        </div>

            <p class="text-xs text-gray-500 mt-3">
              Hãy nhập đầy đủ thông tin.
            </p>

          </div>
        </div>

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
