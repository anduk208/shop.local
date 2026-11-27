<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Создаем 5 категорий
        $categories = [
            Category::create(['name' => 'Электроника', 'description' => 'Смартфоны, ноутбуки и гаджеты']),
            Category::create(['name' => 'Одежда', 'description' => 'Мужская и женская одежда']),
            Category::create(['name' => 'Бытовая техника', 'description' => 'Техника для дома и кухни']),
            Category::create(['name' => 'Аксессуары', 'description' => 'Часы, очки и рюкзаки']),
            Category::create(['name' => 'Мебель', 'description' => 'Диваны, столы и кресла']),
        ];

        // 2. Создаем 15 товаров (по 3 на каждую категорию)
        // Электроника
        $p1 = Product::create(['category_id' => $categories[0]->id, 'name' => 'Смартфон', 'description' => 'Мощный смартфон', 'price' => 50000.00, 'quantity' => 10, 'is_available' => true]);
        $p2 = Product::create(['category_id' => $categories[0]->id, 'name' => 'Ноутбук', 'description' => 'Игровой ноутбук', 'price' => 80000.00, 'quantity' => 5, 'is_available' => true]);
        $p3 = Product::create(['category_id' => $categories[0]->id, 'name' => 'Планшет', 'description' => 'Планшет для работы', 'price' => 30000.00, 'quantity' => 8, 'is_available' => true]);

        // Одежда
        $p4 = Product::create(['category_id' => $categories[1]->id, 'name' => 'Футболка', 'description' => 'Хлопковая футболка', 'price' => 1500.00, 'quantity' => 50, 'is_available' => true]);
        $p5 = Product::create(['category_id' => $categories[1]->id, 'name' => 'Джинсы', 'description' => 'Классические джинсы', 'price' => 4000.00, 'quantity' => 30, 'is_available' => true]);
        $p6 = Product::create(['category_id' => $categories[1]->id, 'name' => 'Куртка', 'description' => 'Зимняя куртка', 'price' => 12000.00, 'quantity' => 15, 'is_available' => true]);

        // Бытовая техника
        $p7 = Product::create(['category_id' => $categories[2]->id, 'name' => 'Холодильник', 'description' => 'Двухкамерный холодильник', 'price' => 60000.00, 'quantity' => 4, 'is_available' => true]);
        $p8 = Product::create(['category_id' => $categories[2]->id, 'name' => 'Стиральная машина', 'description' => 'Автомат', 'price' => 45000.00, 'quantity' => 6, 'is_available' => true]);
        $p9 = Product::create(['category_id' => $categories[2]->id, 'name' => 'Микроволновка', 'description' => 'СВЧ печь', 'price' => 10000.00, 'quantity' => 12, 'is_available' => true]);

        // Аксессуары
        $p10 = Product::create(['category_id' => $categories[3]->id, 'name' => 'Часы', 'description' => 'Наручные часы', 'price' => 15000.00, 'quantity' => 20, 'is_available' => true]);
        $p11 = Product::create(['category_id' => $categories[3]->id, 'name' => 'Очки', 'description' => 'Солнцезащитные очки', 'price' => 5000.00, 'quantity' => 25, 'is_available' => true]);
        $p12 = Product::create(['category_id' => $categories[3]->id, 'name' => 'Рюкзак', 'description' => 'Городской рюкзак', 'price' => 3500.00, 'quantity' => 40, 'is_available' => true]);

        // Мебель
        $p13 = Product::create(['category_id' => $categories[4]->id, 'name' => 'Диван', 'description' => 'Угловой диван', 'price' => 35000.00, 'quantity' => 3, 'is_available' => true]);
        $p14 = Product::create(['category_id' => $categories[4]->id, 'name' => 'Стол', 'description' => 'Письменный стол', 'price' => 15000.00, 'quantity' => 7, 'is_available' => true]);
        $p15 = Product::create(['category_id' => $categories[4]->id, 'name' => 'Кресло', 'description' => 'Офисное кресло', 'price' => 12000.00, 'quantity' => 9, 'is_available' => true]);

        // 3. Создаем 5 покупателей
        $customers = [
            Customer::create(['full_name' => 'Иван Иванов', 'email' => 'ivan@example.com', 'phone' => '+79001112233']),
            Customer::create(['full_name' => 'Мария Петрова', 'email' => 'maria@example.com', 'phone' => '+79004445566']),
            Customer::create(['full_name' => 'Алексей Сидоров', 'email' => 'alexey@example.com', 'phone' => '+79007778899']),
            Customer::create(['full_name' => 'Елена Смирнова', 'email' => 'elena@example.com', 'phone' => '+79001234567']),
            Customer::create(['full_name' => 'Дмитрий Кузнецов', 'email' => 'dmitry@example.com', 'phone' => '+79009876543']),
        ];

        // 4. Создаем 5 заказов (минимум 1 товар в каждом, используя hasMany через OrderProduct)

        // Заказ 1 (Покупатель 1): 1 товар (Смартфон)
        $order1 = Order::create(['customer_id' => $customers[0]->id, 'total_price' => 0, 'status' => 'new']);
        $order1->orderProducts()->create(['product_id' => $p1->id, 'quantity' => 1, 'price' => $p1->price]);
        $order1->update(['total_price' => $p1->price]);

        // Заказ 2 (Покупатель 2): 2 товара (Футболки и Джинсы)
        $order2 = Order::create(['customer_id' => $customers[1]->id, 'total_price' => 0, 'status' => 'processing']);
        $order2->orderProducts()->create(['product_id' => $p4->id, 'quantity' => 2, 'price' => $p4->price]);
        $order2->orderProducts()->create(['product_id' => $p5->id, 'quantity' => 1, 'price' => $p5->price]);
        $order2->update(['total_price' => ($p4->price * 2) + $p5->price]);

        // Заказ 3 (Покупатель 3): 1 товар (Холодильник)
        $order3 = Order::create(['customer_id' => $customers[2]->id, 'total_price' => 0, 'status' => 'shipped']);
        $order3->orderProducts()->create(['product_id' => $p7->id, 'quantity' => 1, 'price' => $p7->price]);
        $order3->update(['total_price' => $p7->price]);

        // Заказ 4 (Покупатель 4): 2 товара (Часы и Рюкзак)
        $order4 = Order::create(['customer_id' => $customers[3]->id, 'total_price' => 0, 'status' => 'delivered']);
        $order4->orderProducts()->create(['product_id' => $p10->id, 'quantity' => 1, 'price' => $p10->price]);
        $order4->orderProducts()->create(['product_id' => $p12->id, 'quantity' => 1, 'price' => $p12->price]);
        $order4->update(['total_price' => $p10->price + $p12->price]);

        // Заказ 5 (Покупатель 5): 1 товар (Диван)
        $order5 = Order::create(['customer_id' => $customers[4]->id, 'total_price' => 0, 'status' => 'cancelled']);
        $order5->orderProducts()->create(['product_id' => $p13->id, 'quantity' => 1, 'price' => $p13->price]);
        $order5->update(['total_price' => $p13->price]);
    }
}
