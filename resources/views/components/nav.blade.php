<nav class="border-b border-border px-6">
    <div class="max-w-7xl  mx-auto h-16 flex items-center justify-between" >
        <div>
            <a href="" class="font-black text-3xl">Idea</a>
        </div>
        <div class="flex gap-x-5 items-center">

            @auth
                <form action="/logout" method="POST">
                    @csrf
                    <button>Logout</button>
                </form>
            @endauth
            @guest
                <a href="/register" class="btn">Register</a>
                <a href="/login">Login</a>
            @endguest
        </div>
    </div>
</nav>
