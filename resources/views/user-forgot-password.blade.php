<!DOCTYPE html>
<html lang="en">
<head>
 
    <title>User Signup</title>
     <x-favic></x-favic>

    @vite('resources/css/app.css')
</head>
<body>
   <x-user-navbar></x-user-navbar>
<div class="bg-gray-100 flex items-center justify-center min-h-screen">
   <div class="bg-white p-8 rounded-2xl shadow-lg  w-full max-w-sm ">
     <h2 class="text-2xl text-center text-gray-400 mb-8 font-black">Forget Password Login</h2>
    @error('user')
    <div class="text-gray-800">{{$message}}</div>
    @enderror
     <form action="/user-forgot-password" method="post" class="space-y-4">
        @csrf
     
         <div>
            <input type="text" placeholder="Enter User Email" name="email" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
        @error('email')
        <div class="text-gray-800">{{$message}}</div>
        @enderror
        </div>
       

        <button type="submit" class="w-full bg-gray-400 rounded-xl px-4 py-2 text-gray-600 font-bold">Submit</button>
       
     </form>
   </div>
</div>
    
</body>
</html>
