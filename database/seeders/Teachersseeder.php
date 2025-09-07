<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class Teachersseeder extends Seeder
{
    public function run()
    {
        DB::table('teachers')->insert([
            'imager' => 'default.jpg', // صورة افتراضية
            'first_name' => 'John',  // يمكنك استبداله باسم آخر
            'last_name' => 'Doe',    // يمكنك استبداله باسم آخر
            'email' => '12580@gmail.com',
            'phone_number' => '0123456789',  // يمكنك إضافة رقم الهاتف المناسب
            'address' => '123 Main St',
            'subject' => 'Mathematics',  // يمكنك تغيير المادة
            'level' => 'High School',  // تغيير المستوى إذا لزم الأمر
            // 'password' => Hash::make('password123'),  // هنا كلمة المرور مشفرة
            'password'=>'12580',
            'hire_date' => '2021-09-01',  // يمكنك تغيير تاريخ التوظيف
            'status' => 'actif',  // وضع الحالة
        ]);
    }
}
