<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;


class OrderController extends Controller
{
   public function index()
    {
        $orders = Order::whereHas('orderItems', fn($q) => $q->where('quantity', '>', 0))
        ->with(['orderItems' => fn($q) => $q->where('quantity', '>', 0)->with('menu')])
        ->get();

        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('order.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|numeric|min:1',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:0',
        ]);

        // Pastikan ada minimal satu item yang dipesan > 0
        if (!collect($request->items)->contains(fn($item) => $item['quantity'] > 0)) {
            return back()->withErrors(['items' => 'Minimal satu menu harus dipesan.'])->withInput();
        }

        $total = 0;
        $validItems = [];

        foreach ($request->items as $item) {
            $menu = Menu::findOrFail($item['menu_id']);
            $subtotal = $menu->price * $item['quantity'];

            $validItems[] = [
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => $total,
        ]);

        foreach ($validItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['menu_id'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load('orderItems.menu');
        return view('order.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load('orderItems');
        $menus = Menu::all();
        return view('order.edit', compact('order', 'menus'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|numeric|min:1',
            'items' => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:0',
        ]);

        if (!collect($request->items)->contains(fn($item) => $item['quantity'] > 0)) {
            return back()->withErrors(['items' => 'Minimal satu menu harus dipesan.'])->withInput();
        }

        $total = 0;
        $validItems = [];

        foreach ($request->items as $item) {
            $menu = Menu::findOrFail($item['menu_id']);
            $subtotal = $menu->price * $item['quantity'];

            $validItems[] = [
                'menu_id' => $menu->id,
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        $order->update([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => $total,
        ]);

        // Hapus order item lama, lalu buat yang baru
        $order->orderItems()->delete();

        foreach ($validItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['menu_id'],
                'quantity' => $item['quantity'],
                'subtotal' => $item['subtotal'],
            ]);
        }

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->orderItems()->delete();
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function print(Order $order)
    {
        $order->load('orderItems.menu');

        $pdf = Pdf::loadView('order.print', compact('order'));
        $filename = 'Struk_Pesanan_' . $order->id . '.pdf';

        return $pdf->stream($filename);
    }
}
