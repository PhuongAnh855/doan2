<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\FurnitureItem;
use App\Models\Design;
use App\Models\DesignItem;

class DesignController extends Controller
{
    public function index()
    {
        $categories = Category::with('furnitureItems')->get();
        return view('canvas', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'room_width' => 'required|numeric',
            'room_length' => 'required|numeric',
            'total_cost' => 'required|numeric',
            'floor_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'wall_border_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'items' => 'required|array',
            'items.*.color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $design = Design::create([
            'title' => $validated['title'],
            'room_width' => $validated['room_width'],
            'room_length' => $validated['room_length'],
            'total_cost' => $validated['total_cost'],
            'floor_color' => $validated['floor_color'] ?? '#ffffff',
            'wall_border_color' => $validated['wall_border_color'] ?? '#cbd5e1',
        ]);

        foreach ($validated['items'] as $item) {
            DesignItem::create([
                'design_id' => $design->id,
                'furniture_item_id' => $item['furniture_item_id'],
                'pos_x' => $item['pos_x'],
                'pos_y' => $item['pos_y'],
                'rotation' => $item['rotation'] ?? 0,
                'quantity' => 1,
                'price_at_design' => $item['price'],
                'color' => $item['color'] ?? '#dbeafe',
            ]);
        }

        return response()->json(['success' => true, 'message' => 'Lưu bản vẽ và dự toán thành công!']);
    }
}