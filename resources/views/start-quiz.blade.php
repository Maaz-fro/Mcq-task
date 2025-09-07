<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Categories Page</title>
     <x-favic></x-favic>

    @vite('resources/css/app.css')
</head>

<body>
    
    <x-user-navbar></x-user-navbar>
    <!-- @if(session('message'))
    <p class="text-green-500">{{'message'}}</p>
    @endif -->
     @if(session('message-success'))
     <div>
        <p class=" text-gray-500 font-bold">{{session('message-success')}}</p>
    </div>
    @endif

    <div class="bg-gray-100 flex  flex-col items-center min-h-screen pt-5">

        <h1 class="text-4xl text-center text-gray-600 mb-8 font-bold">{{$quizName}}</h1>
        <h2  class="text-lg text-center text-gray-600 mb-8 font-bold">This Quiz container {{$quizCount}} question to attempt Quiz</h2>
         <h1 class="text-2xl text-center text-gray-600 mb-8 font-bold">GOOD LUCK</h1>

         @if(session('user'))
        <a type="submit" href="/mcq/{{session('firstMCQ')->id.'/'.$quizName}}" class="bg-gray-400 rounded-md px-4 py-2 my-5 text-gray-600">Start Quiz</a>
        @else
        <a type="submit" href="/user-signup-quiz" class="bg-blue-500 rounded-md px-4 py-2 my-5 text-white">SIGNUP For Start Quiz</a>
         <a type="submit" href="/user-login-quiz" class="bg-blue-500 rounded-md px-4 py-2 my-5 text-white">LOGIN For Start Quiz</a>
        @endif





    </div>
</body>

</html>