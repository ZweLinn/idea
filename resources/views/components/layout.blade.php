<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Idea</title>
	@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground">
    <x-nav/>
    <main class="max-w-7xl mx-auto px-6 py-10">
        {{$slot}}
    </main>

    @session('success')

        <div
            x-data="{show: true}"
            x-init="setTimeout(() => show = false, 3000)"
            x-show="show"
            x-transition.enter.opacity.duration.500ms
            x-transition.leave.opacity.duration.1000ms
            class="bg-primary text-white p-3 rounded-lg text-center fixed bottom-5 right-5 rounded-lg">
            {{ $value}}
        </div>
    @endsession

</body>
</html>
