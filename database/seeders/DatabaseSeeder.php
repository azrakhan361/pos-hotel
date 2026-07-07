<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Product;
use App\Models\HotelTable;
use App\Models\Staff;
use App\Models\User;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@royalgrand.com',
            'password' => Hash::make('admin123'),
        ]);

        // Categories
        $cats = ['Tea & Beverages', 'Breakfast', 'Lunch', 'Dinner', 'Snacks', 'Desserts'];
        foreach ($cats as $cat) {
            Category::create(['name' => $cat, 'status' => 'active']);
        }

        // Products
        $products = [
            ['Tea & Beverages', 'Doodh Pati Chai', 50],
            ['Tea & Beverages', 'Green Tea', 80],
            ['Tea & Beverages', 'Coffee', 100],
            ['Tea & Beverages', 'Cold Drink', 60],
            ['Breakfast', 'Paratha', 40],
            ['Breakfast', 'Anda (Egg)', 30],
            ['Breakfast', 'Halwa Puri', 120],
            ['Lunch', 'Chicken Karahi', 350],
            ['Lunch', 'Mutton Karahi', 500],
            ['Lunch', 'Dal Chawal', 180],
            ['Lunch', 'Biryani (Half)', 200],
            ['Dinner', 'BBQ Platter', 600],
            ['Dinner', 'Seekh Kabab', 250],
            ['Snacks', 'Samosa', 20],
            ['Snacks', 'Pakora', 30],
            ['Desserts', 'Kheer', 80],
            ['Desserts', 'Gulab Jamun', 60],
        ];

        foreach ($products as [$catName, $name, $price]) {
            $cat = Category::where('name', $catName)->first();
            if ($cat) {
                Product::create(['category_id' => $cat->id, 'name' => $name, 'price' => $price, 'status' => 'active']);
            }
        }

        // Tables
        for ($i = 1; $i <= 10; $i++) {
            HotelTable::create(['name' => 'Table ' . $i, 'capacity' => 4, 'status' => 'available']);
        }
        HotelTable::create(['name' => 'VIP Room', 'capacity' => 8, 'status' => 'available']);
        HotelTable::create(['name' => 'Banquet Hall', 'capacity' => 50, 'status' => 'available']);

        // Staff
        $staff = [
            ['name' => 'Muhammad Ali', 'role' => 'Manager', 'phone' => '0300-1234567', 'salary' => 35000],
            ['name' => 'Ahmed Khan', 'role' => 'Head Chef', 'phone' => '0301-2345678', 'salary' => 28000],
            ['name' => 'Bilal Hussain', 'role' => 'Waiter', 'phone' => '0302-3456789', 'salary' => 18000],
            ['name' => 'Usman Raza', 'role' => 'Waiter', 'phone' => '0303-4567890', 'salary' => 18000],
            ['name' => 'Farhan Malik', 'role' => 'Cashier', 'phone' => '0304-5678901', 'salary' => 22000],
        ];
        foreach ($staff as $s) {
            \App\Models\Staff::create(array_merge($s, ['status' => 'active', 'joined_date' => '2024-01-01']));
        }
    }
}
