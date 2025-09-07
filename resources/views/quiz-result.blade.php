<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Categories Page</title>
     <x-favic></x-favic>

  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body>
  <x-user-navbar></x-user-navbar>
  <div class="flex flex-col min-h-screen items-center bg-gray-100">
    <h1 class="text-3xl font-black text-gray-400 p-5">Quiz Result</h1>
    
    <div class="w-200">
         @if($correctAnswers*100/count($resultData)>70)
        <a class="text-gray-900 hover:text-gray-300 font-bold block" href="/certificate">View and download Certificate</a>
        @endif
            <h1 class="text-2xl text-gray-500 text-center my-5">{{$correctAnswers}} out of {{count($resultData)}}</h1>
            <ul class="border border-gray-400">
                <li class="p-2 font-bold">
                    <ul class="flex justify-between text-gray-600">
                        <li class="w-30">S. No</li>
                        <li class="w-70">Question</li>
                         <li class="w-70">Result</li>

                        <!-- <li class="w-30">Action</li> -->
                    </ul>
                </li>
                @foreach($resultData as $key=>$item)
                <li class="even:bg-gray-200 p-2 text-gray-500">
                    <ul class="flex justify-between">
                        <li class="w-30">{{$key+1}}</li>
                        <li class="w-70">{{$item->question}}</li>
                        @if($item->is_correct)
                        <li class="w-70 text-gray-400" >Correct</li>
                        @else
                        <li class="w-70 text-gray-800">InCorrect</li>
                        @endif


                       
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>
  </div>
  <x-footer-user></x-footer-user>
</body>