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
                'phone' => '(520) 555-1104',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@fieldglassbirdtours.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(520) 555-1104',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@fieldglassbirdtours.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(520) 555-1104',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fieldglass Bird Tours',
            'company_phone' => '(520) 555-1104',
            'company_email' => 'hello@fieldglassbirdtours.example',
            'whatsapp' => '15205551104',
            'service_area' => 'Tucson, Santa Cruz River, Sky Islands & Southeast Arizona',
            'tax_rate' => '8.70',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Birding Tour Brief', 'sku' => 'FG-BRIEF', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Migration Desk', 'sku' => 'FG-MIG', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Trail Lodging Stack', 'sku' => 'FG-LODGE', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Species-List Itinerary', 'sku' => 'FG-SPEC', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 460, 'stock_qty' => 999],
            ['name' => 'Optic Pack Routing', 'sku' => 'FG-OPT', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Scope Credit Pack', 'sku' => 'FG-SCOPE', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Travel Insurance Desk Fee', 'sku' => 'FG-INS', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Field-Week Support Day', 'sku' => 'FG-SUP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 80, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(520) 555-3301', 'company' => null, 'city' => 'Tucson', 'state' => 'AZ', 'zip' => '85701', 'address' => '33 N Stone Ave'],
            ['name' => 'Jonah Blake', 'email' => 'jonah@skyislandbirds.example', 'phone' => '(520) 555-3310', 'company' => 'Sky Island Bird Club', 'city' => 'Green Valley', 'state' => 'AZ', 'zip' => '85614', 'address' => '100 Esperanza Blvd'],
            ['name' => 'Priya Singh', 'email' => 'ops@santacruzbirders.example', 'phone' => '(520) 555-3399', 'company' => 'Santa Cruz Birders', 'city' => 'Nogales', 'state' => 'AZ', 'zip' => '85621', 'address' => '250 Grand Ave'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(520) 555-3188', 'company' => null, 'city' => 'Tucson', 'state' => 'AZ', 'zip' => '85719', 'address' => '1800 E Broadway Blvd'],
            ['name' => 'Grace Kim', 'email' => 'grace@seazbirding.example', 'phone' => '(520) 555-3177', 'company' => 'SE Arizona Birding League', 'city' => 'Sierra Vista', 'state' => 'AZ', 'zip' => '85635', 'address' => '101 N Coronado Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ortiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Migration - Sky Island', 'service_type' => 'migration', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 380],
            ['customer' => 2, 'title' => 'Species list - Santa Cruz', 'service_type' => 'species', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 460],
            ['customer' => 3, 'title' => 'Lodging - Navarro', 'service_type' => 'lodging', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 245, 'final_amount' => 245],
            ['customer' => 4, 'title' => 'Optics - SE Arizona Birding', 'service_type' => 'optics', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 110, 'final_amount' => 110],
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
                    'notes' => 'Seeded demo job for Fieldglass ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.70/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.70/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.70/100), 2) : 0,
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
            ['title' => 'Brief - Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Migration - Sky Island'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'migration',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(7, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Birding Briefs Need Hotspot Notes on Day One',
                'excerpt' => 'A vague wish list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1434030219089-0b0ac31eec0d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fieldglass keeps target species and lodge holds on one Tucson board.",
            ],
            [
                'title' => 'Species Lists Fail Without Dawn Call Times',
                'excerpt' => 'A checklist alone is not a field plan.',
                'cover' => 'https://images.unsplash.com/photo-1434682881908-b43d0d8b0c85?auto=format&fit=crop&w=1200&q=80',
                'body' => "Species jobs attach trail times before migration peaks.",
            ],
            [
                'title' => 'Optic Packs Need Hand-Off Calendars',
                'excerpt' => 'Group chats lose scope counts.',
                'cover' => 'https://images.unsplash.com/photo-1436450412740-6b98866ca484?auto=format&fit=crop&w=1200&q=80',
                'body' => "Optic jobs publish pickup windows per outing.",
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
            ['category' => 'issues', 'title' => 'Hotspot access closed after lodging locked', 'body' => "Open the brief, book an alternate trail, then update species targets."],
            ['category' => 'issues', 'title' => 'Migration window missing mid-week', 'body' => "Pull the migration desk, republish dawn calls, then update backups."],
            ['category' => 'guides', 'title' => 'First birding tour brief checklist', 'body' => "1. List hotspots and skill level.
2. Note group size.
3. Share target species.
4. Flag lodging budget."],
            ['category' => 'guides', 'title' => 'From brief to dawn chorus', 'body' => "Brief.
Migration desk.
Lodging stack.
Species list.
Optic pack.
Field-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add birders.
2. Create tours.
3. Schedule briefs.
4. Track scope packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Scope credit inventory shows zero mid-season', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
