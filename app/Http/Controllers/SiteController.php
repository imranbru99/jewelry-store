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

        return back()->with('success', 'Thanks! Facetline will follow up within one business day.');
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
            'custom-design' => [
                'title' => 'Custom Design',
                'summary' => 'CAD-assisted settings and stone sourcing for engagement and milestones.',
                'body' => 'Facetline documents preferences, metal, and timeline so the reveal matches the brief.',
                'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1600&q=80',
            ],
            'jewelry-repair' => [
                'title' => 'Jewelry Repair',
                'summary' => 'Prongs, chains, clasps, and stone tightening.',
                'body' => 'We photograph condition at intake and ticket metal type before the torch.',
                'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'resizing' => [
                'title' => 'Ring Resizing',
                'summary' => 'Up and down sizes with shank integrity checks.',
                'body' => 'Not every ring should stretch — we advise when a rebuild is safer.',
                'image' => 'https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?auto=format&fit=crop&w=1600&q=80',
            ],
            'polish-rhodium' => [
                'title' => 'Polish & Rhodium',
                'summary' => 'Refresh finishes and white-gold rhodium coats.',
                'body' => 'Finish work scheduled so pickup timing is clear.',
                'image' => 'https://images.unsplash.com/photo-1601121141461-9d6644217108?auto=format&fit=crop&w=1600&q=80',
            ],
            'appraisal-docs' => [
                'title' => 'Appraisal Documentation',
                'summary' => 'Photo and spec packets for insurance.',
                'body' => 'We export job notes clients can hand to carriers.',
                'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=1600&q=80',
            ],
            'heirloom-restyle' => [
                'title' => 'Heirloom Restyle',
                'summary' => 'Reset family stones into wearable modern settings.',
                'body' => 'Restyles keep provenance notes with the new piece.',
                'image' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
