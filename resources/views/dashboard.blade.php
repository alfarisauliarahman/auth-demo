<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if (session('error'))
                        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <p>You're <span class="font-semibold text-indigo-600">logged in</span>!</p>

                    <div class="mt-6">
                        <h3 class="text-base font-semibold text-gray-800 mb-3">Informasi Akun</h3>
                        <table class="text-sm text-gray-700">
                            <tr>
                                <td class="pr-4 py-1 text-gray-500">Nama</td>
                                <td class="py-1">: {{ Auth::user()->name }}</td>
                            </tr>
                            <tr>
                                <td class="pr-4 py-1 text-gray-500">Email</td>
                                <td class="py-1">: {{ Auth::user()->email }}</td>
                            </tr>
                            <tr>
                                <td class="pr-4 py-1 text-gray-500">No. HP</td>
                                <td class="py-1">: {{ Auth::user()->no_hp ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="pr-4 py-1 text-gray-500">Role</td>
                                <td class="py-1">: {{ ucfirst(Auth::user()->role) }}</td>
                            </tr>
                        </table>
                    </div>

                    @if(Auth::user()->role === 'admin')
                        <div class="mt-6">
                            <a href="{{ route('admin.index') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                                Halaman Admin
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
