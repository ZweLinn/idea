<x-layout>
    <div >
        <header class="max-w-7xl mx-auto px-6 py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm rounded-md bg-muted p-2 ">Create your own idea</p>
        </header>

        <div class="mt-5 max-w-7xl mx-auto px-6 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6 ">
                @forelse ($ideas as $idea  )
                    <x-card>
                        <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                        <div class="mt-5 line-clamp-3">{{$idea-> description}}</div>
                        <div class="mt-4 ">{{$idea->created_at->diffForHumans()}}</div>
                    </x-card>

                    @empty
                    <x-card>
                        <p class="text-muted-foreground">No ideas yet</p>
                    </x-card>
                @endforelse
            </div>
        </div>
    </div>
</x-layout>
