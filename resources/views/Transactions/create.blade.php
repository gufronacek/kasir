<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaksi Penjualan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <h1 class="text-lg font-bold mb-4">Kasir</h1>

                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf

                    {{-- PILIH PRODUK --}}
                    <div class="flex gap-2 mb-4">
                        <select id="product" class="border rounded px-3 py-2 w-full">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-price="{{ $product->price }}">
                                    {{ $product->name }} -
                                    Rp {{ number_format($product->price,0,',','.') }}
                                </option>
                            @endforeach
                        </select>

                        <input type="number"
                               id="qty"
                               min="1"
                               class="border rounded px-3 py-2 w-24"
                               placeholder="Qty">

                        <button type="button"
                                onclick="addItem()"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                            Tambah
                        </button>
                    </div>

                    {{-- TABEL KERANJANG --}}
                    <table class="w-full text-sm mb-4 border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 text-left">Produk</th>
                                <th class="p-2 text-right">Harga</th>
                                <th class="p-2 text-center">Qty</th>
                                <th class="p-2 text-right">Subtotal</th>
                                <th class="p-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart">
                            <tr>
                                <td colspan="5" class="p-3 text-center text-gray-500">
                                    Belum ada produk
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- TOTAL --}}
                    <div class="mb-4 text-right font-bold text-lg">
                        Total: Rp <span id="total">0</span>
                    </div>

                    {{-- INPUT TOTAL (HIDDEN) --}}
                    <input type="hidden" name="total" id="total_input">

                    {{-- UANG BAYAR --}}
                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Uang Bayar</label>
                        <input type="number"
                               name="paid"
                               class="w-full border rounded px-3 py-2"
                               min="0"
                               required>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex gap-2">
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Simpan Transaksi
                        </button>

                        <a href="{{ route('dashboard') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            Batal
                        </a>
                    </div>
                </form>

            </div>

        </div>
    </div>

    {{-- SCRIPT MULTI PRODUCT --}}
    <script>
        let cart = [];
        let total = 0;

        function addItem() {
            const select = document.getElementById('product');
            const qtyInput = document.getElementById('qty');

            const productId = select.value;
            const qty = parseInt(qtyInput.value);

            if (!productId || isNaN(qty) || qty <= 0) return;

            const option = select.selectedOptions[0];
            const name = option.dataset.name;
            const price = parseInt(option.dataset.price);

            const existingIndex = cart.findIndex(item => item.id == productId);

            if (existingIndex !== -1) {
                cart[existingIndex].qty += qty;
                cart[existingIndex].subtotal =
                    cart[existingIndex].qty * cart[existingIndex].price;
            } else {
                cart.push({
                    id: productId,
                    name,
                    price,
                    qty,
                    subtotal: price * qty
                });
            }

            select.value = '';
            qtyInput.value = '';

            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function renderCart() {
            const tbody = document.getElementById('cart');
            tbody.innerHTML = '';
            total = 0;

            if (cart.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500">
                            Belum ada produk
                        </td>
                    </tr>
                `;
            }

            cart.forEach((item, index) => {
                total += item.subtotal;

                tbody.innerHTML += `
                    <tr class="border-t">
                        <td class="p-2">${item.name}</td>
                        <td class="p-2 text-right">
                            Rp ${item.price.toLocaleString()}
                        </td>
                        <td class="p-2 text-center">${item.qty}</td>
                        <td class="p-2 text-right">
                            Rp ${item.subtotal.toLocaleString()}
                        </td>
                        <td class="p-2 text-center">
                            <button type="button"
                                    onclick="removeItem(${index})"
                                    class="text-red-600 hover:underline">
                                Hapus
                            </button>
                        </td>

                        <input type="hidden" name="products[${index}][id]" value="${item.id}">
                        <input type="hidden" name="products[${index}][qty]" value="${item.qty}">
                    </tr>
                `;
            });

            document.getElementById('total').innerText = total.toLocaleString();
            document.getElementById('total_input').value = total;
        }
    </script>
</x-app-layout>
