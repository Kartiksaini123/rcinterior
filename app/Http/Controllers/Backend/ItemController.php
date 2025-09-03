<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Item;

class ItemController extends Controller
{
    public function index(Request $request)
{
    $items = Item::orderBy('id', 'desc')->paginate(5);

    if ($request->ajax()) {
        return view('backend.items.partials.table', compact('items'))->render();
    }

    return view('backend.items.index', compact('items'));
}

    public function create()
    {
        return view('backend.items.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Item::create($request->all());
        return redirect()->route('admin.items.index')->with('success', 'Item added successfully.');
    }

    public function edit(Item $item)
    {
        return view('backend.items.edit', compact('item'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $item->update($request->all());
        return redirect()->route('admin.items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Item deleted successfully.');
    }
}