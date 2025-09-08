<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Vendor;

class UserVendorSeeder extends Seeder
{
    public function run()
    {
        // حذف الحسابات السابقة لتجنب الأخطاء
        User::whereIn('email', ['admin@example.com','user@example.com'])->delete();
        Vendor::where('email', 'vendor@example.com')->delete();

        // 🔹 حساب أدمن
        User::create([
            'full_name' => 'Admin Test',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role_id' => 1, // تأكد أن هذه القيمة موجودة في جدول user_roles
        ]);

        // 🔹 حساب مستخدم عادي
        User::create([
            'full_name' => 'Regular User',
            'username' => 'user',
            'email' => 'user@example.com',
            'password' => bcrypt('user123'),
            'role_id' => 2, // تأكد أن هذه القيمة موجودة في جدول user_roles
        ]);

        // 🔹 حساب بائع
        Vendor::create([
            'name' => 'Test Vendor',
            'birth_date' => '1990-01-01',
            'gender' => 'M',
            'email' => 'vendor@example.com',
            'password' => bcrypt('vendor123'),
            'phone' => '777123456',
            'grocery_name' => 'Test Grocery',
            'grocery_location' => 'Sana\'a',
            'accept_conditions' => 1,
            'role_id' => 3, // تأكد أن هذه القيمة موجودة في جدول user_roles للبائع
        ]);
    }
}
