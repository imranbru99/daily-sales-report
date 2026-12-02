<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DailySalesReportRecord;
use App\Models\DailySalesReportParty;
use App\Models\DailySalesReportCash;
use App\Models\DailySalesReportCrew;
use App\Models\DailySalesReportSupply;
use App\Models\DailySalesReportDiary;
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
                'name' => 'Amberlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000013',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@daily-sales-report.test'],
            [
                'name' => 'Elena Keller Amberlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000000131',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@daily-sales-report.test'],
            [
                'name' => 'Jonas Lind Amberlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000000132',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Amberlane',
            'legal_name' => 'Amberlane Daily Sales Report',
            'tagline' => 'Daily Sales Report in London',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '113 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000013',
            'company_email' => 'hello@daily-sales-report.test',
            'whatsapp' => '4400000013',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'AMBE-0013',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DailySalesReportRecord::query()->updateOrCreate(
            ['counter_name' => 'Daily Sales Report record 1 · Elena Keller · Amberlane'],
            [
                'counter_name' => 'Daily Sales Report record 1 · Elena Keller · Amberlane',
                'sku_code' => 'London SKU 1',
                'aisle_code' => 'London Aisle 1',
                'on_hand' => 15,
                'quantity_count' => 15,
                'approved_flag' => true
            ]
        );
        DailySalesReportRecord::query()->updateOrCreate(
            ['counter_name' => 'Daily Sales Report record 2 · Jonas Lind · Amberlane'],
            [
                'counter_name' => 'Daily Sales Report record 2 · Jonas Lind · Amberlane',
                'sku_code' => 'London SKU 2',
                'aisle_code' => 'London Aisle 2',
                'on_hand' => 20,
                'quantity_count' => 20,
                'approved_flag' => false
            ]
        );
        DailySalesReportRecord::query()->updateOrCreate(
            ['counter_name' => 'Daily Sales Report record 3 · Ines Keller · Amberlane'],
            [
                'counter_name' => 'Daily Sales Report record 3 · Ines Keller · Amberlane',
                'sku_code' => 'London SKU 3',
                'aisle_code' => 'London Aisle 3',
                'on_hand' => 25,
                'quantity_count' => 25,
                'approved_flag' => true
            ]
        );
        DailySalesReportRecord::query()->updateOrCreate(
            ['counter_name' => 'Daily Sales Report record 4 · Hugo Lind · Amberlane'],
            [
                'counter_name' => 'Daily Sales Report record 4 · Hugo Lind · Amberlane',
                'sku_code' => 'London SKU 4',
                'aisle_code' => 'London Aisle 4',
                'on_hand' => 30,
                'quantity_count' => 30,
                'approved_flag' => false
            ]
        );
        DailySalesReportParty::query()->updateOrCreate(
            ['shopper_name' => 'Daily Sales Report party 1 · Greta Keller · Amberlane'],
            [
                'shopper_name' => 'Daily Sales Report party 1 · Greta Keller · Amberlane',
                'loyalty_code' => 'London Loyalty code 1',
                'visit_count' => 15,
                'lifetime_spend' => 298.00,
                'owner_name' => 'Greta Keller',
                'tax_amount' => 298.00
            ]
        );
        DailySalesReportParty::query()->updateOrCreate(
            ['shopper_name' => 'Daily Sales Report party 2 · Luca Lind · Amberlane'],
            [
                'shopper_name' => 'Daily Sales Report party 2 · Luca Lind · Amberlane',
                'loyalty_code' => 'London Loyalty code 2',
                'visit_count' => 20,
                'lifetime_spend' => 322.00,
                'owner_name' => 'Luca Lind',
                'tax_amount' => 322.00
            ]
        );
        DailySalesReportParty::query()->updateOrCreate(
            ['shopper_name' => 'Daily Sales Report party 3 · Freya Keller · Amberlane'],
            [
                'shopper_name' => 'Daily Sales Report party 3 · Freya Keller · Amberlane',
                'loyalty_code' => 'London Loyalty code 3',
                'visit_count' => 25,
                'lifetime_spend' => 346.00,
                'owner_name' => 'Freya Keller',
                'tax_amount' => 346.00
            ]
        );
        DailySalesReportParty::query()->updateOrCreate(
            ['shopper_name' => 'Daily Sales Report party 4 · Mateo Lind · Amberlane'],
            [
                'shopper_name' => 'Daily Sales Report party 4 · Mateo Lind · Amberlane',
                'loyalty_code' => 'London Loyalty code 4',
                'visit_count' => 30,
                'lifetime_spend' => 370.00,
                'owner_name' => 'Mateo Lind',
                'tax_amount' => 370.00
            ]
        );
        DailySalesReportCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Report cash 1 · Clara Keller · Amberlane'],
            [
                'money_title' => 'Daily Sales Report cash 1 · Clara Keller · Amberlane',
                'payer_name' => 'Clara Keller',
                'due_on' => '2026-12-14',
                'money_state' => 'draft',
                'currency_code' => 'London Currency 1',
                'approved_flag' => true
            ]
        );
        DailySalesReportCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Report cash 2 · Soren Lind · Amberlane'],
            [
                'money_title' => 'Daily Sales Report cash 2 · Soren Lind · Amberlane',
                'payer_name' => 'Soren Lind',
                'due_on' => '2026-12-15',
                'money_state' => 'sent',
                'currency_code' => 'London Currency 2',
                'approved_flag' => false
            ]
        );
        DailySalesReportCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Report cash 3 · Petra Keller · Amberlane'],
            [
                'money_title' => 'Daily Sales Report cash 3 · Petra Keller · Amberlane',
                'payer_name' => 'Petra Keller',
                'due_on' => '2026-12-16',
                'money_state' => 'partial',
                'currency_code' => 'London Currency 3',
                'approved_flag' => true
            ]
        );
        DailySalesReportCash::query()->updateOrCreate(
            ['money_title' => 'Daily Sales Report cash 4 · Nolan Lind · Amberlane'],
            [
                'money_title' => 'Daily Sales Report cash 4 · Nolan Lind · Amberlane',
                'payer_name' => 'Nolan Lind',
                'due_on' => '2026-12-17',
                'money_state' => 'paid',
                'currency_code' => 'London Currency 4',
                'approved_flag' => false
            ]
        );
        DailySalesReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Report crew 1 · Elena Keller Amberlane · Amberlane'],
            [
                'crew_name' => 'Daily Sales Report crew 1 · Elena Keller Amberlane · Amberlane',
                'role_title' => 'London Role title 1',
                'phone_no' => 'London Phone 1',
                'active_crew' => true,
                'skill_name' => 'Elena Keller Amberlane',
                'crew_note' => 'Daily Sales Report crew 1 · Elena Keller Amberlane · Amberlane is a retail row for Amberlane in London, United Kingdom. The amount on this row is 320.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        DailySalesReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Report crew 2 · Jonas Lind Amberlane · Amberlane'],
            [
                'crew_name' => 'Daily Sales Report crew 2 · Jonas Lind Amberlane · Amberlane',
                'role_title' => 'London Role title 2',
                'phone_no' => 'London Phone 2',
                'active_crew' => false,
                'skill_name' => 'Jonas Lind Amberlane',
                'crew_note' => 'Daily Sales Report crew 2 · Jonas Lind Amberlane · Amberlane is a retail row for Amberlane in London, United Kingdom. The amount on this row is 344.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        DailySalesReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Report crew 3 · Ines Keller Amberlane · Amberlane'],
            [
                'crew_name' => 'Daily Sales Report crew 3 · Ines Keller Amberlane · Amberlane',
                'role_title' => 'London Role title 3',
                'phone_no' => 'London Phone 3',
                'active_crew' => true,
                'skill_name' => 'Ines Keller Amberlane',
                'crew_note' => 'Daily Sales Report crew 3 · Ines Keller Amberlane · Amberlane is a retail row for Amberlane in London, United Kingdom. The amount on this row is 368.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        DailySalesReportCrew::query()->updateOrCreate(
            ['crew_name' => 'Daily Sales Report crew 4 · Hugo Lind Amberlane · Amberlane'],
            [
                'crew_name' => 'Daily Sales Report crew 4 · Hugo Lind Amberlane · Amberlane',
                'role_title' => 'London Role title 4',
                'phone_no' => 'London Phone 4',
                'active_crew' => false,
                'skill_name' => 'Hugo Lind Amberlane',
                'crew_note' => 'Daily Sales Report crew 4 · Hugo Lind Amberlane · Amberlane is a retail row for Amberlane in London, United Kingdom. The amount on this row is 392.00 GBP. It belongs on the Crew · London book and is not reused by another application.'
            ]
        );
        DailySalesReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Report supply 1 · Greta Keller Amberlane · Amberlane'],
            [
                'supplier_name' => 'Daily Sales Report supply 1 · Greta Keller Amberlane · Amberlane',
                'item_name' => 'Greta Keller Amberlane',
                'lead_days' => 15,
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'London Currency 1'
            ]
        );
        DailySalesReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Report supply 2 · Luca Lind Amberlane · Amberlane'],
            [
                'supplier_name' => 'Daily Sales Report supply 2 · Luca Lind Amberlane · Amberlane',
                'item_name' => 'Luca Lind Amberlane',
                'lead_days' => 20,
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'London Currency 2'
            ]
        );
        DailySalesReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Report supply 3 · Freya Keller Amberlane · Amberlane'],
            [
                'supplier_name' => 'Daily Sales Report supply 3 · Freya Keller Amberlane · Amberlane',
                'item_name' => 'Freya Keller Amberlane',
                'lead_days' => 25,
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'London Currency 3'
            ]
        );
        DailySalesReportSupply::query()->updateOrCreate(
            ['supplier_name' => 'Daily Sales Report supply 4 · Mateo Lind Amberlane · Amberlane'],
            [
                'supplier_name' => 'Daily Sales Report supply 4 · Mateo Lind Amberlane · Amberlane',
                'item_name' => 'Mateo Lind Amberlane',
                'lead_days' => 30,
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'London Currency 4'
            ]
        );
        DailySalesReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Report diary 1 · Clara Keller Amberlane · Amberlane'],
            [
                'entry_title' => 'Daily Sales Report diary 1 · Clara Keller Amberlane · Amberlane',
                'happened_on' => '2026-12-14',
                'closed_flag' => true,
                'attachment_ref' => 'London File reference 1',
                'cost_impact' => 342.00,
                'public_flag' => true
            ]
        );
        DailySalesReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Report diary 2 · Soren Lind Amberlane · Amberlane'],
            [
                'entry_title' => 'Daily Sales Report diary 2 · Soren Lind Amberlane · Amberlane',
                'happened_on' => '2026-12-15',
                'closed_flag' => false,
                'attachment_ref' => 'London File reference 2',
                'cost_impact' => 366.00,
                'public_flag' => false
            ]
        );
        DailySalesReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Report diary 3 · Petra Keller Amberlane · Amberlane'],
            [
                'entry_title' => 'Daily Sales Report diary 3 · Petra Keller Amberlane · Amberlane',
                'happened_on' => '2026-12-16',
                'closed_flag' => true,
                'attachment_ref' => 'London File reference 3',
                'cost_impact' => 390.00,
                'public_flag' => true
            ]
        );
        DailySalesReportDiary::query()->updateOrCreate(
            ['entry_title' => 'Daily Sales Report diary 4 · Nolan Lind Amberlane · Amberlane'],
            [
                'entry_title' => 'Daily Sales Report diary 4 · Nolan Lind Amberlane · Amberlane',
                'happened_on' => '2026-12-17',
                'closed_flag' => false,
                'attachment_ref' => 'London File reference 4',
                'cost_impact' => 414.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'daily-sales-report-open'],
            [
                'title' => 'How Amberlane opens Daily Sales Report',
                'excerpt' => 'Open Amberlane when the shop in London needs Daily Sales Report handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Amberlane in London runs Daily Sales Report from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'daily-sales-report-monday'],
            [
                'title' => 'Daily Sales Report Monday checklist',
                'category' => 'retail',
                'body' => 'Open Daily Sales Report, then Money · Amberlane, then Diary · Amberlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
