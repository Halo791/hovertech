<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\PageSetting;
use App\Models\PortfolioItem;
use App\Models\PricingPlan;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    private array $sections = [
        'services' => Service::class,
        'process_steps' => ProcessStep::class,
        'portfolio_items' => PortfolioItem::class,
        'pricing_plans' => PricingPlan::class,
        'faqs' => Faq::class,
        'testimonials' => Testimonial::class,
        'blog_posts' => BlogPost::class,
    ];

    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $emailMatches = $validated['email'] === config('admin.email');
        $password = config('admin.password');
        $passwordMatches = str_starts_with($password, '$2y$')
            ? Hash::check($validated['password'], $password)
            : hash_equals($password, $validated['password']);

        if (! $emailMatches || ! $passwordMatches) {
            return back()->withErrors(['email' => 'Login admin tidak valid.'])->onlyInput('email');
        }

        $request->session()->put('admin_authenticated', true);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_authenticated');

        return redirect()->route('admin.login');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'settings' => PageSetting::pluck('value', 'key')->all(),
            'services' => Service::orderBy('sort_order')->get(),
            'processSteps' => ProcessStep::orderBy('sort_order')->get(),
            'portfolioItems' => PortfolioItem::orderBy('sort_order')->get(),
            'pricingPlans' => PricingPlan::orderBy('sort_order')->get(),
            'faqs' => Faq::orderBy('sort_order')->get(),
            'testimonials' => Testimonial::orderBy('sort_order')->get(),
            'blogPosts' => BlogPost::orderBy('sort_order')->get(),
            'messages' => ContactMessage::latest()->limit(20)->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        foreach ($request->input('settings', []) as $key => $value) {
            PageSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        foreach ($this->sections as $inputKey => $model) {
            foreach ($request->input($inputKey, []) as $id => $payload) {
                $record = $model::find($id);
                if (! $record) {
                    continue;
                }

                if (isset($payload['features'])) {
                    $payload['features'] = array_values(array_filter(
                        preg_split('/\r\n|\r|\n/', $payload['features'])
                    ));
                }

                if (array_key_exists('published_at', $payload) && $payload['published_at'] === '') {
                    $payload['published_at'] = null;
                }

                $payload['is_active'] = isset($payload['is_active']);
                if (array_key_exists('is_featured', $record->getAttributes())) {
                    $payload['is_featured'] = isset($payload['is_featured']);
                }

                $record->update($payload);
            }
        }

        return back()->with('status', 'Konten CMS berhasil disimpan.');
    }
}
