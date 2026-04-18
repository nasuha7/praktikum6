@extends('layout.list')

@section('title', 'List Produk')

@section('content')

<div class="bg-white shadow rounded-lg p-4">
    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-blue-500 text-white">
            <tr>
                <th class="py-2 px-4 text-left">ID</th>
                <th class="py-2 px-4 text-left">Produk</th>
            </tr>
        </thead>
        <tbody class="text-gray-700">

            {{-- Data statis dulu --}}
            <tr class="border-b hover:bg-gray-100">
                <td class="py-2 px-4">1</td>
                <td class="py-2 px-4">Laptop</td>
            </tr>

            <tr class="border-b hover:bg-gray-100">
                <td class="py-2 px-4">2</td>
                <td class="py-2 px-4">Mouse</td>
            </tr>

            <tr class="hover:bg-gray-100">
                <td class="py-2 px-4">3</td>
                <td class="py-2 px-4">Keyboard</td>
            </tr>

        </tbody>
    </table>
</div>

@endsection