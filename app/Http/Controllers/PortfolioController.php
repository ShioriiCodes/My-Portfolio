<?php

namespace App\Http\Controllers;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = [
            [
                'title' => 'Flow Pilot',
                'tagline' => 'Business Management SaaS',
                'description' => 'A full-featured SaaS platform for streamlining business operations, team collaboration, and project management.',
                'features' => [
                    'Multi-tenant architecture',
                    'Role-based access control',
                    'Real-time dashboards',
                    'Reporting & analytics',
                ],
                'demo_url' => 'https://flowpilot.page.gd/',
                'github_url' => 'https://github.com/ShioriiCodes/FlowPilot.git',
            ],
            [
                'title' => 'Prompt Forge',
                'tagline' => 'AI Content Generator',
                'description' => 'AI-powered content creation tool that helps users generate copy, ideas, and structured content using modern LLM APIs.',
                'features' => [
                    'OpenAI integration',
                    'Custom prompt templates',
                    'Export to multiple formats',
                    'Usage analytics',
                ],
                'demo_url' => 'https://prompt-forge.page.gd/',
                'github_url' => 'https://github.com/ShioriiCodes/PromptForge.git',
            ],
            [
                'title' => 'Serve Flow',
                'tagline' => 'Restaurant Ordering System',
                'description' => 'End-to-end ordering system for restaurants: menu management, online orders, kitchen display, and payment processing.',
                'features' => [
                    'Menu & catalog management',
                    'Stripe payments',
                    'Kitchen display queue',
                    'Order history & receipts',
                ],
                'demo_url' => 'https://serve-flow.page.gd/',
                'github_url' => 'https://github.com/ShioriiCodes/Serve-Flow.git',
            ],
            [
                'title' => 'GoodCut Studios',
                'tagline' => 'Company Portfolio',
                'description' => 'Portfolio website for GoodCut Studios - showcasing the company\'s work, services, and creative projects in a modern, professional layout.',
                'features' => [
                    'Showcase & case studies',
                    'Services and offerings',
                    'Responsive design',
                    'Contact & inquiry',
                ],
                'demo_url' => 'https://goodcuts.netlify.app/',
                'github_url' => 'https://github.com/ShioriiCodes/Goodcut_Studio_Website.git',
            ],
            [
                'title' => 'Oiltron',
                'tagline' => 'Fuel Delivery App',
                'description' => 'Mobile app for on-demand fuel delivery - order fuel to your location, track delivery, and pay securely. Currently in review on Google Play.',
                'features' => [
                    'Order fuel for delivery',
                    'Live tracking & ETA',
                    'Secure payments',
                    'Order history',
                ],
                'demo_url' => '#',
                'github_url' => 'https://github.com/ShioriiCodes/Oiltron-Fuel.git',
            ],
            [
                'title' => 'Zigvy Adventure',
                'tagline' => 'Unity 2D · C#',
                'description' => 'A 2D game prototype built with Unity Engine and C#. In development - source available on GitHub.',
                'features' => [
                    'Unity Engine',
                    'C# scripting',
                    '2D gameplay prototype',
                    'In progress',
                ],
                'demo_url' => '#',
                'github_url' => 'https://github.com/ShioriiCodes/Zigvy-Adventure.git',
            ],
        ];

        return view('portfolio', compact('projects'));
    }
}
