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

        return back()->with('success', 'Thanks! Periolight will follow up within one business day.');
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
            'perio-consult' => [
                'title' => 'Periodontal Consult',
                'summary' => 'Full charting with staging discussion and home-care plan.',
                'body' => 'Periolight starts with probing and radiographs so therapy recommendations are evidence-tied.',
                'image' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?auto=format&fit=crop&w=1600&q=80',
            ],
            'scaling-root-planing' => [
                'title' => 'Scaling & Root Planing',
                'summary' => 'Quadrant or full-mouth SRP with local anesthesia notes.',
                'body' => 'SRP visits store pocket maps so re-evaluation visits compare apples to apples.',
                'image' => 'https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80',
            ],
            'regenerative-surgery' => [
                'title' => 'Regenerative Surgery',
                'summary' => 'Bone and membrane cases with material lot tracking.',
                'body' => 'Regen jobs link kits to sites so inventory and outcomes stay auditable.',
                'image' => 'https://images.unsplash.com/photo-1588776814546-daab30f310ce?auto=format&fit=crop&w=1600&q=80',
            ],
            'soft-tissue-graft' => [
                'title' => 'Soft-Tissue Graft',
                'summary' => 'Recession coverage and keratinized tissue grafts.',
                'body' => 'Graft cases document donor/recipient sites and suture notes for healing checks.',
                'image' => 'https://images.unsplash.com/photo-1593022356769-11c25a8b4f1b?auto=format&fit=crop&w=1600&q=80',
            ],
            'implant-site-prep' => [
                'title' => 'Implant Site Prep',
                'summary' => 'Ridge and soft-tissue prep coordinated with restorative teams.',
                'body' => 'Site prep notes travel to the implant partner so abutment planning starts clean.',
                'image' => 'https://images.unsplash.com/photo-1629909615184-74f495363b67?auto=format&fit=crop&w=1600&q=80',
            ],
            'perio-maintenance' => [
                'title' => 'Perio Maintenance',
                'summary' => '3–4 month maintenance with bleeding-point tracking.',
                'body' => 'Maintenance intervals sync with referring hygienists so patients do not fall through gaps.',
                'image' => 'https://images.unsplash.com/photo-1609137144813-7d9921338f24?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
