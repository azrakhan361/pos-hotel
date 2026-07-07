<?php
namespace App\Http\Controllers;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller {
    public function index() {
        $expenses = Expense::latest()->paginate(15);
        $totalExpenses = Expense::sum('amount');
        return view('expenses.index', compact('expenses', 'totalExpenses'));
    }
    public function create() { return view('expenses.create'); }
    public function store(Request $request) {
        $request->validate(['title' => 'required', 'amount' => 'required|numeric|min:0', 'date' => 'required|date']);
        Expense::create($request->only(['title', 'amount', 'category', 'date', 'description']));
        return redirect()->route('expenses.index')->with('success', 'Expense added!');
    }
    public function edit(Expense $expense) { return view('expenses.edit', compact('expense')); }
    public function update(Request $request, Expense $expense) {
        $request->validate(['title' => 'required', 'amount' => 'required|numeric|min:0', 'date' => 'required|date']);
        $expense->update($request->only(['title', 'amount', 'category', 'date', 'description']));
        return redirect()->route('expenses.index')->with('success', 'Expense updated!');
    }
    public function destroy(Expense $expense) {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted!');
    }
}
