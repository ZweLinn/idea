<x-layout>
    <section class="hero">
        <div class="relative flex flex-col items-center px-6 py-16 text-center md:py-24">
            <span class="hero-badge">
                <span class="hero-badge-dot"></span>
                Welcome to Idea
            </span>

            <h1 class="mt-6 max-w-3xl text-4xl font-black tracking-tight md:text-6xl">
                Turn your thoughts into
                <span class="text-gradient">ideas</span>
            </h1>

            <p class="mt-6 max-w-2xl text-lg text-muted-foreground">
                Capture, organize, and share your ideas in one place. A simple
                space to brainstorm and bring your best concepts to life.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="{{ route('idea') }}" class="btn">
                    Browse ideas
                </a>

                @auth
                    <a href="{{ route('idea.create') }}" class="btn btn-outlined">
                        Create an idea
                    </a>
                @endauth

                @guest
                    <a href="/register" class="btn btn-outlined">
                        Get started
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <section class="mt-16 md:mt-24">
        <h2 class="text-center text-2xl font-bold md:text-3xl">
            Everything you need to <span class="text-gradient">get started</span>
        </h2>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            <x-card>
                <div class="flex items-center gap-3">
                    <span class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                        </svg>
                    </span>
                    <h3 class="font-semibold text-foreground">Capture</h3>
                </div>
                <p class="mt-3 text-muted-foreground">
                    Write down every idea before it slips away.
                </p>
            </x-card>

            <x-card>
                <div class="flex items-center gap-3">
                    <span class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"></path>
                        </svg>
                    </span>
                    <h3 class="font-semibold text-foreground">Organize</h3>
                </div>
                <p class="mt-3 text-muted-foreground">
                    Keep all of your ideas in one tidy place.
                </p>
            </x-card>

            <x-card>
                <div class="flex items-center gap-3">
                    <span class="feature-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7"></path>
                            <path d="M16 6l-4-4-4 4"></path>
                            <path d="M12 2v13"></path>
                        </svg>
                    </span>
                    <h3 class="font-semibold text-foreground">Share</h3>
                </div>
                <p class="mt-3 text-muted-foreground">
                    Turn ideas into something worth sharing.
                </p>
            </x-card>
        </div>
    </section>
</x-layout>
