<?php
session_start();
include 'db.php'; // database connection

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

if (isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);

    // Image Upload
    $image_name = $_FILES['category_image']['name'];
    $image_tmp = $_FILES['category_image']['tmp_name'];
    $upload_dir = "uploads/categories/";

    // Folder create if not exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Unique name for image
    $new_image_name = time() . "_" . basename($image_name);
    move_uploaded_file($image_tmp, $upload_dir . $new_image_name);

    // Insert into DB
    $query = "INSERT INTO categories (category_name, image) VALUES ('$category_name', '$new_image_name')";
    mysqli_query($conn, $query);

    header("Location: category.php"); // Refresh
    exit;
}


// Add Category
if(isset($_POST['add_category'])){
    $name = $_POST['category_name'];
    mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$name')");
    header("Location: category.php");
    exit();
}

// Delete Category
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id=$id");
    header("Location: category.php");
    exit();
}

// Edit Category
if (isset($_POST['edit_category'])) {
    $category_id = intval($_POST['category_id']);
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);

    // Base update query
    $update_sql = "UPDATE categories SET category_name='$category_name'";

    // Check agar nayi image upload ki gayi hai
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $image_name = $_FILES['category_image']['name'];
        $image_tmp = $_FILES['category_image']['tmp_name'];
        $upload_dir = "uploads/categories/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $new_image_name = time() . "_" . basename($image_name);
        $target_path = $upload_dir . $new_image_name;

        if (move_uploaded_file($image_tmp, $target_path)) {
            // Purani image delete karo (agar hai)
            $old_image_q = mysqli_query($conn, "SELECT image FROM categories WHERE id=$category_id");
            if ($old_image_q && mysqli_num_rows($old_image_q) > 0) {
                $old_image = mysqli_fetch_assoc($old_image_q)['image'];
                if ($old_image && file_exists($upload_dir . $old_image)) {
                    unlink($upload_dir . $old_image);
                }
            }

            // DB me nayi image update
            $update_sql .= ", image='$new_image_name'";
        }
    }

    $update_sql .= " WHERE id=$category_id";
    mysqli_query($conn, $update_sql);

    header("Location: category.php");
    exit;
}


// Fetch all categories
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Category</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
/* Animations */
@keyframes fadeInUp {0% {opacity:0;transform:translateY(20px) scale(0.95);}100%{opacity:1;transform:translateY(0) scale(1);}}
.animate-fadeInUp{animation:fadeInUp 0.6s ease forwards;}
</style>
</head>
<body class="bg-gradient-to-r from-indigo-100 to-purple-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-gray-900 text-white shadow-lg fixed w-full z-50">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <!-- Logo -->
    <a href="admin_home.php" class="text-2xl font-bold text-indigo-400">Welcome Admin</a>

    <!-- Menu Items -->
    <ul class="flex gap-6 items-center font-medium">
      <li><a href="admin_home.php" class="hover:text-indigo-400 transition">Home</a></li>
      <li><a href="category.php" class="hover:text-indigo-400 transition">Category</a></li>
      <li><a href="product.php" class="hover:text-indigo-400 transition">Product</a></li>

      <!-- Orders Dropdown -->
      <li class="relative group">
        <button class="flex items-center gap-2 hover:text-indigo-400 transition focus:outline-none">
          Orders 
          <svg class="w-4 h-4 mt-1 transition-transform duration-300 group-hover:rotate-180" 
               fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" 
                  d="M5.23 7.21a.75.75 0 011.06-.02L10 10.67l3.71-3.48a.75.75 0 011.04 1.08l-4.25 4a.75.75 0 01-1.04 0l-4.25-4a.75.75 0 01-.02-1.06z" 
                  clip-rule="evenodd"/>
          </svg>
        </button>

        <!-- Dropdown Menu -->
        <ul class="absolute top-full left-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-lg opacity-0 group-hover:opacity-100 invisible group-hover:visible transition-all duration-300 transform scale-95 group-hover:scale-100">
          <li>
            <a href="shipped_orders.php" class="block px-4 py-2 hover:bg-indigo-600 hover:text-white rounded-t-lg transition">
              Shipped Orders
            </a>
          </li>
          <li>
            <a href="delivered_orders.php" class="block px-4 py-2 hover:bg-indigo-600 hover:text-white rounded-b-lg transition">
              Delivered Orders
            </a>
          </li>
        </ul>
      </li>

      <!-- Logout -->
      <li>
        <a href="logout.php" class="bg-red-600 px-4 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
          Logout
        </a>
      </li>
    </ul>
  </div>
</nav>


<!-- Category Section -->
<div class="container mx-auto px-6 py-28">
  <h1 class="text-3xl font-bold mb-6 text-gray-800 animate-fadeInUp">Category Management</h1>

  <!-- Add Category Form -->
  <div class="bg-white rounded-2xl shadow-xl p-8 mb-10 animate-fadeInUp">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Add New Category</h2>
    <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6">
      <!-- Category Name -->
      <div class="relative">
        <input type="text" name="category_name" placeholder=" " required 
          class="peer w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white">
        <label class="absolute left-4 top-3 text-gray-400 text-sm peer-placeholder-shown:text-base peer-placeholder-shown:top-3 peer-focus:text-sm peer-focus:top-1 peer-focus:text-indigo-600">
          Category Name
        </label>
      </div>

      <!-- Category Image -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Category Image</label>
        <input type="file" name="category_image" accept="image/*" required 
          class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
                 file:rounded-lg file:border-0
                 file:text-sm file:font-semibold
                 file:bg-indigo-600 file:text-white
                 hover:file:bg-indigo-700"/>
      </div>

      <button type="submit" name="add_category" 
        class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl hover:scale-105 transition transform shadow-lg font-semibold">
        Add Category
      </button>
    </form>
  </div>

  <!-- Category List -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php $delay=0; while($row=mysqli_fetch_assoc($categories)): ?>
      <div class="bg-white rounded-2xl shadow-lg p-6 transform transition hover:scale-105 border-l-4 border-indigo-500 animate-fadeInUp"
           style="animation-delay:<?= $delay ?>s;">
        
        <!-- Category Image -->
        <?php if(!empty($row['image'])): ?>
          <img src="uploads/categories/<?= $row['image']; ?>" alt="<?= $row['category_name']; ?>" class="w-full h-40 object-cover rounded-xl mb-4">
        <?php else: ?>
          <img src="images/default-category.jpg" alt="Default" class="w-full h-40 object-cover rounded-xl mb-4">
        <?php endif; ?>

        <h3 class="text-xl font-bold mb-4 text-gray-700"><?= $row['category_name']; ?></h3>
        <div class="flex gap-4">
          <button onclick="openEditModal(<?= $row['id']; ?>,'<?= $row['category_name']; ?>','<?= $row['image']; ?>')"
            class="flex-1 bg-yellow-500 text-white py-2 rounded-lg shadow-md hover:bg-yellow-600 transition font-semibold">
            ✏️ Edit
          </button>
          <a href="?delete=<?= $row['id']; ?>" onclick="return confirm('Are you sure?')"
            class="flex-1 bg-red-500 text-white py-2 rounded-lg shadow-md hover:bg-red-600 transition font-semibold text-center">
            🗑️ Delete
          </a>
        </div>
      </div>
    <?php $delay+=0.1; endwhile; ?>
  </div>
</div>


<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-xl transform scale-95 opacity-0 transition-all duration-300">
    <h2 class="text-xl font-bold mb-4 text-gray-700">Edit Category</h2>
    <form method="POST" enctype="multipart/form-data">
  <input type="hidden" id="edit_category_id" name="category_id">

  <input type="text" id="edit_category_name" name="category_name" required 
    class="w-full mb-4 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">

  <div class="mb-4">
    <label class="block text-sm text-gray-600 mb-2">Current Image</label>
    <img id="edit_category_preview" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border">
  </div>

  <div class="mb-4">
    <label class="block text-sm text-gray-600 mb-2">Change Image</label>
    <input type="file" name="category_image" accept="image/*"
      class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4
             file:rounded-lg file:border-0
             file:text-sm file:font-semibold
             file:bg-indigo-600 file:text-white
             hover:file:bg-indigo-700"/>
  </div>

  <div class="flex justify-end gap-4">
    <button type="button" onclick="closeEditModal()" 
      class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
    <button type="submit" name="edit_category" 
      class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Update</button>
  </div>
</form>
  </div>
</div>

<script>
function openEditModal(id,name,image){
  const modal=document.getElementById('editModal');
  document.getElementById('edit_category_id').value=id;
  document.getElementById('edit_category_name').value=name;
  document.getElementById('edit_category_preview').src="uploads/categories/"+image;
  modal.classList.remove('hidden');
  setTimeout(()=>{
    modal.children[0].classList.remove('opacity-0','scale-95');
    modal.children[0].classList.add('opacity-100','scale-100');
  },50);
}
function closeEditModal(){
  const modal=document.getElementById('editModal');
  modal.children[0].classList.add('opacity-0','scale-95');
  modal.children[0].classList.remove('opacity-100','scale-100');
  setTimeout(()=>{modal.classList.add('hidden');},300);
}
</script>


<?php
// Total Categories
$totalCategories = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM categories"));

// Total Products
$totalProducts = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
?>

<!-- Category Stats - Upgraded -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 my-10">
  
  <!-- Total Categories -->
  <div class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-3xl shadow-2xl p-6 hover:scale-105 transition transform flex flex-col items-center justify-center animate-fadeInUp">
    <div class="text-4xl mb-3">🗂️</div>
    <h3 class="text-lg font-semibold mb-2">Total Categories</h3>
    <p class="text-2xl font-bold" id="totalCategories"><?= $totalCategories; ?></p>
  </div>

  <!-- Total Products -->
  <div class="bg-gradient-to-r from-green-400 to-teal-500 text-white rounded-3xl shadow-2xl p-6 hover:scale-105 transition transform flex flex-col items-center justify-center animate-fadeInUp">
    <div class="text-4xl mb-3">📦</div>
    <h3 class="text-lg font-semibold mb-2">Total Products</h3>
    <p class="text-2xl font-bold" id="totalProducts"><?= $totalProducts; ?></p>
  </div>

  <!-- Total Orders (Static Example, Update Later) -->
  <div class="bg-gradient-to-r from-yellow-400 to-orange-400 text-white rounded-3xl shadow-2xl p-6 hover:scale-105 transition transform flex flex-col items-center justify-center animate-fadeInUp">
    <div class="text-4xl mb-3">🛒</div>
    <h3 class="text-lg font-semibold mb-2">Total Orders</h3>
    <p class="text-2xl font-bold">120</p>
  </div>

  <!-- Pending Orders (Static Example, Update Later) -->
  <div class="bg-gradient-to-r from-pink-500 to-red-500 text-white rounded-3xl shadow-2xl p-6 hover:scale-105 transition transform flex flex-col items-center justify-center animate-fadeInUp">
    <div class="text-4xl mb-3">⏳</div>
    <h3 class="text-lg font-semibold mb-2">Pending Orders</h3>
    <p class="text-2xl font-bold">15</p>
  </div>
</div>

<!-- Counter Animation Script -->
<script>
function animateCounter(id, start, end, duration){
    let current = start;
    const increment = (end - start) / (duration / 50);
    const obj = document.getElementById(id);
    const timer = setInterval(()=>{
        current += increment;
        if(current >= end){
            obj.innerText = end;
            clearInterval(timer);
        } else {
            obj.innerText = Math.floor(current);
        }
    },50);
}

// Animate counts
animateCounter('totalCategories', 0, <?= $totalCategories; ?>, 1000);
animateCounter('totalProducts', 0, <?= $totalProducts; ?>, 1000);
</script>


</body>
</html>
