<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('products.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Kode Produk</label>
                        <input type="text" name="code"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Nama Produk</label>
                        <input type="text" name="name"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Harga</label>
                        <input type="number" name="price"
                               class="w-full border rounded px-3 py-2"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Stok</label>
                        <input type="number" name="stock"
                               class="w-full border rounded px-3 py-2"
                               value="0">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Satuan</label>
                        <input type="text" name="unit"
                               class="w-full border rounded px-3 py-2"
                               value="pcs">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Status</label>
                        <select name="is_active"
                                class="w-full border rounded px-3 py-2">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('products.index') }}"
                           class="px-4 py-2 border rounded">
                            Batal
                        </a>

                        <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
