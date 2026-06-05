<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Главная страница со списком
    public function index() {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

    // Страница с формой добавления
    public function create() {
        return view('orders.create');
    }

    // Сохранение новой заявки в базу
    public function store(Request $request) {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'car_model' => 'required|string|max:255',
            'license_plate' => 'required|string|max:20',
            'service_type' => 'required|string',
        ]);

        Order::create($validated);

        return redirect()->route('orders.index')->with('success', 'Заказ-наряд успешно оформлен!');
    }
}
