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
                'phone' => '(512) 555-0413',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@facetline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0413',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'bench@facetline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0413',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Facetline Jewelers',
            'company_phone' => '(512) 555-0413',
            'company_email' => 'hello@facetline.example',
            'whatsapp' => '15125550413',
            'service_area' => 'Austin, Round Rock, San Marcos & Travis County',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solitaire Setting (14k)', 'sku' => 'JW-SET-1', 'category' => 'retail', 'unit_cost' => 420, 'unit_price' => 980, 'stock_qty' => 6],
            ['name' => 'Diamond Stud Pair', 'sku' => 'JW-ST-2', 'category' => 'retail', 'unit_cost' => 380, 'unit_price' => 1200, 'stock_qty' => 8],
            ['name' => 'Gold Chain (18")', 'sku' => 'JW-CH-3', 'category' => 'retail', 'unit_cost' => 210, 'unit_price' => 560, 'stock_qty' => 12],
            ['name' => 'Signet Ring', 'sku' => 'JW-SG-4', 'category' => 'retail', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 10],
            ['name' => 'Repair Ticket', 'sku' => 'SVC-RP-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Resize Ticket', 'sku' => 'SVC-RZ-1', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Design Consult', 'sku' => 'SVC-DS-1', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Polish & Rhodium', 'sku' => 'SVC-PL-1', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 65, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1500 S Congress'],
            ['name' => 'Liam Brooks', 'email' => 'liam@southagency.example', 'phone' => '(512) 555-3310', 'company' => 'South Agency', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '300 W 6th'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@roundrock.example', 'phone' => '(512) 555-3399', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '200 E Main'],
            ['name' => 'Ethan Park', 'email' => 'ops@sanmarcos.example', 'phone' => '(512) 555-3188', 'company' => 'San Marcos Events', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '100 N LBJ'],
            ['name' => 'Aria Cole', 'email' => 'aria@example.com', 'phone' => '(512) 555-3177', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 S Lamar'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Custom solitaire — Ortiz', 'service_type' => 'custom', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Prong repair — South Agency gift', 'service_type' => 'repair', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 2, 'title' => 'Resize + polish', 'service_type' => 'resize', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 160],
            ['customer' => 3, 'title' => 'Heirloom restyle — Nguyen', 'service_type' => 'restyle', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 2100, 'final_amount' => 2100],
            ['customer' => 4, 'title' => 'Appraisal docs — Cole', 'service_type' => 'appraise', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 120, 'final_amount' => 120],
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
                    'notes' => 'Seeded demo job for Facetline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Design consult — Maya Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'custom',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Repair intake — South Agency'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'repair',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What to Bring to a Custom Design Consult',
                'excerpt' => 'Inspiration, budget range, and lifestyle notes.',
                'cover' => 'https://images.unsplash.com/photo-1601121141461-9d6644217108?auto=format&fit=crop&w=1200&q=80',
                'body' => "Facetline sketches from how you live — desk days, gym, travel — not just a Pinterest board.",
            ],
            [
                'title' => 'When Prongs Need Attention',
                'excerpt' => 'Catching wear before a stone is lost.',
                'cover' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=1200&q=80',
                'body' => "We photograph intake so insurance and bench notes match.",
            ],
            [
                'title' => 'Heirloom Stones in Modern Settings',
                'excerpt' => 'Respecting provenance while making pieces wearable.',
                'cover' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Restyles keep family notes attached to the new job file.",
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
            ['category' => 'issues', 'title' => 'Ring stuck after heat swell', 'body' => "Do not force. Visit for safe removal guidance and size recheck."],
            ['category' => 'issues', 'title' => 'Missing repair ticket status', 'body' => "Status lives on the job in ERP; ask floor with your ticket number."],
            ['category' => 'guides', 'title' => 'Design consult checklist', 'body' => "Bring inspiration photos, metal preference, and timeline. Allow 45 minutes."],
            ['category' => 'guides', 'title' => 'From consult to pickup', 'body' => "Consult.
Quote + deposit.
Bench work.
QC.
Pickup."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a custom or repair job.
3. Schedule consults.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: intake and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Stone SKU mismatch on ticket', 'body' => "Reconcile inventory move; adjust stock_qty; attach photo to job."],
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
