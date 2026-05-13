<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Mahasiswa</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-green-400 to-blue-500 p-6 rounded-lg shadow-xl">
                <h3 class="text-2xl font-bold text-white mb-6">Form Tambah Data</h3>
                <form action="{{ route('mahasiswa.store') }}" method="POST" class="bg-white p-6 rounded-lg">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700">NIM</label>
                        <input type="text" name="nim" class="w-full border rounded px-3 py-2" value="{{ old('nim') }}">
                        @error('nim') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Nama</label>
                        <input type="text" name="nama" class="w-full border rounded px-3 py-2" value="{{ old('nama') }}">
                        @error('nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Jurusan</label>
                        <input type="text" name="jurusan" class="w-full border rounded px-3 py-2" value="{{ old('jurusan') }}">
                        @error('jurusan') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Email</label>
                        <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ old('email') }}">
                        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
                        <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>