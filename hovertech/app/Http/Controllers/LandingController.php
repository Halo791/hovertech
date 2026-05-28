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
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', $this->landingData());
    }

    public function contact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        ContactMessage::create($validated);

        return back()->with('status', 'Pesan berhasil dikirim. Tim Hovertech akan menghubungi Anda.');
    }

    private function landingData(): array
    {
        $settings = PageSetting::pluck('value', 'key')->all();

        return [
            'settings' => $settings,
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'processSteps' => ProcessStep::where('is_active', true)->orderBy('sort_order')->get(),
            'portfolioItems' => PortfolioItem::where('is_active', true)->orderBy('sort_order')->get(),
            'pricingPlans' => PricingPlan::where('is_active', true)->orderBy('sort_order')->get(),
            'faqs' => Faq::where('is_active', true)->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
            'blogPosts' => BlogPost::where('is_active', true)->orderBy('sort_order')->get(),
        ];
    }
}
