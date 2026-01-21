<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * Riwayat transaksi
     */
    public function index()
    {
        $transactions = Transaction::with('user')
            ->latest()
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Halaman kasir
     */
    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('products'));
    }

    /**
     * Simpan transaksi (MULTI PRODUCT)
     */
    public function store(Request $request)
    {
        $request->validate([
            'products'           => ['required', 'array', 'min:1'],
            'products.*.id'      => ['required', 'exists:products,id'],
            'products.*.qty'     => ['required', 'integer', 'min:1'],
            'paid'               => ['required', 'integer', 'min:0'],
        ]);

        DB::beginTransaction();

        try {
            $total = 0;
            $items = [];

            // Lock semua produk
            $productIds = collect($request->products)->pluck('id');
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($request->products as $item) {
                $product = $products[$item['id']];
                $qty = $item['qty'];

                if ($product->stock < $qty) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi");
                }

                $subtotal = $product->price * $qty;
                $total += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'price'      => $product->price,
                    'qty'        => $qty,
                    'subtotal'   => $subtotal,
                ];
            }

            if ($request->paid < $total) {
                throw new \Exception('Uang bayar kurang');
            }

            // Simpan transaksi
            $transaction = Transaction::create([
                'transaction_code' => 'TRX-' . now()->format('YmdHis'),
                'user_id'          => Auth::id(),
                'total'            => $total,
                'paid'             => $request->paid,
                'change'           => $request->paid - $total,
            ]);

            // Simpan item + kurangi stok
            foreach ($items as $item) {
                $transaction->items()->create($item);

                Product::where('id', $item['product_id'])
                    ->decrement('stock', $item['qty']);
            }

            DB::commit();

            return redirect()
                ->route('transactions.show', $transaction->id)
                ->with('success', 'Transaksi berhasil disimpan');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Detail / STRUK
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'items.product']);

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        abort(404);
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort(404);
    }

    /**
     * Hapus transaksi
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}
