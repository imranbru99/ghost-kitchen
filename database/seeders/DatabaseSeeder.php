<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(312) 555-0264',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@dispatchoven.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0264',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'line@dispatchoven.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0264',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Dispatchoven Kitchen',
            'company_phone' => '(312) 555-0264',
            'company_email' => 'hello@dispatchoven.example',
            'whatsapp' => '13125550264',
            'service_area' => 'Chicago Loop, River North, West Loop, Lincoln Park & near-north delivery zones',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Brand Launch Setup', 'sku' => 'GK-LAUNCH', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Shared Line Night Slot', 'sku' => 'GK-LINE', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Packaging Kit (100)', 'sku' => 'GK-PKG-100', 'category' => 'packaging', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Courier SLA Desk (week)', 'sku' => 'GK-COURIER', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Menu R&D Pilot', 'sku' => 'GK-RD', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Insulated Delivery Bag', 'sku' => 'EQ-BAG', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Fryer Oil (case)', 'sku' => 'RAW-OIL', 'category' => 'raw', 'unit_cost' => 42, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Multi-Brand Inventory Audit', 'sku' => 'SVC-AUDIT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 200, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Quinn', 'email' => 'riley@nightnoodle.example', 'phone' => '(312) 555-3301', 'company' => 'Night Noodle Co', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60654', 'address' => '400 W Erie St'],
            ['name' => 'Sam Ortiz', 'email' => 'sam@burgervirtual.example', 'phone' => '(312) 555-3310', 'company' => 'Burger Virtual LLC', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '1000 W Fulton Market'],
            ['name' => 'Hannah Lee', 'email' => 'ops@westloopbites.example', 'phone' => '(312) 555-3399', 'company' => 'West Loop Bites', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60661', 'address' => '200 N Green St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2400 N Clark St'],
            ['name' => 'Grace Kim', 'email' => 'grace@rivernorthapps.example', 'phone' => '(312) 555-3177', 'company' => 'River North Apps', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60611', 'address' => '500 N Michigan Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brand launch — Night Noodle', 'service_type' => 'brand_launch', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 1800],
            ['customer' => 1, 'title' => 'Shared line nights — Burger Virtual', 'service_type' => 'line', 'status' => 'in_progress', 'sq_ft' => 20, 'quoted_amount' => 9000],
            ['customer' => 2, 'title' => 'Courier SLA desk — West Loop', 'service_type' => 'courier', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 1120],
            ['customer' => 3, 'title' => 'Menu R&D — Hassan collab', 'service_type' => 'rd', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 960, 'final_amount' => 940],
            ['customer' => 4, 'title' => 'Packaging restock — River North', 'service_type' => 'packaging', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 280, 'final_amount' => 280],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Dispatchoven ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Line walkthrough — Night Noodle'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Courier SLA review — West Loop'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'ops',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Ghost Brands Need Station Maps',
                'excerpt' => 'Shared fryers without fights.',
                'cover' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Dispatchoven maps each virtual SKU to a station so peak tickets do not collide.",
            ],
            [
                'title' => 'Courier Handoffs With a Paper Trail',
                'excerpt' => 'Bag-check times matter.',
                'cover' => 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Orders log when bags left the window so late deliveries are not a mystery.",
            ],
            [
                'title' => 'Packaging SKUs Are Part of the Menu',
                'excerpt' => 'Lids empty before burgers do.',
                'cover' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80',
                'body' => "We inventory branded bags with the same discipline as proteins.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Ticket times spiked on Saturday', 'body' => "1. Check station map collisions.
2. Pause low-margin SKUs.
3. Rebalance brands across lines.
4. Log CAPA."],
            ['category' => 'issues', 'title' => 'Courier marked picked up early', 'body' => "Review bag-check timestamp, contact courier desk, and credit if cold chain failed."],
            ['category' => 'guides', 'title' => 'Prep checklist before brand launch', 'body' => "1. Finalize SKUs.
2. Map stations.
3. Stage packaging.
4. Dry-run courier handoff."],
            ['category' => 'guides', 'title' => 'From menu pilot to live tickets', 'body' => "R&D pilot.
Cook-time check.
Packaging trial.
Go live.
Invoice.
Review SLA."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add brand clients.
2. Create a kitchen order.
3. Schedule line slots.
4. Track packaging and proteins.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: brands, inventory, invoices, scheduling.
Staff: line notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Packaging inventory zero mid-rush', 'body' => "Check open brand holds. Return unused kits. Reorder lids if under threshold."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
