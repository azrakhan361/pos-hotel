<?php
namespace App\Http\Controllers;
use App\Models\HotelTable;
use Illuminate\Http\Request;

class TableController extends Controller {
    public function index() {
        $tables = HotelTable::latest()->paginate(15);
        return view('tables.index', compact('tables'));
    }
    public function create() { return view('tables.create'); }
    public function store(Request $request) {
        $request->validate(['name' => 'required|string|max:255', 'capacity' => 'required|integer|min:1']);
        HotelTable::create($request->only(['name', 'capacity', 'status']) + ['status' => 'available']);
        return redirect()->route('tables.index')->with('success', 'Table added!');
    }
    public function edit(HotelTable $table) { return view('tables.edit', compact('table')); }
    public function update(Request $request, HotelTable $table) {
        $request->validate(['name' => 'required|string|max:255', 'capacity' => 'required|integer|min:1']);
        $table->update($request->only(['name', 'capacity', 'status']));
        return redirect()->route('tables.index')->with('success', 'Table updated!');
    }
    public function destroy(HotelTable $table) {
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Table deleted!');
    }
}
