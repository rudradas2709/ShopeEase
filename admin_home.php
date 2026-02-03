<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    echo "<script>alert('Please login as Admin first!'); window.location.href='index.php?signin=1';</script>";
    exit();
}
?>
<?php
include 'db.php'; // database connection

// Fetch data from DB
$registeredUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$totalProducts   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Home</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>
<body class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-white/10 backdrop-blur-md text-white px-8 py-4 flex justify-between items-center shadow-lg sticky top-0 z-50">
    <h1 class="text-2xl font-bold tracking-wide">⚡ Admin Dashboard</h1>
    <a href="logout.php" class="bg-red-500 px-5 py-2 rounded-xl hover:bg-red-600 hover:scale-105 transition-all">Logout</a>
  </nav>

  <!-- Hero Section -->
  <header class="flex flex-col items-center justify-center text-center text-white py-12 animate-fadeIn">
    <h2 class="text-4xl md:text-5xl font-extrabold mb-4">Welcome Back, <?php echo $_SESSION['admin']; ?> 👑</h2>
    <p class="text-lg md:text-xl opacity-90">Manage your system, users and reports with ease</p>
    <lottie-player src="https://assets8.lottiefiles.com/packages/lf20_jcikwtux.json" background="transparent" speed="1" style="width: 250px; height: 250px;" loop autoplay></lottie-player>
  </header>

  <!-- Dashboard Cards -->
<section class="px-8 pb-12">
  <div id="dashboard-cards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
    
    <!-- Card 1: Category -->
    <div class="card bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-lg 
                transform text-white">
      <h3 class="text-2xl font-bold mb-2">📂 Category</h3>
      <p class="opacity-90 mb-4">View, add or edit product categories.</p>
      <a href="category.php" 
         class="inline-block bg-indigo-500 px-4 py-2 rounded-lg 
                hover:bg-indigo-700 hover:scale-105 transition">Go</a>
    </div>

    <!-- Card 2: Product -->
    <div class="card bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-lg 
                transform text-white">
      <h3 class="text-2xl font-bold mb-2">🛍️ Product</h3>
      <p class="opacity-90 mb-4">Manage all products in the store.</p>
      <a href="product.php" 
         class="inline-block bg-green-500 px-4 py-2 rounded-lg 
                hover:bg-green-700 hover:scale-105 transition">Go</a>
    </div>

    <!-- Card 3: Order -->
    <div class="card bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-lg 
                transform text-white">
      <h3 class="text-2xl font-bold mb-2">📄 Order</h3>
      <p class="opacity-90 mb-4">Track and manage user orders.</p>
      <a href="orders.php" 
         class="inline-block bg-yellow-500 px-4 py-2 rounded-lg 
                hover:bg-yellow-700 hover:scale-105 transition">Go</a>
    </div>

    <!-- Card 4: Shipped Order -->
    <div class="card bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-lg 
                transform text-white">
      <h3 class="text-2xl font-bold mb-2">🚚 Shipped Order</h3>
      <p class="opacity-90 mb-4">View all orders that have been shipped.</p>
      <a href="shipped_orders.php" 
         class="inline-block bg-blue-500 px-4 py-2 rounded-lg 
                hover:bg-blue-700 hover:scale-105 transition">Go</a>
    </div>

    <!-- Card 5: Delivered Order -->
    <div class="card bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-lg 
                transform text-white">
      <h3 class="text-2xl font-bold mb-2">✅ Delivered Order</h3>
      <p class="opacity-90 mb-4">Check orders successfully delivered.</p>
      <a href="delivered_orders.php" 
         class="inline-block bg-green-500 px-4 py-2 rounded-lg 
                hover:bg-green-700 hover:scale-105 transition">Go</a>
    </div>

    <!-- Card 6: Settings -->
    <div class="card bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-lg 
                transform text-white">
      <h3 class="text-2xl font-bold mb-2">⚙️ Settings</h3>
      <p class="opacity-90 mb-4">Update system and admin settings.</p>
      <a href="settings.php" 
         class="inline-block bg-purple-500 px-4 py-2 rounded-lg 
                hover:bg-purple-700 hover:scale-105 transition">Go</a>
    </div>

  </div>
</section>

<!-- Statistics Section with Count-Up Animation -->
<section class="px-8 py-12 bg-gradient-to-r from-indigo-700 via-purple-700 to-pink-600 text-white rounded-2xl mx-8 mb-12 shadow-lg">
  <h2 class="text-3xl font-bold mb-8 text-center animate-fadeInUp">Statistics Overview</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    
    <div class="bg-white/10 p-6 rounded-2xl shadow-lg text-center hover:bg-white/20 hover:scale-105 transition transform animate-fadeInUp">
      <p class="text-4xl font-bold mb-2 counter" data-target="<?= $registeredUsers; ?>">0</p>
      <p class="opacity-80">Registered Users</p>
    </div>
    
    <div class="bg-white/10 p-6 rounded-2xl shadow-lg text-center hover:bg-white/20 hover:scale-105 transition transform animate-fadeInUp animate-delay-200">
      <p class="text-4xl font-bold mb-2 counter" data-target="<?= $totalProducts; ?>">0</p>
      <p class="opacity-80">Products</p>
    </div>

    <div class="bg-white/10 p-6 rounded-2xl shadow-lg text-center hover:bg-white/20 hover:scale-105 transition transform animate-fadeInUp animate-delay-400">
      <p class="text-4xl font-bold mb-2 counter" data-target="480">0</p>
      <p class="opacity-80">Orders</p>
    </div>

    <div class="bg-white/10 p-6 rounded-2xl shadow-lg text-center hover:bg-white/20 hover:scale-105 transition transform animate-fadeInUp animate-delay-600">
      <p class="text-4xl font-bold mb-2 counter" data-target="1200000">0</p>
      <p class="opacity-80">Revenue (₹)</p>
    </div>

  </div>
</section>

<!-- Count-up Animation Script -->
<script>
const counters = document.querySelectorAll('.counter');
counters.forEach(counter => {
  const updateCount = () => {
    const target = +counter.getAttribute('data-target');
    const count = +counter.innerText;
    const increment = target / 200; // Adjust speed
    
    if(count < target){
      counter.innerText = Math.ceil(count + increment);
      setTimeout(updateCount, 10);
    } else {
      counter.innerText = target.toLocaleString(); // Format numbers nicely
    }
  };
  updateCount();
});
</script>

<style>
/* FadeInUp Animation */
@keyframes fadeInUp { 0% { opacity:0; transform: translateY(20px);} 100% { opacity:1; transform:translateY(0);} }
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
.animate-delay-200 { animation-delay:0.2s; }
.animate-delay-400 { animation-delay:0.4s; }
.animate-delay-600 { animation-delay:0.6s; }
</style>

<!-- Recent Orders Section -->
<section class="px-8 py-12 bg-white rounded-2xl shadow-lg mx-8 mb-12 animate-fadeInUp">
  <h2 class="text-3xl font-bold mb-6 text-gray-800">Recent Orders</h2>
  <div class="overflow-x-auto">
    <table class="min-w-full border-collapse text-left text-gray-700">
      <thead class="bg-indigo-600 text-white">
        <tr>
          <th class="py-3 px-6">Order ID</th>
          <th class="py-3 px-6">Customer Name</th>
          <th class="py-3 px-6">Product</th>
          <th class="py-3 px-6">Status</th>
          <th class="py-3 px-6">Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr class="hover:bg-indigo-50 transition transform hover:scale-[1.01] cursor-pointer animate-fadeInUp animate-delay-100">
          <td class="py-4 px-6">#1024</td>
          <td class="py-4 px-6">Rudra Das</td>
          <td class="py-4 px-6">Wireless Headphones</td>
          <td class="py-4 px-6 text-green-600 font-semibold">Shipped</td>
          <td class="py-4 px-6">₹4,499</td>
        </tr>
        <tr class="hover:bg-indigo-50 transition transform hover:scale-[1.01] cursor-pointer animate-fadeInUp animate-delay-200">
          <td class="py-4 px-6">#1025</td>
          <td class="py-4 px-6">Sneha Sharma</td>
          <td class="py-4 px-6">Laptop</td>
          <td class="py-4 px-6 text-yellow-500 font-semibold">Pending</td>
          <td class="py-4 px-6">₹89,999</td>
        </tr>
        <tr class="hover:bg-indigo-50 transition transform hover:scale-[1.01] cursor-pointer animate-fadeInUp animate-delay-300">
          <td class="py-4 px-6">#1026</td>
          <td class="py-4 px-6">Amit Kumar</td>
          <td class="py-4 px-6">Smartwatch</td>
          <td class="py-4 px-6 text-red-500 font-semibold">Cancelled</td>
          <td class="py-4 px-6">₹5,999</td>
        </tr>
        <!-- Add more rows as needed -->
      </tbody>
    </table>
  </div>
</section>

<style>
/* FadeInUp Animation for table rows */
@keyframes fadeInUp { 
  0% { opacity: 0; transform: translateY(20px); } 
  100% { opacity: 1; transform: translateY(0); } 
}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-300 { animation-delay: 0.3s; }
.animate-delay-400 { animation-delay: 0.4s; }
</style>


<!-- Quick Actions Section -->
<section class="px-8 py-12">
  <h2 class="text-3xl font-bold mb-6 text-gray-800 animate-fadeInUp">Quick Actions</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    
    <!-- Action Card 1: Add Product -->
    <a href="add_product.php" class="block bg-indigo-600 text-white p-6 rounded-2xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer animate-fadeInUp animate-delay-100">
      <div class="flex items-center gap-4">
        <span class="text-4xl">📦</span>
        <div>
          <h3 class="text-xl font-bold">Add Product</h3>
          <p class="opacity-90 text-sm">Quickly add new products</p>
        </div>
      </div>
    </a>

    <!-- Action Card 2: New Order -->
    <a href="new_order.php" class="block bg-green-500 text-white p-6 rounded-2xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer animate-fadeInUp animate-delay-200">
      <div class="flex items-center gap-4">
        <span class="text-4xl">🛒</span>
        <div>
          <h3 class="text-xl font-bold">New Order</h3>
          <p class="opacity-90 text-sm">Create a new order quickly</p>
        </div>
      </div>
    </a>

    <!-- Action Card 3: View Reports -->
    <a href="reports.php" class="block bg-yellow-500 text-white p-6 rounded-2xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer animate-fadeInUp animate-delay-300">
      <div class="flex items-center gap-4">
        <span class="text-4xl">📊</span>
        <div>
          <h3 class="text-xl font-bold">View Reports</h3>
          <p class="opacity-90 text-sm">Analyze sales & users</p>
        </div>
      </div>
    </a>

    <!-- Action Card 4: Settings -->
    <a href="settings.php" class="block bg-pink-500 text-white p-6 rounded-2xl shadow-lg transform hover:scale-105 hover:shadow-2xl transition duration-500 cursor-pointer animate-fadeInUp animate-delay-400">
      <div class="flex items-center gap-4">
        <span class="text-4xl">⚙️</span>
        <div>
          <h3 class="text-xl font-bold">Settings</h3>
          <p class="opacity-90 text-sm">Update system settings</p>
        </div>
      </div>
    </a>

  </div>
</section>

<style>
/* FadeInUp Animation for cards */
@keyframes fadeInUp { 
  0% { opacity: 0; transform: translateY(20px); } 
  100% { opacity: 1; transform: translateY(0); } 
}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-300 { animation-delay: 0.3s; }
.animate-delay-400 { animation-delay: 0.4s; }
</style>


<!-- Messages Section with Icon Hover Animation -->
<section class="px-8 py-12 bg-gray-50">
  <h2 class="text-3xl font-bold mb-8 text-gray-800 animate-fadeInUp">Messages</h2>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Message Card 1 -->
    <div class="bg-white rounded-2xl shadow-md p-6 transform transition duration-500 hover:scale-105 hover:shadow-2xl hover:-translate-y-2 animate-fadeInUp animate-delay-100 cursor-pointer group">
      <div class="flex items-center gap-4 mb-4">
        <span class="text-3xl transition-transform duration-500 group-hover:rotate-12">📧</span>
        <h3 class="text-xl font-semibold">John Doe</h3>
      </div>
      <p class="text-gray-600 mb-2">Hi Admin, I need help with my recent order.</p>
      <span class="text-sm text-gray-400">2 hours ago</span>
    </div>

    <!-- Message Card 2 -->
    <div class="bg-white rounded-2xl shadow-md p-6 transform transition duration-500 hover:scale-105 hover:shadow-2xl hover:-translate-y-2 animate-fadeInUp animate-delay-200 cursor-pointer group">
      <div class="flex items-center gap-4 mb-4">
        <span class="text-3xl transition-transform duration-500 group-hover:rotate-12">📧</span>
        <h3 class="text-xl font-semibold">Jane Smith</h3>
      </div>
      <p class="text-gray-600 mb-2">Can you update my shipping address?</p>
      <span class="text-sm text-gray-400">5 hours ago</span>
    </div>

    <!-- Message Card 3 -->
    <div class="bg-white rounded-2xl shadow-md p-6 transform transition duration-500 hover:scale-105 hover:shadow-2xl hover:-translate-y-2 animate-fadeInUp animate-delay-300 cursor-pointer group">
      <div class="flex items-center gap-4 mb-4">
        <span class="text-3xl transition-transform duration-500 group-hover:rotate-12">📧</span>
        <h3 class="text-xl font-semibold">Michael Lee</h3>
      </div>
      <p class="text-gray-600 mb-2">Your website is amazing! Just a small feedback.</p>
      <span class="text-sm text-gray-400">1 day ago</span>
    </div>

  </div>
</section>

<style>
/* FadeInUp Animation for message cards */
@keyframes fadeInUp { 
  0% { opacity: 0; transform: translateY(20px); } 
  100% { opacity: 1; transform: translateY(0); } 
}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-300 { animation-delay: 0.3s; }

/* Additional hover icon animation */
.group-hover\:rotate-12:hover { transform: rotate(12deg); }
</style>


<!-- Admin CTA Banner Section with Glowing Button -->
<section class="relative overflow-hidden py-16 px-8 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-lg animate-gradientBG">
  <div class="container mx-auto text-center relative z-10">
    <h2 class="text-4xl font-bold text-white mb-4 animate-fadeInUp">Welcome, Admin!</h2>
    <p class="text-white/90 mb-8 animate-fadeInUp animate-delay-200">
      Monitor your dashboard, manage orders and products efficiently.
    </p>
    <a href="admin_home.php" 
       class="inline-flex items-center gap-3 bg-white text-indigo-600 font-semibold px-8 py-4 rounded-lg shadow-lg hover:bg-indigo-600 hover:text-white hover:scale-110 transition-transform duration-500 animate-bounceHover group relative overflow-hidden">
      <span class="absolute inset-0 bg-gradient-to-r from-pink-400 via-purple-500 to-indigo-400 opacity-0 group-hover:opacity-50 transition duration-500 rounded-lg blur-xl"></span>
      <svg class="w-5 h-5 transition-transform duration-300 group-hover:rotate-12" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 0C4.477 0 0 4.477 0 10s4.477 10 10 10 10-4.477 10-10S15.523 0 10 0zM8 15l-5-5h3V5h4v5h3l-5 5z"/>
      </svg>
      Go to Dashboard
    </a>
  </div>

  <!-- Floating shapes for effect -->
  <div class="absolute top-0 left-0 w-32 h-32 bg-white/20 rounded-full animate-spin-slow"></div>
  <div class="absolute bottom-10 right-10 w-40 h-40 bg-white/10 rounded-full animate-pulse"></div>
</section>

<style>
/* FadeInUp Animation */
@keyframes fadeInUp { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
.animate-delay-200 { animation-delay: 0.2s; }

/* Bounce Hover for button */
@keyframes bounceHover { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
.animate-bounceHover { animation: bounceHover 2s ease-in-out infinite; }

/* Gradient Background Animation */
@keyframes gradientBG { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
.animate-gradientBG { background-size: 200% 200%; animation: gradientBG 8s ease infinite; }

/* Floating shapes animations */
@keyframes spinSlow { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
.animate-spin-slow { animation: spinSlow 60s linear infinite; }

@keyframes pulse { 0%, 100% { transform: scale(1); opacity: 0.7; } 50% { transform: scale(1.1); opacity: 1; } }
.animate-pulse { animation: pulse 4s ease-in-out infinite; }

/* Glowing hover for button span */
.group:hover span { opacity: 0.5; }

/* Icon rotation on hover */
.group:hover svg { transform: rotate(15deg) translateX(2px); }
</style>


<!-- Animations -->
<style>
@keyframes fadeInUp { 0% { opacity:0; transform: translateY(20px);} 100% { opacity:1; transform:translateY(0);} }
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
.animate-delay-200 { animation-delay:0.2s; }
.animate-delay-400 { animation-delay:0.4s; }
.animate-delay-600 { animation-delay:0.6s; }
</style>

<!-- Admin Footer Section -->
<footer class="bg-gray-900 text-white relative overflow-hidden py-16">
  <!-- Floating background circles -->
  <div class="absolute inset-0 pointer-events-none">
    <div class="circle bg-white/10 w-32 h-32 rounded-full top-10 left-10 animate-spin-slow"></div>
    <div class="circle bg-white/20 w-48 h-48 rounded-full bottom-10 right-10 animate-pulse"></div>
    <div class="circle bg-white/15 w-24 h-24 rounded-full top-1/2 left-1/3 animate-bounceSlow"></div>
  </div>

  <div class="container mx-auto px-6 relative z-10">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
      
      <!-- About Admin -->
      <div class="animate-fadeInUp">
        <h4 class="text-2xl font-bold mb-4">Admin Dashboard</h4>
        <p class="text-gray-400">
          Manage users, orders, products, messages, and settings efficiently with full control.
        </p>
      </div>

      <!-- Quick Links -->
      <div class="animate-fadeInUp animate-delay-200">
        <h4 class="text-2xl font-bold mb-4">Quick Links</h4>
        <ul class="space-y-2">
          <li><a href="#" class="hover:text-indigo-500 transition">Dashboard</a></li>
          <li><a href="#" class="hover:text-indigo-500 transition">Orders</a></li>
          <li><a href="#" class="hover:text-indigo-500 transition">Products</a></li>
          <li><a href="#" class="hover:text-indigo-500 transition">Settings</a></li>
        </ul>
      </div>

      <!-- Support -->
      <div class="animate-fadeInUp animate-delay-400">
        <h4 class="text-2xl font-bold mb-4">Support</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-green-400 transition">Help Center</a></li>
          <li><a href="#" class="hover:text-green-400 transition">Contact Admin</a></li>
          <li><a href="#" class="hover:text-green-400 transition">FAQ</a></li>
        </ul>
      </div>

      <!-- Social & Subscribe -->
      <div class="animate-fadeInUp animate-delay-600">
        <h4 class="text-2xl font-bold mb-4">Follow & Subscribe</h4>
        <div class="flex gap-4 mb-4">
          <a href="#" class="text-2xl text-blue-600 hover:text-blue-400 transition transform hover:scale-110"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-2xl text-pink-500 hover:text-pink-400 transition transform hover:scale-110"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-2xl text-blue-400 hover:text-blue-200 transition transform hover:scale-110"><i class="fab fa-twitter"></i></a>
        </div>
        <form class="flex gap-2">
          <input type="email" placeholder="Your email" class="px-4 py-2 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-800 text-white placeholder-gray-400"/>
          <button class="bg-indigo-500 px-4 py-2 rounded-lg hover:bg-indigo-600 hover:scale-105 transition transform font-semibold">Subscribe</button>
        </form>
      </div>

    </div>

    <div class="text-center text-gray-500 mt-12 animate-fadeInUp animate-delay-800">
      &copy; 2025 ShopEase. All rights reserved. Developed By Rudra Das.
    </div>
  </div>
</footer>

<style>
/* Floating animations */
@keyframes spinSlow { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
.animate-spin-slow { animation: spinSlow 60s linear infinite; }

@keyframes pulse { 0%,100% { transform: scale(1); opacity:0.7; } 50% { transform: scale(1.1); opacity:1; } }
.animate-pulse { animation: pulse 4s ease-in-out infinite; }

@keyframes bounceSlow { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
.animate-bounceSlow { animation: bounceSlow 8s ease-in-out infinite; }

/* Fade-in animation */
@keyframes fadeInUp { 0% { opacity:0; transform:translateY(20px); } 100% { opacity:1; transform:translateY(0); } }
.animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
.animate-delay-200 { animation-delay:0.2s; }
.animate-delay-400 { animation-delay:0.4s; }
.animate-delay-600 { animation-delay:0.6s; }
.animate-delay-800 { animation-delay:0.8s; }
</style>

<!-- GSAP Animation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    gsap.from(".card", {
      duration: 0.8,
      opacity: 0,
      y: 50,
      stagger: 0.2,
      ease: "power3.out",
      scale: 0.9
    });

    // Hover effect for smooth scale + rotate
    const cards = document.querySelectorAll(".card");
    cards.forEach(card => {
      card.addEventListener("mouseenter", () => {
        gsap.to(card, { scale: 1.05, rotate: 2, duration: 0.3 });
      });
      card.addEventListener("mouseleave", () => {
        gsap.to(card, { scale: 1, rotate: 0, duration: 0.3 });
      });
    });
  });
</script>


</body>
</html>
