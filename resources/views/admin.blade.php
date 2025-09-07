<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
     <x-favic></x-favic>

  @vite('resources/css/app.css')
</head>

<body>
  <x-navbar name={{$name}}></x-navbar>
  <img src="25_COVER.png" alt="">
   <div class="bg-gray-100 flex flex-col items-center min-h-screen pt-5">
    <div class="w-200">
        <h1 class="text-2xl text-gray-500 font-bold
        ">Users List</h1>
        <ul class="border border-gray-400">
        <li class="p-2 font-bold">
                <ul class="flex justify-between text-gray-400">
                    <li class="w-30">S. No</li>
                    <li class="w-70">Name</li>
                    <li class="w-70">Email</li>

                </ul>
            </li>

            @foreach($users as $key=>$user)
            <li class="even:bg-gray-200 p-2 text-gray-600">
                <ul class="flex justify-between">
                    <li class="w-30">{{$key+1}}</li>
                    <li class="w-70">{{$user->name}}</li>
                    <li class="w-70">{{$user->email}}</li>
                    

                </ul>
            </li>
            @endforeach
        </ul>
    </div>
    <div>
        {{$users->links()}}
    </div>
</div>

</body>

</html>