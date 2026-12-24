@use('App\IdeaStatus')
<x-layout>
    <div >
        <header class="max-w-7xl mx-auto px-6 py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm rounded-md bg-muted p-2 ">Create your own idea</p>
            <x-card x-data @click="$dispatch('open-create-idea-modal')" class="max-w-7xl mx-auto mt-10 cursor-pointer h-32 hover:border-primary transition-colors">
                <p>What's the Idea?</p>
            </x-card>
        </header>

        <x-idea.create-modal />



        <div class="max-w-7xl mx-auto px-6 flex gap-2 flex-wrap">

                <a href="{{ route('idea') }}" class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}">All ({{ $statusCount['all'] }})</a>
            @foreach ( IdeaStatus::cases() as $status )
                <a href="{{ route('idea', ['status' => $status->value]) }}" class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}">{{ $status->label() }} ({{ $statusCount[$status->value] }})</a>
            @endforeach

        </div>
        <div class="mt-5 max-w-7xl mx-auto px-6 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6 ">
                @forelse ($ideas as $idea  )
                    <x-card href="{{ route('idea.show', $idea) }}">

                        <div class="flex flex-row justify-between">
                            <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>
                            <x-idea.status :status="$idea->status->value">
                                {{ $idea->status->label() }}
                            </x-idea.status>
                        </div>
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
