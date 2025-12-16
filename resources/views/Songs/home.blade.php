<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Songs</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="w-full p-4 overflow-hidden flex flex-col items-center gap-4 bg-fixed bg-[url(./download.jpg)] bg-no-repeat bg-cover text-white">
        <h1 class="font-bold text-3xl text-center py-4 text-amber-600">All Songs</h1>
        <div class="h-8/12 w-full">
        <div class="flex flex-col items-center overflow-y-hidden gap-4 p-5 w-full">
            @foreach ($songs as $song)
            <div class="flex justify-between w-8/12 hover:bg-white/45 gap-3 p-4 rounded backdrop-blur-md bg-white/30">
                @if ($song->image)
                <img src="{{ asset("storage/".$song->image) }}" class="h-25 w-25" alt="">
                @endif
                <div class="flex flex-col">
                <h1 class="font-bold text-center text-2xl">{{ $song->singer }}</h1>
                @if ($song->song)
                <audio src="{{ asset("storage/".$song->song) }}" controls></audio>
                @endif
                </div>
                <div class="flex items-center gap-3">
                <button class="text-white bg-amber-600 font-bold px-3 py-1.5 rounded"><a href="{{ asset('storage/'.$song->song) }}" download=""><i class="fas fa-download"></i></a></button>
                <button class="text-white bg-amber-600 font-bold px-3 py-1.5 rounded"><i class="fas fa-heart"></i></button>
                <button class="text-white bg-amber-600 font-bold px-3 py-1.5 rounded"><a href="{{ "/song/delete/".$song->id }}"><i class="fas fa-trash"></i></a></button>
                </div>
            </div>
            @endforeach
        </div>
        </div>
        </div>
    </div>
</body>
</html>