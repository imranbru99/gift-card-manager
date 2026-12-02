<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GiftCardManagerRecord;
use App\Models\GiftCardManagerParty;
use App\Models\GiftCardManagerCash;
use App\Models\GiftCardManagerCrew;
use App\Models\GiftCardManagerSupply;
use App\Models\GiftCardManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Clearlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000024',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@gift-card-manager.test'],
            [
                'name' => 'Omar Hassan Clearlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000000241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@gift-card-manager.test'],
            [
                'name' => 'Layla Aziz Clearlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000000242',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearlane',
            'legal_name' => 'Clearlane Gift Card Manager',
            'tagline' => 'Gift Card Manager in Istanbul',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '124 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000024',
            'company_email' => 'hello@gift-card-manager.test',
            'whatsapp' => '9000000024',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'CLEA-0024',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GiftCardManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Gift Card Manager record 1 · Omar Hassan · Clearlane'],
            [
                'counter_name' => 'Gift Card Manager record 1 · Omar Hassan · Clearlane',
                'sku_code' => 'Istanbul SKU 1',
                'aisle_code' => 'Istanbul Aisle 1',
                'shelf_price' => 496.00,
                'opened_on' => '2026-12-25',
                'source_name' => 'Omar Hassan'
            ]
        );
        GiftCardManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Gift Card Manager record 2 · Layla Aziz · Clearlane'],
            [
                'counter_name' => 'Gift Card Manager record 2 · Layla Aziz · Clearlane',
                'sku_code' => 'Istanbul SKU 2',
                'aisle_code' => 'Istanbul Aisle 2',
                'shelf_price' => 520.00,
                'opened_on' => '2026-12-26',
                'source_name' => 'Layla Aziz'
            ]
        );
        GiftCardManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Gift Card Manager record 3 · Hassan Hassan · Clearlane'],
            [
                'counter_name' => 'Gift Card Manager record 3 · Hassan Hassan · Clearlane',
                'sku_code' => 'Istanbul SKU 3',
                'aisle_code' => 'Istanbul Aisle 3',
                'shelf_price' => 544.00,
                'opened_on' => '2026-12-27',
                'source_name' => 'Hassan Hassan'
            ]
        );
        GiftCardManagerRecord::query()->updateOrCreate(
            ['counter_name' => 'Gift Card Manager record 4 · Yara Aziz · Clearlane'],
            [
                'counter_name' => 'Gift Card Manager record 4 · Yara Aziz · Clearlane',
                'sku_code' => 'Istanbul SKU 4',
                'aisle_code' => 'Istanbul Aisle 4',
                'shelf_price' => 568.00,
                'opened_on' => '2026-12-01',
                'source_name' => 'Yara Aziz'
            ]
        );
        GiftCardManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Gift Card Manager party 1 · Karim Hassan · Clearlane'],
            [
                'shopper_name' => 'Gift Card Manager party 1 · Karim Hassan · Clearlane',
                'loyalty_code' => 'Istanbul Loyalty code 1',
                'visit_count' => 26,
                'preferred_aisle' => 'Istanbul Preferred aisle 1',
                'last_visit_on' => '2026-12-25',
                'condition_note' => 'Gift Card Manager party 1 · Karim Hassan · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 507.00 TRY. It belongs on the Accounts · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Gift Card Manager party 2 · Hiba Aziz · Clearlane'],
            [
                'shopper_name' => 'Gift Card Manager party 2 · Hiba Aziz · Clearlane',
                'loyalty_code' => 'Istanbul Loyalty code 2',
                'visit_count' => 31,
                'preferred_aisle' => 'Istanbul Preferred aisle 2',
                'last_visit_on' => '2026-12-26',
                'condition_note' => 'Gift Card Manager party 2 · Hiba Aziz · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 531.00 TRY. It belongs on the Accounts · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Gift Card Manager party 3 · Samir Hassan · Clearlane'],
            [
                'shopper_name' => 'Gift Card Manager party 3 · Samir Hassan · Clearlane',
                'loyalty_code' => 'Istanbul Loyalty code 3',
                'visit_count' => 36,
                'preferred_aisle' => 'Istanbul Preferred aisle 3',
                'last_visit_on' => '2026-12-27',
                'condition_note' => 'Gift Card Manager party 3 · Samir Hassan · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 555.00 TRY. It belongs on the Accounts · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerParty::query()->updateOrCreate(
            ['shopper_name' => 'Gift Card Manager party 4 · Dina Aziz · Clearlane'],
            [
                'shopper_name' => 'Gift Card Manager party 4 · Dina Aziz · Clearlane',
                'loyalty_code' => 'Istanbul Loyalty code 4',
                'visit_count' => 41,
                'preferred_aisle' => 'Istanbul Preferred aisle 4',
                'last_visit_on' => '2026-12-01',
                'condition_note' => 'Gift Card Manager party 4 · Dina Aziz · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 579.00 TRY. It belongs on the Accounts · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerCash::query()->updateOrCreate(
            ['money_title' => 'Gift Card Manager cash 1 · Rashid Hassan · Clearlane'],
            [
                'money_title' => 'Gift Card Manager cash 1 · Rashid Hassan · Clearlane',
                'payer_name' => 'Rashid Hassan',
                'net_amount' => 518.00,
                'chase_on' => '2026-12-25',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        GiftCardManagerCash::query()->updateOrCreate(
            ['money_title' => 'Gift Card Manager cash 2 · Salma Aziz · Clearlane'],
            [
                'money_title' => 'Gift Card Manager cash 2 · Salma Aziz · Clearlane',
                'payer_name' => 'Salma Aziz',
                'net_amount' => 542.00,
                'chase_on' => '2026-12-26',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        GiftCardManagerCash::query()->updateOrCreate(
            ['money_title' => 'Gift Card Manager cash 3 · Farid Hassan · Clearlane'],
            [
                'money_title' => 'Gift Card Manager cash 3 · Farid Hassan · Clearlane',
                'payer_name' => 'Farid Hassan',
                'net_amount' => 566.00,
                'chase_on' => '2026-12-27',
                'receipt_sent' => true,
                'approved_flag' => true
            ]
        );
        GiftCardManagerCash::query()->updateOrCreate(
            ['money_title' => 'Gift Card Manager cash 4 · Amira Aziz · Clearlane'],
            [
                'money_title' => 'Gift Card Manager cash 4 · Amira Aziz · Clearlane',
                'payer_name' => 'Amira Aziz',
                'net_amount' => 590.00,
                'chase_on' => '2026-12-01',
                'receipt_sent' => false,
                'approved_flag' => false
            ]
        );
        GiftCardManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Gift Card Manager crew 1 · Omar Hassan Clearlane · Clearlane'],
            [
                'crew_name' => 'Gift Card Manager crew 1 · Omar Hassan Clearlane · Clearlane',
                'role_title' => 'Istanbul Role title 1',
                'hired_on' => '2026-12-25',
                'overtime_ok' => true,
                'crew_note' => 'Gift Card Manager crew 1 · Omar Hassan Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 529.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Omar Hassan Clearlane'
            ]
        );
        GiftCardManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Gift Card Manager crew 2 · Layla Aziz Clearlane · Clearlane'],
            [
                'crew_name' => 'Gift Card Manager crew 2 · Layla Aziz Clearlane · Clearlane',
                'role_title' => 'Istanbul Role title 2',
                'hired_on' => '2026-12-26',
                'overtime_ok' => false,
                'crew_note' => 'Gift Card Manager crew 2 · Layla Aziz Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 553.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Layla Aziz Clearlane'
            ]
        );
        GiftCardManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Gift Card Manager crew 3 · Hassan Hassan Clearlane · Clearlane'],
            [
                'crew_name' => 'Gift Card Manager crew 3 · Hassan Hassan Clearlane · Clearlane',
                'role_title' => 'Istanbul Role title 3',
                'hired_on' => '2026-12-27',
                'overtime_ok' => true,
                'crew_note' => 'Gift Card Manager crew 3 · Hassan Hassan Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 577.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Hassan Hassan Clearlane'
            ]
        );
        GiftCardManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Gift Card Manager crew 4 · Yara Aziz Clearlane · Clearlane'],
            [
                'crew_name' => 'Gift Card Manager crew 4 · Yara Aziz Clearlane · Clearlane',
                'role_title' => 'Istanbul Role title 4',
                'hired_on' => '2026-12-01',
                'overtime_ok' => false,
                'crew_note' => 'Gift Card Manager crew 4 · Yara Aziz Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 601.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.',
                'emergency_name' => 'Yara Aziz Clearlane'
            ]
        );
        GiftCardManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Gift Card Manager supply 1 · Karim Hassan Clearlane · Clearlane'],
            [
                'supplier_name' => 'Gift Card Manager supply 1 · Karim Hassan Clearlane · Clearlane',
                'item_name' => 'Karim Hassan Clearlane',
                'preferred' => true,
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Karim Hassan Clearlane',
                'supply_note' => 'Gift Card Manager supply 1 · Karim Hassan Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 540.00 TRY. It belongs on the Suppliers · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Gift Card Manager supply 2 · Hiba Aziz Clearlane · Clearlane'],
            [
                'supplier_name' => 'Gift Card Manager supply 2 · Hiba Aziz Clearlane · Clearlane',
                'item_name' => 'Hiba Aziz Clearlane',
                'preferred' => false,
                'contract_until' => '2026-12-26',
                'warehouse_name' => 'Hiba Aziz Clearlane',
                'supply_note' => 'Gift Card Manager supply 2 · Hiba Aziz Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 564.00 TRY. It belongs on the Suppliers · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Gift Card Manager supply 3 · Samir Hassan Clearlane · Clearlane'],
            [
                'supplier_name' => 'Gift Card Manager supply 3 · Samir Hassan Clearlane · Clearlane',
                'item_name' => 'Samir Hassan Clearlane',
                'preferred' => true,
                'contract_until' => '2026-12-27',
                'warehouse_name' => 'Samir Hassan Clearlane',
                'supply_note' => 'Gift Card Manager supply 3 · Samir Hassan Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 588.00 TRY. It belongs on the Suppliers · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Gift Card Manager supply 4 · Dina Aziz Clearlane · Clearlane'],
            [
                'supplier_name' => 'Gift Card Manager supply 4 · Dina Aziz Clearlane · Clearlane',
                'item_name' => 'Dina Aziz Clearlane',
                'preferred' => false,
                'contract_until' => '2026-12-01',
                'warehouse_name' => 'Dina Aziz Clearlane',
                'supply_note' => 'Gift Card Manager supply 4 · Dina Aziz Clearlane · Clearlane is a retail row for Clearlane in Istanbul, Turkey. The amount on this row is 612.00 TRY. It belongs on the Suppliers · Gift Card Manager book and is not reused by another application.'
            ]
        );
        GiftCardManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Gift Card Manager diary 1 · Rashid Hassan Clearlane · Clearlane'],
            [
                'entry_title' => 'Gift Card Manager diary 1 · Rashid Hassan Clearlane · Clearlane',
                'happened_at' => '2026-12-25 08:15:00',
                'owner_name' => 'Rashid Hassan Clearlane',
                'location_name' => 'Rashid Hassan Clearlane',
                'minutes_spent' => 26,
                'cost_impact' => 551.00
            ]
        );
        GiftCardManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Gift Card Manager diary 2 · Salma Aziz Clearlane · Clearlane'],
            [
                'entry_title' => 'Gift Card Manager diary 2 · Salma Aziz Clearlane · Clearlane',
                'happened_at' => '2026-12-26 09:15:00',
                'owner_name' => 'Salma Aziz Clearlane',
                'location_name' => 'Salma Aziz Clearlane',
                'minutes_spent' => 31,
                'cost_impact' => 575.00
            ]
        );
        GiftCardManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Gift Card Manager diary 3 · Farid Hassan Clearlane · Clearlane'],
            [
                'entry_title' => 'Gift Card Manager diary 3 · Farid Hassan Clearlane · Clearlane',
                'happened_at' => '2026-12-27 10:15:00',
                'owner_name' => 'Farid Hassan Clearlane',
                'location_name' => 'Farid Hassan Clearlane',
                'minutes_spent' => 36,
                'cost_impact' => 599.00
            ]
        );
        GiftCardManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Gift Card Manager diary 4 · Amira Aziz Clearlane · Clearlane'],
            [
                'entry_title' => 'Gift Card Manager diary 4 · Amira Aziz Clearlane · Clearlane',
                'happened_at' => '2026-12-01 11:15:00',
                'owner_name' => 'Amira Aziz Clearlane',
                'location_name' => 'Amira Aziz Clearlane',
                'minutes_spent' => 41,
                'cost_impact' => 623.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'gift-card-manager-open'],
            [
                'title' => 'How Clearlane opens Gift Card Manager',
                'excerpt' => 'For retail in Istanbul, Clearlane uses Gift Card Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Clearlane in Istanbul runs Gift Card Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'gift-card-manager-monday'],
            [
                'title' => 'Gift Card Manager Monday checklist',
                'category' => 'retail',
                'body' => 'Open Gift Card Manager, then Money · Clearlane, then Diary · Clearlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
