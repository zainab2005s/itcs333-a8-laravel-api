<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private array $rules = [
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'sometimes|integer|min:0',
    ];

    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    public function store(Request $request)
    {
        $item = Item::create($request->validate($this->rules));

        return response()->json(['data' => $item], 201);
    }

    public function show(string $id)
    {
        return response()->json(['data' => Item::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $item->update($request->validate($this->rules));

        return response()->json(['data' => $item]);
    }

    public function destroy(string $id)
    {
        Item::findOrFail($id)->delete();

        return response()->json(['message' => 'Item deleted']);
    }
}//end
