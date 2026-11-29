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
                'phone' => '(303) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearvault.example'],
            [
                'name' => 'Jordan Hale',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'tech@clearvault.example'],
            [
                'name' => 'Maya Ortiz',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'ClearVault Radon Systems',
            'company_phone' => '(303) 555-0184',
            'company_email' => 'hello@clearvault.example',
            'whatsapp' => '13035550184',
            'service_area' => 'Denver & Colorado Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Radon Fan — RP145', 'sku' => 'FAN-RP145', 'category' => 'fan', 'unit_cost' => 145, 'unit_price' => 289, 'stock_qty' => 24, 'unit' => 'each'],
            ['name' => 'Radon Fan — RP265', 'sku' => 'FAN-RP265', 'category' => 'fan', 'unit_cost' => 195, 'unit_price' => 369, 'stock_qty' => 16, 'unit' => 'each'],
            ['name' => '3" Schedule 40 PVC Pipe', 'sku' => 'PVC-3-SCH40', 'category' => 'piping', 'unit_cost' => 4.5, 'unit_price' => 12, 'stock_qty' => 400, 'unit' => 'foot'],
            ['name' => '4" Schedule 40 PVC Pipe', 'sku' => 'PVC-4-SCH40', 'category' => 'piping', 'unit_cost' => 6.2, 'unit_price' => 16, 'stock_qty' => 280, 'unit' => 'foot'],
            ['name' => 'Crawl Space Vapor Barrier 12-mil', 'sku' => 'MEM-12MIL', 'category' => 'membrane', 'unit_cost' => 0.55, 'unit_price' => 1.4, 'stock_qty' => 8000, 'unit' => 'sqft'],
            ['name' => 'U-Tube Manometer Kit', 'sku' => 'MON-UTUBE', 'category' => 'monitoring', 'unit_cost' => 12, 'unit_price' => 38, 'stock_qty' => 60, 'unit' => 'each'],
            ['name' => 'Short-Term Radon Test Kit', 'sku' => 'TST-SHORT', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 169, 'stock_qty' => 999, 'unit' => 'visit'],
            ['name' => 'Active Mitigation Install', 'sku' => 'SVC-MITIGATE', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1890, 'stock_qty' => 999, 'unit' => 'job'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['sku' => $product['sku']],
                $product + ['description' => $product['name'].' for radon testing & mitigation jobs.', 'is_active' => true]
            );
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(303) 555-2211', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218', 'address' => '1421 Emerson St'],
            ['name' => 'Front Range Realty Group', 'email' => 'ops@frontrangerealty.example', 'phone' => '(303) 555-7788', 'company' => 'Front Range Realty', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '900 Pearl St'],
            ['name' => 'Chris & Dana Keller', 'email' => 'keller@example.com', 'phone' => '(970) 555-0199', 'company' => null, 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80525', 'address' => '19 Laurel Park Dr'],
            ['name' => 'Summit View Builders', 'email' => 'permits@summitview.example', 'phone' => '(303) 555-4410', 'company' => 'Summit View Builders', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '1200 Wadsworth Blvd'],
            ['name' => 'Ava Chen', 'email' => 'ava.chen@example.com', 'phone' => '(720) 555-6622', 'company' => null, 'city' => 'Littleton', 'state' => 'CO', 'zip' => '80120', 'address' => '77 Maple Grove'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Short-term test — Capitol Hill', 'service_type' => 'testing', 'status' => 'scheduled', 'sq_ft' => 1800, 'quoted_amount' => 169],
            ['customer' => 1, 'title' => 'Pre-sale SSD — Pearl Street listing', 'service_type' => 'mitigation', 'status' => 'in_progress', 'sq_ft' => 2400, 'quoted_amount' => 2140],
            ['customer' => 2, 'title' => 'Crawl membrane + fan — Fort Collins', 'service_type' => 'crawl', 'status' => 'quoted', 'sq_ft' => 1600, 'quoted_amount' => 2680],
            ['customer' => 3, 'title' => 'New construction radon-ready stubs', 'service_type' => 'new_construction', 'status' => 'completed', 'sq_ft' => 3200, 'quoted_amount' => 980, 'final_amount' => 980],
            ['customer' => 4, 'title' => 'Fan replacement + retest', 'service_type' => 'maintenance', 'status' => 'invoiced', 'sq_ft' => 2100, 'quoted_amount' => 520, 'final_amount' => 520],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'CV-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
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
                    'notes' => 'Seeded demo job for ClearVault Radon Systems ERP.',
                    'created_at' => now()->subMonths(5 - ($i % 6))->addDays($i),
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-CV'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.0831, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.0831, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.0831, 2) : 0,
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
            ['title' => 'Test deploy — Vargas Emerson'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'testing',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'SSD install — Front Range Realty'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'mitigation',
                'starts_at' => now()->addDays(9)->setTime(8, 0),
                'ends_at' => now()->addDays(9)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Colorado homes test high for radon',
                'excerpt' => 'Granite, uranium soils, and tight winter envelopes push indoor pCi/L up.',
                'cover' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1400&q=80',
                'body' => "The Front Range sits on geology that releases radon gas. Combined with modern sealed homes, soil gas has fewer natural escape routes.\n\nEPA’s 4.0 pCi/L action level is a practical trigger — ClearVault designs systems that aim lower when under-slab communication allows. Always retest after mitigation.",
            ],
            [
                'title' => 'Short-term vs long-term radon tests before closing',
                'excerpt' => 'How to pick a protocol that lenders and buyers will accept.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1400&q=80',
                'body' => "Real-estate timelines usually need a 2–7 day short-term test under closed-house conditions. Long-term devices average seasons but rarely fit a 30-day closing.\n\nWe document device placement, HVAC status, and weather so your report stands up to scrutiny.",
            ],
            [
                'title' => 'Crawl space membranes that actually hold suction',
                'excerpt' => 'Sealing piers and penetrations is half the mitigation battle.',
                'cover' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1400&q=80',
                'body' => "A loose plastic sheet will not create negative pressure. Reinforced 12-mil membranes, taped seams, and sealed pier boots let the fan pull soil gas instead of basement air.\n\nWe leave manometer gauges so you can verify suction at a glance.",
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
            ['category' => 'issues', 'title' => 'Radon test above 4.0 pCi/L', 'body' => "1. Do not panic — schedule a confirmation or mitigation consult.\n2. Keep closed-house conditions until we advise otherwise.\n3. Note foundation type (slab, crawl, combination).\n4. ClearVault designs active systems aiming under EPA action levels."],
            ['category' => 'issues', 'title' => 'Mitigation fan stopped or manometer flat', 'body' => "Check power at the exterior outlet. If the fan is silent and manometer levels equalize, request a replacement visit. Do not block the discharge pipe."],
            ['category' => 'guides', 'title' => 'How to prepare for a radon test', 'body' => "Close windows 12 hours before start, keep HVAC on normal settings, avoid fans that exhaust outdoors, and keep pets from moving devices. We place kits in the lowest livable level."],
            ['category' => 'guides', 'title' => 'Choosing crawl vs slab mitigation', 'body' => "Slabs usually need suction pits and PVC routing. Crawls need membranes plus suction. Combination foundations may need dual approaches. We diagnose communication before quoting."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with sq ft and quote.\n3. Schedule appointments for testing/mitigation.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over PVC footage', 'body' => "Confirm measured pipe path vs quote. Account for exterior routing and roof discharge. Log additional feet on job notes, create a change-order invoice line, and update inventory stock."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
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
