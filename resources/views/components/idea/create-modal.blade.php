<div
    x-data="{ open: false }"
    x-on:open-create-idea-modal.window="open = true"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4"
    @click.self="open = false"
>
    <div class="w-full max-w-lg rounded-xl border border-border bg-card p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold">New Idea</h2>
                <p class="mt-1 text-sm text-muted-foreground">Capture your idea before it slips away.</p>
            </div>
            <button type="button" class="form-muted-icon" @click="open = false" aria-label="Close">
                <x-icon.x />
            </button>
        </div>

        <form action="{{ route('idea.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <x-form.field name="title" label="Title" placeholder="My next big idea" />

            <div>
                <label for="description" class="label">Description</label>
                <textarea
                    id="description"
                    name="description"
                    class="textarea mt-2"
                    placeholder="Describe your idea..."
                ></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" class="btn btn-outlined" @click="open = false">Cancel</button>
                <button type="submit" class="btn">Create Idea</button>
            </div>
        </form>
    </div>
</div>
