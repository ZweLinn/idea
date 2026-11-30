@props(['title' , 'description'])

<div class="mx-auto mt-10 max-w-md">
    <div class="rounded-xl border border-border bg-card p-8">
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        <p class="mt-2 text-sm text-muted-foreground">
           {{ $description }}
        </p>

        {{ $slot }}

        @if ($title === "Create an account")
            <p class="mt-6 text-center text-sm text-muted-foreground">
                Already have an account?
                <a href="/login" class="text-primary hover:underline">Login</a>
            </p>
        @else
            <p class="mt-6 text-center text-sm text-muted-foreground">
                Create an account?
                <a href="/register" class="text-primary hover:underline">Register</a>
            </p>
        @endif

    </div>
</div>
