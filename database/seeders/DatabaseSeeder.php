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
                'phone' => '(503) 555-0611',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@nimbuswick.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'floor@nimbuswick.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0611',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Nimbuswick Smoke Co',
            'company_phone' => '(503) 555-0611',
            'company_email' => 'hello@nimbuswick.example',
            'whatsapp' => '15035550611',
            'service_area' => 'Portland, Hawthorne, Sellwood & Multnomah County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pod Kit — Entry', 'sku' => 'NW-KIT-E', 'category' => 'devices', 'unit_cost' => 18, 'unit_price' => 49, 'stock_qty' => 42],
            ['name' => 'Mod Kit — Mid', 'sku' => 'NW-KIT-M', 'category' => 'devices', 'unit_cost' => 35, 'unit_price' => 89, 'stock_qty' => 28],
            ['name' => 'Coil Pack (4)', 'sku' => 'NW-COIL4', 'category' => 'parts', 'unit_cost' => 6, 'unit_price' => 16, 'stock_qty' => 120],
            ['name' => 'E-Liquid 60ml Shelf', 'sku' => 'NW-EL60', 'category' => 'liquid', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 180],
            ['name' => 'Glass Piece — Small', 'sku' => 'NW-GL-S', 'category' => 'glass', 'unit_cost' => 12, 'unit_price' => 38, 'stock_qty' => 36],
            ['name' => 'Rolling Papers Box', 'sku' => 'NW-ROLL', 'category' => 'accessories', 'unit_cost' => 3, 'unit_price' => 9, 'stock_qty' => 200],
            ['name' => 'Charging Cable Pack', 'sku' => 'NW-CAB', 'category' => 'parts', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 75],
            ['name' => 'Display Case Tag Kit', 'sku' => 'NW-TAG', 'category' => 'ops', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Quinn', 'email' => 'riley@example.com', 'phone' => '(503) 555-4401', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '2100 SE Hawthorne Blvd'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@eastsideevents.example', 'phone' => '(503) 555-4410', 'company' => 'Eastside Events', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97215', 'address' => '4400 SE Belmont'],
            ['name' => 'Sam Ortiz', 'email' => 'ops@sellwoodlofts.example', 'phone' => '(503) 555-4499', 'company' => 'Sellwood Lofts', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE Spokane'],
            ['name' => 'Casey Ng', 'email' => 'casey.ng@example.com', 'phone' => '(503) 555-4188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '500 NW 10th Ave'],
            ['name' => 'Morgan Lee', 'email' => 'morgan@rivercity.example', 'phone' => '(503) 555-4177', 'company' => 'River City Media', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97201', 'address' => '100 SW Market'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pod kit + coils — Quinn', 'service_type' => 'kit', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 65],
            ['customer' => 1, 'title' => 'Glass special order — Eastside', 'service_type' => 'hold', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 2, 'title' => 'Device consult — Sellwood', 'service_type' => 'consult', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 25],
            ['customer' => 3, 'title' => 'Rolling supplies run — Ng', 'service_type' => 'rolling', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 36, 'final_amount' => 34],
            ['customer' => 4, 'title' => 'Mod kit package — River City', 'service_type' => 'kit', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 89, 'final_amount' => 89],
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
                    'notes' => 'Seeded demo job for Nimbuswick ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Hold pickup — Eastside'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(15, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Device consult — Sellwood'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Coil Notes Beat Guesswork at Restock',
                'excerpt' => 'Your last kit should not live only in a staffer\'s memory.',
                'cover' => 'https://images.unsplash.com/photo-1563298723-dcfebaa392e3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Nimbuswick saves coil and kit SKUs on the ticket so advice stays consistent.",
            ],
            [
                'title' => 'Age Checks Without Chaos on Hawthorne',
                'excerpt' => 'Busy nights need a clear ID workflow.',
                'cover' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We train floor staff on ticket flags so compliance stays visible in the ERP.",
            ],
            [
                'title' => 'Special-Order Holds That Expire Fairly',
                'excerpt' => 'Holds should not freeze inventory forever.',
                'cover' => 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hold tickets have dates so walk-ins still see honest shelf availability.",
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
            ['category' => 'issues', 'title' => 'Device not firing after purchase', 'body' => "Confirm charge cable and coil seating. Book a short device consult. Bring the receipt ticket."],
            ['category' => 'issues', 'title' => 'Hold item arrived but not notified', 'body' => "Check appointment notes. Call the floor desk. Confirm hold expiry date on the order."],
            ['category' => 'guides', 'title' => 'First visit checklist (21+)', 'body' => "1. Bring valid photo ID.
2. Know your device model if upgrading.
3. Ask about coil compatibility.
4. Keep the ticket for returns policy."],
            ['category' => 'guides', 'title' => 'From browse to checkout', 'body' => "Age check.
SKU pick.
Consult if needed.
Hold or pay.
Inventory adjust."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an order ticket.
3. Schedule hold pickups.
4. Track device and glass stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: floor notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Case count does not match ERP', 'body' => "Recount glass and kits. Close open hold tickets. Adjust stock_qty after physical count."],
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
