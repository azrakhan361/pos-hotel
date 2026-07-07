<?php
namespace App\Http\Controllers;
use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller {
    public function index() {
        $staff = Staff::latest()->paginate(15);
        return view('staff.index', compact('staff'));
    }
    public function create() { return view('staff.create'); }
    public function store(Request $request) {
        $request->validate(['name' => 'required', 'role' => 'required']);
        Staff::create($request->only(['name', 'role', 'phone', 'salary', 'joined_date', 'status']));
        return redirect()->route('staff.index')->with('success', 'Staff added!');
    }
    public function edit(Staff $staff) { return view('staff.edit', compact('staff')); }
    public function update(Request $request, Staff $staff) {
        $request->validate(['name' => 'required', 'role' => 'required']);
        $staff->update($request->only(['name', 'role', 'phone', 'salary', 'joined_date', 'status']));
        return redirect()->route('staff.index')->with('success', 'Staff updated!');
    }
    public function destroy(Staff $staff) {
        $staff->delete();
        return redirect()->route('staff.index')->with('success', 'Staff deleted!');
    }
}
