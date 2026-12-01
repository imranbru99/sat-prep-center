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

        return back()->with('success', 'Thanks! Scorevault will follow up within one business day.');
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
            'sat-diagnostic-path' => [
                'title' => 'SAT Diagnostic Path',
                'summary' => 'SAT Diagnostic Path with ERP-tracked enrollments.',
                'body' => 'Scorevault sat diagnostic path desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1600&q=80',
            ],
            'math-section-drills' => [
                'title' => 'Math Section Drills',
                'summary' => 'Math Section Drills with ERP-tracked enrollments.',
                'body' => 'Scorevault math section drills desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-14565130808-6b8e2ab76c76?auto=format&fit=crop&w=1600&q=80',
            ],
            'reading-writing-lab' => [
                'title' => 'Reading & Writing Lab',
                'summary' => 'Reading & Writing Lab with ERP-tracked enrollments.',
                'body' => 'Scorevault reading & writing lab desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'timed-practice-lab' => [
                'title' => 'Timed Practice Lab',
                'summary' => 'Timed Practice Lab with ERP-tracked enrollments.',
                'body' => 'Scorevault timed practice lab desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'essay-strategy-workshop' => [
                'title' => 'Essay Strategy Workshop',
                'summary' => 'Essay Strategy Workshop with ERP-tracked enrollments.',
                'body' => 'Scorevault essay strategy workshop desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1606326608606-aa0b62935f2b?auto=format&fit=crop&w=1600&q=80',
            ],
            'score-planning-session' => [
                'title' => 'Score Planning Session',
                'summary' => 'Score Planning Session with ERP-tracked enrollments.',
                'body' => 'Scorevault score planning session desks log skills maps, coach notes, and billing on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
