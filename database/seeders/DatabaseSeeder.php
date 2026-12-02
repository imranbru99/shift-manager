<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ShiftManagerRecord;
use App\Models\ShiftManagerParty;
use App\Models\ShiftManagerCash;
use App\Models\ShiftManagerCrew;
use App\Models\ShiftManagerSupply;
use App\Models\ShiftManagerDiary;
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
                'name' => 'Atlasdesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4400000105',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@shift-manager.test'],
            [
                'name' => 'Elena Silva Atlasdesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+44000001051',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@shift-manager.test'],
            [
                'name' => 'Jonas Horvat Atlasdesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+44000001052',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Atlasdesk',
            'legal_name' => 'Atlasdesk Shift Manager',
            'tagline' => 'Shift Manager in London',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Kingdom',
            'city' => 'London',
            'currency' => 'GBP',
            'address' => '205 High Street, London, United Kingdom',
            'timezone' => 'Europe/London',
            'locale' => 'en_GB',
            'company_phone' => '+4400000105',
            'company_email' => 'hello@shift-manager.test',
            'whatsapp' => '4400000105',
            'service_area' => 'London, United Kingdom',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'ATLA-0105',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ShiftManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Shift Manager record 1 · Elena Silva Atlasdesk · Atlasdesk'],
            [
                'ticket_no' => 'Shift Manager record 1 · Elena Silva Atlasdesk · Atlasdesk',
                'table_code' => 'London Table 1',
                'cover_count' => 17,
                'priority_band' => 'low',
                'quantity_count' => 17,
                'handler_name' => 'Elena Silva Atlasdesk'
            ]
        );
        ShiftManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Shift Manager record 2 · Jonas Horvat Atlasdesk · Atlasdesk'],
            [
                'ticket_no' => 'Shift Manager record 2 · Jonas Horvat Atlasdesk · Atlasdesk',
                'table_code' => 'London Table 2',
                'cover_count' => 22,
                'priority_band' => 'normal',
                'quantity_count' => 22,
                'handler_name' => 'Jonas Horvat Atlasdesk'
            ]
        );
        ShiftManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Shift Manager record 3 · Ines Silva Atlasdesk · Atlasdesk'],
            [
                'ticket_no' => 'Shift Manager record 3 · Ines Silva Atlasdesk · Atlasdesk',
                'table_code' => 'London Table 3',
                'cover_count' => 27,
                'priority_band' => 'high',
                'quantity_count' => 27,
                'handler_name' => 'Ines Silva Atlasdesk'
            ]
        );
        ShiftManagerRecord::query()->updateOrCreate(
            ['ticket_no' => 'Shift Manager record 4 · Hugo Horvat Atlasdesk · Atlasdesk'],
            [
                'ticket_no' => 'Shift Manager record 4 · Hugo Horvat Atlasdesk · Atlasdesk',
                'table_code' => 'London Table 4',
                'cover_count' => 32,
                'priority_band' => 'urgent',
                'quantity_count' => 32,
                'handler_name' => 'Hugo Horvat Atlasdesk'
            ]
        );
        ShiftManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Shift Manager party 1 · Greta Silva Atlasdesk · Atlasdesk'],
            [
                'guest_name' => 'Shift Manager party 1 · Greta Silva Atlasdesk · Atlasdesk',
                'favourite_dish' => 'London Favourite dish 1',
                'cover_count' => 17,
                'guest_note' => 'Shift Manager party 1 · Greta Silva Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2046.00 GBP. It belongs on the Accounts · Shift Manager book and is not reused by another application.',
                'city_name' => 'Greta Silva Atlasdesk',
                'external_ref' => 'London External reference 1'
            ]
        );
        ShiftManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Shift Manager party 2 · Luca Horvat Atlasdesk · Atlasdesk'],
            [
                'guest_name' => 'Shift Manager party 2 · Luca Horvat Atlasdesk · Atlasdesk',
                'favourite_dish' => 'London Favourite dish 2',
                'cover_count' => 22,
                'guest_note' => 'Shift Manager party 2 · Luca Horvat Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2070.00 GBP. It belongs on the Accounts · Shift Manager book and is not reused by another application.',
                'city_name' => 'Luca Horvat Atlasdesk',
                'external_ref' => 'London External reference 2'
            ]
        );
        ShiftManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Shift Manager party 3 · Freya Silva Atlasdesk · Atlasdesk'],
            [
                'guest_name' => 'Shift Manager party 3 · Freya Silva Atlasdesk · Atlasdesk',
                'favourite_dish' => 'London Favourite dish 3',
                'cover_count' => 27,
                'guest_note' => 'Shift Manager party 3 · Freya Silva Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2094.00 GBP. It belongs on the Accounts · Shift Manager book and is not reused by another application.',
                'city_name' => 'Freya Silva Atlasdesk',
                'external_ref' => 'London External reference 3'
            ]
        );
        ShiftManagerParty::query()->updateOrCreate(
            ['guest_name' => 'Shift Manager party 4 · Mateo Horvat Atlasdesk · Atlasdesk'],
            [
                'guest_name' => 'Shift Manager party 4 · Mateo Horvat Atlasdesk · Atlasdesk',
                'favourite_dish' => 'London Favourite dish 4',
                'cover_count' => 32,
                'guest_note' => 'Shift Manager party 4 · Mateo Horvat Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2118.00 GBP. It belongs on the Accounts · Shift Manager book and is not reused by another application.',
                'city_name' => 'Mateo Horvat Atlasdesk',
                'external_ref' => 'London External reference 4'
            ]
        );
        ShiftManagerCash::query()->updateOrCreate(
            ['money_title' => 'Shift Manager cash 1 · Clara Silva Atlasdesk · Atlasdesk'],
            [
                'money_title' => 'Shift Manager cash 1 · Clara Silva Atlasdesk · Atlasdesk',
                'due_on' => '2026-12-25',
                'paid_amount' => 2057.00,
                'money_state' => 'draft',
                'reference_code' => 'London Reference 1',
                'receipt_sent' => true
            ]
        );
        ShiftManagerCash::query()->updateOrCreate(
            ['money_title' => 'Shift Manager cash 2 · Soren Horvat Atlasdesk · Atlasdesk'],
            [
                'money_title' => 'Shift Manager cash 2 · Soren Horvat Atlasdesk · Atlasdesk',
                'due_on' => '2026-12-26',
                'paid_amount' => 2081.00,
                'money_state' => 'sent',
                'reference_code' => 'London Reference 2',
                'receipt_sent' => false
            ]
        );
        ShiftManagerCash::query()->updateOrCreate(
            ['money_title' => 'Shift Manager cash 3 · Petra Silva Atlasdesk · Atlasdesk'],
            [
                'money_title' => 'Shift Manager cash 3 · Petra Silva Atlasdesk · Atlasdesk',
                'due_on' => '2026-12-27',
                'paid_amount' => 2105.00,
                'money_state' => 'partial',
                'reference_code' => 'London Reference 3',
                'receipt_sent' => true
            ]
        );
        ShiftManagerCash::query()->updateOrCreate(
            ['money_title' => 'Shift Manager cash 4 · Nolan Horvat Atlasdesk · Atlasdesk'],
            [
                'money_title' => 'Shift Manager cash 4 · Nolan Horvat Atlasdesk · Atlasdesk',
                'due_on' => '2026-12-01',
                'paid_amount' => 2129.00,
                'money_state' => 'paid',
                'reference_code' => 'London Reference 4',
                'receipt_sent' => false
            ]
        );
        ShiftManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shift Manager crew 1 · Elena Silva Atlasdesk · Atlasdesk'],
            [
                'crew_name' => 'Shift Manager crew 1 · Elena Silva Atlasdesk · Atlasdesk',
                'hourly_rate' => 2068.00,
                'station_name' => 'Elena Silva Atlasdesk',
                'review_on' => '2026-12-25',
                'badge_code' => 'London Badge 1',
                'emergency_name' => 'Elena Silva Atlasdesk'
            ]
        );
        ShiftManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shift Manager crew 2 · Jonas Horvat Atlasdesk · Atlasdesk'],
            [
                'crew_name' => 'Shift Manager crew 2 · Jonas Horvat Atlasdesk · Atlasdesk',
                'hourly_rate' => 2092.00,
                'station_name' => 'Jonas Horvat Atlasdesk',
                'review_on' => '2026-12-26',
                'badge_code' => 'London Badge 2',
                'emergency_name' => 'Jonas Horvat Atlasdesk'
            ]
        );
        ShiftManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shift Manager crew 3 · Ines Silva Atlasdesk · Atlasdesk'],
            [
                'crew_name' => 'Shift Manager crew 3 · Ines Silva Atlasdesk · Atlasdesk',
                'hourly_rate' => 2116.00,
                'station_name' => 'Ines Silva Atlasdesk',
                'review_on' => '2026-12-27',
                'badge_code' => 'London Badge 3',
                'emergency_name' => 'Ines Silva Atlasdesk'
            ]
        );
        ShiftManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Shift Manager crew 4 · Hugo Horvat Atlasdesk · Atlasdesk'],
            [
                'crew_name' => 'Shift Manager crew 4 · Hugo Horvat Atlasdesk · Atlasdesk',
                'hourly_rate' => 2140.00,
                'station_name' => 'Hugo Horvat Atlasdesk',
                'review_on' => '2026-12-01',
                'badge_code' => 'London Badge 4',
                'emergency_name' => 'Hugo Horvat Atlasdesk'
            ]
        );
        ShiftManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shift Manager supply 1 · Greta Silva Atlasdesk · Atlasdesk'],
            [
                'supplier_name' => 'Shift Manager supply 1 · Greta Silva Atlasdesk · Atlasdesk',
                'last_cost' => 2079.00,
                'lead_days' => 17,
                'contact_name' => 'Greta Silva Atlasdesk',
                'warehouse_name' => 'Greta Silva Atlasdesk',
                'currency_code' => 'London Currency 1'
            ]
        );
        ShiftManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shift Manager supply 2 · Luca Horvat Atlasdesk · Atlasdesk'],
            [
                'supplier_name' => 'Shift Manager supply 2 · Luca Horvat Atlasdesk · Atlasdesk',
                'last_cost' => 2103.00,
                'lead_days' => 22,
                'contact_name' => 'Luca Horvat Atlasdesk',
                'warehouse_name' => 'Luca Horvat Atlasdesk',
                'currency_code' => 'London Currency 2'
            ]
        );
        ShiftManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shift Manager supply 3 · Freya Silva Atlasdesk · Atlasdesk'],
            [
                'supplier_name' => 'Shift Manager supply 3 · Freya Silva Atlasdesk · Atlasdesk',
                'last_cost' => 2127.00,
                'lead_days' => 27,
                'contact_name' => 'Freya Silva Atlasdesk',
                'warehouse_name' => 'Freya Silva Atlasdesk',
                'currency_code' => 'London Currency 3'
            ]
        );
        ShiftManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Shift Manager supply 4 · Mateo Horvat Atlasdesk · Atlasdesk'],
            [
                'supplier_name' => 'Shift Manager supply 4 · Mateo Horvat Atlasdesk · Atlasdesk',
                'last_cost' => 2151.00,
                'lead_days' => 32,
                'contact_name' => 'Mateo Horvat Atlasdesk',
                'warehouse_name' => 'Mateo Horvat Atlasdesk',
                'currency_code' => 'London Currency 4'
            ]
        );
        ShiftManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shift Manager diary 1 · Clara Silva Atlasdesk · Atlasdesk'],
            [
                'entry_title' => 'Shift Manager diary 1 · Clara Silva Atlasdesk · Atlasdesk',
                'location_name' => 'Clara Silva Atlasdesk',
                'entry_body' => 'Shift Manager diary 1 · Clara Silva Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2090.00 GBP. It belongs on the Diary · Atlasdesk book and is not reused by another application.',
                'severity' => 'info',
                'attachment_ref' => 'London File reference 1',
                'public_flag' => true
            ]
        );
        ShiftManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shift Manager diary 2 · Soren Horvat Atlasdesk · Atlasdesk'],
            [
                'entry_title' => 'Shift Manager diary 2 · Soren Horvat Atlasdesk · Atlasdesk',
                'location_name' => 'Soren Horvat Atlasdesk',
                'entry_body' => 'Shift Manager diary 2 · Soren Horvat Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2114.00 GBP. It belongs on the Diary · Atlasdesk book and is not reused by another application.',
                'severity' => 'watch',
                'attachment_ref' => 'London File reference 2',
                'public_flag' => false
            ]
        );
        ShiftManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shift Manager diary 3 · Petra Silva Atlasdesk · Atlasdesk'],
            [
                'entry_title' => 'Shift Manager diary 3 · Petra Silva Atlasdesk · Atlasdesk',
                'location_name' => 'Petra Silva Atlasdesk',
                'entry_body' => 'Shift Manager diary 3 · Petra Silva Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2138.00 GBP. It belongs on the Diary · Atlasdesk book and is not reused by another application.',
                'severity' => 'act',
                'attachment_ref' => 'London File reference 3',
                'public_flag' => true
            ]
        );
        ShiftManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Shift Manager diary 4 · Nolan Horvat Atlasdesk · Atlasdesk'],
            [
                'entry_title' => 'Shift Manager diary 4 · Nolan Horvat Atlasdesk · Atlasdesk',
                'location_name' => 'Nolan Horvat Atlasdesk',
                'entry_body' => 'Shift Manager diary 4 · Nolan Horvat Atlasdesk · Atlasdesk is a restaurant row for Atlasdesk in London, United Kingdom. The amount on this row is 2162.00 GBP. It belongs on the Diary · Atlasdesk book and is not reused by another application.',
                'severity' => 'stop',
                'attachment_ref' => 'London File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'shift-manager-open'],
            [
                'title' => 'How Atlasdesk opens Shift Manager',
                'excerpt' => 'Shift Manager is the operating desk Atlasdesk uses in London for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Atlasdesk in London runs Shift Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'shift-manager-monday'],
            [
                'title' => 'Shift Manager Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Shift Manager, then Money · Atlasdesk, then Diary · Atlasdesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
