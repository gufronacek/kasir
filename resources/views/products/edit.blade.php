<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Kode Produk</label>
                        <input type="text" name="code"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('code', $product->code) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Nama Produk</label>
                        <input type="text" name="name"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('name', $product->name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Harga</label>
                        <input type="number" name="price"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('price', $product->price) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Stok</label>
                        <input type="number" name="stock"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('stock', $product->stock) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Satuan</label>
                        <input type="text" name="unit"
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('unit', $product->unit) }}" required>
                    </div>

                    <div class="mb-6 flex items-center">
                        <input type="checkbox" name="is_active" value="1"
                            class="mr-2"
                            {{ $product->is_active ? 'checked' : '' }}>
                        <label>Aktif</label>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Update
                        </button>

                        <a href="{{ route('products.index') }}"
                            class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
