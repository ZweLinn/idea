<x-layout>

    <div class="flex justify-between items-center">
        <a href="/idea" class="btn btn-outlined flex items-center gap-x-2 text-sm">
            <x-icon.arrow-back/>
            Back
        </a >


        <div class="flex justify-between gap-4">

            @can('update', $idea)
                <a href="{{ route('idea.edit', $idea) }}" class="btn  ">
                    Edit
                </a>
            @endcan
            @can('delete', $idea)
                <form action="{{ route('idea.destroy', $idea) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outlined text-red-600">Delete</button>
                </form>
            @endcan
        </div>
    </div>
    <div class="max-w-7xl py-8">
        <h1 class="font-bold text-4xl">
            {{ $idea -> title }}
        </h1>
    </div>

    <div class="flex mt-2 gap-x-3 items-center">

        <x-idea.status :status="$idea->status->value">
            {{ $idea->status->label() }}
        </x-idea.status>
        <div class="text-muted-foreground">
            {{ $idea -> created_at -> diffForHumans() }}
        </div>
    </div>
    <x-card class="flex gap-2 mt-6">
        <div class=" text-muted-foreground  max-w-none cursor-pointer">
            {{ $idea -> description}}
        </div>
    </x-card>

    <div class="font-bold text-xl mt-6">
        <h3 class=""> Links</h3>

        <div class="mt-3 space-y-2">
            @foreach ($idea -> links as $link )
                <x-card :href="$link" class=" flex gap-x-3 mt-2 text-primary hover:underline font-medium">
                    <x-icon.external/>
                    {{ $link }}
                </x-card>

            @endforeach
        </div>
    </div>

</x-layout>
