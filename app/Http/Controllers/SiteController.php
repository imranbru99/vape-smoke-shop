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

        return back()->with('success', 'Thanks! Nimbuswick will follow up within one business day.');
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
            'device-kit-sale' => [
                'title' => 'Device Kit Sale',
                'summary' => 'Starter and upgrade kits with notes on coils and charging.',
                'body' => 'Nimbuswick logs kit SKUs and coil types so your next visit starts from what you already own.',
                'image' => 'https://images.unsplash.com/photo-1563298723-dcfebaa392e3?auto=format&fit=crop&w=1600&q=80',
            ],
            'e-liquid-guidance' => [
                'title' => 'E-Liquid Guidance',
                'summary' => 'Staff help matching profile and strength within store policy.',
                'body' => 'We keep guidance practical — flavor families and hardware fit — without inventing health claims.',
                'image' => 'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1600&q=80',
            ],
            'glassware-sale' => [
                'title' => 'Glassware Sale',
                'summary' => 'Curated glass with case tags and care notes.',
                'body' => 'Case inventory is counted nightly so what you see online matches Hawthorne shelves.',
                'image' => 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'rolling-supplies' => [
                'title' => 'Rolling Supplies',
                'summary' => 'Papers, tips, and related accessories.',
                'body' => 'Rolling SKUs stay grouped so cashiers can restock fast after weekend rush.',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80',
            ],
            'device-consult' => [
                'title' => 'Device Consult',
                'summary' => 'Short floor consult for setup, coils, and cleaning.',
                'body' => 'Consult tickets capture device model and issue so staff do not restart from zero.',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80',
            ],
            'special-order-hold' => [
                'title' => 'Special-Order Hold',
                'summary' => 'Hold and notify when a requested SKU arrives.',
                'body' => 'Holds expire cleanly in the ERP so the shelf stays fair for walk-ins.',
                'image' => 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
