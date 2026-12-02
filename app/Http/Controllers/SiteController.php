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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Daily Sales Report',
                'category' => 'Retail',
                'blurb' => 'Counter, SKU, Aisle, On hand, Quantity, Approved',
                'body' => 'Amberlane records Daily Sales Report for Daily Sales Report in London.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Daily Sales Report',
                'category' => 'Retail',
                'blurb' => 'Shopper, Loyalty code, Visits, Spend, Owner, Tax',
                'body' => 'Amberlane records Accounts · Daily Sales Report for Daily Sales Report in London.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Amberlane',
                'category' => 'Retail',
                'blurb' => 'Money record, Payer, Due, Money state, Currency, Approved',
                'body' => 'Amberlane records Money · Amberlane for Daily Sales Report in London.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · London',
                'category' => 'Retail',
                'blurb' => 'Person, Role title, Phone, Active, Skill, Crew note',
                'body' => 'Amberlane records Crew · London for Daily Sales Report in London.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Daily Sales Report',
                'category' => 'Retail',
                'blurb' => 'Supplier, Item, Lead days, Preferred, Quality ok, Currency',
                'body' => 'Amberlane records Suppliers · Daily Sales Report for Daily Sales Report in London.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Amberlane',
                'category' => 'Retail',
                'blurb' => 'Entry, Happened, Closed, File reference, Cost impact, Visible to the team',
                'body' => 'Amberlane records Diary · Amberlane for Daily Sales Report in London.',
                'image' => '',
            ],
        ];
    }
}
