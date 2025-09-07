<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MCQ Quiz</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center pt-6">

    <h1 class="text-2xl  text-gray-400 font-black mb-4">{{ $quizName }}</h1>

    <h2 class="text-gray-600 font-bold mb-2">
        Question {{ session('currentQuiz')['currentMcq'] }} of {{ session('currentQuiz')['totalMcq'] }}
    </h2>

    <div class="bg-gray-200 p-6 rounded-2xl shadow-lg w-full max-w-xl">
        <h3 class="font-semibold text-gray-600 text-lg mb-4">{{ $mcqData->question }}</h3>

        <form action="{{ url('submit-next/'.$mcqData->id) }}" method="POST" class="space-y-4" id="quizForm">
            @csrf
            <input type="hidden" name="id" value="{{ $mcqData->id }}">

            <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                <input type="radio" name="option" value="a" class="option-radio">
                <span>{{ $mcqData->a }}</span>
            </label>

            <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                <input type="radio" name="option" value="b" class="option-radio">
                <span>{{ $mcqData->b }}</span>
            </label>

            <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                <input type="radio" name="option" value="c" class="option-radio">
                <span>{{ $mcqData->c }}</span>
            </label>

            <label class="flex items-center space-x-2 p-3 border rounded-lg hover:bg-blue-50 cursor-pointer">
                <input type="radio" name="option" value="d" class="option-radio">
                <span>{{ $mcqData->d }}</span>
            </label>

            <button id="submitBtn" type="submit" 
                class="w-full bg-gray-400 text-gray-600 py-2 rounded-lg font-semibold cursor-not-allowed" 
                disabled>
                Submit & Next
            </button>
        </form>
    </div>

    <script>
        const radios = document.querySelectorAll('.option-radio');
        const submitBtn = document.getElementById('submitBtn');

        radios.forEach(radio => {
            radio.addEventListener('change', () => {
                submitBtn.disabled = false;
                submitBtn.classList.remove('bg-blue-400', 'cursor-not-allowed');
                submitBtn.classList.add('bg-blue-500', 'hover:bg-gray-800', 'cursor-pointer');
            });
        });
    </script>

</body>
</html>
