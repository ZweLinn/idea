<x-layout>

    <x-form.form title="Create an account" description="Enter your details below to create your account.">

            <form action="/register" method="POST" class="mt-6 space-y-5">
                @csrf
                <x-form.field name="name"  label="Name" placeholder="Jane Doe"/>
                <x-form.field name="email"  label="Email" placeholder="janedoe@gmail.com"/>
                <x-form.field name="password"  label="Password" placeholder="........"/>
                <x-form.field name="password_confirmation"  label="Confirm password"  placeholder="........"/>

                <button type="submit" class="btn w-full">Register</button>
            </form>

</x-form.form>
</x-layout>
