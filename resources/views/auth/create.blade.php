<x-layout>

    <x-form.form title="Create an account" description="Enter your details below to create your account.">

            <form action="/register" method="POST" class="mt-6 space-y-5">
                <div>
                    <label for="name" class="label">Name</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="input mt-2"
                        placeholder="John Doe"
                        autocomplete="name"
                        autofocus
                    >
                    @error('name')
                        <p class="error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="label">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="input mt-2"
                        placeholder="you@example.com"
                        autocomplete="email"
                    >
                    @error('email')
                        <p class="error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        class="input mt-2"
                        placeholder="••••••••"
                        autocomplete="new-password"
                    >
                    @error('password')
                        <p class="error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="label">Confirm password</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        class="input mt-2"
                        placeholder="••••••••"
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn w-full">Register</button>
            </form>

</x-form.form>
</x-layout>
