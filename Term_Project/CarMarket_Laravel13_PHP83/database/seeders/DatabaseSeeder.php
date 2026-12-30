<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) throw new \RuntimeException('Demo credentials are forbidden in production.');
        $admin = User::updateOrCreate(['email' => 'admin@demo.test'], ['name' => 'مدير النظام', 'password' => 'ChangeMe123!', 'role' => 'admin', 'is_active' => true]);
        $seller = User::updateOrCreate(['email' => 'seller@demo.test'], ['name' => 'المدير', 'password' => 'ChangeMe123!', 'role' => 'advertiser', 'is_active' => true]);
        $customer = User::updateOrCreate(['email' => 'customer@demo.test'], ['name' => 'عميل تجريبي', 'password' => 'ChangeMe123!', 'role' => 'customer', 'is_active' => true]);
        $samples = [
            ['تويوتا كامري 2023 بحالة ممتازة', 'Toyota', 'Camry', 2023, 'used', 'sale', 5400, 'دمشق', 'automatic', 'petrol'],
            ['هيونداي توسان 2025 جديدة', 'Hyundai', 'Tucson', 2025, 'new', 'sale', 7800, 'حلب', 'automatic', 'petrol'],
            ['مرسيدس C200 للإيجار اليومي', 'Mercedes', 'C200', 2022, 'used', 'rent', 30, 'ريف دمشق', 'automatic', 'petrol'],
            ['نيسان باترول للإيجار', 'Nissan', 'Patrol', 2024, 'used', 'rent', 42, 'حمص', 'automatic', 'petrol'],
            ['كيا سبورتاج 2021 للبيع', 'Kia', 'Sportage', 2021, 'used', 'sale', 3600, 'صحنايا', 'automatic', 'petrol'],
            ['تسلا موديل 3 2024', 'Tesla', 'Model 3', 2024, 'used', 'sale', 9200, 'النبك', 'automatic', 'electric'],
            ['تويوتا كورولا للإيجار', 'Toyota', 'Corolla', 2023, 'used', 'rent', 16, 'ريف دمشق', 'automatic', 'hybrid'],
            ['فورد موستانج 2022 للبيع', 'Ford', 'Mustang', 2022, 'used', 'sale', 6900, 'ادلب', 'automatic', 'petrol'],
        ];
        foreach ($samples as $s) Car::firstOrCreate(['title' => $s[0], 'user_id' => $seller->id], ['brand' => $s[1], 'model' => $s[2], 'year' => $s[3], 'condition' => $s[4], 'listing_type' => $s[5], 'price' => $s[6], 'currency' => 'ل.س', 'mileage' => $s[4] === 'new' ? 0 : 35000, 'city' => $s[7], 'transmission' => $s[8], 'fuel' => $s[9], 'description' => 'إعلان تجريبي لشرح طريقة عمل المنصة. تواصل مع المُعلن للحصول على التفاصيل الكاملة عن المركبة.', 'status' => 'approved', 'approved_at' => now()]);
    }
}
