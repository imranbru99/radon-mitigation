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
        return view('pages.services', ['services' => $this->serviceCatalog()]);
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

        return back()->with('success', 'Thanks! ClearVault Radon Systems will follow up within one business day.');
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
            'radon-testing' => [
                'title' => 'Radon Testing & Monitoring',
                'summary' => 'Short-term charcoal, continuous monitors, and long-term alpha-track tests with lab results.',
                'body' => 'Colorado homes often sit above uranium-bearing soils. ClearVault places devices per EPA protocol — closed-house conditions, lowest livable level — then returns clear pCi/L numbers you can share with buyers, sellers, or lenders. Continuous monitors catch diurnal swings that a single charcoal canister can miss.',
                'image' => 'https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=1600&q=80',
            ],
            'sub-slab-depressurization' => [
                'title' => 'Sub-Slab Depressurization',
                'summary' => 'Active soil suction under concrete slabs to redirect radon outdoors.',
                'body' => 'We core the slab, verify communication under the floor, install PVC suction points, and mount a continuous exterior fan that creates negative pressure in the soil. Pipe runs are routed for quiet operation and weather-protected discharge above the roof eave when feasible.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'crawl-space-mitigation' => [
                'title' => 'Crawl Space Mitigation',
                'summary' => 'Vapor barriers, sealed membranes, and suction for dirt and gravel crawls.',
                'body' => 'Front Range crawl spaces are classic radon highways. We lay and seal reinforced polyethylene, isolate piers and penetrations, and pull soil gas to an exterior fan. The result is drier air, fewer odors, and measurable radon reduction in living spaces above.',
                'image' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-mitigation-retesting' => [
                'title' => 'Post-Mitigation Retesting',
                'summary' => 'Verification testing after install to prove system performance.',
                'body' => 'A fan spinning is not proof. We schedule retests after the system stabilizes, document before/after levels, and advise on annual checkups. Real-estate closings get priority windows so deals stay on track.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'new-construction-radon' => [
                'title' => 'New Construction Radon-Ready',
                'summary' => 'Passive stacks, gravel layers, and stub-outs during framing.',
                'body' => 'Building in Denver metro? We coordinate with builders for soil-gas collection layers, sealed sumps, and vertical stacks that can later accept an active fan — cheaper and cleaner than retrofitting after drywall.',
                'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80',
            ],
            'system-maintenance' => [
                'title' => 'Fan Replacement & Maintenance',
                'summary' => 'Manometer checks, failed-fan swaps, and piping repairs.',
                'body' => 'Mitigation fans typically run 24/7 for 5–10 years. We stock common models, verify U-tube or digital manometer readings, reseal cracked joints, and leave you with a simple monthly glance checklist.',
                'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
