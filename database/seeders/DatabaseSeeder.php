<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LowStockAlertOpsRecord;
use App\Models\LowStockAlertOpsParty;
use App\Models\LowStockAlertOpsCash;
use App\Models\LowStockAlertOpsCrew;
use App\Models\LowStockAlertOpsSupply;
use App\Models\LowStockAlertOpsDiary;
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
                'name' => 'Riverlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000011',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@low-stock-alert-ops.test'],
            [
                'name' => 'Mateo Silva Riverlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000000111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@low-stock-alert-ops.test'],
            [
                'name' => 'Sofia Pereira Riverlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000000112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverlane',
            'legal_name' => 'Riverlane Low Stock Alert',
            'tagline' => 'Low Stock Alert in Buenos Aires',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '111 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000011',
            'company_email' => 'hello@low-stock-alert-ops.test',
            'whatsapp' => '5400000011',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'RIVE-0011',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LowStockAlertOpsRecord::query()->updateOrCreate(
            ['counter_name' => 'Low Stock Alert record 1 · Mateo Silva · Riverlane'],
            [
                'counter_name' => 'Low Stock Alert record 1 · Mateo Silva · Riverlane',
                'sku_code' => 'Buenos Aires SKU 1',
                'aisle_code' => 'Buenos Aires Aisle 1',
                'on_hand' => 13,
                'priority_band' => 'low',
                'sequence_no' => 13
            ]
        );
        LowStockAlertOpsRecord::query()->updateOrCreate(
            ['counter_name' => 'Low Stock Alert record 2 · Sofia Pereira · Riverlane'],
            [
                'counter_name' => 'Low Stock Alert record 2 · Sofia Pereira · Riverlane',
                'sku_code' => 'Buenos Aires SKU 2',
                'aisle_code' => 'Buenos Aires Aisle 2',
                'on_hand' => 18,
                'priority_band' => 'normal',
                'sequence_no' => 18
            ]
        );
        LowStockAlertOpsRecord::query()->updateOrCreate(
            ['counter_name' => 'Low Stock Alert record 3 · Camila Silva · Riverlane'],
            [
                'counter_name' => 'Low Stock Alert record 3 · Camila Silva · Riverlane',
                'sku_code' => 'Buenos Aires SKU 3',
                'aisle_code' => 'Buenos Aires Aisle 3',
                'on_hand' => 23,
                'priority_band' => 'high',
                'sequence_no' => 23
            ]
        );
        LowStockAlertOpsRecord::query()->updateOrCreate(
            ['counter_name' => 'Low Stock Alert record 4 · Andre Pereira · Riverlane'],
            [
                'counter_name' => 'Low Stock Alert record 4 · Andre Pereira · Riverlane',
                'sku_code' => 'Buenos Aires SKU 4',
                'aisle_code' => 'Buenos Aires Aisle 4',
                'on_hand' => 28,
                'priority_band' => 'urgent',
                'sequence_no' => 28
            ]
        );
        LowStockAlertOpsParty::query()->updateOrCreate(
            ['shopper_name' => 'Low Stock Alert party 1 · Lucia Silva · Riverlane'],
            [
                'shopper_name' => 'Low Stock Alert party 1 · Lucia Silva · Riverlane',
                'loyalty_code' => 'Buenos Aires Loyalty code 1',
                'visit_count' => 13,
                'lifetime_spend' => 260.00,
                'account_note' => 'Low Stock Alert party 1 · Lucia Silva · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 260.00 ARS. It belongs on the Accounts · Low Stock Alert book and is not reused by another application.',
                'external_ref' => 'Buenos Aires External reference 1'
            ]
        );
        LowStockAlertOpsParty::query()->updateOrCreate(
            ['shopper_name' => 'Low Stock Alert party 2 · Diego Pereira · Riverlane'],
            [
                'shopper_name' => 'Low Stock Alert party 2 · Diego Pereira · Riverlane',
                'loyalty_code' => 'Buenos Aires Loyalty code 2',
                'visit_count' => 18,
                'lifetime_spend' => 284.00,
                'account_note' => 'Low Stock Alert party 2 · Diego Pereira · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 284.00 ARS. It belongs on the Accounts · Low Stock Alert book and is not reused by another application.',
                'external_ref' => 'Buenos Aires External reference 2'
            ]
        );
        LowStockAlertOpsParty::query()->updateOrCreate(
            ['shopper_name' => 'Low Stock Alert party 3 · Valentina Silva · Riverlane'],
            [
                'shopper_name' => 'Low Stock Alert party 3 · Valentina Silva · Riverlane',
                'loyalty_code' => 'Buenos Aires Loyalty code 3',
                'visit_count' => 23,
                'lifetime_spend' => 308.00,
                'account_note' => 'Low Stock Alert party 3 · Valentina Silva · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 308.00 ARS. It belongs on the Accounts · Low Stock Alert book and is not reused by another application.',
                'external_ref' => 'Buenos Aires External reference 3'
            ]
        );
        LowStockAlertOpsParty::query()->updateOrCreate(
            ['shopper_name' => 'Low Stock Alert party 4 · Noah Pereira · Riverlane'],
            [
                'shopper_name' => 'Low Stock Alert party 4 · Noah Pereira · Riverlane',
                'loyalty_code' => 'Buenos Aires Loyalty code 4',
                'visit_count' => 28,
                'lifetime_spend' => 332.00,
                'account_note' => 'Low Stock Alert party 4 · Noah Pereira · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 332.00 ARS. It belongs on the Accounts · Low Stock Alert book and is not reused by another application.',
                'external_ref' => 'Buenos Aires External reference 4'
            ]
        );
        LowStockAlertOpsCash::query()->updateOrCreate(
            ['money_title' => 'Low Stock Alert cash 1 · Isabella Silva · Riverlane'],
            [
                'money_title' => 'Low Stock Alert cash 1 · Isabella Silva · Riverlane',
                'payer_name' => 'Isabella Silva',
                'due_on' => '2026-12-12',
                'method_name' => 'cash',
                'reference_code' => 'Buenos Aires Reference 1',
                'late_fee' => 271.00
            ]
        );
        LowStockAlertOpsCash::query()->updateOrCreate(
            ['money_title' => 'Low Stock Alert cash 2 · Leo Pereira · Riverlane'],
            [
                'money_title' => 'Low Stock Alert cash 2 · Leo Pereira · Riverlane',
                'payer_name' => 'Leo Pereira',
                'due_on' => '2026-12-13',
                'method_name' => 'card',
                'reference_code' => 'Buenos Aires Reference 2',
                'late_fee' => 295.00
            ]
        );
        LowStockAlertOpsCash::query()->updateOrCreate(
            ['money_title' => 'Low Stock Alert cash 3 · Maya Silva · Riverlane'],
            [
                'money_title' => 'Low Stock Alert cash 3 · Maya Silva · Riverlane',
                'payer_name' => 'Maya Silva',
                'due_on' => '2026-12-14',
                'method_name' => 'transfer',
                'reference_code' => 'Buenos Aires Reference 3',
                'late_fee' => 319.00
            ]
        );
        LowStockAlertOpsCash::query()->updateOrCreate(
            ['money_title' => 'Low Stock Alert cash 4 · Owen Pereira · Riverlane'],
            [
                'money_title' => 'Low Stock Alert cash 4 · Owen Pereira · Riverlane',
                'payer_name' => 'Owen Pereira',
                'due_on' => '2026-12-15',
                'method_name' => 'credit',
                'reference_code' => 'Buenos Aires Reference 4',
                'late_fee' => 343.00
            ]
        );
        LowStockAlertOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Low Stock Alert crew 1 · Mateo Silva Riverlane · Riverlane'],
            [
                'crew_name' => 'Low Stock Alert crew 1 · Mateo Silva Riverlane · Riverlane',
                'role_title' => 'Buenos Aires Role title 1',
                'phone_no' => 'Buenos Aires Phone 1',
                'hours_week' => 13,
                'station_name' => 'Mateo Silva Riverlane',
                'crew_note' => 'Low Stock Alert crew 1 · Mateo Silva Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 282.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Low Stock Alert crew 2 · Sofia Pereira Riverlane · Riverlane'],
            [
                'crew_name' => 'Low Stock Alert crew 2 · Sofia Pereira Riverlane · Riverlane',
                'role_title' => 'Buenos Aires Role title 2',
                'phone_no' => 'Buenos Aires Phone 2',
                'hours_week' => 18,
                'station_name' => 'Sofia Pereira Riverlane',
                'crew_note' => 'Low Stock Alert crew 2 · Sofia Pereira Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 306.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Low Stock Alert crew 3 · Camila Silva Riverlane · Riverlane'],
            [
                'crew_name' => 'Low Stock Alert crew 3 · Camila Silva Riverlane · Riverlane',
                'role_title' => 'Buenos Aires Role title 3',
                'phone_no' => 'Buenos Aires Phone 3',
                'hours_week' => 23,
                'station_name' => 'Camila Silva Riverlane',
                'crew_note' => 'Low Stock Alert crew 3 · Camila Silva Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 330.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsCrew::query()->updateOrCreate(
            ['crew_name' => 'Low Stock Alert crew 4 · Andre Pereira Riverlane · Riverlane'],
            [
                'crew_name' => 'Low Stock Alert crew 4 · Andre Pereira Riverlane · Riverlane',
                'role_title' => 'Buenos Aires Role title 4',
                'phone_no' => 'Buenos Aires Phone 4',
                'hours_week' => 28,
                'station_name' => 'Andre Pereira Riverlane',
                'crew_note' => 'Low Stock Alert crew 4 · Andre Pereira Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 354.00 ARS. It belongs on the Crew · Buenos Aires book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Low Stock Alert supply 1 · Lucia Silva Riverlane · Riverlane'],
            [
                'supplier_name' => 'Low Stock Alert supply 1 · Lucia Silva Riverlane · Riverlane',
                'item_name' => 'Lucia Silva Riverlane',
                'lead_days' => 13,
                'next_delivery' => '2026-12-12',
                'contract_until' => '2026-12-12',
                'supply_note' => 'Low Stock Alert supply 1 · Lucia Silva Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 293.00 ARS. It belongs on the Suppliers · Low Stock Alert book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Low Stock Alert supply 2 · Diego Pereira Riverlane · Riverlane'],
            [
                'supplier_name' => 'Low Stock Alert supply 2 · Diego Pereira Riverlane · Riverlane',
                'item_name' => 'Diego Pereira Riverlane',
                'lead_days' => 18,
                'next_delivery' => '2026-12-13',
                'contract_until' => '2026-12-13',
                'supply_note' => 'Low Stock Alert supply 2 · Diego Pereira Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 317.00 ARS. It belongs on the Suppliers · Low Stock Alert book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Low Stock Alert supply 3 · Valentina Silva Riverlane · Riverlane'],
            [
                'supplier_name' => 'Low Stock Alert supply 3 · Valentina Silva Riverlane · Riverlane',
                'item_name' => 'Valentina Silva Riverlane',
                'lead_days' => 23,
                'next_delivery' => '2026-12-14',
                'contract_until' => '2026-12-14',
                'supply_note' => 'Low Stock Alert supply 3 · Valentina Silva Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 341.00 ARS. It belongs on the Suppliers · Low Stock Alert book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsSupply::query()->updateOrCreate(
            ['supplier_name' => 'Low Stock Alert supply 4 · Noah Pereira Riverlane · Riverlane'],
            [
                'supplier_name' => 'Low Stock Alert supply 4 · Noah Pereira Riverlane · Riverlane',
                'item_name' => 'Noah Pereira Riverlane',
                'lead_days' => 28,
                'next_delivery' => '2026-12-15',
                'contract_until' => '2026-12-15',
                'supply_note' => 'Low Stock Alert supply 4 · Noah Pereira Riverlane · Riverlane is a retail row for Riverlane in Buenos Aires, Argentina. The amount on this row is 365.00 ARS. It belongs on the Suppliers · Low Stock Alert book and is not reused by another application.'
            ]
        );
        LowStockAlertOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Low Stock Alert diary 1 · Isabella Silva Riverlane · Riverlane'],
            [
                'entry_title' => 'Low Stock Alert diary 1 · Isabella Silva Riverlane · Riverlane',
                'happened_on' => '2026-12-12',
                'closed_flag' => true,
                'severity' => 'info',
                'attachment_ref' => 'Buenos Aires File reference 1',
                'minutes_spent' => 13
            ]
        );
        LowStockAlertOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Low Stock Alert diary 2 · Leo Pereira Riverlane · Riverlane'],
            [
                'entry_title' => 'Low Stock Alert diary 2 · Leo Pereira Riverlane · Riverlane',
                'happened_on' => '2026-12-13',
                'closed_flag' => false,
                'severity' => 'watch',
                'attachment_ref' => 'Buenos Aires File reference 2',
                'minutes_spent' => 18
            ]
        );
        LowStockAlertOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Low Stock Alert diary 3 · Maya Silva Riverlane · Riverlane'],
            [
                'entry_title' => 'Low Stock Alert diary 3 · Maya Silva Riverlane · Riverlane',
                'happened_on' => '2026-12-14',
                'closed_flag' => true,
                'severity' => 'act',
                'attachment_ref' => 'Buenos Aires File reference 3',
                'minutes_spent' => 23
            ]
        );
        LowStockAlertOpsDiary::query()->updateOrCreate(
            ['entry_title' => 'Low Stock Alert diary 4 · Owen Pereira Riverlane · Riverlane'],
            [
                'entry_title' => 'Low Stock Alert diary 4 · Owen Pereira Riverlane · Riverlane',
                'happened_on' => '2026-12-15',
                'closed_flag' => false,
                'severity' => 'stop',
                'attachment_ref' => 'Buenos Aires File reference 4',
                'minutes_spent' => 28
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'low-stock-alert-ops-open'],
            [
                'title' => 'How Riverlane opens Low Stock Alert',
                'excerpt' => 'Riverlane keeps Low Stock Alert on one screen so a retail team in Buenos Aires can see jobs, stock, and cash together.',
                'body' => 'Riverlane in Buenos Aires runs Low Stock Alert from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'low-stock-alert-ops-monday'],
            [
                'title' => 'Low Stock Alert Monday checklist',
                'category' => 'retail',
                'body' => 'Open Low Stock Alert, then Money · Riverlane, then Diary · Riverlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
