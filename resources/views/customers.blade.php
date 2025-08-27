@extends('layouts.app')

@section('title', 'Customers')

@section('content')

    <!-- Welcome Section -->
    <x-welcome-sesion>
        <h2 class="text-3xl font-bold mb-2">Manajemen Customers </h2>
 
    </x-welcome-section>


    <!-- Table Example -->
    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg">
            <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                <tr>
                    <th class="py-3 px-4 border-b">#</th>
                    <th class="py-3 px-4 border-b">Nama</th>
                    <th class="py-3 px-4 border-b">Email</th>
                    <th class="py-3 px-4 border-b">Telepon</th>
                    <th class="py-3 px-4 border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">1</td>
                    <td class="py-3 px-4 border-b">PT Sukses Jaya</td>
                    <td class="py-3 px-4 border-b">contact@suksesjaya.com</td>
                    <td class="py-3 px-4 border-b">0812-3456-7890</td>
                    <td class="py-3 px-4 border-b">
                        <button class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-md">Detail</button>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">2</td>
                    <td class="py-3 px-4 border-b">CV Digital Tech</td>
                    <td class="py-3 px-4 border-b">info@digitaltech.co.id</td>
                    <td class="py-3 px-4 border-b">0813-9876-5432</td>
                    <td class="py-3 px-4 border-b">
                        <button class="px-3 py-1 bg-blue-500 hover:bg-blue-600 text-white text-sm rounded-md">Detail</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
