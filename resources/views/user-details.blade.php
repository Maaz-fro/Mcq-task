<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>User Details Page</title>
     <x-favic></x-favic>

  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body>
  <x-user-navbar></x-user-navbar>
  <div class="flex flex-col min-h-screen items-center bg-gray-100">
    <h1 class="text-3xl font-bold text-gray-400 p-5">Attempted Quiz  </h1>
   

    
    <div class="w-200">
            <ul class="border border-gray-400">
                <li class="p-2 font-bold">
                    <ul class="flex justify-between text-gray-700 ">
                        <li class="w-50">S. No</li>
                        <li class="w-100">Name</li>
                         <!-- <li class="w-70">Quiz</li> -->

                        <li class="w-50">Status</li>
                    </ul>
                </li>
                @foreach($quizRecord as $key=>$record)
                <li class="even:bg-gray-200 p-2 text-gray-600 ">
                    <ul class="flex justify-between">
                        <li class="w-50">{{$key+1}}</li>
                        <li class="w-100">{{$record->name}}</li>
                        <li class="w-50">
                            <!-- {{$record->status}}</li> -->
                              @if($record->status==2)
                            <span class="text-gray-500">Completed</span>
                            @else
                            <span class="text-gray-900">Not Completed</span>
                            @endif

                    
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>
  </div>
  <x-footer-user></x-footer-user>
</body>