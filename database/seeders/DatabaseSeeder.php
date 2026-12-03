<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalIntegrationRecord;
use App\Models\ProfessionalIntegrationParty;
use App\Models\ProfessionalIntegrationCash;
use App\Models\ProfessionalIntegrationCrew;
use App\Models\ProfessionalIntegrationSupply;
use App\Models\ProfessionalIntegrationDiary;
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
                'name' => 'Junipergate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000636',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-integration.test'],
            [
                'name' => 'Hana Suzuki Junipergate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000006361',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-integration.test'],
            [
                'name' => 'Kenji Sato Junipergate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000006362',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Junipergate',
            'legal_name' => 'Junipergate Professional Integration',
            'tagline' => 'Professional Integration in Taipei',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '736 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000636',
            'company_email' => 'hello@professional-integration.test',
            'whatsapp' => '88600000636',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'JUNI-0636',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalIntegrationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Integration record 1 · Hana Suzuki Junipergate · Junipergate'],
            [
                'matter_code' => 'Professional Integration record 1 · Hana Suzuki Junipergate · Junipergate',
                'opened_on' => '2026-12-16',
                'hours_logged' => 2524.00,
                'fee_amount' => 2524.00,
                'window_start' => '2026-12-16 08:15:00',
                'external_ref' => 'Taipei External reference 1'
            ]
        );
        ProfessionalIntegrationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Integration record 2 · Kenji Sato Junipergate · Junipergate'],
            [
                'matter_code' => 'Professional Integration record 2 · Kenji Sato Junipergate · Junipergate',
                'opened_on' => '2026-12-17',
                'hours_logged' => 2548.00,
                'fee_amount' => 2548.00,
                'window_start' => '2026-12-17 09:15:00',
                'external_ref' => 'Taipei External reference 2'
            ]
        );
        ProfessionalIntegrationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Integration record 3 · Mei Suzuki Junipergate · Junipergate'],
            [
                'matter_code' => 'Professional Integration record 3 · Mei Suzuki Junipergate · Junipergate',
                'opened_on' => '2026-12-18',
                'hours_logged' => 2572.00,
                'fee_amount' => 2572.00,
                'window_start' => '2026-12-18 10:15:00',
                'external_ref' => 'Taipei External reference 3'
            ]
        );
        ProfessionalIntegrationRecord::query()->updateOrCreate(
            ['matter_code' => 'Professional Integration record 4 · Sora Sato Junipergate · Junipergate'],
            [
                'matter_code' => 'Professional Integration record 4 · Sora Sato Junipergate · Junipergate',
                'opened_on' => '2026-12-19',
                'hours_logged' => 2596.00,
                'fee_amount' => 2596.00,
                'window_start' => '2026-12-19 11:15:00',
                'external_ref' => 'Taipei External reference 4'
            ]
        );
        ProfessionalIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Integration party 1 · Minh Suzuki Junipergate · Junipergate'],
            [
                'account_name' => 'Professional Integration party 1 · Minh Suzuki Junipergate · Junipergate',
                'contact_name' => 'Minh Suzuki Junipergate',
                'reference_code' => 'Taipei Reference 1',
                'handler_name' => 'Minh Suzuki Junipergate',
                'tax_amount' => 2535.00,
                'balance_due' => 2535.00
            ]
        );
        ProfessionalIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Integration party 2 · Aya Sato Junipergate · Junipergate'],
            [
                'account_name' => 'Professional Integration party 2 · Aya Sato Junipergate · Junipergate',
                'contact_name' => 'Aya Sato Junipergate',
                'reference_code' => 'Taipei Reference 2',
                'handler_name' => 'Aya Sato Junipergate',
                'tax_amount' => 2559.00,
                'balance_due' => 2559.00
            ]
        );
        ProfessionalIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Integration party 3 · Wei Suzuki Junipergate · Junipergate'],
            [
                'account_name' => 'Professional Integration party 3 · Wei Suzuki Junipergate · Junipergate',
                'contact_name' => 'Wei Suzuki Junipergate',
                'reference_code' => 'Taipei Reference 3',
                'handler_name' => 'Wei Suzuki Junipergate',
                'tax_amount' => 2583.00,
                'balance_due' => 2583.00
            ]
        );
        ProfessionalIntegrationParty::query()->updateOrCreate(
            ['account_name' => 'Professional Integration party 4 · Haruto Sato Junipergate · Junipergate'],
            [
                'account_name' => 'Professional Integration party 4 · Haruto Sato Junipergate · Junipergate',
                'contact_name' => 'Haruto Sato Junipergate',
                'reference_code' => 'Taipei Reference 4',
                'handler_name' => 'Haruto Sato Junipergate',
                'tax_amount' => 2607.00,
                'balance_due' => 2607.00
            ]
        );
        ProfessionalIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Integration cash 1 · Linh Suzuki Junipergate · Junipergate'],
            [
                'payer_name' => 'Professional Integration cash 1 · Linh Suzuki Junipergate · Junipergate',
                'issued_on' => '2026-12-16',
                'due_on' => '2026-12-16',
                'net_amount' => 2546.00,
                'receipt_sent' => true,
                'late_fee' => 2546.00
            ]
        );
        ProfessionalIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Integration cash 2 · Jiwoo Sato Junipergate · Junipergate'],
            [
                'payer_name' => 'Professional Integration cash 2 · Jiwoo Sato Junipergate · Junipergate',
                'issued_on' => '2026-12-17',
                'due_on' => '2026-12-17',
                'net_amount' => 2570.00,
                'receipt_sent' => false,
                'late_fee' => 2570.00
            ]
        );
        ProfessionalIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Integration cash 3 · An Suzuki Junipergate · Junipergate'],
            [
                'payer_name' => 'Professional Integration cash 3 · An Suzuki Junipergate · Junipergate',
                'issued_on' => '2026-12-18',
                'due_on' => '2026-12-18',
                'net_amount' => 2594.00,
                'receipt_sent' => true,
                'late_fee' => 2594.00
            ]
        );
        ProfessionalIntegrationCash::query()->updateOrCreate(
            ['payer_name' => 'Professional Integration cash 4 · Riku Sato Junipergate · Junipergate'],
            [
                'payer_name' => 'Professional Integration cash 4 · Riku Sato Junipergate · Junipergate',
                'issued_on' => '2026-12-19',
                'due_on' => '2026-12-19',
                'net_amount' => 2618.00,
                'receipt_sent' => false,
                'late_fee' => 2618.00
            ]
        );
        ProfessionalIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Integration crew 1 · Hana Suzuki Junipergate · Junipergate'],
            [
                'role_title' => 'Professional Integration crew 1 · Hana Suzuki Junipergate · Junipergate',
                'shift_name' => 'open',
                'hourly_rate' => 2557.00,
                'station_name' => 'Hana Suzuki Junipergate',
                'overtime_ok' => true,
                'emergency_name' => 'Hana Suzuki Junipergate'
            ]
        );
        ProfessionalIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Integration crew 2 · Kenji Sato Junipergate · Junipergate'],
            [
                'role_title' => 'Professional Integration crew 2 · Kenji Sato Junipergate · Junipergate',
                'shift_name' => 'mid',
                'hourly_rate' => 2581.00,
                'station_name' => 'Kenji Sato Junipergate',
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Sato Junipergate'
            ]
        );
        ProfessionalIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Integration crew 3 · Mei Suzuki Junipergate · Junipergate'],
            [
                'role_title' => 'Professional Integration crew 3 · Mei Suzuki Junipergate · Junipergate',
                'shift_name' => 'close',
                'hourly_rate' => 2605.00,
                'station_name' => 'Mei Suzuki Junipergate',
                'overtime_ok' => true,
                'emergency_name' => 'Mei Suzuki Junipergate'
            ]
        );
        ProfessionalIntegrationCrew::query()->updateOrCreate(
            ['role_title' => 'Professional Integration crew 4 · Sora Sato Junipergate · Junipergate'],
            [
                'role_title' => 'Professional Integration crew 4 · Sora Sato Junipergate · Junipergate',
                'shift_name' => 'night',
                'hourly_rate' => 2629.00,
                'station_name' => 'Sora Sato Junipergate',
                'overtime_ok' => false,
                'emergency_name' => 'Sora Sato Junipergate'
            ]
        );
        ProfessionalIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Integration supply 1 · Minh Suzuki Junipergate · Junipergate'],
            [
                'item_name' => 'Professional Integration supply 1 · Minh Suzuki Junipergate · Junipergate',
                'sku_code' => 'Taipei Supplier SKU 1',
                'last_cost' => 2568.00,
                'preferred' => true,
                'min_order' => 8,
                'contract_until' => '2026-12-16'
            ]
        );
        ProfessionalIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Integration supply 2 · Aya Sato Junipergate · Junipergate'],
            [
                'item_name' => 'Professional Integration supply 2 · Aya Sato Junipergate · Junipergate',
                'sku_code' => 'Taipei Supplier SKU 2',
                'last_cost' => 2592.00,
                'preferred' => false,
                'min_order' => 13,
                'contract_until' => '2026-12-17'
            ]
        );
        ProfessionalIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Integration supply 3 · Wei Suzuki Junipergate · Junipergate'],
            [
                'item_name' => 'Professional Integration supply 3 · Wei Suzuki Junipergate · Junipergate',
                'sku_code' => 'Taipei Supplier SKU 3',
                'last_cost' => 2616.00,
                'preferred' => true,
                'min_order' => 18,
                'contract_until' => '2026-12-18'
            ]
        );
        ProfessionalIntegrationSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Integration supply 4 · Haruto Sato Junipergate · Junipergate'],
            [
                'item_name' => 'Professional Integration supply 4 · Haruto Sato Junipergate · Junipergate',
                'sku_code' => 'Taipei Supplier SKU 4',
                'last_cost' => 2640.00,
                'preferred' => false,
                'min_order' => 23,
                'contract_until' => '2026-12-19'
            ]
        );
        ProfessionalIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Professional Integration diary 1 · Linh Suzuki Junipergate · Junipergate'],
            [
                'next_step' => 'Professional Integration diary 1 · Linh Suzuki Junipergate · Junipergate',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 08:15:00',
                'follow_up_on' => '2026-12-16',
                'entry_body' => 'Professional Integration diary 1 · Linh Suzuki Junipergate · Junipergate is a professional services row for Junipergate in Taipei, Taiwan. The amount on this row is 2579.00 TWD. It belongs on the Diary · Junipergate book and is not reused by another application.',
                'public_flag' => true
            ]
        );
        ProfessionalIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Professional Integration diary 2 · Jiwoo Sato Junipergate · Junipergate'],
            [
                'next_step' => 'Professional Integration diary 2 · Jiwoo Sato Junipergate · Junipergate',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 09:15:00',
                'follow_up_on' => '2026-12-17',
                'entry_body' => 'Professional Integration diary 2 · Jiwoo Sato Junipergate · Junipergate is a professional services row for Junipergate in Taipei, Taiwan. The amount on this row is 2603.00 TWD. It belongs on the Diary · Junipergate book and is not reused by another application.',
                'public_flag' => false
            ]
        );
        ProfessionalIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Professional Integration diary 3 · An Suzuki Junipergate · Junipergate'],
            [
                'next_step' => 'Professional Integration diary 3 · An Suzuki Junipergate · Junipergate',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 10:15:00',
                'follow_up_on' => '2026-12-18',
                'entry_body' => 'Professional Integration diary 3 · An Suzuki Junipergate · Junipergate is a professional services row for Junipergate in Taipei, Taiwan. The amount on this row is 2627.00 TWD. It belongs on the Diary · Junipergate book and is not reused by another application.',
                'public_flag' => true
            ]
        );
        ProfessionalIntegrationDiary::query()->updateOrCreate(
            ['next_step' => 'Professional Integration diary 4 · Riku Sato Junipergate · Junipergate'],
            [
                'next_step' => 'Professional Integration diary 4 · Riku Sato Junipergate · Junipergate',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 11:15:00',
                'follow_up_on' => '2026-12-19',
                'entry_body' => 'Professional Integration diary 4 · Riku Sato Junipergate · Junipergate is a professional services row for Junipergate in Taipei, Taiwan. The amount on this row is 2651.00 TWD. It belongs on the Diary · Junipergate book and is not reused by another application.',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-integration-open'],
            [
                'title' => 'How Junipergate opens Professional Integration',
                'excerpt' => 'Professional Integration at Junipergate is how a Taipei office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Junipergate in Taipei runs Professional Integration from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-integration-monday'],
            [
                'title' => 'Professional Integration Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Integration, then Money · Junipergate, then Diary · Junipergate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
