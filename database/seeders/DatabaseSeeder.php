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
                'phone' => '(480) 555-4921',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@selenveil.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-4921',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@selenveil.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-4921',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Selenveil MediSpa Hotels',
            'company_phone' => '(480) 555-4921',
            'company_email' => 'hello@selenveil.example',
            'whatsapp' => '14805554921',
            'service_area' => 'Scottsdale, Phoenix metro & U.S. medical spa hotel specialist corridors',
            'tax_rate' => '8.6',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'SV-BRIEF', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Treatment Match Desk', 'sku' => 'SV-TRT', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 880, 'stock_qty' => 999],
            ['name' => 'Spa Itinerary', 'sku' => 'SV-SPA', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 340, 'stock_qty' => 999],
            ['name' => 'Recovery Lodging Desk', 'sku' => 'SV-REC', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 290, 'stock_qty' => 999],
            ['name' => 'Protocol Packet Routing', 'sku' => 'SV-PROT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'SV-CARE', 'category' => 'supplies', 'unit_cost' => 44, 'unit_price' => 0, 'stock_qty' => 38],
            ['name' => 'Private Concierge Add-On', 'sku' => 'SV-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 410, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'SV-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 185, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(480) 555-5021', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7100 E Camelback Rd'],
            ['name' => 'Evan Brooks', 'email' => 'evan@oldtowncollective.example', 'phone' => '(480) 555-5022', 'company' => 'Old Town Collective', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '100 E Main St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@paradisevalleyserve.example', 'phone' => '(480) 555-5023', 'company' => 'Paradise Valley Serve', 'city' => 'Paradise Valley', 'state' => 'AZ', 'zip' => '85253', 'address' => '200 Lincoln Dr'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(480) 555-5024', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '222 Mill Ave'],
            ['name' => 'Avery Ng', 'email' => 'avery@selenveilnet.example', 'phone' => '(480) 555-5025', 'company' => 'Selenveil Network', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85260', 'address' => '300 N Scottsdale Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Treatment - Old Town Collective', 'service_type' => 'treatment', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 880],
            ['customer' => 2, 'title' => 'Spa - Paradise Valley Serve', 'service_type' => 'spa', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 340],
            ['customer' => 3, 'title' => 'Recovery - Park', 'service_type' => 'recovery', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 290, 'final_amount' => 290],
            ['customer' => 4, 'title' => 'Protocol - Selenveil Net', 'service_type' => 'protocol', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 175, 'final_amount' => 175],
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
                    'notes' => 'Seeded demo job for Selenveil ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.6/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.6/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.6/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Treatment - Old Town Collective'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'treatment',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Treatment Windows on Day One',
                'excerpt' => 'A vague treatment list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=1200&q=80',
                'body' => "Selenveil keeps suite holds and kit counts on one Scottsdale board.",
            ],
            [
                'title' => 'Spa Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a medical spa hotel plan.',
                'cover' => 'https://images.unsplash.com/photo-1532330393423-21c55b2767c6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Spa jobs attach protocol notes before deposits lock.",
            ],
            [
                'title' => 'Protocol Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1445307806294-bff7f67ff645?auto=format&fit=crop&w=1200&q=80',
                'body' => "Protocol jobs publish credits per stay.",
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
            ['category' => 'issues', 'title' => 'Treatment cancelled after stay nights locked', 'body' => "Open the treatment desk, hold stay nights, then update the match with alternate suites."],
            ['category' => 'issues', 'title' => 'Protocol packet short mid-stay', 'body' => "Pull the protocol board, reissue packet notes, then confirm with the recovery desk."],
            ['category' => 'guides', 'title' => 'First medical spa hotel intake checklist', 'body' => "1. List hotels and treatment needs.
2. Note recovery preferences.
3. Share suite windows.
4. Flag protocol budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Treatment match.
Spa itinerary.
Recovery lodging.
Protocol packet.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create medi-spa hotel matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
