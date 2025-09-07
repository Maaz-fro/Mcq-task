<!DOCTYPE html>
<html lang="en">
<head>
 
    <title>Admin Login</title>
     <x-favic></x-favic>

    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
   <div class="bg-gray-300 p-8 rounded-3xl shadow-lg  w-full max-w-sm ">
     <h2 class="text-2xl text-center text-gray-400 font-black mb-8">Admin login</h2>
    @error('user')
    <div class="text-gray-800">{{$message}}</div>
    @enderror
     <form action="/admin-login" method="post" class="space-y-4">
        @csrf
        <div>
            <label for="" class="text-gray-600 mb-1">Admin name</label>
            <input type="text" placeholder="Enter Admin name" name="name" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
        @error('name')
        <div class="text-gray-800">{{$message}}</div>
        @enderror
        </div>
        <div>
            <label for="" class="text-gray-600 mb-1">Password</label>
            <input type="password" placeholder="Enter Password" name="password" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
        @error('password')
        <div class="text-gray-800">{{$message}}</div>
        @enderror
        </div>
        <button type="submit" class="w-full bg-gray-400 rounded-xl px-4 py-2 text-gray-600">LOGIN</button>
     </form>
   </div>
    
</body>
</html>