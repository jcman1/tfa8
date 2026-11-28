<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Customer
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form method="POST" action="{{ route('customers.store') }}">
                    @csrf

                    <label>Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required>

                    <br><br>

                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>

                    <br><br>

                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}">

                    <br><br>

                    <button type="submit">Save Customer</button>

                    <a href="{{ route('customers.index') }}">Cancel</a>
                </form>

            </div>
        </div>
    </div>

</x-app-layout>
