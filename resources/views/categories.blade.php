<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Categories Page</title>
     <x-favic></x-favic>

    @vite('resources/css/app.css')
</head>

<body>
    <x-navbar name={{$name}}></x-navbar>
    @if(session('category'))
    <div class="bg-gray-900 text-white pl-5">{{session('category')}}</div>
    @endif
    <div class="bg-gray-100 flex  flex-col items-center min-h-screen pt-5">
        <div class="bg-gray-200 p-8 rounded-3xl shadow-lg  w-full max-w-sm ">
            <h2 class="text-2xl text-center text-gray-500 font-black mb-8">Add Category</h2>
            <form action="/add-category" method="post" class="space-y-4">
                @csrf
                <div>
                    <!-- <label for="" class="text-gray-600 mb-1">Add Category</label> -->
                    <input type="text" placeholder="Enter Category name" name="category" class="w-full px-4 py-2 border  border-gray-400 text-gray-400 rounded-xl focus:outline-none">
                @error('category')
                <div class="text-gray-900">{{$message}}</div>
                @enderror
                </div>
                <button type="submit" class="w-full bg-blue-500 rounded-xl px-4 py-2 text-white">Add</button>
            </form>
        </div>
        <div class="w-200">
            <h1 class="text-2xl pt-18 text-gray-500 font-bold">Category List</h1>
            <ul class="border border-gray-400 mt-5">
                <li class="p-2 font-bold text-gray-400">
                    <ul class="flex justify-between ">
                        <li class="w-30">S. No</li>
                        <li class="w-70">Name</li>
                        <li class="w-70">Creator</li>
                        <li class="w-30">Action</li>
                    </ul>
                </li>
                @foreach($categories as $category)
                <li class="even:bg-gray-200 p-2 text-gray-500">
                    <ul class="flex justify-between">
                        <li class="w-30">{{$category->id}}</li>
                        <li class="w-70">{{$category->name}}</li>
                        <li class="w-70">{{$category->creator}}</li>
                        <li class="w-30 flex" >
                            <a href="category/delete/{{$category->id}}">
                                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20" viewBox="0 0 48 48">
                                <path d="M 20.5 4 A 1.50015 1.50015 0 0 0 19.066406 6 L 14.640625 6 C 12.803372 6 11.082924 6.9194511 10.064453 8.4492188 L 7.6972656 12 L 7.5 12 A 1.50015 1.50015 0 1 0 7.5 15 L 8.2636719 15 A 1.50015 1.50015 0 0 0 8.6523438 15.007812 L 11.125 38.085938 C 11.423352 40.868277 13.795836 43 16.59375 43 L 31.404297 43 C 34.202211 43 36.574695 40.868277 36.873047 38.085938 L 39.347656 15.007812 A 1.50015 1.50015 0 0 0 39.728516 15 L 40.5 15 A 1.50015 1.50015 0 1 0 40.5 12 L 40.302734 12 L 37.935547 8.4492188 C 36.916254 6.9202798 35.196001 6 33.359375 6 L 28.933594 6 A 1.50015 1.50015 0 0 0 27.5 4 L 20.5 4 z M 14.640625 9 L 33.359375 9 C 34.196749 9 34.974746 9.4162203 35.439453 10.113281 L 36.697266 12 L 11.302734 12 L 12.560547 10.113281 A 1.50015 1.50015 0 0 0 12.5625 10.111328 C 13.025982 9.4151428 13.801878 9 14.640625 9 z M 11.669922 15 L 36.330078 15 L 33.890625 37.765625 C 33.752977 39.049286 32.694383 40 31.404297 40 L 16.59375 40 C 15.303664 40 14.247023 39.049286 14.109375 37.765625 L 11.669922 15 z"></path>
                            </svg>
                            </a>
                             <a href="quiz-list/{{$category->id}}/{{$category->name}}">
                            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#000000"><path d="M480-320q75 0 127.5-52.5T660-500q0-75-52.5-127.5T480-680q-75 0-127.5 52.5T300-500q0 75 52.5 127.5T480-320Zm0-72q-45 0-76.5-31.5T372-500q0-45 31.5-76.5T480-608q45 0 76.5 31.5T588-500q0 45-31.5 76.5T480-392Zm0 192q-146 0-266-81.5T40-500q54-137 174-218.5T480-800q146 0 266 81.5T920-500q-54 137-174 218.5T480-200Zm0-300Zm0 220q113 0 207.5-59.5T832-500q-50-101-144.5-160.5T480-720q-113 0-207.5 59.5T128-500q50 101 144.5 160.5T480-280Z"/></svg>
                            </a>
                            
                        </li>
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</body>

</html>