<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Tax;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $address = Address::factory()->create([
            'country' => 'Romania',
            'state' => 'Bucuresti',
            'city' => 'Sector 6',
            'address' => 'Str. Lt. Saidac Gheorghe nr. 4 bl. 35 ap. 86',
            'zip_code' => '060536',
        ]);

        Company::factory()->create([
            'address_id' => $address->id,
            'name' => 'Niculae C. Victor PFA',
            'code' => 'RO31009336',
            'vat_id' => 'RO31009336',
            'registration' => 'F40/4933/13.12.2012',
            'bank_accounts' => json_encode([
                [
                    'bank' => 'BT',
                    'iban' => [
                        'EUR' => 'RO86BTRLEURCRT0551678501',
                        'RON' => 'RO39BTRLRONCRT0551678501',
                        'USD' => 'RO90BTRLUSDCRT0551678501',
                    ],
                    'swift' => 'BTRLRO22',
                ],
            ]),
        ]);

        Company::factory()->create([
            'address_id' => $address->id,
            'name' => 'SC iMărunt SRL',
            'code' => 'RO32813125',
            'vat_id' => 'RO32813125',
            'registration' => 'J40/1970/19.02.2014',
            'bank_accounts' => json_encode([
                [
                    'bank' => 'BT',
                    'iban' => [
                        'RON' => 'RO68BTRLRONCRT0CF6606801',
                        'USD' => 'RO27BTRLUSDCRT0CF6606801',
                    ],
                    'swift' => 'BTRLRO22',
                ],
            ]),
        ]);

        Tax::factory()->create([
            'name' => 'TVA 19%',
            'rate' => 19,
        ]);

        Tax::factory()->create([
            'name' => 'No VAT',
            'rate' => 0,
        ]);

        Currency::factory()->create([
            'name' => 'Euro',
            'code' => 'EUR',
            'symbol' => '€',
            'is_local' => false,
            'auto_update' => true
        ]);
        Currency::factory()->create([
            'name' => 'US Dollar',
            'code' => 'USD',
            'symbol' => '$',
            'is_local' => false,
            'auto_update' => true
        ]);
        Currency::factory()->create([
            'name' => 'GBP',
            'code' => 'GBP',
            'symbol' => '£',
            'is_local' => false,
            'auto_update' => true
        ]);
        Currency::factory()->create([
            'name' => 'RON',
            'code' => 'RON',
            'symbol' => 'RON',
            'is_local' => true,
            'auto_update' => false
        ]);
    }
}
