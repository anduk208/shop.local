<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // 1. Получение списка всех покупателей
    public function index()
    {
        return Customer::all();
    }

    // 2. Получение покупателя по ID
    public function show(Customer $customer)
    {
        return $customer;
    }

    // 3. Создание покупателя
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'required|string|max:20'
        ]);


        return Customer::create($validated);
    }

    // 4. Редактирование покупателя
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => "required|email|unique:customers,email,{$customer->id}",
            'phone' => 'required|string|max:20'
        ]);

        $customer->update($validated);
        return $customer;
    }

    // 5. Удаление покупателя
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->noContent();
    }
}
