<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Create 1 demo</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
    crossorigin="anonymous"
  >
</head>

<section class="text-gray-600 body-font">
  <div class="container px-5 py-24 mx-auto flex justify-center items-center">

    <div class="lg:w-2/6 md:w-1/2 w-full bg-gray-100 rounded-lg p-8">
      <h2 class="text-gray-900 text-lg font-medium title-font mb-5">
        Create New Item
      </h2>

      <div class="relative mb-4">
        <label class="leading-7 text-sm text-gray-600">Full Name</label>
        <input type="text"
          class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500
                 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700
                 py-1 px-3 leading-8 transition-colors">
      </div>

      <div class="relative mb-4">
        <label class="leading-7 text-sm text-gray-600">Email</label>
        <input type="email"
          class="w-full bg-white rounded border border-gray-300 focus:border-indigo-500
                 focus:ring-2 focus:ring-indigo-200 text-base outline-none text-gray-700
                 py-1 px-3 leading-8 transition-colors">
      </div>

    <div class="relative mb-4">
            <span class="mr-3">Combox</span>
            <div class="relative">
              <select class="rounded border appearance-none border-gray-300 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 text-base pl-3 pr-10">
                <option>Item 1</option>
                <option>Item 2</option>
                <option>Item 3</option>
                <option>Item 4</option>
              </select>
            </div>
          </div>

        <div class="relative mb-4">
            <input name="plan" type="radio"> Plan A
            <input name="plan" type="radio"> Plan B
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
</section>
