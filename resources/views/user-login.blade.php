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
   <div class="bg-gray-200 p-8 rounded-2xl shadow-lg  w-full max-w-sm ">
       @if(session('message-error'))
    <div>
        <p class=" text-gray-800 font-bold">{{session('message-error')}}</p>
    </div>
    @endif

      @if(session('message-success'))
    <div>
        <p class=" text-gray-600 font-bold">{{session('message-success')}}</p>
    </div>
    @endif



     <h2 class="text-2xl text-center text-gray-400 font-black mb-8">User Login</h2>
    @error('user')
    <div class="text-gray-800">{{$message}}</div>
    @enderror
     <form action="/user-login" method="post" class="space-y-4">
        @csrf
     
         <div>
            <label for="" class="text-gray-400 mb-1">User Email</label>
            <input type="text" placeholder="Enter User Email" name="email" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
        @error('email') 
        <div class="text-gray-800">{{$message}}</div>
        @enderror
        </div>
        <div>
            <label for="" class="text-gray-400 mb-1">Password</label>
            <input type="password" placeholder="Enter User Password" name="password" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
        @error('password')
        <div class="text-gray-800">{{$message}}</div>
        @enderror
        </div>
       
        <button type="submit" class="w-full bg-gray-400 rounded-xl px-4 py-2 text-gray-800 font-bold">Login</button>
        <a href="user-forgot-password" class="text-gray-500">Forgot Password?</a>
     </form>
   </div>
</div>
    
</body>
</html>
