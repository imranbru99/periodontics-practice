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
                'phone' => '(503) 555-0174',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@periolight.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0174',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@periolight.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0174',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Periolight Periodontics',
            'company_phone' => '(503) 555-0174',
            'company_email' => 'hello@periolight.example',
            'whatsapp' => '15035550174',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Vancouver WA & greater PDX',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Periodontal Consult', 'sku' => 'PE-CONS', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'SRP — Per Quadrant', 'sku' => 'PE-SRP', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Regenerative Surgery Block', 'sku' => 'PE-REG', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 1400, 'stock_qty' => 999],
            ['name' => 'Soft-Tissue Graft', 'sku' => 'PE-GRF', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Membrane Kit', 'sku' => 'SUP-MEM', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 16],
            ['name' => 'Perio Maintenance Visit', 'sku' => 'PE-MNT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Chlorhexidine Case', 'sku' => 'SUP-CHX', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Implant Site Prep Visit', 'sku' => 'PE-ISP', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 850, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Greta Lang', 'email' => 'greta@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW Couch'],
            ['name' => 'Omar Diaz', 'email' => 'omar@pearlperio.example', 'phone' => '(503) 555-3310', 'company' => 'Pearl Family Dental', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2200 NW Thurman'],
            ['name' => 'Nina Cho', 'email' => 'ops@beavertonsmiles.example', 'phone' => '(503) 555-3399', 'company' => 'Beaverton Smiles', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4500 SW Hall'],
            ['name' => 'Felix Ward', 'email' => 'felix.ward@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '300 A Ave'],
            ['name' => 'Yuna Park', 'email' => 'yuna@oakandpine.org', 'phone' => '(503) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '100 E Evergreen'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'SRP full mouth — Lang', 'service_type' => 'srp', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 880],
            ['customer' => 1, 'title' => 'Regen #30 — Pearl Dental', 'service_type' => 'regen', 'status' => 'in_progress', 'sq_ft' => 90, 'quoted_amount' => 1500],
            ['customer' => 2, 'title' => 'Graft recession — Beaverton', 'service_type' => 'graft', 'status' => 'quoted', 'sq_ft' => 75, 'quoted_amount' => 1250],
            ['customer' => 3, 'title' => 'Maintenance — Ward', 'service_type' => 'maint', 'status' => 'completed', 'sq_ft' => 45, 'quoted_amount' => 125, 'final_amount' => 125],
            ['customer' => 4, 'title' => 'Implant site prep — Park', 'service_type' => 'implant_site', 'status' => 'invoiced', 'sq_ft' => 60, 'quoted_amount' => 900, 'final_amount' => 880],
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
                    'notes' => 'Seeded demo job for Periolight ERP.',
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
            ['title' => 'Consult — Greta Lang'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Regen block — Pearl Dental'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'surgery',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Pocket Charts Beat Vague Deep Cleans',
                'excerpt' => 'Millimeters matter for staging therapy.',
                'cover' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?auto=format&fit=crop&w=1200&q=80',
                'body' => "Periolight stores probing and bleeding points so re-evals show real change.",
            ],
            [
                'title' => 'Maintenance Intervals After Active Therapy',
                'excerpt' => 'Healing is not the finish line.',
                'cover' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1200&q=80',
                'body' => "We sync 3–4 month recalls with referring hygienists across PDX.",
            ],
            [
                'title' => 'Regen Materials Belong on the Case Record',
                'excerpt' => 'Lot numbers and sites should travel together.',
                'cover' => 'https://images.unsplash.com/photo-1588776814546-daab30f310ce?auto=format&fit=crop&w=1200&q=80',
                'body' => "Membranes and grafts are linked to surgical jobs for accountable outcomes.",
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
            ['category' => 'issues', 'title' => 'Bleeding on brushing after SRP', 'body' => "1. Soft technique for 48 hours.
2. Continue prescribed rinse.
3. Note sites that still bleed at re-eval.
4. Call if swelling or fever."],
            ['category' => 'issues', 'title' => 'Graft dressing loose early', 'body' => "Avoid tugging; call for assessment. Keep the follow-up so sutures and healing can be checked."],
            ['category' => 'guides', 'title' => 'Home care after regenerative surgery', 'body' => "1. Soft diet as directed.
2. Avoid flossing surgical sites until cleared.
3. Take meds on schedule.
4. Keep the re-eval."],
            ['category' => 'guides', 'title' => 'From consult to maintenance', 'body' => "Consult.
Active therapy.
Re-eval.
Maintenance interval.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create therapy jobs.
3. Schedule surgical blocks.
4. Track membranes/grafts.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: therapies, inventory, invoices, scheduling.
Staff: chair-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Membrane kit qty zero mid-week', 'body' => "Adjust stock after receiving. Return unused kits from canceled jobs. Re-link SKUs to regen cases."],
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
