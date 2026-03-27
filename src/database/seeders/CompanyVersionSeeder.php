<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyVersion;

class CompanyVersionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyVersion::create([
            'company_id' => 1,
            'version' => 1,
            'data' => '{"name":"\u0422\u041e\u0412 \u0423\u043a\u0440\u0430\u0457\u043d\u0441\u044c\u043a\u0430 \u0435\u043d\u0435\u0440\u0433\u0435\u0442\u0438\u0447\u043d\u0430 \u0431\u0456\u0440\u0436\u0430","edrpou":"3705783946","address":"01001, \u0423\u043a\u0440\u0430\u0457\u043d\u0430, \u043c. \u041a\u0438\u0457\u0432, \u0432\u0443\u043b. \u0425\u0440\u0435\u0449\u0430\u0442\u0438\u043a, 44"}',
        ]);
        CompanyVersion::create([
            'company_id' => 1,
            'version' => 2,
            'data' => '{"name":"\u0422\u041e\u0412 \u0423\u043a\u0440\u0430\u0457\u043d\u0441\u044c\u043a\u0430 \u0435\u043d\u0435\u0440\u0433\u0435\u0442\u0438\u0447\u043d\u0430 \u0431\u0456\u0440\u0436\u0430 44","edrpou":"3705783946","address":"01001, \u0423\u043a\u0440\u0430\u0457\u043d\u0430, \u043c. \u041a\u0438\u0457\u0432, \u0432\u0443\u043b. \u0425\u0440\u0435\u0449\u0430\u0442\u0438\u043a, 44"}',
        ]);
        CompanyVersion::create([
            'company_id' => 1,
            'version' => 3,
            'data' => '{"name":"\u0422\u041e\u0412 \u0423\u043a\u0440\u0430\u0457\u043d\u0441\u044c\u043a\u0430 \u0435\u043d\u0435\u0440\u0433\u0435\u0442\u0438\u0447\u043d\u0430 \u0431\u0456\u0440\u0436\u0430 4455","edrpou":"3705783946","address":"01001, \u0423\u043a\u0440\u0430\u0457\u043d\u0430, \u043c. \u041a\u0438\u0457\u0432, \u0432\u0443\u043b. \u0425\u0440\u0435\u0449\u0430\u0442\u0438\u043a, 44"}',
        ]);
    }
}
