<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencyNotificationRecord;
use App\Models\AgencyNotificationParty;
use App\Models\AgencyNotificationCash;
use App\Models\AgencyNotificationCrew;
use App\Models\AgencyNotificationSupply;
use App\Models\AgencyNotificationDiary;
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
                'name' => 'Velvetfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000664',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-notification.test'],
            [
                'name' => 'Elena Moreau Velvetfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000006641',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-notification.test'],
            [
                'name' => 'Jonas Costa Velvetfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000006642',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetfield',
            'legal_name' => 'Velvetfield Agency Notification',
            'tagline' => 'Agency Notification in Amsterdam',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '764 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000664',
            'company_email' => 'hello@agency-notification.test',
            'whatsapp' => '3100000664',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'VELV-0664',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencyNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Notification record 1 · Elena Moreau Velvetfield · Velvetfield'],
            [
                'matter_code' => 'Agency Notification record 1 · Elena Moreau Velvetfield · Velvetfield',
                'opened_on' => '2026-12-17',
                'hours_logged' => 3056.00,
                'matter_note' => 'Agency Notification record 1 · Elena Moreau Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3056.00 EUR. It belongs on the Agency Notification book and is not reused by another application.',
                'location_name' => 'Elena Moreau Velvetfield',
                'sequence_no' => 36
            ]
        );
        AgencyNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Notification record 2 · Jonas Costa Velvetfield · Velvetfield'],
            [
                'matter_code' => 'Agency Notification record 2 · Jonas Costa Velvetfield · Velvetfield',
                'opened_on' => '2026-12-18',
                'hours_logged' => 3080.00,
                'matter_note' => 'Agency Notification record 2 · Jonas Costa Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3080.00 EUR. It belongs on the Agency Notification book and is not reused by another application.',
                'location_name' => 'Jonas Costa Velvetfield',
                'sequence_no' => 41
            ]
        );
        AgencyNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Notification record 3 · Ines Moreau Velvetfield · Velvetfield'],
            [
                'matter_code' => 'Agency Notification record 3 · Ines Moreau Velvetfield · Velvetfield',
                'opened_on' => '2026-12-19',
                'hours_logged' => 3104.00,
                'matter_note' => 'Agency Notification record 3 · Ines Moreau Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3104.00 EUR. It belongs on the Agency Notification book and is not reused by another application.',
                'location_name' => 'Ines Moreau Velvetfield',
                'sequence_no' => 46
            ]
        );
        AgencyNotificationRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Notification record 4 · Hugo Costa Velvetfield · Velvetfield'],
            [
                'matter_code' => 'Agency Notification record 4 · Hugo Costa Velvetfield · Velvetfield',
                'opened_on' => '2026-12-20',
                'hours_logged' => 3128.00,
                'matter_note' => 'Agency Notification record 4 · Hugo Costa Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3128.00 EUR. It belongs on the Agency Notification book and is not reused by another application.',
                'location_name' => 'Hugo Costa Velvetfield',
                'sequence_no' => 51
            ]
        );
        AgencyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Agency Notification party 1 · Greta Moreau Velvetfield · Velvetfield'],
            [
                'account_name' => 'Agency Notification party 1 · Greta Moreau Velvetfield · Velvetfield',
                'contact_name' => 'Greta Moreau Velvetfield',
                'owner_name' => 'Greta Moreau Velvetfield',
                'priority_band' => 'low',
                'window_end' => '2026-12-17 08:15:00',
                'external_ref' => 'Amsterdam External reference 1'
            ]
        );
        AgencyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Agency Notification party 2 · Luca Costa Velvetfield · Velvetfield'],
            [
                'account_name' => 'Agency Notification party 2 · Luca Costa Velvetfield · Velvetfield',
                'contact_name' => 'Luca Costa Velvetfield',
                'owner_name' => 'Luca Costa Velvetfield',
                'priority_band' => 'normal',
                'window_end' => '2026-12-18 09:15:00',
                'external_ref' => 'Amsterdam External reference 2'
            ]
        );
        AgencyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Agency Notification party 3 · Freya Moreau Velvetfield · Velvetfield'],
            [
                'account_name' => 'Agency Notification party 3 · Freya Moreau Velvetfield · Velvetfield',
                'contact_name' => 'Freya Moreau Velvetfield',
                'owner_name' => 'Freya Moreau Velvetfield',
                'priority_band' => 'high',
                'window_end' => '2026-12-19 10:15:00',
                'external_ref' => 'Amsterdam External reference 3'
            ]
        );
        AgencyNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Agency Notification party 4 · Mateo Costa Velvetfield · Velvetfield'],
            [
                'account_name' => 'Agency Notification party 4 · Mateo Costa Velvetfield · Velvetfield',
                'contact_name' => 'Mateo Costa Velvetfield',
                'owner_name' => 'Mateo Costa Velvetfield',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-20 11:15:00',
                'external_ref' => 'Amsterdam External reference 4'
            ]
        );
        AgencyNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Notification cash 1 · Clara Moreau Velvetfield · Velvetfield'],
            [
                'payer_name' => 'Agency Notification cash 1 · Clara Moreau Velvetfield · Velvetfield',
                'issued_on' => '2026-12-17',
                'paid_amount' => 3078.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-17',
                'money_note' => 'Agency Notification cash 1 · Clara Moreau Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3078.00 EUR. It belongs on the Money · Velvetfield book and is not reused by another application.'
            ]
        );
        AgencyNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Notification cash 2 · Soren Costa Velvetfield · Velvetfield'],
            [
                'payer_name' => 'Agency Notification cash 2 · Soren Costa Velvetfield · Velvetfield',
                'issued_on' => '2026-12-18',
                'paid_amount' => 3102.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-18',
                'money_note' => 'Agency Notification cash 2 · Soren Costa Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3102.00 EUR. It belongs on the Money · Velvetfield book and is not reused by another application.'
            ]
        );
        AgencyNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Notification cash 3 · Petra Moreau Velvetfield · Velvetfield'],
            [
                'payer_name' => 'Agency Notification cash 3 · Petra Moreau Velvetfield · Velvetfield',
                'issued_on' => '2026-12-19',
                'paid_amount' => 3126.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-19',
                'money_note' => 'Agency Notification cash 3 · Petra Moreau Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3126.00 EUR. It belongs on the Money · Velvetfield book and is not reused by another application.'
            ]
        );
        AgencyNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Notification cash 4 · Nolan Costa Velvetfield · Velvetfield'],
            [
                'payer_name' => 'Agency Notification cash 4 · Nolan Costa Velvetfield · Velvetfield',
                'issued_on' => '2026-12-20',
                'paid_amount' => 3150.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-20',
                'money_note' => 'Agency Notification cash 4 · Nolan Costa Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3150.00 EUR. It belongs on the Money · Velvetfield book and is not reused by another application.'
            ]
        );
        AgencyNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Notification crew 1 · Elena Moreau Velvetfield · Velvetfield'],
            [
                'role_title' => 'Agency Notification crew 1 · Elena Moreau Velvetfield · Velvetfield',
                'shift_name' => 'open',
                'station_name' => 'Elena Moreau Velvetfield',
                'skill_name' => 'Elena Moreau Velvetfield',
                'overtime_ok' => true,
                'language_name' => 'Elena Moreau Velvetfield'
            ]
        );
        AgencyNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Notification crew 2 · Jonas Costa Velvetfield · Velvetfield'],
            [
                'role_title' => 'Agency Notification crew 2 · Jonas Costa Velvetfield · Velvetfield',
                'shift_name' => 'mid',
                'station_name' => 'Jonas Costa Velvetfield',
                'skill_name' => 'Jonas Costa Velvetfield',
                'overtime_ok' => false,
                'language_name' => 'Jonas Costa Velvetfield'
            ]
        );
        AgencyNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Notification crew 3 · Ines Moreau Velvetfield · Velvetfield'],
            [
                'role_title' => 'Agency Notification crew 3 · Ines Moreau Velvetfield · Velvetfield',
                'shift_name' => 'close',
                'station_name' => 'Ines Moreau Velvetfield',
                'skill_name' => 'Ines Moreau Velvetfield',
                'overtime_ok' => true,
                'language_name' => 'Ines Moreau Velvetfield'
            ]
        );
        AgencyNotificationCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Notification crew 4 · Hugo Costa Velvetfield · Velvetfield'],
            [
                'role_title' => 'Agency Notification crew 4 · Hugo Costa Velvetfield · Velvetfield',
                'shift_name' => 'night',
                'station_name' => 'Hugo Costa Velvetfield',
                'skill_name' => 'Hugo Costa Velvetfield',
                'overtime_ok' => false,
                'language_name' => 'Hugo Costa Velvetfield'
            ]
        );
        AgencyNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Notification supply 1 · Greta Moreau Velvetfield · Velvetfield'],
            [
                'item_name' => 'Agency Notification supply 1 · Greta Moreau Velvetfield · Velvetfield',
                'pack_qty' => 36,
                'last_cost' => 3100.00,
                'next_delivery' => '2026-12-17',
                'contract_until' => '2026-12-17',
                'tax_number' => 'Amsterdam Tax number 1'
            ]
        );
        AgencyNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Notification supply 2 · Luca Costa Velvetfield · Velvetfield'],
            [
                'item_name' => 'Agency Notification supply 2 · Luca Costa Velvetfield · Velvetfield',
                'pack_qty' => 41,
                'last_cost' => 3124.00,
                'next_delivery' => '2026-12-18',
                'contract_until' => '2026-12-18',
                'tax_number' => 'Amsterdam Tax number 2'
            ]
        );
        AgencyNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Notification supply 3 · Freya Moreau Velvetfield · Velvetfield'],
            [
                'item_name' => 'Agency Notification supply 3 · Freya Moreau Velvetfield · Velvetfield',
                'pack_qty' => 46,
                'last_cost' => 3148.00,
                'next_delivery' => '2026-12-19',
                'contract_until' => '2026-12-19',
                'tax_number' => 'Amsterdam Tax number 3'
            ]
        );
        AgencyNotificationSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Notification supply 4 · Mateo Costa Velvetfield · Velvetfield'],
            [
                'item_name' => 'Agency Notification supply 4 · Mateo Costa Velvetfield · Velvetfield',
                'pack_qty' => 51,
                'last_cost' => 3172.00,
                'next_delivery' => '2026-12-20',
                'contract_until' => '2026-12-20',
                'tax_number' => 'Amsterdam Tax number 4'
            ]
        );
        AgencyNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Notification diary 1 · Clara Moreau Velvetfield · Velvetfield'],
            [
                'owner_name' => 'Agency Notification diary 1 · Clara Moreau Velvetfield · Velvetfield',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => true,
                'next_step' => 'Amsterdam Next step 1',
                'diary_note' => 'Agency Notification diary 1 · Clara Moreau Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3111.00 EUR. It belongs on the Diary · Velvetfield book and is not reused by another application.',
                'happened_on' => '2026-12-17'
            ]
        );
        AgencyNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Notification diary 2 · Soren Costa Velvetfield · Velvetfield'],
            [
                'owner_name' => 'Agency Notification diary 2 · Soren Costa Velvetfield · Velvetfield',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => false,
                'next_step' => 'Amsterdam Next step 2',
                'diary_note' => 'Agency Notification diary 2 · Soren Costa Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3135.00 EUR. It belongs on the Diary · Velvetfield book and is not reused by another application.',
                'happened_on' => '2026-12-18'
            ]
        );
        AgencyNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Notification diary 3 · Petra Moreau Velvetfield · Velvetfield'],
            [
                'owner_name' => 'Agency Notification diary 3 · Petra Moreau Velvetfield · Velvetfield',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => true,
                'next_step' => 'Amsterdam Next step 3',
                'diary_note' => 'Agency Notification diary 3 · Petra Moreau Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3159.00 EUR. It belongs on the Diary · Velvetfield book and is not reused by another application.',
                'happened_on' => '2026-12-19'
            ]
        );
        AgencyNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Notification diary 4 · Nolan Costa Velvetfield · Velvetfield'],
            [
                'owner_name' => 'Agency Notification diary 4 · Nolan Costa Velvetfield · Velvetfield',
                'follow_up_on' => '2026-12-20',
                'closed_flag' => false,
                'next_step' => 'Amsterdam Next step 4',
                'diary_note' => 'Agency Notification diary 4 · Nolan Costa Velvetfield · Velvetfield is a professional services row for Velvetfield in Amsterdam, Netherlands. The amount on this row is 3183.00 EUR. It belongs on the Diary · Velvetfield book and is not reused by another application.',
                'happened_on' => '2026-12-20'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-notification-open'],
            [
                'title' => 'How Velvetfield opens Agency Notification',
                'excerpt' => 'Velvetfield in Amsterdam: For professional services in Amsterdam, Velvetfield uses Agency Notification instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Velvetfield in Amsterdam runs Agency Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-notification-monday'],
            [
                'title' => 'Agency Notification Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Agency Notification, then Money · Velvetfield, then Diary · Velvetfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
