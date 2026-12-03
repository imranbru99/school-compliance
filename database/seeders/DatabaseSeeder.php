<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolComplianceRecord;
use App\Models\SchoolComplianceParty;
use App\Models\SchoolComplianceCash;
use App\Models\SchoolComplianceCrew;
use App\Models\SchoolComplianceSupply;
use App\Models\SchoolComplianceDiary;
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
                'name' => 'Summitroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88600000360',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@school-compliance.test'],
            [
                'name' => 'Hana Pham Summitroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+886000003601',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@school-compliance.test'],
            [
                'name' => 'Kenji Tan Summitroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+886000003602',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Summitroom',
            'legal_name' => 'Summitroom School Compliance',
            'tagline' => 'School Compliance in Taipei',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Taiwan',
            'city' => 'Taipei',
            'currency' => 'TWD',
            'address' => '460 Zhongxiao East Road, Taipei, Taiwan',
            'timezone' => 'Asia/Taipei',
            'locale' => 'zh_TW',
            'company_phone' => '+88600000360',
            'company_email' => 'hello@school-compliance.test',
            'whatsapp' => '88600000360',
            'service_area' => 'Taipei, Taiwan',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'SUMM-0360',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SchoolComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'School Compliance record 1 · Hana Pham Summitroom · Summitroom'],
            [
                'control_name' => 'School Compliance record 1 · Hana Pham Summitroom · Summitroom',
                'rule_ref' => 'Taipei Rule reference 1',
                'next_due' => '2026-12-10',
                'passed_check' => true,
                'quantity_count' => 2,
                'window_start' => '2026-12-10 08:15:00'
            ]
        );
        SchoolComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'School Compliance record 2 · Kenji Tan Summitroom · Summitroom'],
            [
                'control_name' => 'School Compliance record 2 · Kenji Tan Summitroom · Summitroom',
                'rule_ref' => 'Taipei Rule reference 2',
                'next_due' => '2026-12-11',
                'passed_check' => false,
                'quantity_count' => 7,
                'window_start' => '2026-12-11 09:15:00'
            ]
        );
        SchoolComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'School Compliance record 3 · Mei Pham Summitroom · Summitroom'],
            [
                'control_name' => 'School Compliance record 3 · Mei Pham Summitroom · Summitroom',
                'rule_ref' => 'Taipei Rule reference 3',
                'next_due' => '2026-12-12',
                'passed_check' => true,
                'quantity_count' => 12,
                'window_start' => '2026-12-12 10:15:00'
            ]
        );
        SchoolComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'School Compliance record 4 · Sora Tan Summitroom · Summitroom'],
            [
                'control_name' => 'School Compliance record 4 · Sora Tan Summitroom · Summitroom',
                'rule_ref' => 'Taipei Rule reference 4',
                'next_due' => '2026-12-13',
                'passed_check' => false,
                'quantity_count' => 17,
                'window_start' => '2026-12-13 11:15:00'
            ]
        );
        SchoolComplianceParty::query()->updateOrCreate(
            ['learner_name' => 'School Compliance party 1 · Minh Pham Summitroom · Summitroom'],
            [
                'learner_name' => 'School Compliance party 1 · Minh Pham Summitroom · Summitroom',
                'guardian_name' => 'Minh Pham Summitroom',
                'attendance_pct' => 2,
                'enrolled_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'source_name' => 'Minh Pham Summitroom'
            ]
        );
        SchoolComplianceParty::query()->updateOrCreate(
            ['learner_name' => 'School Compliance party 2 · Aya Tan Summitroom · Summitroom'],
            [
                'learner_name' => 'School Compliance party 2 · Aya Tan Summitroom · Summitroom',
                'guardian_name' => 'Aya Tan Summitroom',
                'attendance_pct' => 7,
                'enrolled_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'source_name' => 'Aya Tan Summitroom'
            ]
        );
        SchoolComplianceParty::query()->updateOrCreate(
            ['learner_name' => 'School Compliance party 3 · Wei Pham Summitroom · Summitroom'],
            [
                'learner_name' => 'School Compliance party 3 · Wei Pham Summitroom · Summitroom',
                'guardian_name' => 'Wei Pham Summitroom',
                'attendance_pct' => 12,
                'enrolled_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'source_name' => 'Wei Pham Summitroom'
            ]
        );
        SchoolComplianceParty::query()->updateOrCreate(
            ['learner_name' => 'School Compliance party 4 · Haruto Tan Summitroom · Summitroom'],
            [
                'learner_name' => 'School Compliance party 4 · Haruto Tan Summitroom · Summitroom',
                'guardian_name' => 'Haruto Tan Summitroom',
                'attendance_pct' => 17,
                'enrolled_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'source_name' => 'Haruto Tan Summitroom'
            ]
        );
        SchoolComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'School Compliance cash 1 · Linh Pham Summitroom · Summitroom'],
            [
                'currency_code' => 'School Compliance cash 1 · Linh Pham Summitroom · Summitroom',
                'approved_flag' => true,
                'due_on' => '2026-12-10',
                'net_amount' => 2102.00,
                'tax_amount' => 2102.00,
                'money_state' => 'draft'
            ]
        );
        SchoolComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'School Compliance cash 2 · Jiwoo Tan Summitroom · Summitroom'],
            [
                'currency_code' => 'School Compliance cash 2 · Jiwoo Tan Summitroom · Summitroom',
                'approved_flag' => false,
                'due_on' => '2026-12-11',
                'net_amount' => 2126.00,
                'tax_amount' => 2126.00,
                'money_state' => 'sent'
            ]
        );
        SchoolComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'School Compliance cash 3 · An Pham Summitroom · Summitroom'],
            [
                'currency_code' => 'School Compliance cash 3 · An Pham Summitroom · Summitroom',
                'approved_flag' => true,
                'due_on' => '2026-12-12',
                'net_amount' => 2150.00,
                'tax_amount' => 2150.00,
                'money_state' => 'partial'
            ]
        );
        SchoolComplianceCash::query()->updateOrCreate(
            ['currency_code' => 'School Compliance cash 4 · Riku Tan Summitroom · Summitroom'],
            [
                'currency_code' => 'School Compliance cash 4 · Riku Tan Summitroom · Summitroom',
                'approved_flag' => false,
                'due_on' => '2026-12-13',
                'net_amount' => 2174.00,
                'tax_amount' => 2174.00,
                'money_state' => 'paid'
            ]
        );
        SchoolComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'School Compliance crew 1 · Hana Pham Summitroom · Summitroom'],
            [
                'phone_no' => 'School Compliance crew 1 · Hana Pham Summitroom · Summitroom',
                'active_crew' => true,
                'station_name' => 'Hana Pham Summitroom',
                'skill_name' => 'Hana Pham Summitroom',
                'review_on' => '2026-12-10',
                'hourly_rate' => 2113.00
            ]
        );
        SchoolComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'School Compliance crew 2 · Kenji Tan Summitroom · Summitroom'],
            [
                'phone_no' => 'School Compliance crew 2 · Kenji Tan Summitroom · Summitroom',
                'active_crew' => false,
                'station_name' => 'Kenji Tan Summitroom',
                'skill_name' => 'Kenji Tan Summitroom',
                'review_on' => '2026-12-11',
                'hourly_rate' => 2137.00
            ]
        );
        SchoolComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'School Compliance crew 3 · Mei Pham Summitroom · Summitroom'],
            [
                'phone_no' => 'School Compliance crew 3 · Mei Pham Summitroom · Summitroom',
                'active_crew' => true,
                'station_name' => 'Mei Pham Summitroom',
                'skill_name' => 'Mei Pham Summitroom',
                'review_on' => '2026-12-12',
                'hourly_rate' => 2161.00
            ]
        );
        SchoolComplianceCrew::query()->updateOrCreate(
            ['phone_no' => 'School Compliance crew 4 · Sora Tan Summitroom · Summitroom'],
            [
                'phone_no' => 'School Compliance crew 4 · Sora Tan Summitroom · Summitroom',
                'active_crew' => false,
                'station_name' => 'Sora Tan Summitroom',
                'skill_name' => 'Sora Tan Summitroom',
                'review_on' => '2026-12-13',
                'hourly_rate' => 2185.00
            ]
        );
        SchoolComplianceSupply::query()->updateOrCreate(
            ['contact_name' => 'School Compliance supply 1 · Minh Pham Summitroom · Summitroom'],
            [
                'contact_name' => 'School Compliance supply 1 · Minh Pham Summitroom · Summitroom',
                'tax_number' => 'Taipei Tax number 1',
                'pack_qty' => 2,
                'lead_days' => 2,
                'next_delivery' => '2026-12-10',
                'preferred' => true
            ]
        );
        SchoolComplianceSupply::query()->updateOrCreate(
            ['contact_name' => 'School Compliance supply 2 · Aya Tan Summitroom · Summitroom'],
            [
                'contact_name' => 'School Compliance supply 2 · Aya Tan Summitroom · Summitroom',
                'tax_number' => 'Taipei Tax number 2',
                'pack_qty' => 7,
                'lead_days' => 7,
                'next_delivery' => '2026-12-11',
                'preferred' => false
            ]
        );
        SchoolComplianceSupply::query()->updateOrCreate(
            ['contact_name' => 'School Compliance supply 3 · Wei Pham Summitroom · Summitroom'],
            [
                'contact_name' => 'School Compliance supply 3 · Wei Pham Summitroom · Summitroom',
                'tax_number' => 'Taipei Tax number 3',
                'pack_qty' => 12,
                'lead_days' => 12,
                'next_delivery' => '2026-12-12',
                'preferred' => true
            ]
        );
        SchoolComplianceSupply::query()->updateOrCreate(
            ['contact_name' => 'School Compliance supply 4 · Haruto Tan Summitroom · Summitroom'],
            [
                'contact_name' => 'School Compliance supply 4 · Haruto Tan Summitroom · Summitroom',
                'tax_number' => 'Taipei Tax number 4',
                'pack_qty' => 17,
                'lead_days' => 17,
                'next_delivery' => '2026-12-13',
                'preferred' => false
            ]
        );
        SchoolComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'School Compliance diary 1 · Linh Pham Summitroom · Summitroom'],
            [
                'owner_name' => 'School Compliance diary 1 · Linh Pham Summitroom · Summitroom',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'School Compliance diary 1 · Linh Pham Summitroom · Summitroom is a education row for Summitroom in Taipei, Taiwan. The amount on this row is 2135.00 TWD. It belongs on the Diary · Summitroom book and is not reused by another application.',
                'cost_impact' => 2135.00,
                'public_flag' => true,
                'next_step' => 'Taipei Next step 1'
            ]
        );
        SchoolComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'School Compliance diary 2 · Jiwoo Tan Summitroom · Summitroom'],
            [
                'owner_name' => 'School Compliance diary 2 · Jiwoo Tan Summitroom · Summitroom',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'School Compliance diary 2 · Jiwoo Tan Summitroom · Summitroom is a education row for Summitroom in Taipei, Taiwan. The amount on this row is 2159.00 TWD. It belongs on the Diary · Summitroom book and is not reused by another application.',
                'cost_impact' => 2159.00,
                'public_flag' => false,
                'next_step' => 'Taipei Next step 2'
            ]
        );
        SchoolComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'School Compliance diary 3 · An Pham Summitroom · Summitroom'],
            [
                'owner_name' => 'School Compliance diary 3 · An Pham Summitroom · Summitroom',
                'follow_up_on' => '2026-12-12',
                'entry_body' => 'School Compliance diary 3 · An Pham Summitroom · Summitroom is a education row for Summitroom in Taipei, Taiwan. The amount on this row is 2183.00 TWD. It belongs on the Diary · Summitroom book and is not reused by another application.',
                'cost_impact' => 2183.00,
                'public_flag' => true,
                'next_step' => 'Taipei Next step 3'
            ]
        );
        SchoolComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'School Compliance diary 4 · Riku Tan Summitroom · Summitroom'],
            [
                'owner_name' => 'School Compliance diary 4 · Riku Tan Summitroom · Summitroom',
                'follow_up_on' => '2026-12-13',
                'entry_body' => 'School Compliance diary 4 · Riku Tan Summitroom · Summitroom is a education row for Summitroom in Taipei, Taiwan. The amount on this row is 2207.00 TWD. It belongs on the Diary · Summitroom book and is not reused by another application.',
                'cost_impact' => 2207.00,
                'public_flag' => false,
                'next_step' => 'Taipei Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'school-compliance-open'],
            [
                'title' => 'How Summitroom opens School Compliance',
                'excerpt' => 'For education in Taipei, Summitroom uses School Compliance instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Summitroom in Taipei runs School Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'school-compliance-monday'],
            [
                'title' => 'School Compliance Monday checklist',
                'category' => 'education',
                'body' => 'Open School Compliance, then Money · Summitroom, then Diary · Summitroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
