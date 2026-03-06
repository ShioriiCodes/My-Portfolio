# Kent Daniel Dulman — Laravel Developer Portfolio

A modern, dark-themed developer portfolio built with **Laravel**, **Blade**, **Tailwind CSS**, and **JavaScript**.

## Live sections

- **Hero** — Title, subtitle, and CTA buttons (View Projects, Hire Me)
- **About** — Specializations: Laravel, Tailwind CSS, MySQL, JavaScript, Flutter; UI design in Illustrator & Adobe XD
- **Tech Stack** — Responsive grid: Laravel, Tailwind CSS, MySQL, JavaScript, Flutter, REST APIs, OpenAI, Stripe
- **Projects** — Cards for FlowPilot (Business Management SaaS), PromptForge (AI Content Generator), ServeFlow (Restaurant Ordering System) with demo & GitHub links
- **Services** — SaaS Development, Web Applications, AI Integrations, Dashboard Systems, Booking Systems
- **Contact** — GitHub, OnlineJobs, Email, LinkedIn

## Tech stack

- **Backend:** Laravel 12  
- **Views:** Blade  
- **Styling:** Tailwind CSS v4  
- **Build:** Vite  

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm

## Setup

```bash
# Clone the repo
git clone https://github.com/ShioriiCodes/My-Portfolio.git
cd My-Portfolio

# Install PHP dependencies
composer install

# Copy environment file and generate key
cp .env.example .env
php artisan key:generate

# Install frontend dependencies and build
npm install
npm run build

# (Optional) Run dev server with hot reload
npm run dev
```

## Running the app

```bash
# Serve the Laravel app
php artisan serve
```

Then open [http://127.0.0.1:8000](http://127.0.0.1:8000).

For development with asset hot-reload, run `npm run dev` in a separate terminal.

## Design

- Dark theme with purple accents  
- Smooth hover animations  
- Responsive layout  
- Tailwind CSS utility-first styling  

## License

MIT
