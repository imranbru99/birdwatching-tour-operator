<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Fieldglass will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'birding-tour-brief' => [
                'title' => 'Birding Tour Brief',
                'summary' => 'Hotspots, skill level, and group size.',
                'body' => 'Fieldglass stores target species and the first lodge hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1444464666168-49d633bdfa85?auto=format&fit=crop&w=1600&q=80',
            ],
            'migration-desk' => [
                'title' => 'Migration Desk',
                'summary' => 'Flyway timing and dawn calls.',
                'body' => 'Migration jobs publish call times and weather backups.',
                'image' => 'https://images.unsplash.com/photo-1452195100299-4920be333f45?auto=format&fit=crop&w=1600&q=80',
            ],
            'trail-lodging-stack' => [
                'title' => 'Trail Lodging Stack',
                'summary' => 'Inns sequenced by hotspot zones.',
                'body' => 'Lodging jobs store deposits and quiet-hour notes.',
                'image' => 'https://images.unsplash.com/photo-1445307806294-bff7f67ee366?auto=format&fit=crop&w=1600&q=80',
            ],
            'species-list-itinerary' => [
                'title' => 'Species-List Itinerary',
                'summary' => 'Day plans with target blocks.',
                'body' => 'Species jobs attach trail times and meal windows.',
                'image' => 'https://images.unsplash.com/photo-1416339306562-f3b750036b5c?auto=format&fit=crop&w=1600&q=80',
            ],
            'optic-pack-routing' => [
                'title' => 'Optic Pack Routing',
                'summary' => 'Scopes, bins, and handoffs.',
                'body' => 'Optic jobs publish pickup windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1427504497887-31862cef1f4a?auto=format&fit=crop&w=1600&q=80',
            ],
            'field-week-support' => [
                'title' => 'Field-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next supplier callback.',
                'image' => 'https://images.unsplash.com/photo-1434030219089-0b0ac31eec0d?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
