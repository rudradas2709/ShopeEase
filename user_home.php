<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Home Page</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body
  {
    overflow-x: hidden;
  }
/* Navbar hover effects */
.nav-link:hover {
  color: #8b5cf6; 
  transform: scale(1.05);
}

/* Dropdown animation */
.group:hover ul {
  opacity: 1 !important;
  visibility: visible !important;
  transform: translateY(0) scale(1);
}
.group ul {
  transform: translateY(-10px) scale(0.95);
  transition: all 0.3s ease;
}

/* Hero animation */
@keyframes fadeInUp {0% {opacity:0; transform:translateY(20px);} 100% {opacity:1; transform:translateY(0);}}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }

/* Card hover */
.card:hover { transform: scale(1.05); transition: transform 0.3s ease, box-shadow 0.3s ease; }

/* Gradient background animation */
@keyframes gradientBG {0% {background-position:0% 50%;} 50% {background-position:100% 50%;} 100% {background-position:0% 50%;}}
.bg-animated {
  background: linear-gradient(270deg, #6366f1, #8b5cf6, #ec4899);
  background-size: 600% 600%;
  animation: gradientBG 15s ease infinite;
}

/* Floating Pulsing Shapes */
@keyframes pulse {0%,100%{opacity:0.4;}50%{opacity:0.8;}}
.animate-pulse-slow {animation: pulse 6s ease-in-out infinite;}
.animate-pulse-slower {animation: pulse 10s ease-in-out infinite;}

/* Categories & Cards Hover */
.category-card:hover, .product-card:hover, .dashboard-card:hover {
    transform: translateY(-5px) scale(1.05);
    transition: all 0.3s ease;
}

/* Footer hover */
.footer-link:hover { color: #8b5cf6; transform: scale(1.1); transition: all 0.3s ease; }
</style>
</head>
<body class="bg-gray-100 font-sans">

<!-- Glassmorphic Navbar -->
<nav class="fixed w-full z-50 backdrop-blur-md bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-opacity-70 shadow-md transition-all duration-500">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <!-- Logo -->
    <a href="#" class="text-3xl font-extrabold text-white hover:text-gray-200 transition transform hover:scale-105">ShopEase</a>

    <!-- Menu -->
    <ul class="flex items-center gap-6">
      <li class="relative group">
        <a href="user_home.webp" class="font-semibold nav-link relative after:content-[''] after:absolute after:w-0 after:h-1 after:bottom-0 after:left-0 after:bg-white after:transition-all hover:after:w-full transition text-white">
          Home
        </a>
      </li>
      <li class="relative group">
        <a href="#categories" class="font-semibold nav-link relative after:content-[''] after:absolute after:w-0 after:h-1 after:bottom-0 after:left-0 after:bg-white after:transition-all hover:after:w-full transition text-white">
          Categories
        </a>
      </li>
      <li class="relative group">
        <a href="#products" class="font-semibold nav-link relative after:content-[''] after:absolute after:w-0 after:h-1 after:bottom-0 after:left-0 after:bg-white after:transition-all hover:after:w-full transition text-white">
          Products
        </a>
      </li>

      <!-- Orders Dropdown -->
      <li class="relative group">
        <button class="flex items-center gap-1 font-semibold nav-link focus:outline-none relative after:content-[''] after:absolute after:w-0 after:h-1 after:bottom-0 after:left-0 after:bg-white after:transition-all hover:after:w-full transition text-white">
          Orders 
          <svg class="w-4 h-4 mt-1 transform group-hover:rotate-180 transition-transform" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06-.02L10 10.67l3.71-3.48a.75.75 0 011.04 1.08l-4.25 4a.75.75 0 01-1.04 0l-4.25-4a.75.75 0 01-.02-1.06z" clip-rule="evenodd"/>
          </svg>
        </button>
        <ul class="absolute top-full left-0 mt-2 w-48 bg-white/90 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 backdrop-blur-sm">
          <li><a href="#" class="block px-4 py-2 hover:bg-indigo-600 hover:text-white transition rounded-lg">Shipped Orders</a></li>
          <li><a href="#" class="block px-4 py-2 hover:bg-indigo-600 hover:text-white transition rounded-lg">Delivered Orders</a></li>
        </ul>
      </li>

      <!-- Profile & Logout -->
      <li>
        <a href="#" class="bg-white/80 text-indigo-600 px-5 py-2 rounded-full shadow-md hover:shadow-xl hover:bg-white transition transform font-semibold backdrop-blur-sm">Profile</a>
      </li>
      <li>
        <a href="logout.php" class="bg-red-500/90 text-white px-5 py-2 rounded-full shadow-md hover:shadow-xl hover:bg-red-600 transition transform font-semibold backdrop-blur-sm">Logout</a>
      </li>
    </ul>
  </div>
</nav>

<!-- Spacer to avoid overlap -->
<div class="h-24"></div>

<!-- Optional: Add Scroll Shadow Effect -->
<script>
  const navbar = document.querySelector('nav');
  window.addEventListener('scroll', () => {
    if(window.scrollY > 50){
      navbar.classList.add('shadow-2xl', 'backdrop-blur-lg');
    } else {
      navbar.classList.remove('shadow-2xl', 'backdrop-blur-lg');
    }
  });
</script>

<!-- Hero Section -->
<section class="relative w-full h-screen bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 overflow-hidden">
  <!-- Floating shapes for depth -->
  <div class="absolute top-10 left-10 w-32 h-32 bg-white/10 rounded-full animate-pulse-slow blur-3xl"></div>
  <div class="absolute bottom-20 right-20 w-48 h-48 bg-white/10 rounded-full animate-pulse-slower blur-3xl"></div>
  <div class="absolute top-1/2 left-1/4 w-24 h-24 bg-white/10 rounded-full animate-pulse-slow blur-2xl"></div>

  <div class="container mx-auto h-full flex flex-col justify-center items-center text-center px-6 z-10 relative">
    <!-- Headline -->
    <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 animate-fadeInUp">
      Welcome to ShopEase
    </h1>

    <!-- Subtext -->
    <p class="text-lg md:text-2xl text-white/80 mb-8 animate-fadeInUp animate-delay-200">
      Discover the best products at unbeatable prices. Start your shopping journey today!
    </p>

    <!-- Buttons -->
    <div class="flex flex-col md:flex-row gap-6 animate-fadeInUp animate-delay-400">
      <a href="#products" class="bg-white text-indigo-600 font-semibold px-8 py-4 rounded-full shadow-lg hover:scale-105 hover:shadow-2xl transition transform">
        Shop Now
      </a>
      <a href="#categories" class="bg-indigo-600 text-white font-semibold px-8 py-4 rounded-full shadow-lg hover:scale-105 hover:shadow-2xl transition transform">
        Browse Categories
      </a>
    </div>
  </div>

  <!-- Optional subtle animated overlay -->
  <div class="absolute inset-0 bg-black/10 pointer-events-none"></div>
</section>

<!-- Animations -->
<style>
@keyframes fadeInUp {0% {opacity: 0; transform: translateY(20px);} 100% {opacity:1; transform:translateY(0);}}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-200 { animation-delay: 0.2s; }
.animate-delay-400 { animation-delay: 0.4s; }
.animate-delay-600 { animation-delay: 0.6s; }
@keyframes pulse {0%,100%{opacity:0.4;}50%{opacity:0.8;}}
.animate-pulse-slow { animation: pulse 6s ease-in-out infinite; }
.animate-pulse-slower { animation: pulse 10s ease-in-out infinite; }
</style>

<!-- Spacer to avoid overlap -->
<div class="h-14"></div>

<!-- Category Section with 3D Tilt & Countdown Badge -->
<section class="px-8 py-16 bg-gradient-to-r from-indigo-700 via-purple-700 to-pink-600 text-white rounded-3xl mx-8 mb-12 shadow-lg relative overflow-hidden">
  <!-- Animated Background Glow -->
  <div class="absolute inset-0 bg-white/10 rounded-3xl animate-pulse-slow pointer-events-none"></div>

  <h2 class="text-4xl font-bold mb-12 text-center animate-fadeInUp">📂 Explore Categories</h2>

  <!-- Categories Grid / Carousel -->
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
    
    <!-- Single Category Card -->
    <div class="category-card bg-white/10 p-6 rounded-2xl shadow-lg relative overflow-hidden group hover:scale-105 transition transform animate-fadeInUp">
      <div class="absolute inset-0 bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      
      <!-- Countdown Badge -->
      <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-lg animate-bounce">
        2 Days Left
      </div>

      <img src="images/electronic_items.webp" alt="Category" class="w-20 h-20 object-cover rounded-full mx-auto mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 text-center relative z-10">Electronics</h3>
      <p class="text-center text-sm opacity-80 relative z-10">Latest gadgets and devices</p>
      <button class="relative z-10 mt-4 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Explore
      </button>
    </div>

    <!-- Duplicate for more categories -->
    <div class="category-card bg-white/10 p-6 rounded-2xl shadow-lg relative overflow-hidden group hover:scale-105 transition transform animate-fadeInUp animate-delay-100">
      <div class="absolute inset-0 bg-gradient-to-tr from-green-400 via-teal-400 to-blue-400 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-lg animate-bounce">3 Days Left</div>
      <img src="images/fashion_clothes.webp" alt="Category" class="w-20 h-20 object-cover rounded-full mx-auto mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 text-center relative z-10">Fashion</h3>
      <p class="text-center text-sm opacity-80 relative z-10">Trendy clothes & accessories</p>
      <button class="relative z-10 mt-4 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Explore
      </button>
    </div>

    <div class="category-card bg-white/10 p-6 rounded-2xl shadow-lg relative overflow-hidden group hover:scale-105 transition transform animate-fadeInUp animate-delay-100">
      <div class="absolute inset-0 bg-gradient-to-tr from-green-400 via-teal-400 to-blue-400 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-lg animate-bounce">3 Days Left</div>
      <img src="images/home_items.webp" alt="Category" class="w-20 h-20 object-cover rounded-full mx-auto mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 text-center relative z-10">Home Appliances</h3>
      <p class="text-center text-sm opacity-80 relative z-10">Essentials for your home</p>
      <button class="relative z-10 mt-4 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Explore
      </button>
    </div>

    <div class="category-card bg-white/10 p-6 rounded-2xl shadow-lg relative overflow-hidden group hover:scale-105 transition transform animate-fadeInUp animate-delay-100">
      <div class="absolute inset-0 bg-gradient-to-tr from-green-400 via-teal-400 to-blue-400 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <div class="absolute top-4 right-4 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full shadow-lg animate-bounce">3 Days Left</div>
      <img src="images/books.webp" alt="Category" class="w-20 h-20 object-cover rounded-full mx-auto mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 text-center relative z-10">Books</h3>
      <p class="text-center text-sm opacity-80 relative z-10">Bestsellers & Classics</p>
      <button class="relative z-10 mt-4 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Explore
      </button>
    </div>
  </div>
</section>

<!-- Tailwind Animations & 3D Tilt -->
<style>
@keyframes fadeInUp {0% {opacity: 0; transform: translateY(20px);}100% {opacity: 1; transform: translateY(0);}}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }
.animate-pulse-slow { animation: pulseSlow 4s ease-in-out infinite; }
@keyframes pulseSlow {0%, 100% {opacity: 0.1;} 50% {opacity: 0.2;}}
.category-card { perspective: 1000px; transition: transform 0.3s ease; }
.category-card:hover { transform: rotateY(5deg) rotateX(5deg) scale(1.05); }
.animate-bounce { animation: bounce 1.5s infinite; }
@keyframes bounce {0%,100%{transform:translateY(0);}50%{transform:translateY(-5px);}}
</style>


<!-- Featured Products Section -->
<section class="px-8 py-16 bg-gradient-to-r from-pink-600 via-purple-700 to-indigo-700 text-white rounded-3xl mx-8 mb-12 shadow-lg relative overflow-hidden">
  
  <!-- Background Glow -->
  <div class="absolute inset-0 bg-white/10 animate-pulse-slow rounded-3xl pointer-events-none"></div>
  
  <h2 class="text-4xl font-bold mb-12 text-center animate-fadeInUp">🌟 Featured Products</h2>
  
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
    
    <!-- Product Card -->
    <div class="product-card relative bg-white/10 rounded-2xl overflow-hidden shadow-lg hover:scale-105 transition transform group animate-fadeInUp">
      
      <!-- Discount Badge -->
      <span class="absolute top-4 left-4 bg-red-500 text-xs font-bold px-3 py-1 rounded-full shadow-md animate-bounce z-10">-20%</span>
      
      <!-- Product Image -->
      <div class="overflow-hidden">
        <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-60 object-cover transform group-hover:scale-110 transition duration-500">
      </div>
      
      <!-- Product Info -->
      <div class="p-6 text-center relative z-10">
        <h3 class="text-xl font-semibold mb-2">Smart Watch</h3>
        <p class="text-sm opacity-80 mb-3">Latest features with stylish design</p>
        <div class="flex items-center justify-center gap-2 mb-4">
          <span class="text-2xl font-bold">₹4,999</span>
          <span class="text-sm line-through opacity-70">₹6,299</span>
        </div>
        <button class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-6 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md">
          🛒 Add to Cart
        </button>
      </div>
    </div>

    <!-- Duplicate Product Cards -->
    <div class="product-card relative bg-white/10 rounded-2xl overflow-hidden shadow-lg hover:scale-105 transition transform group animate-fadeInUp animate-delay-100">
      <span class="absolute top-4 left-4 bg-green-500 text-xs font-bold px-3 py-1 rounded-full shadow-md animate-bounce z-10">New</span>
      <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-60 object-cover transform group-hover:scale-110 transition duration-500">
      <div class="p-6 text-center relative z-10">
        <h3 class="text-xl font-semibold mb-2">Wireless Earbuds</h3>
        <p class="text-sm opacity-80 mb-3">Crystal clear sound & deep bass</p>
        <div class="flex items-center justify-center gap-2 mb-4">
          <span class="text-2xl font-bold">₹2,499</span>
        </div>
        <button class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-6 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md">
          🛒 Add to Cart
        </button>
      </div>
    </div>

    <div class="product-card relative bg-white/10 rounded-2xl overflow-hidden shadow-lg hover:scale-105 transition transform group animate-fadeInUp animate-delay-100">
      <span class="absolute top-4 left-4 bg-green-500 text-xs font-bold px-3 py-1 rounded-full shadow-md animate-bounce z-10">New</span>
      <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-60 object-cover transform group-hover:scale-110 transition duration-500">
      <div class="p-6 text-center relative z-10">
        <h3 class="text-xl font-semibold mb-2">Smart Phones</h3>
        <p class="text-sm opacity-80 mb-3">Crystal clear sound & deep bass</p>
        <div class="flex items-center justify-center gap-2 mb-4">
          <span class="text-2xl font-bold">₹2,499</span>
        </div>
        <button class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-6 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md">
          🛒 Add to Cart
        </button>
      </div>
    </div>

    <div class="product-card relative bg-white/10 rounded-2xl overflow-hidden shadow-lg hover:scale-105 transition transform group animate-fadeInUp animate-delay-100">
      <span class="absolute top-4 left-4 bg-green-500 text-xs font-bold px-3 py-1 rounded-full shadow-md animate-bounce z-10">New</span>
      <img src="https://via.placeholder.com/300" alt="Product" class="w-full h-60 object-cover transform group-hover:scale-110 transition duration-500">
      <div class="p-6 text-center relative z-10">
        <h3 class="text-xl font-semibold mb-2">Beauty Products</h3>
        <p class="text-sm opacity-80 mb-3">Crystal clear sound & deep bass</p>
        <div class="flex items-center justify-center gap-2 mb-4">
          <span class="text-2xl font-bold">₹2,499</span>
        </div>
        <button class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-6 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md">
          🛒 Add to Cart
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Animations -->
<style>
@keyframes fadeInUp {0% {opacity:0; transform:translateY(20px);}100% {opacity:1; transform:translateY(0);}}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }
.animate-pulse-slow { animation: pulseSlow 4s ease-in-out infinite; }
@keyframes pulseSlow {0%,100% {opacity:0.1;} 50% {opacity:0.2;}}
.animate-bounce { animation: bounce 1.5s infinite; }
@keyframes bounce {0%,100%{transform:translateY(0);}50%{transform:translateY(-5px);}}
.product-card { transition: transform 0.3s ease; }
.product-card:hover { transform: rotateY(5deg) rotateX(5deg) scale(1.05); }
</style>


<!-- Top Deals Section with Countdown & Stock Bar -->
<section class="px-8 py-16 bg-gradient-to-r from-purple-700 via-indigo-700 to-pink-600 text-white rounded-3xl mx-8 mb-12 shadow-lg relative overflow-hidden">
  <!-- Animated Background Glow -->
  <div class="absolute inset-0 bg-white/10 rounded-3xl animate-pulse-slow pointer-events-none"></div>

  <h2 class="text-4xl font-bold mb-12 text-center animate-fadeInUp">🔥 Top Deals of the Week</h2>

  <!-- Carousel Container -->
  <div class="flex overflow-x-auto gap-6 snap-x snap-mandatory pb-4">
    
    <!-- Deal Card Example -->
    <div class="min-w-[250px] bg-white/10 rounded-2xl p-6 shadow-lg hover:scale-105 transition transform relative overflow-hidden group animate-fadeInUp snap-start">
      <div class="absolute inset-0 bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-40 object-cover rounded-xl mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 relative z-10">Product Name</h3>
      <p class="text-lg font-bold mb-2 relative z-10">₹999 <span class="line-through text-sm font-normal text-gray-300">₹1299</span></p>

      <!-- Countdown Timer -->
      <div class="flex justify-between items-center mb-4 relative z-10">
        <span class="bg-red-500 px-3 py-1 rounded-full font-semibold text-sm" id="countdown1">02:15:30</span>
        <span class="text-sm opacity-80">Ends Soon</span>
      </div>

      <!-- Stock Bar -->
      <div class="bg-white/30 rounded-full h-3 relative z-10 overflow-hidden mb-4">
        <div class="bg-yellow-400 h-3 rounded-full w-60% animate-pulse-slow"></div>
      </div>
      <p class="text-sm mb-2 relative z-10">Limited Stock!</p>

      <button class="relative z-10 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Grab Deal
      </button>
    </div>

    <!-- Duplicate for more deals with different countdown IDs -->
    <div class="min-w-[250px] bg-white/10 rounded-2xl p-6 shadow-lg hover:scale-105 transition transform relative overflow-hidden group animate-fadeInUp animate-delay-100 snap-start">
      <div class="absolute inset-0 bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-40 object-cover rounded-xl mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 relative z-10">Product Name</h3>
      <p class="text-lg font-bold mb-2 relative z-10">₹1499 <span class="line-through text-sm font-normal text-gray-300">₹1999</span></p>
      <div class="flex justify-between items-center mb-4 relative z-10">
        <span class="bg-red-500 px-3 py-1 rounded-full font-semibold text-sm" id="countdown2">05:10:45</span>
        <span class="text-sm opacity-80">Ends Soon</span>
      </div>
      <div class="bg-white/30 rounded-full h-3 relative z-10 overflow-hidden mb-4">
        <div class="bg-yellow-400 h-3 rounded-full w-40% animate-pulse-slow"></div>
      </div>
      <p class="text-sm mb-2 relative z-10">Limited Stock!</p>
      <button class="relative z-10 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Grab Deal
      </button>
    </div>

    <div class="min-w-[250px] bg-white/10 rounded-2xl p-6 shadow-lg hover:scale-105 transition transform relative overflow-hidden group animate-fadeInUp animate-delay-100 snap-start">
      <div class="absolute inset-0 bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-40 object-cover rounded-xl mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 relative z-10">Product Name</h3>
      <p class="text-lg font-bold mb-2 relative z-10">₹1499 <span class="line-through text-sm font-normal text-gray-300">₹1999</span></p>
      <div class="flex justify-between items-center mb-4 relative z-10">
        <span class="bg-red-500 px-3 py-1 rounded-full font-semibold text-sm" id="countdown2">05:10:45</span>
        <span class="text-sm opacity-80">Ends Soon</span>
      </div>
      <div class="bg-white/30 rounded-full h-3 relative z-10 overflow-hidden mb-4">
        <div class="bg-yellow-400 h-3 rounded-full w-40% animate-pulse-slow"></div>
      </div>
      <p class="text-sm mb-2 relative z-10">Limited Stock!</p>
      <button class="relative z-10 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Grab Deal
      </button>
    </div>

    <div class="min-w-[250px] bg-white/10 rounded-2xl p-6 shadow-lg hover:scale-105 transition transform relative overflow-hidden group animate-fadeInUp animate-delay-100 snap-start">
      <div class="absolute inset-0 bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-40 object-cover rounded-xl mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 relative z-10">Product Name</h3>
      <p class="text-lg font-bold mb-2 relative z-10">₹1499 <span class="line-through text-sm font-normal text-gray-300">₹1999</span></p>
      <div class="flex justify-between items-center mb-4 relative z-10">
        <span class="bg-red-500 px-3 py-1 rounded-full font-semibold text-sm" id="countdown2">05:10:45</span>
        <span class="text-sm opacity-80">Ends Soon</span>
      </div>
      <div class="bg-white/30 rounded-full h-3 relative z-10 overflow-hidden mb-4">
        <div class="bg-yellow-400 h-3 rounded-full w-40% animate-pulse-slow"></div>
      </div>
      <p class="text-sm mb-2 relative z-10">Limited Stock!</p>
      <button class="relative z-10 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Grab Deal
      </button>
    </div>

    <div class="min-w-[250px] bg-white/10 rounded-2xl p-6 shadow-lg hover:scale-105 transition transform relative overflow-hidden group animate-fadeInUp animate-delay-100 snap-start">
      <div class="absolute inset-0 bg-gradient-to-tr from-pink-500 via-purple-500 to-indigo-500 opacity-20 group-hover:opacity-40 transition duration-500 rounded-2xl"></div>
      <img src="https://via.placeholder.com/150" alt="Product" class="w-full h-40 object-cover rounded-xl mb-4 relative z-10">
      <h3 class="text-xl font-semibold mb-2 relative z-10">Product Name</h3>
      <p class="text-lg font-bold mb-2 relative z-10">₹1499 <span class="line-through text-sm font-normal text-gray-300">₹1999</span></p>
      <div class="flex justify-between items-center mb-4 relative z-10">
        <span class="bg-red-500 px-3 py-1 rounded-full font-semibold text-sm" id="countdown2">05:10:45</span>
        <span class="text-sm opacity-80">Ends Soon</span>
      </div>
      <div class="bg-white/30 rounded-full h-3 relative z-10 overflow-hidden mb-4">
        <div class="bg-yellow-400 h-3 rounded-full w-40% animate-pulse-slow"></div>
      </div>
      <p class="text-sm mb-2 relative z-10">Limited Stock!</p>
      <button class="relative z-10 bg-gradient-to-r from-yellow-400 to-yellow-500 text-black font-semibold py-2 px-4 rounded-xl hover:from-yellow-500 hover:to-yellow-600 hover:scale-105 transition transform shadow-md w-full">
        Grab Deal
      </button>
    </div>
    
  </div>
</section>

<!-- Countdown Script -->
<script>
function startCountdown(id, duration) {
  const display = document.getElementById(id);
  let timer = duration, hours, minutes, seconds;
  setInterval(() => {
    hours = Math.floor(timer / 3600);
    minutes = Math.floor((timer % 3600) / 60);
    seconds = timer % 60;

    display.textContent = `${hours.toString().padStart(2,'0')}:${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;

    if(timer > 0) timer--;
  }, 1000);
}

// Initialize countdowns
startCountdown('countdown1', 8130); // 2hrs 15min 30sec
startCountdown('countdown2', 18645); // 5hrs 10min 45sec
</script>

<!-- Tailwind Animations -->
<style>
@keyframes fadeInUp {
  0% { opacity: 0; transform: translateY(20px); }
  100% { opacity: 1; transform: translateY(0); }
}
.animate-fadeInUp { animation: fadeInUp 0.8s ease forwards; }
.animate-delay-100 { animation-delay: 0.1s; }

@keyframes pulseSlow {
  0%, 100% { opacity: 0.1; }
  50% { opacity: 0.2; }
}
.animate-pulse-slow { animation: pulseSlow 4s ease-in-out infinite; }
</style>



<!-- Footer -->
<footer class="bg-gray-900 text-white py-12 mt-16">
  <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
    <div>
      <h3 class="text-xl font-bold mb-4">ShopEase</h3>
      <p>ShopEase is your go-to online marketplace for electronics, fashion, home appliances, and more!</p>
    </div>
    <div>
      <h3 class="text-xl font-bold mb-4">Quick Links</h3>
      <ul>
        <li><a href="#" class="footer-link block mb-2">Home</a></li>
        <li><a href="#categories" class="footer-link block mb-2">Categories</a></li>
        <li><a href="#products" class="footer-link block mb-2">Products</a></li>
        <li><a href="#" class="footer-link block mb-2">Profile</a></li>
      </ul>
    </div>
    <div>
      <h3 class="text-xl font-bold mb-4">Follow Us</h3>
      <div class="flex gap-4 justify-center md:justify-start">
        <a href="#" class="footer-link">Facebook</a>
        <a href="#" class="footer-link">Instagram</a>
        <a href="#" class="footer-link">Twitter</a>
      </div>
    </div>
  </div>
  <div class="mt-8 text-center opacity-70">&copy; 2025 ShopMate. All rights reserved. Developed By Rudra Das.</div>
</footer>

</body>
</html>
