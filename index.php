<?php
session_start();
include 'db.php'; // Database connection
?>
<?php
// Database connection already bana hua hoga upar
$result = $conn->query("SELECT COUNT(*) as total FROM products");
$row = $result->fetch_assoc();
$totalProducts = $row['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ShopEase - E-Commerce</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body
  {
    overflow-x: hidden;
  }
</style>
<style>
  @keyframes fadeInUp {0% {opacity:0;transform:translateY(30px);} 100% {opacity:1;transform:translateY(0);}}
  @keyframes fadeInLeft {0% {opacity:0;transform:translateX(-30px);} 100% {opacity:1;transform:translateX(0);}}
  @keyframes fadeInRight {0% {opacity:0;transform:translateX(30px);} 100% {opacity:1;transform:translateX(0);}}
  .animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
  .animate-fadeInLeft { animation: fadeInLeft 1s ease forwards; }
  .animate-fadeInRight { animation: fadeInRight 1s ease forwards; }
</style>
</head>
<body class="bg-gradient-to-b from-gray-50 to-gray-100 text-gray-800 scroll-smooth">

<!-- Navbar -->
<header class="bg-gradient-to-r from-indigo-600 to-purple-600 bg-opacity-90 backdrop-blur-lg sticky top-0 z-50 shadow-lg">
<div class="container mx-auto flex items-center justify-between px-6 py-4">
  <h1 class="text-2xl font-extrabold text-white tracking-wide hover:scale-110 transform transition">ShopEase</h1>
  <nav class="hidden md:flex space-x-6 font-medium">
    <a href="index.php" class="text-white relative group">Home <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-white transition-all group-hover:w-full"></span></a>
    <a href="#" class="text-white relative group">Shop <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-white transition-all group-hover:w-full"></span></a>
    <a href="#" class="text-white relative group">Deals <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-white transition-all group-hover:w-full"></span></a>
    <a href="#" class="text-white relative group">Contact <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-white transition-all group-hover:w-full"></span></a>
  </nav>
  <div class="flex items-center space-x-4">
    <button onclick="window.location.href='cart.php'" class="relative">
  🛒
  <span id="cartCount" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-2">
    <?= $_SESSION['cart_count'] ?? 0 ?>
  </span>
</button>


    <button onclick="toggleSignInPopup()" class="bg-white text-indigo-600 px-4 py-2 rounded-lg hover:bg-gray-100 hover:scale-105 transition font-semibold">Sign In</button>
  </div>
</div>
</header>

<!-- Sign In Popup -->
<div id="signin-popup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl p-8 w-96 relative animate-fadeInUp">
    <button onclick="toggleSignInPopup()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 font-bold">&times;</button>
    <h3 class="text-2xl font-bold mb-6 text-center">Sign In</h3>

    <!-- ✅ Direct PHP Submit -->
    <form action="signin.php" method="POST" class="space-y-4">
      <input type="text" name="name" placeholder="Full Name" required 
             class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">

      <input type="text" name="mobile" placeholder="Mobile Number" required 
             class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">

      <!-- ✅ Submit button with name="login" -->
      <button type="submit" name="login" 
              class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 hover:scale-105 transition font-semibold">
        Sign In
      </button>
    </form>

    <p class="text-center mt-4 text-gray-500 text-sm">Don't have an account? 
      <a href="#" onclick="switchToSignUp()" class="text-indigo-600 hover:underline cursor-pointer">Sign Up</a>
    </p>
  </div>
</div>



<!-- Sign Up Popup -->
<div id="signup-popup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl p-8 w-96 relative animate-fadeInUp">
    <button onclick="toggleSignUpPopup()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 font-bold">&times;</button>
    <h3 class="text-2xl font-bold mb-6 text-center">Sign Up</h3>
    
    <!-- form action PHP file par hoga -->
    <form action="signup.php" method="POST" class="space-y-4">
      <input type="text" name="name" placeholder="Full Name" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
      <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
      <input type="text" name="mobile" placeholder="Mobile Number" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
      
      <div class="relative">
        <input type="password" name="password" id="signup-password" placeholder="Password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
        <button type="button" class="absolute right-2 top-2" onclick="togglePassword('signup-password', this)">👁️</button>
      </div>
      
      <div class="relative">
        <input type="password" name="confirm_password" id="signup-confirm" placeholder="Confirm Password" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
        <button type="button" class="absolute right-2 top-2" onclick="togglePassword('signup-confirm', this)">👁️</button>
      </div>
      
      <input type="date" name="dob" placeholder="Date of Birth" required class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-600">
      
      <button type="submit" name="register" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 hover:scale-105 transition font-semibold">Sign Up</button>
    </form>
    
    <p class="text-center mt-4 text-gray-500 text-sm">Already have an account? 
      <a href="#" onclick="switchToSignIn()" class="text-indigo-600 hover:underline cursor-pointer">Sign In</a>
    </p>
  </div>
</div>

  <!-- Animated Hero Section -->
<section class="relative overflow-hidden bg-gradient-to-r from-purple-700 via-pink-600 to-indigo-500">
  <!-- Background floating shapes -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="circle w-48 h-48 bg-white/10 rounded-full animate-spin-slow top-10 left-10"></div>
    <div class="circle w-64 h-64 bg-pink-400/20 rounded-full animate-ping-slow bottom-20 right-20"></div>
    <div class="circle w-32 h-32 bg-indigo-400/20 rounded-full animate-spin-slow top-1/3 right-1/4"></div>
  </div>

  <div class="container mx-auto px-6 lg:px-20 py-32 flex flex-col-reverse lg:flex-row items-center relative z-10">
    <!-- Hero Text -->
    <div class="lg:w-1/2 text-center lg:text-left">
      <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 animate-slideRight">Elevate Your Style</h1>
      <p class="text-lg lg:text-xl text-white/90 mb-8 animate-slideLeft animate-delay-200">Discover the latest trends in fashion, electronics, and accessories – all in one place!</p>
      <div class="flex justify-center lg:justify-start gap-4 animate-fadeInUp animate-delay-400">
        <a href="#shop" class="bg-white text-purple-700 font-semibold px-8 py-4 rounded-lg hover:bg-purple-600 hover:text-white transform transition hover:scale-110 animate-pulseHover">
          Shop Now
        </a>
        <a href="#newsletter" class="border-2 border-white text-white px-8 py-4 rounded-lg hover:bg-white hover:text-purple-700 transform transition hover:scale-105">
          Subscribe
        </a>
      </div>
    </div>

    <!-- Hero Image -->
    <div class="lg:w-1/2 mb-12 lg:mb-0 flex justify-center lg:justify-end animate-float">
      <img src="images/hero_image.jpg" alt="Hero Image" class="w-80 lg:w-96 rounded-xl shadow-2xl hover:scale-105 transition transform">
    </div>
  </div>
</section>

<style>
/* Floating circles animations */
@keyframes spinSlow {0% { transform: rotate(0deg); }100% { transform: rotate(360deg); }}
@keyframes pingSlow {0%, 100% { transform: scale(1); opacity: 0.3; } 50% { transform: scale(1.1); opacity: 0.5; }}
.circle { position: absolute; }
.animate-spin-slow { animation: spinSlow 60s linear infinite; }
.animate-ping-slow { animation: pingSlow 8s ease-in-out infinite; }

/* Slide animations */
@keyframes slideRight {0% { opacity: 0; transform: translateX(-50px); }100% { opacity: 1; transform: translateX(0); }}
.animate-slideRight { animation: slideRight 1s ease forwards; }

@keyframes slideLeft {0% { opacity: 0; transform: translateX(50px); }100% { opacity: 1; transform: translateX(0); }}
.animate-slideLeft { animation: slideLeft 1s ease forwards; }

@keyframes fadeInUp {0% { opacity: 0; transform: translateY(20px);}100% { opacity:1; transform: translateY(0);}}
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-400 { animation-delay: 0.4s; }

/* Floating hero image */
@keyframes float {0%,100% {transform: translateY(0);}50% {transform: translateY(-10px);}}
.animate-float { animation: float 4s ease-in-out infinite; }

/* Button pulse hover */
@keyframes pulseHover {0%,100% { transform: scale(1);}50% { transform: scale(1.05);}}
.animate-pulseHover { animation: pulseHover 2s infinite ease-in-out; }
</style>


  <?php
include 'db.php';

// Fetch categories from DB
$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<!-- Categories Section -->
<section class="py-16 bg-gray-100">
  <div class="container mx-auto px-6">
    <h3 class="text-3xl font-bold text-center mb-12 animate-fadeInUp">Shop by Categories</h3>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
      <?php 
      $delay = 0; 
      while($row = mysqli_fetch_assoc($categories)): 
          $imagePath = "uploads/categories/" . $row['image']; 
      ?>
        <!-- Category Card -->
        <div class="group relative rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-3 animate-fadeInUp" style="animation-delay: <?= $delay ?>s;">
          <!-- Image -->
          <?php if (!empty($row['image']) && file_exists(__DIR__ . "/" . $imagePath)): ?>
            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($row['category_name']) ?>"
              class="w-full h-52 object-cover group-hover:scale-110 transition-transform duration-500 ease-in-out">
          <?php else: ?>
            <div class="w-full h-52 bg-gray-200 flex items-center justify-center text-gray-500 text-lg">
              No Image
            </div>
          <?php endif; ?>

          <!-- Overlay -->
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

          <!-- Content -->
          <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white px-4">
            <h4 class="text-xl font-semibold mb-3 transform translate-y-5 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
              <?= htmlspecialchars($row['category_name']) ?>
            </h4>
            <button class="px-6 py-2 bg-indigo-600 rounded-full font-medium shadow-lg opacity-0 transform translate-y-5 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500 hover:bg-indigo-700 hover:shadow-[0_0_20px_4px_rgba(99,102,241,0.7)]">
              Explore Now
            </button>
          </div>
        </div>
      <?php 
      $delay += 0.1; 
      endwhile; 
      ?>
    </div>
  </div>
</section>


  <!-- 🌟 Featured Products Section -->
<section class="py-28 bg-gradient-to-b from-gray-100 via-gray-50 to-gray-200">
  <div class="max-w-7xl mx-auto px-6 lg:px-8">
    <div class="text-center mb-20">
      <h2 class="text-5xl font-extrabold text-gray-900 mb-3 tracking-tight animate-fadeInUp">🌟 Featured Products</h2>
      <p class="text-lg text-gray-700 animate-fadeInUp delay-100">Handpicked premium picks just for you</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-12">
      <?php 
      $delay = 0;
      $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 8");
      while($p = mysqli_fetch_assoc($result)):
          $imagePath = !empty($p['image']) ? $p['image'] : "images/no-image.png";
      ?>
        <div class="relative group bg-gradient-to-br from-indigo-50 to-pink-50 shadow-2xl rounded-3xl overflow-hidden transform transition-all duration-700 hover:-translate-y-6 hover:shadow-4xl animate-fadeInUp" style="animation-delay: <?= $delay ?>s;">

          <!-- Product Image with shimmer -->
          <div class="overflow-hidden relative cursor-pointer" onclick='openQuickView(<?= json_encode($p) ?>)'>
            <?php if(!empty($p['image'])): ?>
              <img src="<?= htmlspecialchars($imagePath) ?>" alt="<?= htmlspecialchars($p['name']) ?>" 
                   class="w-full h-64 object-cover rounded-2xl transform transition duration-700 group-hover:scale-105 group-hover:rotate-3 group-hover:brightness-110">
            <?php else: ?>
              <div class="w-full h-64 bg-gray-300 flex items-center justify-center text-gray-500 font-semibold text-lg">No Image</div>
            <?php endif; ?>
            
            <!-- Hover overlay gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-pink-200/30 via-purple-100/20 to-transparent opacity-0 group-hover:opacity-90 transition duration-500 rounded-2xl"></div>

            <!-- Shimmer/Light Reflection Effect -->
            <div class="absolute -top-1/2 -left-1/2 w-64 h-64 bg-white/20 rounded-full blur-3xl opacity-0 group-hover:opacity-50 animate-shimmer"></div>
          </div>

          <!-- Product Info -->
          <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-pink-600 transition duration-300"><?= htmlspecialchars($p['name']) ?></h3>
            <p class="text-sm text-gray-600 line-clamp-2"><?= htmlspecialchars($p['description']) ?></p>
            <div class="flex items-center justify-between mt-6">
              <span class="text-2xl font-bold text-indigo-700">₹<?= number_format($p['price']) ?></span>
              <button onclick='openQuickView(<?= json_encode($p) ?>)' 
                      class="px-6 py-2 bg-indigo-700 text-white text-sm font-semibold rounded-2xl shadow-lg hover:bg-pink-600 hover:scale-105 transition duration-300">Quick View</button>
            </div>
          </div>
        </div>
      <?php 
      $delay += 0.15;
      endwhile;
      ?>
    </div>
  </div>
</section>

<!-- Tailwind Animations & Shimmer -->
<style>
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(30px) scale(0.95);}
  50% { transform: translateY(10px) scale(1.02);}
  100% { opacity: 1; transform: translateY(0) scale(1);}
}
.animate-fadeInUp { animation: fadeInUp 1s ease-out forwards; }
.delay-100 { animation-delay: 0.1s; }

/* Shimmer Animation */
@keyframes shimmerMove {
  0% { transform: translate(-100%, -50%) rotate(25deg); opacity: 0; }
  50% { opacity: 0.5; }
  100% { transform: translate(200%, -50%) rotate(25deg); opacity: 0; }
}
.animate-shimmer {
  animation: shimmerMove 2s ease-in-out infinite;
}
</style>



<!-- 🌟 Quick View Modal -->
<div id="quickViewModal" class="fixed inset-0 hidden bg-black/70 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity">
  <div class="bg-gradient-to-br from-white to-gray-50 rounded-3xl shadow-4xl max-w-4xl w-full p-8 relative transform scale-90 opacity-0 transition-all duration-500 ease-out" id="modalContent">
    
    <!-- Close Button -->
    <button onclick="closeQuickView()" class="absolute top-4 right-4 text-gray-400 hover:text-pink-600 text-3xl font-bold transition transform hover:scale-125 hover:rotate-12">
      ✖
    </button>

    <!-- Product Content -->
    <div id="modalProductContent" class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
      <!-- Product content will be injected here dynamically -->
    </div>
  </div>
</div>

<!-- Animations -->
<style>
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(30px) scale(0.95);}
  50% { transform: translateY(10px) scale(1.02);}
  100% { opacity: 1; transform: translateY(0) scale(1);}
}
.animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }
.delay-100 { animation-delay: 0.1s; }
.delay-200 { animation-delay: 0.2s; }
.delay-300 { animation-delay: 0.3s; }

/* Shadow upgrade */
.shadow-4xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); }

/* Optional shimmer effect */
@keyframes shimmer {
  0% { background-position: -500px 0; }
  100% { background-position: 500px 0; }
}
.animate-shimmer { animation: shimmer 2s infinite linear; background: linear-gradient(to right, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.2) 50%, rgba(255,255,255,0.1) 100%); background-size: 500px 100%; }
</style>


<!-- Updated Script for Premium Design -->
<script>
function openQuickView(product) {
  const modal = document.getElementById('quickViewModal');
  const modalContent = document.getElementById('modalContent');
  const productContent = document.getElementById('modalProductContent');

  let imagePath = product.image && product.image.trim() !== "" ? product.image : "images/no-image.png";

  productContent.innerHTML = `
  <!-- Left: Image -->
  <div class="relative overflow-hidden rounded-2xl shadow-xl group">
    <img src="${imagePath}" alt="${product.name}" 
         class="w-full h-96 object-cover rounded-2xl transform transition duration-700 group-hover:scale-105 group-hover:rotate-2">
    <!-- Shimmer effect -->
    <div class="absolute inset-0 bg-gradient-to-r from-white/20 via-white/10 to-white/20 opacity-0 group-hover:opacity-60 animate-pulse rounded-2xl"></div>
  </div>

  <!-- Right: Details -->
  <div class="flex flex-col justify-between">
    <div>
      <h2 class="text-4xl font-extrabold text-gray-900 mb-3 animate-fadeInUp">${product.name}</h2>
      <p class="text-gray-600 mb-4 line-clamp-5 animate-fadeInUp delay-100">${product.description || ''}</p>
      <div class="mb-4 text-3xl font-bold text-pink-600 animate-fadeInUp delay-200">₹${Number(product.price).toLocaleString()}</div>
      <div class="mb-4">
        <h4 class="font-semibold mb-1">Quantity:</h4>
        <input id="quantityInput" type="number" value="1" min="1" 
          class="w-20 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-600">
      </div>
    </div>

    <!-- Buttons -->
    <div class="flex gap-4 mt-6">
      <button onclick="addToCartFromModal(${product.id})" 
        class="bg-pink-600 text-white px-6 py-3 font-semibold rounded-2xl shadow-lg hover:bg-indigo-700 hover:scale-105 transition duration-300 animate-fadeInUp delay-300">Add to Cart</button>
      <button onclick="closeQuickView()" 
        class="px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 text-sm animate-fadeInUp delay-300">
        Close
      </button>
    </div>
  </div>
  `;

  modal.classList.remove('hidden');
  setTimeout(() => {
    modalContent.classList.remove('scale-90', 'opacity-0');
    modalContent.classList.add('scale-100', 'opacity-100');
  }, 50);
}


// Close Quick View
function closeQuickView() {
  const modal = document.getElementById('quickViewModal');
  const modalContent = document.getElementById('modalContent');
  modalContent.classList.add('scale-90', 'opacity-0');
  setTimeout(() => modal.classList.add('hidden'), 300);
}

// Add to Cart (Simple)
function addToCart(product) {
  alert(product.name + " added to cart!");
}
</script>


<script>
function addToCartFromModal(productId) {
  let quantity = document.getElementById('quantityInput').value || 1;

  fetch('add_to_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + productId + '&quantity=' + quantity
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === 'success') {
      document.getElementById('cartCount').innerText = data.cartCount;
      alert("Product added to cart!");
    }
  });
}
</script>


  <!-- stats -->
  <section class="relative overflow-hidden bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-20 animate-gradient bg-[length:400%_400%]">
  <div class="container mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 relative z-10">
    
    <div class="stats-card relative overflow-hidden rounded-2xl p-8 bg-white/10 backdrop-blur-md transition transform hover:scale-105 duration-500 text-center animate-slideUp" style="animation-delay: 0.1s">
      <h4 class="text-5xl font-bold counter float-animation hover:scale-110 hover:text-yellow-300 transition-transform duration-500" data-target="10000">0</h4>
      <p class="mt-2 text-lg font-medium">Happy Customers</p>
      <!-- Animated particle dots -->
      <span class="absolute w-2 h-2 bg-yellow-400 rounded-full top-5 left-8 animate-bounce-slow"></span>
      <span class="absolute w-2 h-2 bg-yellow-300 rounded-full bottom-4 right-10 animate-bounce-slow delay-500"></span>
    </div>

    <div class="stats-card relative overflow-hidden rounded-2xl p-8 bg-white/10 backdrop-blur-md transition transform hover:scale-105 duration-500 text-center animate-slideUp" style="animation-delay: 0.3s">
  <h4 class="text-5xl font-bold counter float-animation hover:scale-110 hover:text-yellow-300 transition-transform duration-500" data-target="<?= $totalProducts ?>">
    0
  </h4>
  <p class="mt-2 text-lg font-medium">Products</p>
  <span class="absolute w-2 h-2 bg-yellow-400 rounded-full top-3 right-5 animate-bounce-slow delay-200"></span>
  <span class="absolute w-2 h-2 bg-yellow-300 rounded-full bottom-6 left-12 animate-bounce-slow delay-700"></span>
</div>


    <div class="stats-card relative overflow-hidden rounded-2xl p-8 bg-white/10 backdrop-blur-md transition transform hover:scale-105 duration-500 text-center animate-slideUp" style="animation-delay: 0.5s">
      <h4 class="text-5xl font-bold counter float-animation hover:scale-110 hover:text-yellow-300 transition-transform duration-500" data-target="1000">0</h4>
      <p class="mt-2 text-lg font-medium">Brands</p>
      <span class="absolute w-2 h-2 bg-yellow-400 rounded-full top-10 right-10 animate-bounce-slow delay-300"></span>
    </div>

    <div class="stats-card relative overflow-hidden rounded-2xl p-8 bg-white/10 backdrop-blur-md transition transform hover:scale-105 duration-500 text-center animate-slideUp" style="animation-delay: 0.7s">
      <h4 class="text-5xl font-bold counter float-animation hover:scale-110 hover:text-yellow-300 transition-transform duration-500" data-target="24">0</h4>
      <p class="mt-2 text-lg font-medium">Support</p>
      <span class="absolute w-2 h-2 bg-yellow-400 rounded-full top-5 left-16 animate-bounce-slow delay-600"></span>
    </div>

  </div>
</section>

<style>
/* Floating Numbers */
@keyframes float { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-8px);} }
.float-animation { display:inline-block; animation: float 2s ease-in-out infinite; }

/* Gradient Animation Background */
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.animate-gradient { animation: gradientShift 15s ease infinite; }

/* Slide Up Entrance Animation */
@keyframes slideUp { 0%{opacity:0; transform:translateY(40px);} 100%{opacity:1; transform:translateY(0);} }
.animate-slideUp { animation: slideUp 0.8s ease forwards; }

/* Slow bouncing particles */
@keyframes bounceSlow { 0%,100%{transform:translateY(0);} 50%{transform:translateY(-6px);} }
.animate-bounce-slow { animation: bounceSlow 3s ease-in-out infinite; }
.delay-500 { animation-delay: 0.5s; }
.delay-700 { animation-delay: 0.7s; }
.delay-200 { animation-delay: 0.2s; }
.delay-300 { animation-delay: 0.3s; }
.delay-600 { animation-delay: 0.6s; }
</style>

<script>
// Animated counter
const counters = document.querySelectorAll('.counter');
counters.forEach(counter => {
  const updateCount = () => {
    const target = +counter.getAttribute('data-target');
    const count = +counter.innerText.replace(/,/g, '');
    const increment = target / 200;
    if (count < target) {
      counter.innerText = Math.ceil(count + increment).toLocaleString();
      setTimeout(updateCount, 15);
    } else {
      counter.innerText = target.toLocaleString();
    }
  };
  setTimeout(updateCount, parseFloat(counter.parentElement.style.animationDelay) * 1000);
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".counter");

  counters.forEach(counter => {
    const target = +counter.getAttribute("data-target");
    const speed = 50; // jitna chhota utna fast

    const updateCount = () => {
      const count = +counter.innerText;
      const increment = Math.ceil(target / 100); // smooth increment

      if (count < target) {
        counter.innerText = count + increment;
        setTimeout(updateCount, speed);
      } else {
        counter.innerText = target;
      }
    };

    updateCount();
  });
});
</script>

<!-- 🌟 New Arrivals + Flash Sale + Brands Section (Premium) -->
<section class="relative py-28 overflow-hidden">
  <!-- Parallax Gradient Background -->
  <div class="absolute inset-0 bg-gradient-to-r from-purple-400 via-pink-400 to-indigo-500 opacity-30 -z-10 parallax-bg"></div>

  <div class="max-w-7xl mx-auto px-6 lg:px-8">

    

    

    <!-- Flash Sale Banner -->
    <div class="mt-28 relative rounded-3xl overflow-hidden">
      <div class="bg-gradient-to-r from-red-500 via-pink-500 to-orange-400 p-14 flex flex-col md:flex-row items-center justify-between shadow-3xl transform transition duration-700 hover:scale-105 hover-glow">
        <div class="text-white animate-slideInLeft">
          <h3 class="text-4xl md:text-5xl font-extrabold mb-2">⚡ Flash Sale!</h3>
          <p class="text-lg md:text-xl mb-4">Hurry! Limited time offers on trending products.</p>
          <div class="flex items-center gap-4 text-2xl font-bold">
            <span id="flashDays">00</span>d :
            <span id="flashHours">00</span>h :
            <span id="flashMinutes">00</span>m :
            <span id="flashSeconds">00</span>s
          </div>
        </div>
        <a href="#"
           class="mt-6 md:mt-0 px-8 py-4 bg-white text-red-500 font-bold rounded-3xl shadow-lg hover:bg-red-50 transition duration-300 animate-pulse hover-glow">
          Shop Now
        </a>
      </div>
    </div>

    <!-- 🌟 Premium Brands Carousel -->
<section class="mt-28 relative bg-gradient-to-b from-gray-50 via-white to-gray-50 py-12 overflow-hidden">
  <h3 class="text-3xl font-extrabold text-gray-900 mb-12 text-center animate-fadeInUp">Trusted Brands</h3>

  <div class="relative w-full overflow-hidden">
    <!-- Carousel Track -->
    <div class="flex gap-10 animate-autoScroll">
      <img src="images/dslr_camera.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 1">
      <img src="images/home_items.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 2">
      <img src="images/stylish_sneakers.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 3">
      <img src="images/tablet.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 4">
      <img src="images/back_pack.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 5">
      <!-- Duplicate for seamless scrolling -->
      <img src="images/dslr_camera.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 1">
      <img src="images/home_items.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 2">
      <img src="images/stylish_sneakers.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 3">
      <img src="images/tablet.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 4">
      <img src="images/back_pack.webp" class="h-24 md:h-28 transition-transform duration-500 transform hover:scale-110 hover:rotate-3 hover:shadow-2xl hover-glow rounded-xl" alt="Brand 5">
    </div>
  </div>
</section>

<style>
/* Fade In Animation */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(20px);}
  100% { opacity: 1; transform: translateY(0);}
}
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }

/* Hover Glow */
.hover-glow:hover { box-shadow: 0 10px 30px rgba(131, 58, 180, 0.4), 0 6px 20px rgba(255, 0, 150, 0.3); }

/* Floating effect */
@keyframes float {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
img.floating { animation: float 3s ease-in-out infinite; }

/* Auto-scroll carousel */
@keyframes autoScroll {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
.animate-autoScroll {
  display: flex;
  width: calc(200% + 10px); /* doubled for seamless scroll */
  animation: autoScroll 25s linear infinite;
}
</style>

  </div>
</section>

<style>
/* Fade In Up */
@keyframes fadeInUp { 0% { opacity:0; transform:translateY(20px); } 100%{ opacity:1; transform:translateY(0);} }
.animate-fadeInUp { animation: fadeInUp 0.8s forwards; }
.delay-100 { animation-delay:0.1s; }

/* Slide In */
@keyframes slideInLeft {0% { transform: translateX(-100%); opacity:0; } 100% { transform:translateX(0); opacity:1;} }
.animate-slideInLeft { animation: slideInLeft 1s ease-out forwards; }

@keyframes slideInRight {0% { transform: translateX(100%); opacity:0; } 100% { transform:translateX(0); opacity:1;} }
.animate-slideInRight { animation: slideInRight 1s ease-out forwards; }

/* Pulse Button */
@keyframes pulseButton {0%,100%{transform:scale(1);}50%{transform:scale(1.05);} }
.animate-pulse { animation: pulseButton 1.5s ease-in-out infinite; }

/* Glow Hover */
.hover-glow:hover { box-shadow: 0 0 20px rgba(255,255,255,0.5); transition: box-shadow 0.3s ease; }

/* Sparkle Animation on Product Images */
@keyframes sparkle {
  0% {opacity:0; transform:rotate(0deg) scale(0.5);}
  50% {opacity:1; transform:rotate(15deg) scale(1);}
  100% {opacity:0; transform:rotate(30deg) scale(0.5);}
}
.animate-sparkle::after {
  content:'✨';
  position:absolute;
  top:0; left:0; right:0; bottom:0;
  text-align:center;
  font-size:2xl;
  color:white;
  opacity:0;
  animation:sparkle 2s infinite;
}

/* Floating effect for brands */
@keyframes floatBrand {
  0% { transform: translateY(0px);}
  50% { transform: translateY(-8px);}
  100% { transform: translateY(0px);}
}
.floating { animation: floatBrand 3s ease-in-out infinite; }

/* Parallax Background Scroll */
.parallax-bg { background-attachment: fixed; background-size: cover; }

/* Hide scrollbar */
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<script>
// Flash Sale Countdown
const countdownDate = new Date();
countdownDate.setHours(countdownDate.getHours() + 24);

function updateCountdown() {
  const now = new Date().getTime();
  const distance = countdownDate - now;

  const days = Math.floor(distance / (1000*60*60*24));
  const hours = Math.floor((distance % (1000*60*60*24)) / (1000*60*60));
  const minutes = Math.floor((distance % (1000*60*60)) / (1000*60));
  const seconds = Math.floor((distance % (1000*60)) / 1000);

  document.getElementById('flashDays').innerText = String(days).padStart(2,'0');
  document.getElementById('flashHours').innerText = String(hours).padStart(2,'0');
  document.getElementById('flashMinutes').innerText = String(minutes).padStart(2,'0');
  document.getElementById('flashSeconds').innerText = String(seconds).padStart(2,'0');
}
setInterval(updateCountdown,1000);
updateCountdown();
</script>


<!-- Testimonial Carousel -->
<section class="py-16 bg-gradient-to-r from-purple-50 via-purple-100 to-indigo-50 text-black relative overflow-hidden">
  <div class="container mx-auto px-6">
    <h3 class="text-3xl font-bold text-center mb-10">What Our Customers Say</h3>

    <!-- Carousel Wrapper -->
    <div class="relative w-full overflow-hidden">
      <div id="testimonialTrack" class="flex transition-transform duration-700 ease-in-out">
        <!-- Testimonial Card 1 -->
        <div class="testimonial-card flex-shrink-0 w-full md:w-1/3 px-4 opacity-0 transform translate-y-10">
          <div class="bg-white text-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-500">
            <div class="flex items-center mb-4">
              <img src="images/image1.jpg" class="rounded-full w-14 h-14 border-2 border-green-500 animate-bounceSlow mr-4">
              <div>
                <h5 class="font-semibold">John Doe</h5>
                <p class="text-gray-500 text-sm">Verified Buyer</p>
              </div>
            </div>
            <p class="mb-4">“Amazing products and fast delivery. Highly recommended!”</p>
          </div>
        </div>

        <!-- Testimonial Card 2 -->
        <div class="testimonial-card flex-shrink-0 w-full md:w-1/3 px-4 opacity-0 transform translate-y-10">
          <div class="bg-white text-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-500">
            <div class="flex items-center mb-4">
              <img src="images/image2.jpg" class="rounded-full w-14 h-14 border-2 border-yellow-500 animate-bounceSlow mr-4">
              <div>
                <h5 class="font-semibold">Bruce Lee</h5>
                <p class="text-gray-500 text-sm">Verified Buyer</p>
              </div>
            </div>
            <p class="mb-4">“The best shopping experience I’ve had online. Smooth checkout and amazing products!”</p>
          </div>
        </div>

        <!-- Testimonial Card 3 -->
        <div class="testimonial-card flex-shrink-0 w-full md:w-1/3 px-4 opacity-0 transform translate-y-10">
          <div class="bg-white text-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-500">
            <div class="flex items-center mb-4">
              <img src="images/iamge3.jpg" class="rounded-full w-14 h-14 border-2 border-purple-500 animate-bounceSlow mr-4">
              <div>
                <h5 class="font-semibold">Michael Smith</h5>
                <p class="text-gray-500 text-sm">Verified Buyer</p>
              </div>
            </div>
            <p class="mb-4">“Top-notch quality and fast delivery. Will definitely shop again!”</p>
          </div>
        </div>

        <!-- Testimonial Card 4 -->
        <div class="testimonial-card flex-shrink-0 w-full md:w-1/3 px-4 opacity-0 transform translate-y-10">
          <div class="bg-white text-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-500">
            <div class="flex items-center mb-4">
              <img src="images/image5.jpg" class="rounded-full w-14 h-14 border-2 border-pink-500 animate-bounceSlow mr-4">
              <div>
                <h5 class="font-semibold">Emily Johnson</h5>
                <p class="text-gray-500 text-sm">Verified Buyer</p>
              </div>
            </div>
            <p class="mb-4">“I love the UI of this website. Smooth navigation and excellent product descriptions.”</p>
          </div>
        </div>

        <!-- Testimonial Card 5 -->
        <div class="testimonial-card flex-shrink-0 w-full md:w-1/3 px-4 opacity-0 transform translate-y-10">
          <div class="bg-white text-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-500">
            <div class="flex items-center mb-4">
              <img src="images/image4.jpg" class="rounded-full w-14 h-14 border-2 border-indigo-500 animate-bounceSlow mr-4">
              <div>
                <h5 class="font-semibold">David Lee</h5>
                <p class="text-gray-500 text-sm">Verified Buyer</p>
              </div>
            </div>
            <p class="mb-4">“Excellent product quality and delivery speed. I’m very satisfied with my order.”</p>
          </div>
        </div>

        <!-- Testimonial Card 6 -->
        <div class="testimonial-card flex-shrink-0 w-full md:w-1/3 px-4 opacity-0 transform translate-y-10">
          <div class="bg-white text-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-500">
            <div class="flex items-center mb-4">
              <img src="images/image6.jpg" class="rounded-full w-14 h-14 border-2 border-red-500 animate-bounceSlow mr-4">
              <div>
                <h5 class="font-semibold">Sophia Brown</h5>
                <p class="text-gray-500 text-sm">Verified Buyer</p>
              </div>
            </div>
            <p class="mb-4">“Fantastic support and product variety. The checkout process is quick and smooth.”</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
const track = document.getElementById('testimonialTrack');
const cards = document.querySelectorAll('.testimonial-card');
let index = 0;

function updateCarousel() {
  const width = cards[0].offsetWidth + 16; // card width + padding
  track.style.transform = `translateX(-${index * width}px)`;

  cards.forEach((card, i) => {
    card.classList.remove('opacity-100','translate-y-0');
    card.classList.add('opacity-0','translate-y-10');
    if (i === index || i === index+1 || i === index+2) {
      card.classList.remove('opacity-0','translate-y-10');
      card.classList.add('opacity-100','translate-y-0');
    }
  });
}

// Auto-slide every 5 seconds
setInterval(() => {
  index = (index + 1) % cards.length;
  updateCarousel();
}, 5000);

// Initial display
updateCarousel();
</script>



  <!-- Newsletter Section with Glowing Input -->
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600 text-white relative overflow-hidden">
  <!-- Background floating circles -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="circle bg-white/20 rounded-full w-24 h-24 animate-spin-slow left-10 top-10"></div>
    <div class="circle bg-white/10 rounded-full w-32 h-32 animate-pulse left-2/3 top-20"></div>
    <div class="circle bg-white/15 rounded-full w-20 h-20 animate-spin-slow right-10 top-1/3"></div>
  </div>

  <div class="container mx-auto px-6 relative z-10 text-center">
    <h3 class="text-4xl font-bold mb-4 animate-fadeInUp">Join Our Newsletter</h3>
    <p class="mb-8 animate-fadeInUp animate-delay-200">Get updates on new arrivals and exclusive offers.</p>

    <form class="flex flex-col md:flex-row justify-center gap-4 animate-fadeInUp animate-delay-400">
      <!-- Glowing Input -->
      <div class="relative w-full md:w-1/3">
        <input type="email" placeholder="Enter your email"
          class="px-6 py-4 rounded-lg w-full focus:outline-none text-white placeholder-white/80 bg-white/10 transition duration-500 hover:scale-105 relative z-10"/>
        <span class="absolute inset-0 rounded-lg bg-gradient-to-r from-pink-500 via-purple-500 to-indigo-500 blur-xl opacity-50 animate-glow pointer-events-none"></span>
      </div>

      <button type="submit"
        class="bg-white text-indigo-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 hover:scale-110 transition transform animate-bounceHover">
        Subscribe
      </button>
    </form>
  </div>
</section>

<style>
/* Floating circles animations */
@keyframes spinSlow {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
.circle { position: absolute; }
.animate-spin-slow { animation: spinSlow 60s linear infinite; }

/* Bounce effect on button */
@keyframes bounceHover {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-5px); }
}
.animate-bounceHover { animation: bounceHover 2s ease-in-out infinite; }

/* Fade-in animations for text */
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-400 { animation-delay: 0.4s; }

/* Glowing input animation */
@keyframes glow {
  0%, 100% { opacity: 0.5; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.05); }
}
.animate-glow { animation: glow 2.5s ease-in-out infinite; }
</style>



  <!-- CTA Banner with Premium Animations -->
<section class="py-16 relative overflow-hidden">
  <!-- Animated Gradient Background -->
  <div class="absolute inset-0 bg-gradient-to-r from-pink-300 via-indigo-400 to-purple-300 animate-gradientBG -z-10"></div>

  <!-- Floating particles (optional) -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="w-2 h-2 bg-white/30 rounded-full absolute animate-float" style="top:10%; left:20%; animation-duration: 8s;"></div>
    <div class="w-3 h-3 bg-white/20 rounded-full absolute animate-float" style="top:70%; left:80%; animation-duration: 12s;"></div>
    <div class="w-1.5 h-1.5 bg-white/25 rounded-full absolute animate-float" style="top:50%; left:40%; animation-duration: 6s;"></div>
  </div>

  <div class="container mx-auto flex flex-col md:flex-row items-center justify-between px-6">
    <h4 class="text-3xl md:text-4xl font-extrabold text-white mb-6 md:mb-0 transform -translate-x-full animate-slideInLeft animate-bounceHeader">
      Get 20% Off Your First Order!
    </h4>
    <a href="#"
       class="px-8 py-4 rounded-lg font-semibold text-white bg-indigo-500 relative overflow-hidden group hover:text-white transform transition duration-300 hover:-translate-y-1 hover:shadow-lg">
      <span class="absolute inset-0 bg-gradient-to-r from-pink-400 via-purple-500 to-indigo-400 opacity-0 group-hover:opacity-100 transition duration-500 animate-glowBG"></span>
      <span class="relative z-10 animate-shimmerText">Sign Up Now</span>
    </a>
  </div>
</section>

<style>
/* Slide-in animation for heading */
@keyframes slideInLeft {
  0% { transform: translateX(-100%) scale(0.9); opacity: 0; }
  60% { transform: translateX(10%) scale(1.05); opacity: 1; }
  100% { transform: translateX(0) scale(1); opacity: 1; }
}
.animate-slideInLeft { animation: slideInLeft 1s ease-out forwards; }

/* Bounce effect for header */
@keyframes bounceHeader {
  0%, 20%, 50%, 80%, 100% { transform: translateX(0) translateY(0); }
  40% { transform: translateX(0) translateY(-8px); }
  60% { transform: translateX(0) translateY(-4px); }
}
.animate-bounceHeader { animation: bounceHeader 2s ease-in-out infinite; }

/* Animated gradient background (diagonal motion) */
@keyframes gradientBG {
  0% { background-position: 0% 0%; }
  50% { background-position: 100% 100%; }
  100% { background-position: 0% 0%; }
}
.animate-gradientBG { background-size: 200% 200%; animation: gradientBG 10s ease infinite; }

/* Glow hover effect on button */
@keyframes glowBG {
  0%,100% { opacity: 0.5; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.05); }
}
.animate-glowBG { animation: glowBG 2s ease-in-out infinite; }

/* Shimmer text effect for button */
@keyframes shimmerText {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}
.animate-shimmerText {
  background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0.6) 50%, rgba(255,255,255,0.2) 100%);
  background-size: 200% 100%;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: shimmerText 3s linear infinite;
}

/* Floating particles animation */
@keyframes float {
  0% { transform: translateY(0) translateX(0); opacity: 0.7; }
  50% { transform: translateY(-20px) translateX(15px); opacity: 1; }
  100% { transform: translateY(0) translateX(0); opacity: 0.7; }
}
.animate-float { animation: float linear infinite; }
</style>



<!-- Animated Footer Section with Social Icons and Staggered Entrance -->
<footer class="bg-gray-900 text-gray-300 py-16 relative overflow-hidden">
  <!-- Floating circles for animation -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="circle bg-purple-700/20 rounded-full w-32 h-32 animate-spin-slow left-10 top-10"></div>
    <div class="circle bg-indigo-600/20 rounded-full w-40 h-40 animate-ping-slow right-10 bottom-10"></div>
    <div class="circle bg-pink-500/10 rounded-full w-24 h-24 animate-spin-slow top-1/3 left-2/3"></div>
  </div>

  <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
    <!-- Brand Info -->
    <div class="animate-slideUp">
      <h5 class="text-2xl font-bold text-white mb-4 flex items-center gap-2">
        <svg class="w-6 h-6 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
        </svg>
        ShopEase
      </h5>
      <p>Your one-stop shop for fashion, electronics, and more.</p>
    </div>

    <!-- Quick Links -->
    <div class="animate-slideUp animate-delay-100">
      <h5 class="text-xl font-bold text-white mb-4">Quick Links</h5>
      <ul class="space-y-2">
        <li><a href="#" class="hover:text-white hover:translate-x-2 transition transform flex items-center gap-1">About</a></li>
        <li><a href="#" class="hover:text-white hover:translate-x-2 transition transform flex items-center gap-1">Shop</a></li>
        <li><a href="#" class="hover:text-white hover:translate-x-2 transition transform flex items-center gap-1">Contact</a></li>
      </ul>
    </div>

    <!-- Customer Service -->
    <div class="animate-slideUp animate-delay-200">
      <h5 class="text-xl font-bold text-white mb-4">Customer Service</h5>
      <ul class="space-y-2">
        <li><a href="#" class="hover:text-white hover:translate-x-2 transition transform flex items-center gap-1">FAQ</a></li>
        <li><a href="#" class="hover:text-white hover:translate-x-2 transition transform flex items-center gap-1">Shipping</a></li>
        <li><a href="#" class="hover:text-white hover:translate-x-2 transition transform flex items-center gap-1">Returns</a></li>
      </ul>
    </div>

    <!-- Follow Us with Icons -->
    <div class="animate-slideUp animate-delay-300">
      <h5 class="text-xl font-bold text-white mb-4">Follow Us</h5>
      <div class="flex gap-4">
        <!-- Facebook -->
        <a href="#" class="social-icon opacity-0 translate-y-6 hover:text-blue-500 hover:scale-125 transition transform delay-0">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M22.675 0h-21.35C.597 0 0 .597 0 1.325v21.351C0 23.403.597 24 1.325 24h11.497V14.708h-3.13v-3.62h3.13V8.412c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.464.099 2.796.143v3.24l-1.918.001c-1.504 0-1.796.715-1.796 1.763v2.313h3.587l-.467 3.619h-3.12V24h6.116c.728 0 1.325-.597 1.325-1.324V1.325C24 .597 23.403 0 22.675 0z"/>
          </svg>
        </a>
        <!-- Instagram -->
        <a href="#" class="social-icon opacity-0 translate-y-6 hover:text-pink-500 hover:scale-125 transition transform delay-150">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2.163c3.204 0 3.584.012 4.849.07 1.366.062 2.633.344 3.608 1.319.975.975 1.257 2.242 1.319 3.608.058 1.265.07 1.645.07 4.849s-.012 3.584-.07 4.849c-.062 1.366-.344 2.633-1.319 3.608-.975.975-2.242 1.257-3.608 1.319-1.265.058-1.645.07-4.849.07s-3.584-.012-4.849-.07c-1.366-.062-2.633-.344-3.608-1.319-.975-.975-1.257-2.242-1.319-3.608C2.175 15.584 2.163 15.204 2.163 12s.012-3.584.07-4.849c.062-1.366.344-2.633 1.319-3.608.975-.975 2.242-1.257 3.608-1.319C8.416 2.175 8.796 2.163 12 2.163M12 0C8.741 0 8.332.013 7.052.072 5.775.131 4.602.443 3.68 1.364 2.758 2.286 2.445 3.459 2.386 4.736 2.327 6.016 2.314 6.425 2.314 12s.013 5.984.072 7.264c.059 1.277.372 2.45 1.294 3.372.922.922 2.095 1.235 3.372 1.294 1.28.059 1.689.072 7.264.072s5.984-.013 7.264-.072c1.277-.059 2.45-.372 3.372-1.294.922-.922 1.235-2.095 1.294-3.372.059-1.28.072-1.689.072-7.264s-.013-5.984-.072-7.264c-.059-1.277-.372-2.45-1.294-3.372C21.264.443 20.091.13 18.814.072 17.534.013 17.125 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a3.999 3.999 0 110-7.998 3.999 3.999 0 010 7.998zm6.406-11.845a1.44 1.44 0 11-2.881 0 1.44 1.44 0 012.881 0z"/>
          </svg>
        </a>
        <!-- Twitter -->
        <a href="#" class="social-icon opacity-0 translate-y-6 hover:text-blue-400 hover:scale-125 transition transform delay-300">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M24 4.557a9.83 9.83 0 01-2.828.775 4.932 4.932 0 002.165-2.724 9.865 9.865 0 01-3.127 1.195 4.916 4.916 0 00-8.384 4.482A13.944 13.944 0 011.671 3.149 4.917 4.917 0 003.195 9.723a4.903 4.903 0 01-2.229-.616c-.054 2.28 1.581 4.415 3.949 4.89a4.935 4.935 0 01-2.224.084 4.919 4.919 0 004.59 3.417A9.867 9.867 0 010 19.54 13.924 13.924 0 007.548 21c9.142 0 14.307-7.721 13.995-14.646A9.935 9.935 0 0024 4.557z"/>
          </svg>
        </a>
      </div>
    </div>
  </div>

  <div class="text-center mt-12 border-t border-gray-700 pt-6 animate-slideUp animate-delay-400 relative z-10">
    <p>© 2025 ShopEase. All Rights Reserved. Developed By Rudra Das.</p>
  </div>
</footer>

<style>
/* Floating circles animations */
@keyframes spinSlow {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
@keyframes pingSlow {
  0%, 100% { transform: scale(1); opacity: 0.3; }
  50% { transform: scale(1.1); opacity: 0.5; }
}
.circle { position: absolute; }
.animate-spin-slow { animation: spinSlow 60s linear infinite; }
.animate-ping-slow { animation: pingSlow 8s ease-in-out infinite; }

/* Slide-up animation for columns */
@keyframes slideUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-slideUp { animation: slideUp 1s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-300 { animation-delay: 0.3s; }
.animate-delay-400 { animation-delay: 0.4s; }

/* Social icon entrance animation */
.social-icon { animation: popIn 0.6s forwards; }
.social-icon.delay-0 { animation-delay: 0s; }
.social-icon.delay-150 { animation-delay: 0.15s; }
.social-icon.delay-300 { animation-delay: 0.3s; }
@keyframes popIn {
  0% { opacity: 0; transform: translateY(20px) scale(0.8); }
  100% { opacity: 1; transform: translateY(0) scale(1); }
}
</style>



<!-- Aapka pehle wala Tailwind HTML content yahi paste kar sakte hain -->

<script>
// Popup Functions
function toggleSignInPopup(){ document.getElementById('signin-popup').classList.toggle('hidden'); }
function toggleSignUpPopup(){ document.getElementById('signup-popup').classList.toggle('hidden'); }
function switchToSignUp(){ toggleSignInPopup(); toggleSignUpPopup(); }
function switchToSignIn(){ toggleSignUpPopup(); toggleSignInPopup(); }

// Toggle Password Visibility
function togglePassword(inputId, btn){
  const input = document.getElementById(inputId);
  if(input.type === "password"){ input.type="text"; btn.textContent="🙈"; } 
  else{ input.type="password"; btn.textContent="👁️"; }
}

// AJAX Sign Up
function handleSignUp(event){
  event.preventDefault();
  const form = document.getElementById('signup-form');
  const formData = new FormData(form);

  fetch('signup.php',{ method:'POST', body:formData })
  .then(res=>res.json())
  .then(data=>{
    alert(data.message);
    if(data.status==='success'){ switchToSignIn(); form.reset(); }
  });
}

// AJAX Sign In
function handleSignIn(event){
  event.preventDefault();
  const form = document.getElementById('signin-form');
  const formData = new FormData(form);

  fetch('signin.php',{ method:'POST', body:formData })
  .then(res=>res.json())
  .then(data=>{
    alert(data.message);
    if(data.status==='success'){
      if(data.role==='admin'){ window.location.href='admin-home.php'; }
      else{ window.location.href='user-home.php'; }
    }
  });
}
</script>
<script>
const signupForm = document.getElementById('signup-form');

signupForm.addEventListener('submit', function(e){
    e.preventDefault(); // prevent default form submission
    const formData = new FormData(signupForm);

    // Password match check
    if(formData.get('password') !== formData.get('confirm_password')){
        alert("Passwords do not match!");
        return;
    }

    // Send data to signup.php
    fetch('signup.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){
            alert("Signup successful! Please login now.");
            signupForm.reset();
            toggleSignInPopup(); // Open signin popup immediately
        } else {
            alert(data.message);
        }
    })
    .catch(err => console.error(err));
});
</script>




</body>
</html>
