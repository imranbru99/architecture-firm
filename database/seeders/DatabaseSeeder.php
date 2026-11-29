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
                'phone' => '(206) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenarch.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@lumenarch.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenarch Studio',
            'company_phone' => '(206) 555-0194',
            'company_email' => 'hello@lumenarch.example',
            'whatsapp' => '12065550194',
            'service_area' => 'Seattle, Bellevue, Tacoma & Eastside communities',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Schematic Design Phase', 'sku' => 'ARC-SD', 'category' => 'service', 'unit_cost' => 8000, 'unit_price' => 18000, 'stock_qty' => 20],
            ['name' => 'Design Development Phase', 'sku' => 'ARC-DD', 'category' => 'service', 'unit_cost' => 10000, 'unit_price' => 24000, 'stock_qty' => 18],
            ['name' => 'Construction Documents', 'sku' => 'ARC-CD', 'category' => 'service', 'unit_cost' => 12000, 'unit_price' => 32000, 'stock_qty' => 15],
            ['name' => 'Permit Response Block', 'sku' => 'ARC-PERM', 'category' => 'service', 'unit_cost' => 1500, 'unit_price' => 3200, 'stock_qty' => 40],
            ['name' => 'CA Site Visit', 'sku' => 'ARC-CA', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 850, 'stock_qty' => 80],
            ['name' => 'Material Sample Kit', 'sku' => 'ARC-SAMP', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 160, 'stock_qty' => 60],
            ['name' => 'Feasibility Study', 'sku' => 'ARC-FEAS', 'category' => 'service', 'unit_cost' => 2500, 'unit_price' => 5500, 'stock_qty' => 30],
            ['name' => 'ADU Starter Package', 'sku' => 'ARC-ADU', 'category' => 'service', 'unit_cost' => 7000, 'unit_price' => 15000, 'stock_qty' => 22],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@queenannehome.example', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '200 W Highland Dr'],
            ['name' => 'Marcus Liu', 'email' => 'marcus@bellevueti.example', 'phone' => '(425) 555-3310', 'company' => 'Bellevue TI Partners', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '10500 NE 8th St'],
            ['name' => 'Sofia Reed', 'email' => 'sofia@tacomalofts.example', 'phone' => '(253) 555-3399', 'company' => 'Tacoma Lofts LLC', 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '700 Pacific Ave'],
            ['name' => 'Jonah Vale', 'email' => 'jonah.vale@example.com', 'phone' => '(206) 555-3388', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98112', 'address' => '300 15th Ave E'],
            ['name' => 'Amina Cole', 'email' => 'amina@eastsideadu.example', 'phone' => '(425) 555-3377', 'company' => 'Eastside ADU Co', 'city' => 'Kirkland', 'state' => 'WA', 'zip' => '98033', 'address' => '100 Central Way'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Queen Anne reno — Park', 'service_type' => 'residential', 'status' => 'scheduled', 'sq_ft' => 2800, 'quoted_amount' => 42000],
            ['customer' => 1, 'title' => 'TI package — Bellevue', 'service_type' => 'commercial', 'status' => 'in_progress', 'sq_ft' => 6500, 'quoted_amount' => 38000],
            ['customer' => 2, 'title' => 'ADU — Eastside', 'service_type' => 'adu', 'status' => 'quoted', 'sq_ft' => 750, 'quoted_amount' => 15000],
            ['customer' => 3, 'title' => 'CA visits — Tacoma Lofts', 'service_type' => 'ca', 'status' => 'completed', 'sq_ft' => 12000, 'quoted_amount' => 6800, 'final_amount' => 6600],
            ['customer' => 4, 'title' => 'Feasibility — Vale', 'service_type' => 'feasibility', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 5500, 'final_amount' => 5500],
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
                    'notes' => 'Seeded demo job for Lumenarch ERP.',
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
            ['title' => 'Programming — Queen Anne'],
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
            ['title' => 'Site visit — Bellevue TI'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'site_visit',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Daylight Before Floor Plans Freeze',
                'excerpt' => 'Orientation is a design decision.',
                'cover' => 'https://images.unsplash.com/photo-1487958449943-2429e8be8624?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenarch studies sun and views early so rooms earn their place.",
            ],
            [
                'title' => 'Permit Comments Belong on the Project Card',
                'excerpt' => 'Revision chaos is optional.',
                'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every comment response is versioned against the drawings set.",
            ],
            [
                'title' => 'Construction Admin That Owners Can Read',
                'excerpt' => 'RFIs should not live only in GC inboxes.',
                'cover' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
                'body' => "CA notes and site visits stay on the engagement for transparency.",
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
            ['category' => 'issues', 'title' => 'Permit comment stalling drawings', 'body' => "1. Log the comment.
2. Assign a response owner.
3. Issue a revision set.
4. Update the project card."],
            ['category' => 'issues', 'title' => 'Owner changing program mid-DD', 'body' => "Pause detailing, reopen programming notes, issue a change order, then resume."],
            ['category' => 'guides', 'title' => 'Prep for a design consult', 'body' => "1. Share site photos.
2. List must-have spaces.
3. Bring budget range.
4. Note HOA or zoning constraints."],
            ['category' => 'guides', 'title' => 'From feasibility to CA', 'body' => "Feasibility.
SD.
DD.
CDs.
Permit.
CA.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a project.
3. Schedule site visits.
4. Track sample kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: projects, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Sample kit inventory shows zero', 'body' => "Return kits on completed SD phases. Adjust after count. Check open projects holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
