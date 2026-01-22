<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    protected string $title = "Produk";

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $columns = [
                'id',
                'name',
                'category',
                'price',
                'stock',
                'description',
                'created_at'
            ];
            $totalData = Product::count();

            $limit = $request->input('length');   // jumlah data per halaman
            $start = $request->input('start');    // offset

            $order = $columns[$request->input('order.0.column')];
            $dir = $request->input('order.0.dir');

            $query = Product::query();

            // Search filter
            if (!empty($request->input('search.value'))) {
                $search = $request->input('search.value');
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            }

            $totalFiltered = $query->count();

            $data = $query
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get()
                ->map(function ($product) {
                    return [
                        'id'            => $product->id,
                        'name'          => $product->name,
                        'category'      => $product->category->name ?? '-',
                        'price'         => number_format($product->price, 0),
                        'stock'     => $product->stock,
                        'description'   => $product->description,
                        'image'   => $product->image ? asset('storage/' . $product->image) : null,
                        'created_at'    => $product->created_at,
                    ];
                });

            return response()->json([
                "draw" => intval($request->input('draw')),
                "recordsTotal" => $totalData,
                "recordsFiltered" => $totalFiltered,
                "data" => $data
            ]);
        }

        return view('products.index', ['title' => $this->title]);
    }

    public function create()
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();

        return view('products.create', ['title' => $this->title, 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'name' => 'required|string|max:255|min:3|unique:products,name',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        try {

            Product::create([
                'name'        => $request->name,
                'category_id' => $request->category_id,
                'price'       => $request->price,
                'stock'       => $request->stock,
                'image'       => $imagePath,
                'description' => $request->description,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Produk baru berhasil ditambah.',
                'redirect' => route('products.create')
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function edit(Product $product)
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();

        return view('products.edit', [
            'title' => $this->title,
            'categories' => $categories,
            'data' => $product
        ]);
    }

    public function update(Request $request, Product $product)
    {
        // Validasi
        $request->validate([
            'name' => 'required|string|max:255|min:3|unique:products,name,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
        ]);

        $data = $request->only([
            'name',
            'category_id',
            'price',
            'stock',
            'description',
        ]);

        // 👉 Kalau upload gambar baru
        if ($request->hasFile('image')) {

            // hapus gambar lama (jika ada)
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $image = $request->file('image');
            $filename = uniqid() . '_' . time() . '.' . $image->extension();
            $data['image'] = $image->storeAs('products', $filename, 'public');
        }

        try {
            if (!$product) {
                throw new HttpResponseException(response()->json([
                    'success' => false,
                    'message' => "Data tidak ditemukan.",
                ], 404));
            }

            $product->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil di ubah.',
                'redirect' => route('products.edit', $product->id)
            ], 200);
        } catch (HttpResponseException $e) {
            throw $e;
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    public function destroy(Product $product)
    {
        try {
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan.'
                ], 404);
            }

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil dihapus.'
            ]);
        } catch (\Illuminate\Database\QueryException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Produk gagal dihapus karena masih terhubung dengan data lain.'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data.'
            ], 500);
        }
    }
}
