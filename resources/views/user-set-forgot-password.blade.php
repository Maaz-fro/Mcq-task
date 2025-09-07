<!DOCTYPE html>
<html lang="en">
<head>
 
    <title>User Signup</title>
    @vite('resources/css/app.css')
     <x-favic></x-favic>
</head>
<body>
   <x-user-navbar></x-user-navbar>
<div class="bg-gray-100 flex items-center justify-center min-h-screen">
   <div class="bg-white p-8 rounded-2xl shadow-lg  w-full max-w-sm ">
     <h2 class="text-2xl text-center text-gray-400 font-bold mb-8">User Set Password</h2>
    @error('user')
    <div class="text-gray-800">{{$message}}</div>
    @enderror
     <form action="/user-set-forgot-password" method="post" class="space-y-4">
        @csrf
       
         <div>
            
            <input type="hidden" placeholder="Enter User Email" value={{$email}} name="email" class="w-full px-4 py-2 border  border-gray-300 rounded-xl focus:outline-none">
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
          <div>
            <label for="" class="text-gray-400 mb-1">Confirm Password</label>
            <input type="password" placeholder="Confirm User Password" name="password_confirmation" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
          </div>
        <button type="submit" class="w-full bg-gray-400 rounded-xl px-4 py-2 text-gray-600 font-bold">Update Password</button>
     </form>
   </div>
</div>
    
</body>
</html>
