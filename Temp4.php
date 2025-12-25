<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Tailwind + Bootstrap Demo 2</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body class="min-h-screen flex flex-col bg-gray-50">

<!-- ================= HEADER ================= -->
<header class="bg-white shadow">
  <div class="container mx-auto flex items-center justify-between p-5">
    <span class="text-xl font-bold text-gray-900">
      ĐÀO NGỌC ĐÌNH
    </span>

    <button class="btn btn-primary d-flex align-items-center gap-2">
      <span class="fw-bold">+</span>
      Add Item
    </button>
  </div>
</header>

<!-- ================= MAIN ================= -->
<main class="flex-grow">
<section class="container mx-auto px-5 py-16">

  <div class="flex flex-wrap -mx-4">

    <!-- ========== LEFT: TABLE ========== -->
    <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">

      <h1 class="text-3xl font-medium text-gray-900 text-center mb-8">
        Model Dashboard
      </h1>

      <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="table-auto w-full text-left">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-4 py-3">Plan</th>
              <th class="px-4 py-3">Speed</th>
              <th class="px-4 py-3">Storage</th>
              <th class="px-4 py-3">Price</th>
              <th class="px-4 py-3 text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-t">
              <td class="px-4 py-3">Start</td>
              <td class="px-4 py-3">5 Mb/s</td>
              <td class="px-4 py-3">15 GB</td>
              <td class="px-4 py-3 font-semibold">Free</td>
              <td class="px-4 py-3">
                <div class="flex justify-center gap-2">
                  <button class="btn btn-danger btn-sm" onclick= "window.location.href=''">Delete</button>
                  <button class="btn btn-success btn-sm" onclick= "window.location.href=''">Edit</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ========== RIGHT: FORM ========== -->
    <div class="w-full lg:w-1/2 px-4 flex justify-center">
      <div class="w-full max-w-md bg-white rounded-lg p-8 shadow">

        <h2 class="text-lg font-medium text-gray-900 mb-5">
          Create New Item
        </h2>

        <div class="mb-4">
          <label class="text-sm text-gray-600">Full Name</label>
          <input type="text"
            class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="mb-4">
          <label class="text-sm text-gray-600">Email</label>
          <input type="email"
            class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-indigo-200">
        </div>

        <div class="mb-4">
          <label class="text-sm text-gray-600">Combo</label>
          <select class="w-full border rounded px-3 py-2">
            <option>Item 1</option>
            <option>Item 2</option>
            <option>Item 3</option>
          </select>
        </div>

        <div class="mb-4 flex gap-4">
          <label><input type="radio" name="plan"> Plan A</label>
          <label><input type="radio" name="plan"> Plan B</label>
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
</section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="bg-white border-t">
  <div class="container mx-auto px-5 py-6 flex justify-between text-sm text-gray-500">
    <span>Footer</span>
    <span>© Đào Ngọc Đình</span>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
