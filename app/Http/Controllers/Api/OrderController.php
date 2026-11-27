<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // 1. Получение списка всех заказов
    public function index()
    {
        return Order::with('customer')->get();
    }

    // 2. Получение заказа по ID с информацией о покупателе и товарах
    public function show(Order $order)
    {
        return $order->load('customer', 'orderProducts.product');
    }

    // 3. Создание нового заказа
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'products' => 'required|string' // Принимаем как строку
        ]);

        // Декодируем JSON строку в массив
        $products = json_decode($validated['products'], true);

        if (!is_array($products) || empty($products)) {
            return response()->json(['message' => 'Неверный формат products'], 422);
        }

        // Валидация каждого товара
        foreach ($products as $item) {
            if (!isset($item['product_id']) || !isset($item['quantity'])) {
                return response()->json(['message' => 'Каждый товар должен содержать product_id и quantity'], 422);
            }
        }

        return DB::transaction(function () use ($validated, $products) {
            $order = Order::create([
                'customer_id' => $validated['customer_id'],
                'total_price' => 0,
                'status' => 'new'
            ]);

            $totalPrice = 0;

            foreach ($products as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->quantity < $item['quantity']) {
                    abort(422, "Недостаточно товара: {$product->name}. Доступно: {$product->quantity}");
                }

                $itemTotal = $product->price * $item['quantity'];
                $totalPrice += $itemTotal;

                $order->orderProducts()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);

                $product->decrement('quantity', $item['quantity']);
            }

            $order->update(['total_price' => $totalPrice]);

            return $order->load('customer', 'orderProducts.product');
        });
    }

    // 4. Изменение статуса заказа
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:new,processing,shipped,delivered,cancelled'
        ]);

        $order->update($validated);
        return $order;
    }

    // 5. Удаление заказа
    public function destroy(Order $order)
    {
        $order->orderProducts()->delete();
        $order->delete();
        return response()->noContent();
    }
}
