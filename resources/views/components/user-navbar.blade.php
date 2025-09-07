<nav class="bg-gray-400 text-gray-700 shadow-md px-4 py-3 relative">
  <div class="flex items-center justify-between">
    
    <!-- Left Links -->
    <div class="flex space-x-4">
      <!-- <a class="text-gray-700 hover:text-gray-100" href="/">Home</a> -->
      <a class=" hover:text-gray-100" href="/categories-list">Category</a>
    </div>
    

    <!-- Center Text Logo -->
    <div class="absolute left-1/2 transform -translate-x-1/2 font-bold text-xl text-red-500">
      <a href="/">
        <!-- 24px -->
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <!-- page -->
  <rect x="3.5" y="2.5" width="17" height="19" rx="2"></rect>
  <!-- header line -->
  <line x1="7" y1="6" x2="17" y2="6"></line>
  <!-- radios + lines -->
  <circle cx="7" cy="10" r="1.6"></circle>
  <line x1="10" y1="10" x2="18" y2="10"></line>
  <circle cx="7" cy="14" r="1.6"></circle>
  <line x1="10" y1="14" x2="18" y2="14"></line>
  <circle cx="7" cy="18" r="1.6"></circle>
  <line x1="10" y1="18" x2="18" y2="18"></line>
  <!-- selected dot -->
  <circle cx="7" cy="14" r="0.9" fill="currentColor" stroke="none"></circle>
</svg>

      </a>
    </div>

    <!-- Right Links -->
    <div class="flex space-x-4">
      @if(session('user'))
        <a class=" hover:text-gray-100" href="/user-details">
          Welcome, {{ session('user')->email }}
        </a>
        <a class=" hover:text-gray-100" href="/user-logout">Logout</a>
      @else
        <a class=" hover:text-gray-100" href="/user-login">Login</a>
        <a class=" hover:text-gray-100" href="/user-signup">Signup</a>
      @endif
      <!-- <a class="text-white hover:text-gray-100" href="/admin-logout">Admin</a> -->
    </div>

  </div>
</nav>

