<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Song</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="h-screen w-full flex justify-center items-center">
        <form method="POST" action="{{ URL('song/insert') }}" enctype="multipart/form-data" class="h-fit w-fit flex flex-col gap-3 p-4 rounded border shadow">
            @csrf
            <h1 class="text-3xl font-bold text-center py-5 bg-clip-text text-transparent bg-linear-120 from-amber-900 via-orange-400 to-amber-950">Add New Song</h1>
            <input type="text" name="singer" id="singer" class="border px-3 py-1 rounded outline-0" placeholder="Enter the singer name">
            <label for="">Song</label>
            <input type="file" name="song" accept="audio/*" class="border px-3 py-1 rounded outline-0">
            <label for="">Image</label>
            <input type="file" name="image" accept="image/*" class="border px-3 py-1 rounded outline-0">
            <button type="submit" class="text-white bg-amber-600 font-bold px-6 py-2 rounded shadow">Save</button>
        </form>
    </div>
</body>
</html>