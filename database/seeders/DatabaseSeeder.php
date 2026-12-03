<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ToolManagementRecord;
use App\Models\ToolManagementParty;
use App\Models\ToolManagementCash;
use App\Models\ToolManagementCrew;
use App\Models\ToolManagementSupply;
use App\Models\ToolManagementDiary;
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
                'name' => 'Cedarforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3900000203',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tool-management.test'],
            [
                'name' => 'Elena Keller Cedarforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+39000002031',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tool-management.test'],
            [
                'name' => 'Jonas Lind Cedarforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+39000002032',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarforge',
            'legal_name' => 'Cedarforge Tool Management',
            'tagline' => 'Tool Management in Rome',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Italy',
            'city' => 'Rome',
            'currency' => 'EUR',
            'address' => '303 Via del Corso, Rome, Italy',
            'timezone' => 'Europe/Rome',
            'locale' => 'it_IT',
            'company_phone' => '+3900000203',
            'company_email' => 'hello@tool-management.test',
            'whatsapp' => '3900000203',
            'service_area' => 'Rome, Italy',
            'tax_name' => 'IVA',
            'tax_rate' => '22',
            'invoice_prefix' => 'CEDA-0203',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ToolManagementRecord::query()->updateOrCreate(
            ['work_order_no' => 'Tool Management record 1 · Elena Keller Cedarforge · Cedarforge'],
            [
                'work_order_no' => 'Tool Management record 1 · Elena Keller Cedarforge · Cedarforge',
                'batch_code' => 'Rome Batch 1',
                'qty_good' => 25,
                'owner_name' => 'Elena Keller Cedarforge',
                'quantity_count' => 25,
                'tax_amount' => 3897.00
            ]
        );
        ToolManagementRecord::query()->updateOrCreate(
            ['work_order_no' => 'Tool Management record 2 · Jonas Lind Cedarforge · Cedarforge'],
            [
                'work_order_no' => 'Tool Management record 2 · Jonas Lind Cedarforge · Cedarforge',
                'batch_code' => 'Rome Batch 2',
                'qty_good' => 30,
                'owner_name' => 'Jonas Lind Cedarforge',
                'quantity_count' => 30,
                'tax_amount' => 3921.00
            ]
        );
        ToolManagementRecord::query()->updateOrCreate(
            ['work_order_no' => 'Tool Management record 3 · Ines Keller Cedarforge · Cedarforge'],
            [
                'work_order_no' => 'Tool Management record 3 · Ines Keller Cedarforge · Cedarforge',
                'batch_code' => 'Rome Batch 3',
                'qty_good' => 35,
                'owner_name' => 'Ines Keller Cedarforge',
                'quantity_count' => 35,
                'tax_amount' => 3945.00
            ]
        );
        ToolManagementRecord::query()->updateOrCreate(
            ['work_order_no' => 'Tool Management record 4 · Hugo Lind Cedarforge · Cedarforge'],
            [
                'work_order_no' => 'Tool Management record 4 · Hugo Lind Cedarforge · Cedarforge',
                'batch_code' => 'Rome Batch 4',
                'qty_good' => 40,
                'owner_name' => 'Hugo Lind Cedarforge',
                'quantity_count' => 40,
                'tax_amount' => 3969.00
            ]
        );
        ToolManagementParty::query()->updateOrCreate(
            ['account_name' => 'Tool Management party 1 · Greta Keller Cedarforge · Cedarforge'],
            [
                'account_name' => 'Tool Management party 1 · Greta Keller Cedarforge · Cedarforge',
                'contact_name' => 'Greta Keller Cedarforge',
                'city_name' => 'Greta Keller Cedarforge',
                'opened_on' => '2026-12-15',
                'location_name' => 'Greta Keller Cedarforge',
                'sequence_no' => 25
            ]
        );
        ToolManagementParty::query()->updateOrCreate(
            ['account_name' => 'Tool Management party 2 · Luca Lind Cedarforge · Cedarforge'],
            [
                'account_name' => 'Tool Management party 2 · Luca Lind Cedarforge · Cedarforge',
                'contact_name' => 'Luca Lind Cedarforge',
                'city_name' => 'Luca Lind Cedarforge',
                'opened_on' => '2026-12-16',
                'location_name' => 'Luca Lind Cedarforge',
                'sequence_no' => 30
            ]
        );
        ToolManagementParty::query()->updateOrCreate(
            ['account_name' => 'Tool Management party 3 · Freya Keller Cedarforge · Cedarforge'],
            [
                'account_name' => 'Tool Management party 3 · Freya Keller Cedarforge · Cedarforge',
                'contact_name' => 'Freya Keller Cedarforge',
                'city_name' => 'Freya Keller Cedarforge',
                'opened_on' => '2026-12-17',
                'location_name' => 'Freya Keller Cedarforge',
                'sequence_no' => 35
            ]
        );
        ToolManagementParty::query()->updateOrCreate(
            ['account_name' => 'Tool Management party 4 · Mateo Lind Cedarforge · Cedarforge'],
            [
                'account_name' => 'Tool Management party 4 · Mateo Lind Cedarforge · Cedarforge',
                'contact_name' => 'Mateo Lind Cedarforge',
                'city_name' => 'Mateo Lind Cedarforge',
                'opened_on' => '2026-12-18',
                'location_name' => 'Mateo Lind Cedarforge',
                'sequence_no' => 40
            ]
        );
        ToolManagementCash::query()->updateOrCreate(
            ['payer_name' => 'Tool Management cash 1 · Clara Keller Cedarforge · Cedarforge'],
            [
                'payer_name' => 'Tool Management cash 1 · Clara Keller Cedarforge · Cedarforge',
                'issued_on' => '2026-12-15',
                'reference_code' => 'Rome Reference 1',
                'receipt_sent' => true,
                'late_fee' => 3919.00,
                'approved_flag' => true
            ]
        );
        ToolManagementCash::query()->updateOrCreate(
            ['payer_name' => 'Tool Management cash 2 · Soren Lind Cedarforge · Cedarforge'],
            [
                'payer_name' => 'Tool Management cash 2 · Soren Lind Cedarforge · Cedarforge',
                'issued_on' => '2026-12-16',
                'reference_code' => 'Rome Reference 2',
                'receipt_sent' => false,
                'late_fee' => 3943.00,
                'approved_flag' => false
            ]
        );
        ToolManagementCash::query()->updateOrCreate(
            ['payer_name' => 'Tool Management cash 3 · Petra Keller Cedarforge · Cedarforge'],
            [
                'payer_name' => 'Tool Management cash 3 · Petra Keller Cedarforge · Cedarforge',
                'issued_on' => '2026-12-17',
                'reference_code' => 'Rome Reference 3',
                'receipt_sent' => true,
                'late_fee' => 3967.00,
                'approved_flag' => true
            ]
        );
        ToolManagementCash::query()->updateOrCreate(
            ['payer_name' => 'Tool Management cash 4 · Nolan Lind Cedarforge · Cedarforge'],
            [
                'payer_name' => 'Tool Management cash 4 · Nolan Lind Cedarforge · Cedarforge',
                'issued_on' => '2026-12-18',
                'reference_code' => 'Rome Reference 4',
                'receipt_sent' => false,
                'late_fee' => 3991.00,
                'approved_flag' => false
            ]
        );
        ToolManagementCrew::query()->updateOrCreate(
            ['role_title' => 'Tool Management crew 1 · Elena Keller Cedarforge · Cedarforge'],
            [
                'role_title' => 'Tool Management crew 1 · Elena Keller Cedarforge · Cedarforge',
                'hourly_rate' => 3930.00,
                'phone_no' => 'Rome Phone 1',
                'station_name' => 'Elena Keller Cedarforge',
                'skill_name' => 'Elena Keller Cedarforge',
                'review_on' => '2026-12-15'
            ]
        );
        ToolManagementCrew::query()->updateOrCreate(
            ['role_title' => 'Tool Management crew 2 · Jonas Lind Cedarforge · Cedarforge'],
            [
                'role_title' => 'Tool Management crew 2 · Jonas Lind Cedarforge · Cedarforge',
                'hourly_rate' => 3954.00,
                'phone_no' => 'Rome Phone 2',
                'station_name' => 'Jonas Lind Cedarforge',
                'skill_name' => 'Jonas Lind Cedarforge',
                'review_on' => '2026-12-16'
            ]
        );
        ToolManagementCrew::query()->updateOrCreate(
            ['role_title' => 'Tool Management crew 3 · Ines Keller Cedarforge · Cedarforge'],
            [
                'role_title' => 'Tool Management crew 3 · Ines Keller Cedarforge · Cedarforge',
                'hourly_rate' => 3978.00,
                'phone_no' => 'Rome Phone 3',
                'station_name' => 'Ines Keller Cedarforge',
                'skill_name' => 'Ines Keller Cedarforge',
                'review_on' => '2026-12-17'
            ]
        );
        ToolManagementCrew::query()->updateOrCreate(
            ['role_title' => 'Tool Management crew 4 · Hugo Lind Cedarforge · Cedarforge'],
            [
                'role_title' => 'Tool Management crew 4 · Hugo Lind Cedarforge · Cedarforge',
                'hourly_rate' => 4002.00,
                'phone_no' => 'Rome Phone 4',
                'station_name' => 'Hugo Lind Cedarforge',
                'skill_name' => 'Hugo Lind Cedarforge',
                'review_on' => '2026-12-18'
            ]
        );
        ToolManagementSupply::query()->updateOrCreate(
            ['item_name' => 'Tool Management supply 1 · Greta Keller Cedarforge · Cedarforge'],
            [
                'item_name' => 'Tool Management supply 1 · Greta Keller Cedarforge · Cedarforge',
                'pack_qty' => 25,
                'lead_days' => 25,
                'contact_name' => 'Greta Keller Cedarforge',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Keller Cedarforge'
            ]
        );
        ToolManagementSupply::query()->updateOrCreate(
            ['item_name' => 'Tool Management supply 2 · Luca Lind Cedarforge · Cedarforge'],
            [
                'item_name' => 'Tool Management supply 2 · Luca Lind Cedarforge · Cedarforge',
                'pack_qty' => 30,
                'lead_days' => 30,
                'contact_name' => 'Luca Lind Cedarforge',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Lind Cedarforge'
            ]
        );
        ToolManagementSupply::query()->updateOrCreate(
            ['item_name' => 'Tool Management supply 3 · Freya Keller Cedarforge · Cedarforge'],
            [
                'item_name' => 'Tool Management supply 3 · Freya Keller Cedarforge · Cedarforge',
                'pack_qty' => 35,
                'lead_days' => 35,
                'contact_name' => 'Freya Keller Cedarforge',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Keller Cedarforge'
            ]
        );
        ToolManagementSupply::query()->updateOrCreate(
            ['item_name' => 'Tool Management supply 4 · Mateo Lind Cedarforge · Cedarforge'],
            [
                'item_name' => 'Tool Management supply 4 · Mateo Lind Cedarforge · Cedarforge',
                'pack_qty' => 40,
                'lead_days' => 40,
                'contact_name' => 'Mateo Lind Cedarforge',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Lind Cedarforge'
            ]
        );
        ToolManagementDiary::query()->updateOrCreate(
            ['owner_name' => 'Tool Management diary 1 · Clara Keller Cedarforge · Cedarforge'],
            [
                'owner_name' => 'Tool Management diary 1 · Clara Keller Cedarforge · Cedarforge',
                'entry_body' => 'Tool Management diary 1 · Clara Keller Cedarforge · Cedarforge is a manufacturing row for Cedarforge in Rome, Italy. The amount on this row is 3952.00 EUR. It belongs on the Diary · Cedarforge book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Clara Keller Cedarforge',
                'cost_impact' => 3952.00,
                'happened_on' => '2026-12-15'
            ]
        );
        ToolManagementDiary::query()->updateOrCreate(
            ['owner_name' => 'Tool Management diary 2 · Soren Lind Cedarforge · Cedarforge'],
            [
                'owner_name' => 'Tool Management diary 2 · Soren Lind Cedarforge · Cedarforge',
                'entry_body' => 'Tool Management diary 2 · Soren Lind Cedarforge · Cedarforge is a manufacturing row for Cedarforge in Rome, Italy. The amount on this row is 3976.00 EUR. It belongs on the Diary · Cedarforge book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Soren Lind Cedarforge',
                'cost_impact' => 3976.00,
                'happened_on' => '2026-12-16'
            ]
        );
        ToolManagementDiary::query()->updateOrCreate(
            ['owner_name' => 'Tool Management diary 3 · Petra Keller Cedarforge · Cedarforge'],
            [
                'owner_name' => 'Tool Management diary 3 · Petra Keller Cedarforge · Cedarforge',
                'entry_body' => 'Tool Management diary 3 · Petra Keller Cedarforge · Cedarforge is a manufacturing row for Cedarforge in Rome, Italy. The amount on this row is 4000.00 EUR. It belongs on the Diary · Cedarforge book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Petra Keller Cedarforge',
                'cost_impact' => 4000.00,
                'happened_on' => '2026-12-17'
            ]
        );
        ToolManagementDiary::query()->updateOrCreate(
            ['owner_name' => 'Tool Management diary 4 · Nolan Lind Cedarforge · Cedarforge'],
            [
                'owner_name' => 'Tool Management diary 4 · Nolan Lind Cedarforge · Cedarforge',
                'entry_body' => 'Tool Management diary 4 · Nolan Lind Cedarforge · Cedarforge is a manufacturing row for Cedarforge in Rome, Italy. The amount on this row is 4024.00 EUR. It belongs on the Diary · Cedarforge book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Nolan Lind Cedarforge',
                'cost_impact' => 4024.00,
                'happened_on' => '2026-12-18'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tool-management-open'],
            [
                'title' => 'How Cedarforge opens Tool Management',
                'excerpt' => 'Cedarforge keeps Tool Management on one screen so a manufacturing team in Rome can see jobs, stock, and cash together.',
                'body' => 'Cedarforge in Rome runs Tool Management from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tool-management-monday'],
            [
                'title' => 'Tool Management Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Tool Management, then Money · Cedarforge, then Diary · Cedarforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
