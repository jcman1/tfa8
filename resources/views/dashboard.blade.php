<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            POS System Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Message -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">
                        Welcome, {{ Auth::user()->name }}!
                    </h3>

                    <p>
                        Welcome to your Point of Sale Management System.
                        Use the sections below to manage your records.
                    </p>
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Customers Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            Customer Management
                        </h3>

                        <p class="text-gray-600 mb-5">
                            View, create, edit, and manage customer records.
                        </p>

                        <a href="{{ route('customers.index') }}"
                           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Manage Customers
                        </a>

                        <a href="{{ route('customers.create') }}"
                           class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">
                            Add Customer
                        </a>

                    </div>
                </div>

                <!-- Users Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">

                        <h3 class="text-xl font-bold text-gray-800 mb-3">
                            User Management
                        </h3>

                        <p class="text-gray-600 mb-5">
                            View, create, edit, and manage staff user accounts.
                        </p>

                        <a href="{{ route('users.index') }}"
                           class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Manage Users
                        </a>

                        <a href="{{ route('users.create') }}"
                           class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">
                            Add User
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
