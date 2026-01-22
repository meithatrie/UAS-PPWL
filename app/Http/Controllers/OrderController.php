<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected string $title = "Pemesanan";

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $columns = [
                'id',
                'created_at',
                'trx_number',
                'total_amount',
                'description',
            ];
            $totalData = Order::count();

            $limit = $request->input('length');   // jumlah data per halaman
            $start = $request->input('start');    // offset

            $order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir');

            $query = Order::query();

            // jika tidak ada filter tanggal, buat default pertanggal hari ini
            $start_date =  Carbon::now()->startOfDay();
            $end_date =  Carbon::now()->endOfDay();

            // Filter tanggal peminjaman
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $start_date = $request->start_date;
                $end_date = $request->end_date;
            }

            $query->whereBetween('created_at', [
                $start_date,
                $end_date
            ]);

            // Search filter
            if (!empty($request->input('search.value'))) {
                $search = $request->input('search.value');
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%");
                });
            }

            $totalFiltered = $query->count();

            $data = $query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            return response()->json([
                "draw" => intval($request->input('draw')),
                "recordsTotal" => $totalData,
                "recordsFiltered" => $totalFiltered,
                "data" => $data
            ]);
        }

        return view('orders.index', ['title' => $this->title]);
    }

    public function create()
    {
        return view('orders.create', [
            'title' => $this->title,
            'products' => Product::where('stock', '>', 0)->get(),
        ]);
    }

    public function store(Request $request)
    {
        // Validasi
        $data = $request->validate([
            'description' => 'nullable|string',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $total = collect($data['items'])->sum(function ($item) {
            return $item['quantity'] * $item['price'];
        });

        $trxNumber = now()->format('Ymd') . '' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();

        try {

            $order = Order::create([
                'trx_number' => $trxNumber,
                'total' => $total,
                'description' => $data['description'],
                'created_by' => Auth::id()
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw new HttpResponseException(response()->json([
                        'message' => "Stok '{$product->name}' tidak mencukupi.",
                    ], 400));
                }

                $subtotal = $item['quantity'] * $item['price'];

                $order->details()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'sub_total' => $subtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan.',
                'redirect' => route('orders.create')
            ], 201);
        } catch (HttpResponseException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function show(Order $order)
    {
        return view('orders.show', ['title' => $this->title, 'data' => $order]);
    }
}
