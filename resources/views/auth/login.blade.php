<x-layout>

    <x-form.form title="Log In" description="Glad you have back">

            <form action="/login" method="POST" class="mt-6 space-y-5">
                @csrf
                <x-form.field name="email"  label="Email" placeholder="janedoe@gmail.com"/>
                <x-form.field name="password"  label="Password" placeholder="........"/>

                <button type="submit" class="btn w-full">Login</button>
            </form>

</x-form.form>
</x-layout>
