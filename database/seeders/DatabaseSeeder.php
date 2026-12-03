<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\EmployeePortalRecord;
use App\Models\EmployeePortalParty;
use App\Models\EmployeePortalCash;
use App\Models\EmployeePortalCrew;
use App\Models\EmployeePortalSupply;
use App\Models\EmployeePortalDiary;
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
                'name' => 'Civicwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000968',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@employee-portal.test'],
            [
                'name' => 'Amina Ahmed Civicwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000009681',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@employee-portal.test'],
            [
                'name' => 'Yusuf Chowdhury Civicwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000009682',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicwest',
            'legal_name' => 'Civicwest Employee Portal',
            'tagline' => 'Employee Portal in Mumbai',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '1068 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000968',
            'company_email' => 'hello@employee-portal.test',
            'whatsapp' => '9100000968',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'CIVI-0968',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                EmployeePortalRecord::query()->updateOrCreate(
            ['job_title' => 'Employee Portal record 1 · Amina Ahmed Civicwest · Civicwest'],
            [
                'job_title' => 'Employee Portal record 1 · Amina Ahmed Civicwest · Civicwest',
                'booked_for' => '2026-12-24 08:15:00',
                'due_on' => '2026-12-24',
                'reference_code' => 'Mumbai Reference 1',
                'window_end' => '2026-12-24 08:15:00',
                'tax_amount' => 4032.00
            ]
        );
        EmployeePortalRecord::query()->updateOrCreate(
            ['job_title' => 'Employee Portal record 2 · Yusuf Chowdhury Civicwest · Civicwest'],
            [
                'job_title' => 'Employee Portal record 2 · Yusuf Chowdhury Civicwest · Civicwest',
                'booked_for' => '2026-12-25 09:15:00',
                'due_on' => '2026-12-25',
                'reference_code' => 'Mumbai Reference 2',
                'window_end' => '2026-12-25 09:15:00',
                'tax_amount' => 4056.00
            ]
        );
        EmployeePortalRecord::query()->updateOrCreate(
            ['job_title' => 'Employee Portal record 3 · Noor Ahmed Civicwest · Civicwest'],
            [
                'job_title' => 'Employee Portal record 3 · Noor Ahmed Civicwest · Civicwest',
                'booked_for' => '2026-12-26 10:15:00',
                'due_on' => '2026-12-26',
                'reference_code' => 'Mumbai Reference 3',
                'window_end' => '2026-12-26 10:15:00',
                'tax_amount' => 4080.00
            ]
        );
        EmployeePortalRecord::query()->updateOrCreate(
            ['job_title' => 'Employee Portal record 4 · Farid Chowdhury Civicwest · Civicwest'],
            [
                'job_title' => 'Employee Portal record 4 · Farid Chowdhury Civicwest · Civicwest',
                'booked_for' => '2026-12-27 11:15:00',
                'due_on' => '2026-12-27',
                'reference_code' => 'Mumbai Reference 4',
                'window_end' => '2026-12-27 11:15:00',
                'tax_amount' => 4104.00
            ]
        );
        EmployeePortalParty::query()->updateOrCreate(
            ['account_name' => 'Employee Portal party 1 · Hana Ahmed Civicwest · Civicwest'],
            [
                'account_name' => 'Employee Portal party 1 · Hana Ahmed Civicwest · Civicwest',
                'phone_no' => 'Mumbai Phone 1',
                'city_name' => 'Hana Ahmed Civicwest',
                'channel_name' => 'Hana Ahmed Civicwest',
                'window_start' => '2026-12-24 08:15:00',
                'condition_note' => 'Employee Portal party 1 · Hana Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4043.00 INR. It belongs on the Accounts · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalParty::query()->updateOrCreate(
            ['account_name' => 'Employee Portal party 2 · Imran Chowdhury Civicwest · Civicwest'],
            [
                'account_name' => 'Employee Portal party 2 · Imran Chowdhury Civicwest · Civicwest',
                'phone_no' => 'Mumbai Phone 2',
                'city_name' => 'Imran Chowdhury Civicwest',
                'channel_name' => 'Imran Chowdhury Civicwest',
                'window_start' => '2026-12-25 09:15:00',
                'condition_note' => 'Employee Portal party 2 · Imran Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4067.00 INR. It belongs on the Accounts · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalParty::query()->updateOrCreate(
            ['account_name' => 'Employee Portal party 3 · Sadia Ahmed Civicwest · Civicwest'],
            [
                'account_name' => 'Employee Portal party 3 · Sadia Ahmed Civicwest · Civicwest',
                'phone_no' => 'Mumbai Phone 3',
                'city_name' => 'Sadia Ahmed Civicwest',
                'channel_name' => 'Sadia Ahmed Civicwest',
                'window_start' => '2026-12-26 10:15:00',
                'condition_note' => 'Employee Portal party 3 · Sadia Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4091.00 INR. It belongs on the Accounts · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalParty::query()->updateOrCreate(
            ['account_name' => 'Employee Portal party 4 · Rahim Chowdhury Civicwest · Civicwest'],
            [
                'account_name' => 'Employee Portal party 4 · Rahim Chowdhury Civicwest · Civicwest',
                'phone_no' => 'Mumbai Phone 4',
                'city_name' => 'Rahim Chowdhury Civicwest',
                'channel_name' => 'Rahim Chowdhury Civicwest',
                'window_start' => '2026-12-27 11:15:00',
                'condition_note' => 'Employee Portal party 4 · Rahim Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4115.00 INR. It belongs on the Accounts · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalCash::query()->updateOrCreate(
            ['money_title' => 'Employee Portal cash 1 · Lamia Ahmed Civicwest · Civicwest'],
            [
                'money_title' => 'Employee Portal cash 1 · Lamia Ahmed Civicwest · Civicwest',
                'payer_name' => 'Lamia Ahmed Civicwest',
                'tax_amount' => 4054.00,
                'paid_amount' => 4054.00,
                'money_state' => 'draft',
                'money_note' => 'Employee Portal cash 1 · Lamia Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4054.00 INR. It belongs on the Money · Civicwest book and is not reused by another application.'
            ]
        );
        EmployeePortalCash::query()->updateOrCreate(
            ['money_title' => 'Employee Portal cash 2 · Kabir Chowdhury Civicwest · Civicwest'],
            [
                'money_title' => 'Employee Portal cash 2 · Kabir Chowdhury Civicwest · Civicwest',
                'payer_name' => 'Kabir Chowdhury Civicwest',
                'tax_amount' => 4078.00,
                'paid_amount' => 4078.00,
                'money_state' => 'sent',
                'money_note' => 'Employee Portal cash 2 · Kabir Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4078.00 INR. It belongs on the Money · Civicwest book and is not reused by another application.'
            ]
        );
        EmployeePortalCash::query()->updateOrCreate(
            ['money_title' => 'Employee Portal cash 3 · Nusrat Ahmed Civicwest · Civicwest'],
            [
                'money_title' => 'Employee Portal cash 3 · Nusrat Ahmed Civicwest · Civicwest',
                'payer_name' => 'Nusrat Ahmed Civicwest',
                'tax_amount' => 4102.00,
                'paid_amount' => 4102.00,
                'money_state' => 'partial',
                'money_note' => 'Employee Portal cash 3 · Nusrat Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4102.00 INR. It belongs on the Money · Civicwest book and is not reused by another application.'
            ]
        );
        EmployeePortalCash::query()->updateOrCreate(
            ['money_title' => 'Employee Portal cash 4 · Tariq Chowdhury Civicwest · Civicwest'],
            [
                'money_title' => 'Employee Portal cash 4 · Tariq Chowdhury Civicwest · Civicwest',
                'payer_name' => 'Tariq Chowdhury Civicwest',
                'tax_amount' => 4126.00,
                'paid_amount' => 4126.00,
                'money_state' => 'paid',
                'money_note' => 'Employee Portal cash 4 · Tariq Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4126.00 INR. It belongs on the Money · Civicwest book and is not reused by another application.'
            ]
        );
        EmployeePortalCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Portal crew 1 · Amina Ahmed Civicwest · Civicwest'],
            [
                'crew_name' => 'Employee Portal crew 1 · Amina Ahmed Civicwest · Civicwest',
                'role_title' => 'Mumbai Role title 1',
                'hours_week' => 70,
                'active_crew' => true,
                'crew_note' => 'Employee Portal crew 1 · Amina Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4065.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.',
                'emergency_name' => 'Amina Ahmed Civicwest'
            ]
        );
        EmployeePortalCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Portal crew 2 · Yusuf Chowdhury Civicwest · Civicwest'],
            [
                'crew_name' => 'Employee Portal crew 2 · Yusuf Chowdhury Civicwest · Civicwest',
                'role_title' => 'Mumbai Role title 2',
                'hours_week' => 75,
                'active_crew' => false,
                'crew_note' => 'Employee Portal crew 2 · Yusuf Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4089.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.',
                'emergency_name' => 'Yusuf Chowdhury Civicwest'
            ]
        );
        EmployeePortalCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Portal crew 3 · Noor Ahmed Civicwest · Civicwest'],
            [
                'crew_name' => 'Employee Portal crew 3 · Noor Ahmed Civicwest · Civicwest',
                'role_title' => 'Mumbai Role title 3',
                'hours_week' => 80,
                'active_crew' => true,
                'crew_note' => 'Employee Portal crew 3 · Noor Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4113.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.',
                'emergency_name' => 'Noor Ahmed Civicwest'
            ]
        );
        EmployeePortalCrew::query()->updateOrCreate(
            ['crew_name' => 'Employee Portal crew 4 · Farid Chowdhury Civicwest · Civicwest'],
            [
                'crew_name' => 'Employee Portal crew 4 · Farid Chowdhury Civicwest · Civicwest',
                'role_title' => 'Mumbai Role title 4',
                'hours_week' => 85,
                'active_crew' => false,
                'crew_note' => 'Employee Portal crew 4 · Farid Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4137.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.',
                'emergency_name' => 'Farid Chowdhury Civicwest'
            ]
        );
        EmployeePortalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Portal supply 1 · Hana Ahmed Civicwest · Civicwest'],
            [
                'supplier_name' => 'Employee Portal supply 1 · Hana Ahmed Civicwest · Civicwest',
                'item_name' => 'Hana Ahmed Civicwest',
                'contact_name' => 'Hana Ahmed Civicwest',
                'contract_until' => '2026-12-24',
                'quality_ok' => true,
                'supply_note' => 'Employee Portal supply 1 · Hana Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4076.00 INR. It belongs on the Suppliers · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Portal supply 2 · Imran Chowdhury Civicwest · Civicwest'],
            [
                'supplier_name' => 'Employee Portal supply 2 · Imran Chowdhury Civicwest · Civicwest',
                'item_name' => 'Imran Chowdhury Civicwest',
                'contact_name' => 'Imran Chowdhury Civicwest',
                'contract_until' => '2026-12-25',
                'quality_ok' => false,
                'supply_note' => 'Employee Portal supply 2 · Imran Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4100.00 INR. It belongs on the Suppliers · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Portal supply 3 · Sadia Ahmed Civicwest · Civicwest'],
            [
                'supplier_name' => 'Employee Portal supply 3 · Sadia Ahmed Civicwest · Civicwest',
                'item_name' => 'Sadia Ahmed Civicwest',
                'contact_name' => 'Sadia Ahmed Civicwest',
                'contract_until' => '2026-12-26',
                'quality_ok' => true,
                'supply_note' => 'Employee Portal supply 3 · Sadia Ahmed Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4124.00 INR. It belongs on the Suppliers · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Employee Portal supply 4 · Rahim Chowdhury Civicwest · Civicwest'],
            [
                'supplier_name' => 'Employee Portal supply 4 · Rahim Chowdhury Civicwest · Civicwest',
                'item_name' => 'Rahim Chowdhury Civicwest',
                'contact_name' => 'Rahim Chowdhury Civicwest',
                'contract_until' => '2026-12-27',
                'quality_ok' => false,
                'supply_note' => 'Employee Portal supply 4 · Rahim Chowdhury Civicwest · Civicwest is a local business row for Civicwest in Mumbai, India. The amount on this row is 4148.00 INR. It belongs on the Suppliers · Employee Portal book and is not reused by another application.'
            ]
        );
        EmployeePortalDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Portal diary 1 · Lamia Ahmed Civicwest · Civicwest'],
            [
                'entry_title' => 'Employee Portal diary 1 · Lamia Ahmed Civicwest · Civicwest',
                'happened_at' => '2026-12-24 08:15:00',
                'owner_name' => 'Lamia Ahmed Civicwest',
                'follow_up_on' => '2026-12-24',
                'severity' => 'info',
                'next_step' => 'Mumbai Next step 1'
            ]
        );
        EmployeePortalDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Portal diary 2 · Kabir Chowdhury Civicwest · Civicwest'],
            [
                'entry_title' => 'Employee Portal diary 2 · Kabir Chowdhury Civicwest · Civicwest',
                'happened_at' => '2026-12-25 09:15:00',
                'owner_name' => 'Kabir Chowdhury Civicwest',
                'follow_up_on' => '2026-12-25',
                'severity' => 'watch',
                'next_step' => 'Mumbai Next step 2'
            ]
        );
        EmployeePortalDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Portal diary 3 · Nusrat Ahmed Civicwest · Civicwest'],
            [
                'entry_title' => 'Employee Portal diary 3 · Nusrat Ahmed Civicwest · Civicwest',
                'happened_at' => '2026-12-26 10:15:00',
                'owner_name' => 'Nusrat Ahmed Civicwest',
                'follow_up_on' => '2026-12-26',
                'severity' => 'act',
                'next_step' => 'Mumbai Next step 3'
            ]
        );
        EmployeePortalDiary::query()->updateOrCreate(
            ['entry_title' => 'Employee Portal diary 4 · Tariq Chowdhury Civicwest · Civicwest'],
            [
                'entry_title' => 'Employee Portal diary 4 · Tariq Chowdhury Civicwest · Civicwest',
                'happened_at' => '2026-12-27 11:15:00',
                'owner_name' => 'Tariq Chowdhury Civicwest',
                'follow_up_on' => '2026-12-27',
                'severity' => 'stop',
                'next_step' => 'Mumbai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'employee-portal-open'],
            [
                'title' => 'How Civicwest opens Employee Portal',
                'excerpt' => 'Civicwest in Mumbai: For local business in Mumbai, Civicwest uses Employee Portal instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Civicwest in Mumbai runs Employee Portal from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'employee-portal-monday'],
            [
                'title' => 'Employee Portal Monday checklist',
                'category' => 'local business',
                'body' => 'Open Employee Portal, then Money · Civicwest, then Diary · Civicwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
