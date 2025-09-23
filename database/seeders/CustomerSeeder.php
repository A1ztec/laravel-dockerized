<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('/Customer.json');
        $data = json_decode(file_get_contents($file), true);

       

        foreach ($data['customers'] as $customer) {
            Customer::create($customer);
        }
    }
}
