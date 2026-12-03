<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HotelControlPanelRecord;
use App\Models\HotelControlPanelParty;
use App\Models\HotelControlPanelCash;
use App\Models\HotelControlPanelCrew;
use App\Models\HotelControlPanelSupply;
use App\Models\HotelControlPanelDiary;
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
                'name' => 'Elmmill Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000581',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@hotel-control-panel.test'],
            [
                'name' => 'Amara Okeke Elmmill',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000005811',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@hotel-control-panel.test'],
            [
                'name' => 'Chika Mwangi Elmmill',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000005812',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmmill',
            'legal_name' => 'Elmmill Hotel Control Panel',
            'tagline' => 'Hotel Control Panel in Casablanca',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '681 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000581',
            'company_email' => 'hello@hotel-control-panel.test',
            'whatsapp' => '21200000581',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'ELMM-0581',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                HotelControlPanelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Control Panel record 1 · Amara Okeke Elmmill · Elmmill'],
            [
                'folio_no' => 'Hotel Control Panel record 1 · Amara Okeke Elmmill · Elmmill',
                'room_code' => 'Casablanca Room 1',
                'checked_in' => true,
                'channel_name' => 'Amara Okeke Elmmill',
                'approved_flag' => true,
                'sequence_no' => 43
            ]
        );
        HotelControlPanelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Control Panel record 2 · Chika Mwangi Elmmill · Elmmill'],
            [
                'folio_no' => 'Hotel Control Panel record 2 · Chika Mwangi Elmmill · Elmmill',
                'room_code' => 'Casablanca Room 2',
                'checked_in' => false,
                'channel_name' => 'Chika Mwangi Elmmill',
                'approved_flag' => false,
                'sequence_no' => 48
            ]
        );
        HotelControlPanelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Control Panel record 3 · Kwame Okeke Elmmill · Elmmill'],
            [
                'folio_no' => 'Hotel Control Panel record 3 · Kwame Okeke Elmmill · Elmmill',
                'room_code' => 'Casablanca Room 3',
                'checked_in' => true,
                'channel_name' => 'Kwame Okeke Elmmill',
                'approved_flag' => true,
                'sequence_no' => 53
            ]
        );
        HotelControlPanelRecord::query()->updateOrCreate(
            ['folio_no' => 'Hotel Control Panel record 4 · Amina Mwangi Elmmill · Elmmill'],
            [
                'folio_no' => 'Hotel Control Panel record 4 · Amina Mwangi Elmmill · Elmmill',
                'room_code' => 'Casablanca Room 4',
                'checked_in' => false,
                'channel_name' => 'Amina Mwangi Elmmill',
                'approved_flag' => false,
                'sequence_no' => 58
            ]
        );
        HotelControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Control Panel party 1 · Jelani Okeke Elmmill · Elmmill'],
            [
                'guest_name' => 'Hotel Control Panel party 1 · Jelani Okeke Elmmill · Elmmill',
                'folio_no' => 'Casablanca Folio 1',
                'nights' => 43,
                'channel_name' => 'Jelani Okeke Elmmill',
                'money_amount' => 1490.00,
                'approved_flag' => true
            ]
        );
        HotelControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Control Panel party 2 · Zuri Mwangi Elmmill · Elmmill'],
            [
                'guest_name' => 'Hotel Control Panel party 2 · Zuri Mwangi Elmmill · Elmmill',
                'folio_no' => 'Casablanca Folio 2',
                'nights' => 48,
                'channel_name' => 'Zuri Mwangi Elmmill',
                'money_amount' => 1514.00,
                'approved_flag' => false
            ]
        );
        HotelControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Control Panel party 3 · Kofi Okeke Elmmill · Elmmill'],
            [
                'guest_name' => 'Hotel Control Panel party 3 · Kofi Okeke Elmmill · Elmmill',
                'folio_no' => 'Casablanca Folio 3',
                'nights' => 53,
                'channel_name' => 'Kofi Okeke Elmmill',
                'money_amount' => 1538.00,
                'approved_flag' => true
            ]
        );
        HotelControlPanelParty::query()->updateOrCreate(
            ['guest_name' => 'Hotel Control Panel party 4 · Ayo Mwangi Elmmill · Elmmill'],
            [
                'guest_name' => 'Hotel Control Panel party 4 · Ayo Mwangi Elmmill · Elmmill',
                'folio_no' => 'Casablanca Folio 4',
                'nights' => 58,
                'channel_name' => 'Ayo Mwangi Elmmill',
                'money_amount' => 1562.00,
                'approved_flag' => false
            ]
        );
        HotelControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Control Panel cash 1 · Imani Okeke Elmmill · Elmmill'],
            [
                'money_title' => 'Hotel Control Panel cash 1 · Imani Okeke Elmmill · Elmmill',
                'due_on' => '2026-12-15',
                'method_name' => 'cash',
                'reference_code' => 'Casablanca Reference 1',
                'receipt_sent' => true,
                'money_note' => 'Hotel Control Panel cash 1 · Imani Okeke Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1501.00 MAD. It belongs on the Money · Elmmill book and is not reused by another application.'
            ]
        );
        HotelControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Control Panel cash 2 · Thabo Mwangi Elmmill · Elmmill'],
            [
                'money_title' => 'Hotel Control Panel cash 2 · Thabo Mwangi Elmmill · Elmmill',
                'due_on' => '2026-12-16',
                'method_name' => 'card',
                'reference_code' => 'Casablanca Reference 2',
                'receipt_sent' => false,
                'money_note' => 'Hotel Control Panel cash 2 · Thabo Mwangi Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1525.00 MAD. It belongs on the Money · Elmmill book and is not reused by another application.'
            ]
        );
        HotelControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Control Panel cash 3 · Nia Okeke Elmmill · Elmmill'],
            [
                'money_title' => 'Hotel Control Panel cash 3 · Nia Okeke Elmmill · Elmmill',
                'due_on' => '2026-12-17',
                'method_name' => 'transfer',
                'reference_code' => 'Casablanca Reference 3',
                'receipt_sent' => true,
                'money_note' => 'Hotel Control Panel cash 3 · Nia Okeke Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1549.00 MAD. It belongs on the Money · Elmmill book and is not reused by another application.'
            ]
        );
        HotelControlPanelCash::query()->updateOrCreate(
            ['money_title' => 'Hotel Control Panel cash 4 · Sefu Mwangi Elmmill · Elmmill'],
            [
                'money_title' => 'Hotel Control Panel cash 4 · Sefu Mwangi Elmmill · Elmmill',
                'due_on' => '2026-12-18',
                'method_name' => 'credit',
                'reference_code' => 'Casablanca Reference 4',
                'receipt_sent' => false,
                'money_note' => 'Hotel Control Panel cash 4 · Sefu Mwangi Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1573.00 MAD. It belongs on the Money · Elmmill book and is not reused by another application.'
            ]
        );
        HotelControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Control Panel crew 1 · Amara Okeke Elmmill · Elmmill'],
            [
                'crew_name' => 'Hotel Control Panel crew 1 · Amara Okeke Elmmill · Elmmill',
                'phone_no' => 'Casablanca Phone 1',
                'hired_on' => '2026-12-15',
                'hours_week' => 43,
                'crew_note' => 'Hotel Control Panel crew 1 · Amara Okeke Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1512.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Amara Okeke Elmmill'
            ]
        );
        HotelControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Control Panel crew 2 · Chika Mwangi Elmmill · Elmmill'],
            [
                'crew_name' => 'Hotel Control Panel crew 2 · Chika Mwangi Elmmill · Elmmill',
                'phone_no' => 'Casablanca Phone 2',
                'hired_on' => '2026-12-16',
                'hours_week' => 48,
                'crew_note' => 'Hotel Control Panel crew 2 · Chika Mwangi Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1536.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Chika Mwangi Elmmill'
            ]
        );
        HotelControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Control Panel crew 3 · Kwame Okeke Elmmill · Elmmill'],
            [
                'crew_name' => 'Hotel Control Panel crew 3 · Kwame Okeke Elmmill · Elmmill',
                'phone_no' => 'Casablanca Phone 3',
                'hired_on' => '2026-12-17',
                'hours_week' => 53,
                'crew_note' => 'Hotel Control Panel crew 3 · Kwame Okeke Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1560.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Kwame Okeke Elmmill'
            ]
        );
        HotelControlPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Hotel Control Panel crew 4 · Amina Mwangi Elmmill · Elmmill'],
            [
                'crew_name' => 'Hotel Control Panel crew 4 · Amina Mwangi Elmmill · Elmmill',
                'phone_no' => 'Casablanca Phone 4',
                'hired_on' => '2026-12-18',
                'hours_week' => 58,
                'crew_note' => 'Hotel Control Panel crew 4 · Amina Mwangi Elmmill · Elmmill is a hospitality row for Elmmill in Casablanca, Morocco. The amount on this row is 1584.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'language_name' => 'Amina Mwangi Elmmill'
            ]
        );
        HotelControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Control Panel supply 1 · Jelani Okeke Elmmill · Elmmill'],
            [
                'supplier_name' => 'Hotel Control Panel supply 1 · Jelani Okeke Elmmill · Elmmill',
                'last_cost' => 1523.00,
                'next_delivery' => '2026-12-15',
                'contact_name' => 'Jelani Okeke Elmmill',
                'warehouse_name' => 'Jelani Okeke Elmmill',
                'currency_code' => 'Casablanca Currency 1'
            ]
        );
        HotelControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Control Panel supply 2 · Zuri Mwangi Elmmill · Elmmill'],
            [
                'supplier_name' => 'Hotel Control Panel supply 2 · Zuri Mwangi Elmmill · Elmmill',
                'last_cost' => 1547.00,
                'next_delivery' => '2026-12-16',
                'contact_name' => 'Zuri Mwangi Elmmill',
                'warehouse_name' => 'Zuri Mwangi Elmmill',
                'currency_code' => 'Casablanca Currency 2'
            ]
        );
        HotelControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Control Panel supply 3 · Kofi Okeke Elmmill · Elmmill'],
            [
                'supplier_name' => 'Hotel Control Panel supply 3 · Kofi Okeke Elmmill · Elmmill',
                'last_cost' => 1571.00,
                'next_delivery' => '2026-12-17',
                'contact_name' => 'Kofi Okeke Elmmill',
                'warehouse_name' => 'Kofi Okeke Elmmill',
                'currency_code' => 'Casablanca Currency 3'
            ]
        );
        HotelControlPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Hotel Control Panel supply 4 · Ayo Mwangi Elmmill · Elmmill'],
            [
                'supplier_name' => 'Hotel Control Panel supply 4 · Ayo Mwangi Elmmill · Elmmill',
                'last_cost' => 1595.00,
                'next_delivery' => '2026-12-18',
                'contact_name' => 'Ayo Mwangi Elmmill',
                'warehouse_name' => 'Ayo Mwangi Elmmill',
                'currency_code' => 'Casablanca Currency 4'
            ]
        );
        HotelControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Control Panel diary 1 · Imani Okeke Elmmill · Elmmill'],
            [
                'entry_title' => 'Hotel Control Panel diary 1 · Imani Okeke Elmmill · Elmmill',
                'location_name' => 'Imani Okeke Elmmill',
                'witness_name' => 'Imani Okeke Elmmill',
                'attachment_ref' => 'Casablanca File reference 1',
                'minutes_spent' => 43,
                'public_flag' => true
            ]
        );
        HotelControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Control Panel diary 2 · Thabo Mwangi Elmmill · Elmmill'],
            [
                'entry_title' => 'Hotel Control Panel diary 2 · Thabo Mwangi Elmmill · Elmmill',
                'location_name' => 'Thabo Mwangi Elmmill',
                'witness_name' => 'Thabo Mwangi Elmmill',
                'attachment_ref' => 'Casablanca File reference 2',
                'minutes_spent' => 48,
                'public_flag' => false
            ]
        );
        HotelControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Control Panel diary 3 · Nia Okeke Elmmill · Elmmill'],
            [
                'entry_title' => 'Hotel Control Panel diary 3 · Nia Okeke Elmmill · Elmmill',
                'location_name' => 'Nia Okeke Elmmill',
                'witness_name' => 'Nia Okeke Elmmill',
                'attachment_ref' => 'Casablanca File reference 3',
                'minutes_spent' => 53,
                'public_flag' => true
            ]
        );
        HotelControlPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Hotel Control Panel diary 4 · Sefu Mwangi Elmmill · Elmmill'],
            [
                'entry_title' => 'Hotel Control Panel diary 4 · Sefu Mwangi Elmmill · Elmmill',
                'location_name' => 'Sefu Mwangi Elmmill',
                'witness_name' => 'Sefu Mwangi Elmmill',
                'attachment_ref' => 'Casablanca File reference 4',
                'minutes_spent' => 58,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'hotel-control-panel-open'],
            [
                'title' => 'How Elmmill opens Hotel Control Panel',
                'excerpt' => 'Open Elmmill when the hotel in Casablanca needs Hotel Control Panel handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Elmmill in Casablanca runs Hotel Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'hotel-control-panel-monday'],
            [
                'title' => 'Hotel Control Panel Monday checklist',
                'category' => 'hospitality',
                'body' => 'Open Hotel Control Panel, then Money · Elmmill, then Diary · Elmmill. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
