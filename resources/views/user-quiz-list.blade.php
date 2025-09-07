<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
     <x-favic></x-favic>
    <title>Category Name : {{str_replace('-',' ',$category)}}</title>
    

    @vite('resources/css/app.css')
</head>

<body>
    <x-user-navbar></x-user-navbar>
    
    <div class="bg-gray-100 flex  flex-col items-center min-h-screen pt-5">
    
        <h2 class="text-2xl text-center text-gray-400 mb-8 font-black">Category Name : {{str_replace('-',' ',$category)}}
            <!-- <a class="text-yellow-500 text-sm" href="/add-quiz">BACK</a>-->
            </h2> 
            
        <div class="w-200">
            <ul class="border border-gray-400">
                <li class="p-2 font-bold">
                    <ul class="flex justify-between text-gray-400">
                        <li class="w-30">Quiz ID</li>
                        <li class="w-110">Name</li>
                        <li class="w-30">Mcq Count</li>

                        <li class="w-30">Action</li>
                    </ul>
                </li>
                @foreach($quizData as $item)
                <li class="even:bg-gray-200 p-2 text-gray-400">
                    <ul class="flex justify-between">
                        <li class="w-30">{{$item->id}}</li>
                        <li class="w-110">{{$item->name}}</li>
                        <li class="w-30">{{$item->mcq_count}}</li>
                        
                        <li class="w-30">
                         <a href="/start-quiz/{{$item->id}}/{{str_replace(' ','-', $item->name)}}" class="text-gray-500 hover:text-sm font-bold">Attempt Quiz</a>
                        </li>
                    </ul>
                </li>
                @endforeach
            </ul>
        </div>

        
    </div>
<x-footer-user></x-footer-user>
    
</body>

</html>