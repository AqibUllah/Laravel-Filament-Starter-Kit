@extends('layouts.app')
@section('title', 'Home')

@push('styles')
    .hero-grid {
        background-image:
            linear-gradient(to right, rgba(15, 23, 42, 0.06) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(15, 23, 42, 0.06) 1px, transparent 1px);
        background-size: 64px 64px;
        -webkit-mask-image: radial-gradient(ellipse 80% 60% at 50% 0%, #000 35%, transparent 100%);
        mask-image: radial-gradient(ellipse 80% 60% at 50% 0%, #000 35%, transparent 100%);
    }

    .dark .hero-grid {
        background-image:
            linear-gradient(to right, rgba(148, 163, 184, 0.08) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(148, 163, 184, 0.08) 1px, transparent 1px);
    }

    @keyframes floaty {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-14px); }
    }

    .animate-floaty { animation: floaty 7s ease-in-out infinite; }
    .animate-floaty-slow { animation: floaty 9s ease-in-out infinite; }
@endpush

@section('content')

    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-slate-50 text-slate-900 dark:bg-[#070711] dark:text-white">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="hero-grid absolute inset-0"></div>
            <div class="absolute -top-48 left-1/2 h-[38rem] w-[38rem] -translate-x-1/2 rounded-full bg-violet-400/20 blur-[150px] dark:bg-violet-600/30"></div>
{{--            <div class="absolute top-40 -left-32 h-96 w-96 rounded-full bg-fuchsia-400/15 blur-[130px] dark:bg-fuchsia-600/20"></div>--}}
{{--            <div class="absolute top-24 -right-32 h-96 w-96 rounded-full bg-cyan-400/15 blur-[130px] dark:bg-cyan-500/20"></div>--}}
        </div>

        <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-32 sm:px-6 sm:pt-40 lg:px-8 lg:pb-24">
            <div class="mx-auto max-w-4xl text-center">
                <a href="#features" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white/80 px-4 py-1.5 text-xs font-medium text-slate-600 backdrop-blur transition hover:border-slate-300 hover:text-slate-900 dark:border-white/10 dark:bg-white/5 dark:text-white/70 dark:hover:border-white/20 dark:hover:text-white">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                    </span>
                    Laravel 13 &middot; Filament 5 &middot; Multi-Tenant
                    <x-heroicon-o-arrow-right class="h-3.5 w-3.5" />
                </a>

                <h1 class="mt-8 text-4xl font-bold leading-[1.05] tracking-tight text-slate-900 sm:text-5xl lg:text-7xl dark:text-white">
                    The complete
                    <span class="bg-gradient-to-r from-violet-600 via-fuchsia-600 to-cyan-600 bg-clip-text text-transparent dark:from-violet-400 dark:via-fuchsia-400 dark:to-cyan-300">multi-tenant SaaS</span>
                    starter kit
                </h1>

                <p class="mx-auto mt-6 max-w-2xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-white/60">
                    Ship a production-ready SaaS on Laravel &amp; Filament. Teams, roles, projects, tasks, subscriptions and a marketplace all wired up, tested and ready to make your own.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:bg-slate-800 sm:w-auto dark:bg-white dark:text-slate-900 dark:shadow-violet-900/30 dark:hover:bg-slate-100">
                            Start free trial
                            <x-heroicon-o-arrow-right class="h-4 w-4 transition group-hover:translate-x-0.5" />
                        </a>
                    @endif
                    <a href="#panels" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-7 py-3.5 text-sm font-semibold text-slate-900 backdrop-blur transition hover:bg-slate-100 sm:w-auto dark:border-white/15 dark:bg-white/5 dark:text-white dark:hover:bg-white/10">
                        Explore the panels
                    </a>
                </div>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-slate-500 dark:text-white/45">
                    <span class="inline-flex items-center gap-1.5">
                        <x-heroicon-o-check class="h-4 w-4 text-emerald-500 dark:text-emerald-400" />
                        No credit card required
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-heroicon-o-check class="h-4 w-4 text-emerald-500 dark:text-emerald-400" />
                        Self-hosted &amp; open source
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-heroicon-o-check class="h-4 w-4 text-emerald-500 dark:text-emerald-400" />
                        Cancel anytime
                    </span>
                </div>
            </div>

            {{-- Dashboard mockup --}}
            <div class="relative mt-16 lg:mt-20">
                <div class="pointer-events-none absolute -inset-x-10 -top-10 bottom-8 rounded-[3rem] bg-gradient-to-r from-violet-500/20 via-fuchsia-500/10 to-cyan-500/15 blur-3xl dark:from-violet-600/30 dark:via-fuchsia-600/20 dark:to-cyan-500/20" aria-hidden="true"></div>

                <div class="relative mx-auto max-w-6xl">
                    {{-- Floating stat: top right --}}
                    <div class="absolute -right-6 top-24 z-20 hidden w-56 animate-floaty rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-xl backdrop-blur-xl xl:block dark:border-white/10 dark:bg-[#0d0d1a]/90 dark:shadow-2xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-500 dark:text-white/60">Task efficiency</span>
                            <x-heroicon-o-arrow-trending-up class="h-4 w-4 text-emerald-500 dark:text-emerald-400" />
                        </div>
                        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">107.2%</p>
                        <p class="text-xs text-emerald-600 dark:text-emerald-400">Actual vs estimated time</p>
                    </div>

                    {{-- Floating stat: bottom left --}}
                    <div class="absolute -left-6 bottom-16 z-20 hidden w-52 animate-floaty-slow rounded-2xl border border-slate-200 bg-white/90 p-4 shadow-xl backdrop-blur-xl xl:block dark:border-white/10 dark:bg-[#0d0d1a]/90 dark:shadow-2xl">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-slate-500 dark:text-white/60">Active projects</span>
                            <span class="flex h-2 w-2 rounded-full bg-amber-400"></span>
                        </div>
                        <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">19</p>
                        <p class="text-xs text-amber-600 dark:text-amber-400">Currently in progress</p>
                    </div>

                    {{-- Browser frame --}}
                    <div class="relative rounded-2xl border border-slate-200 bg-white/70 p-1.5 shadow-[0_50px_140px_-30px_rgba(139,92,246,0.35)] ring-1 ring-slate-200 backdrop-blur dark:border-white/10 dark:bg-white/[0.04] dark:shadow-[0_50px_140px_-30px_rgba(88,28,135,0.85)] dark:ring-white/10">
                        <div class="flex items-center gap-2 rounded-t-xl bg-slate-100 px-3 py-2 dark:bg-transparent">
                            <span class="h-3 w-3 rounded-full bg-[#ff5f57]"></span>
                            <span class="h-3 w-3 rounded-full bg-[#febc2e]"></span>
                            <span class="h-3 w-3 rounded-full bg-[#28c840]"></span>
                            <div class="mx-auto hidden items-center gap-1.5 rounded-md bg-slate-200/70 px-3 py-1 text-[11px] text-slate-500 sm:flex dark:bg-white/5 dark:text-white/50">
                                <x-heroicon-o-lock-closed class="h-3 w-3" />
                                app.yoursaas.test/dashboard
                            </div>
                            <span class="hidden w-12 sm:block"></span>
                        </div>

                        <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-100 dark:border-white/10 dark:bg-[#0b0b14]">
                            <img
                                src="{{ asset('images/tenant-dashboard.png') }}"
                                alt="Tenant dashboard preview"
                                class="hidden w-full dark:block"
                                loading="eager"
                            >
                            <img
                                src="{{ asset('images/tenant-dashboard-light.png') }}"
                                alt="Tenant dashboard preview"
                                class="block w-full dark:hidden"
                                loading="eager"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATS STRIP ================= --}}
    <section class="bg-white text-slate-900 dark:bg-[#070711] dark:text-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-slate-200 bg-slate-200 lg:grid-cols-4 dark:border-white/10 dark:bg-white/10">
                <div class="bg-white p-6 sm:p-8 dark:bg-[#070711]">
                    <p class="text-3xl font-bold">2</p>
                    <p class="mt-1 text-sm font-medium text-slate-700 dark:text-white/80">Purpose-built panels</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-white/40">Tenant workspace &amp; admin center</p>
                </div>
                <div class="bg-white p-6 sm:p-8 dark:bg-[#070711]">
                    <p class="text-3xl font-bold">6+</p>
                    <p class="mt-1 text-sm font-medium text-slate-700 dark:text-white/80">Core modules</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-white/40">Teams, projects, tasks, billing &amp; more</p>
                </div>
                <div class="bg-white p-6 sm:p-8 dark:bg-[#070711]">
                    <p class="text-3xl font-bold">Stripe</p>
                    <p class="mt-1 text-sm font-medium text-slate-700 dark:text-white/80">Billing built in</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-white/40">Plans, subscriptions, trials &amp; coupons</p>
                </div>
                <div class="bg-white p-6 sm:p-8 dark:bg-[#070711]">
                    <p class="text-3xl font-bold">100%</p>
                    <p class="mt-1 text-sm font-medium text-slate-700 dark:text-white/80">Laravel &amp; Filament</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-white/40">Typed, tested and easy to extend</p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-3 py-10">
                <span class="text-xs uppercase tracking-widest text-slate-400 dark:text-white/30">Powered by</span>
                @foreach (['Laravel 12', 'Filament 4', 'Livewire 3', 'Tailwind 4', 'Stripe', 'Pest'] as $tech)
                    <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-white/60">{{ $tech }}</span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= FEATURES (BENTO) ================= --}}
    <section id="features" class="bg-slate-50 py-24 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-violet-600 dark:border-violet-400/20 dark:bg-violet-500/10 dark:text-violet-300">
                    <x-heroicon-o-sparkles class="h-4 w-4" />
                    Everything included
                </span>
                <h2 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    One platform, every workflow
                </h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">
                    Stop gluing packages together. The essentials of a modern SaaS are already built, wired and waiting for your product.
                </p>
            </div>

            <div class="mt-14 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                {{-- Large: Multi-tenant --}}
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-span-2 dark:border-white/10 dark:bg-white/[0.03]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-violet-600 ring-1 ring-violet-200/60 dark:bg-violet-500/10 dark:text-violet-300 dark:ring-violet-400/20">
                        <x-heroicon-o-building-storefront class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-xl font-semibold text-slate-900 dark:text-white">Multi-tenant by design</h3>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Every team gets an isolated workspace with its own members, projects and data. Switch between tenants in a click &mdash; no leakage, no guesswork.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach (['Design Team', 'Marketing', 'Engineering'] as $i => $team)
                            <span class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-gradient-to-br {{ $i === 0 ? 'from-violet-500 to-fuchsia-500' : ($i === 1 ? 'from-cyan-500 to-blue-500' : 'from-emerald-500 to-teal-500') }} text-[10px] font-bold text-white">
                                    {{ strtoupper(substr($team, 0, 1)) }}
                                </span>
                                {{ $team }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Roles --}}
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.03]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-fuchsia-100 text-fuchsia-600 ring-1 ring-fuchsia-200/60 dark:bg-fuchsia-500/10 dark:text-fuchsia-300 dark:ring-fuchsia-400/20">
                        <x-heroicon-o-shield-check class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-xl font-semibold text-slate-900 dark:text-white">Roles &amp; permissions</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Invite members, assign roles and control access with team-aware permissions.
                    </p>
                </div>

                {{-- Projects --}}
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.03]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-100 text-cyan-600 ring-1 ring-cyan-200/60 dark:bg-cyan-500/10 dark:text-cyan-300 dark:ring-cyan-400/20">
                        <x-heroicon-o-clipboard-document-check class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-xl font-semibold text-slate-900 dark:text-white">Projects &amp; tasks</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Priorities, statuses, deadlines and time tracking &mdash; organised in one place.
                    </p>
                </div>

                {{-- Billing --}}
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.03]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 ring-1 ring-emerald-200/60 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20">
                        <x-heroicon-o-credit-card class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-xl font-semibold text-slate-900 dark:text-white">Billing &amp; subscriptions</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        Stripe-ready plans, trials, coupons and usage limits out of the box.
                    </p>
                </div>

                {{-- Marketplace --}}
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.03]">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-amber-600 ring-1 ring-amber-200/60 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20">
                        <x-heroicon-o-building-storefront class="h-6 w-6" />
                    </div>
                    <h3 class="mt-5 text-xl font-semibold text-slate-900 dark:text-white">Marketplace</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                        A storefront with products, carts, checkout and orders included.
                    </p>
                </div>

                {{-- Wide: Analytics --}}
                <div class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-span-3 dark:border-white/10 dark:bg-white/[0.03]">
                    <div class="grid items-center gap-8 lg:grid-cols-2">
                        <div>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 ring-1 ring-indigo-200/60 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20">
                                <x-heroicon-o-chart-bar class="h-6 w-6" />
                            </div>
                            <h3 class="mt-5 text-xl font-semibold text-slate-900 dark:text-white">Analytics that matter</h3>
                            <p class="mt-2 max-w-lg text-sm leading-relaxed text-slate-600 dark:text-slate-400">
                                Beautiful, interactive dashboards for projects, tasks and team performance. Track efficiency, completion rates and plan usage in real time.
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            @foreach ([['Active projects', '19', 'text-violet-600 dark:text-violet-300', 'bg-violet-50 dark:bg-violet-500/10'], ['Completion rate', '30.9%', 'text-emerald-600 dark:text-emerald-300', 'bg-emerald-50 dark:bg-emerald-500/10'], ['Task efficiency', '107.2%', 'text-cyan-600 dark:text-cyan-300', 'bg-cyan-50 dark:bg-cyan-500/10'], ['Pending tasks', '21', 'text-amber-600 dark:text-amber-300', 'bg-amber-50 dark:bg-amber-500/10']] as $stat)
                                <div class="rounded-2xl {{ $stat[3] }} p-4">
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $stat[0] }}</p>
                                    <p class="mt-1 text-2xl font-bold {{ $stat[2] }}">{{ $stat[1] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= PANELS ================= --}}
    <section id="panels" class="relative overflow-hidden bg-slate-50 py-24 text-slate-900 dark:bg-[#070711] dark:text-white">
        <div class="pointer-events-none absolute inset-0" aria-hidden="true">
            <div class="absolute left-1/4 top-0 h-96 w-96 rounded-full bg-violet-400/15 blur-[130px] dark:bg-violet-600/20"></div>
            <div class="absolute bottom-0 right-1/4 h-96 w-96 rounded-full bg-cyan-400/15 blur-[130px] dark:bg-cyan-500/15"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-white/60">
                    <x-heroicon-o-squares-2x2 class="h-4 w-4" />
                    Two experiences
                </span>
                <h2 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Two panels. One seamless platform.
                </h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-white/60">
                    A focused workspace for your tenants and a powerful control center for you.
                </p>
            </div>

            <div class="mt-14 grid gap-6 lg:grid-cols-2">
                {{-- Tenant --}}
                <article class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition hover:border-violet-300 hover:shadow-xl dark:border-white/10 dark:bg-gradient-to-b dark:bg-violet-500/15 dark:from-white/[0.08] dark:to-white/[0.02] dark:shadow-none dark:hover:border-violet-400/40">
                    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-violet-400/70 to-transparent"></div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100 text-violet-600 ring-1 ring-violet-200/60 dark:bg-violet-500/15 dark:text-violet-300 dark:ring-violet-400/25">
                            <x-heroicon-o-user-group class="h-6 w-6" />
                        </div>
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-white/60">Tenant portal</span>
                    </div>
                    <h3 class="mt-6 text-2xl font-semibold text-slate-900 dark:text-white">Tenant Workspace</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-white/60">
                        Give every team a focused home. Members manage projects, collaborate on tasks and keep work moving inside their own isolated space.
                    </p>
                    <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-white/70">
                        @foreach (['Seamless team switching with isolated data', 'Projects, tasks and members in one place', 'Billing and plan upgrades self-serve'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-violet-100 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300">
                                    <x-heroicon-o-check class="h-3.5 w-3.5" />
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ Route::has('filament.tenant.auth.login') ? route('filament.tenant.auth.login') : (Route::has('login') ? route('login') : '#') }}" class="flex-1 rounded-xl bg-violet-600 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-violet-500">
                            Access tenant portal
                        </a>
                        @if (Route::has('filament.tenant.auth.register'))
                            <a href="{{ route('filament.tenant.auth.register') }}" class="flex-1 rounded-xl border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-900 transition hover:bg-slate-100 dark:border-white/15 dark:bg-white/5 dark:text-white dark:hover:bg-white/10">
                                Create account
                            </a>
                        @endif
                    </div>
                </article>

                {{-- Admin --}}
                <article class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white dark:bg-slate-900 p-8 shadow-sm transition hover:border-cyan-300 hover:shadow-xl dark:border-white/10 dark:bg-gradient-to-b dark:from-white/[0.08] dark:to-white/[0.02] dark:shadow-none dark:hover:border-cyan-400/40">
                    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/70 to-transparent"></div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-100 text-cyan-600 ring-1 ring-cyan-200/60 dark:bg-cyan-500/15 dark:text-cyan-300 dark:ring-cyan-400/25">
                            <x-heroicon-o-shield-check class="h-6 w-6" />
                        </div>
                        <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-white/60">Admin panel</span>
                    </div>
                    <h3 class="mt-6 text-2xl font-semibold text-slate-900 dark:text-white">Administrator Control Center</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-white/60">
                        Oversee the whole platform. Configure plans, manage tenants and monitor usage with streamlined administrative workflows.
                    </p>
                    <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-white/70">
                        @foreach (['Real-time analytics across tenants and subscriptions', 'Centralized billing, roles and security', 'Full control over plans, products and orders'] as $item)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-cyan-100 text-cyan-600 dark:bg-cyan-500/15 dark:text-cyan-300">
                                    <x-heroicon-o-check class="h-3.5 w-3.5" />
                                </span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ Route::has('filament.admin.auth.login') ? route('filament.admin.auth.login') : (Route::has('login') ? route('login') : '#') }}" class="flex-1 rounded-xl bg-cyan-500 px-5 py-3 text-center text-sm font-semibold text-slate-950 transition hover:bg-cyan-400">
                            Open admin panel
                        </a>
                        <a href="#pricing" class="flex-1 rounded-xl border border-slate-300 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-900 transition hover:bg-slate-100 dark:border-white/15 dark:bg-white/5 dark:text-white dark:hover:bg-white/10">
                            View plans
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- ================= PRICING ================= --}}
    @if ($plans->isNotEmpty())
        <section id="pricing" class="bg-slate-50 py-24 dark:bg-slate-950">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="inline-flex items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-4 py-1.5 text-xs font-semibold uppercase tracking-wide text-violet-600 dark:border-violet-400/20 dark:bg-violet-500/10 dark:text-violet-300">
                        <x-heroicon-o-wallet class="h-4 w-4" />
                        Pricing
                    </span>
                    <h2 class="mt-5 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                        Simple, transparent pricing
                    </h2>
                    <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">
                        Choose the plan that fits your team. Every plan starts with a free trial.
                    </p>
                </div>

                <div class="mt-14 grid items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($plans as $plan)
                        @php
                            $isFeatured = (bool) $plan->is_featured;
                            $price = (float) $plan->price;
                            $priceLabel = $price == floor($price) ? number_format($price, 0) : number_format($price, 2);
                        @endphp
                        <div class="relative flex h-full flex-col rounded-3xl border p-8 transition duration-300 {{ $isFeatured ? 'border-transparent bg-gradient-to-b from-violet-600 to-indigo-700 text-white shadow-2xl shadow-violet-900/30 lg:-translate-y-3' : 'border-slate-200 bg-white text-slate-900 shadow-sm hover:-translate-y-1 hover:shadow-xl dark:border-white/10 dark:bg-white/[0.03] dark:text-white' }}">
                            @if ($isFeatured)
                                <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-white px-4 py-1 text-xs font-bold uppercase tracking-wide text-violet-700 shadow">
                                    Most popular
                                </span>
                            @endif

                            <h3 class="text-xl font-semibold">{{ $plan->name }}</h3>
                            <p class="mt-2 text-sm {{ $isFeatured ? 'text-white/70' : 'text-slate-500 dark:text-slate-400' }}">
                                {{ $plan->description }}
                            </p>

                            <div class="mt-6 flex items-baseline gap-1">
                                <span class="text-4xl font-bold">${{ $priceLabel }}</span>
                                <span class="text-sm {{ $isFeatured ? 'text-white/70' : 'text-slate-500 dark:text-slate-400' }}">/{{ $plan->interval }}</span>
                            </div>
                            @if ($plan->trial_days > 0)
                                <p class="mt-1 text-xs {{ $isFeatured ? 'text-white/70' : 'text-violet-600 dark:text-violet-300' }}">
                                    {{ $plan->trial_days }}-day free trial included
                                </p>
                            @endif

                            <ul class="mt-8 flex-1 space-y-3 text-sm">
                                @forelse ($plan->features->sortBy('sort_order') as $feature)
                                    <li class="flex items-center justify-between gap-4">
                                        <span class="{{ $isFeatured ? 'text-white/80' : 'text-slate-600 dark:text-slate-300' }}">{{ $feature->name }}</span>
                                        @if (is_bool($feature->value))
                                            @if ($feature->value)
                                                <x-heroicon-o-check-circle class="h-5 w-5 shrink-0 {{ $isFeatured ? 'text-emerald-300' : 'text-emerald-500' }}" />
                                            @else
                                                <x-heroicon-o-x-mark class="h-5 w-5 shrink-0 {{ $isFeatured ? 'text-white/40' : 'text-slate-300 dark:text-slate-600' }}" />
                                            @endif
                                        @else
                                            <span class="shrink-0 font-medium {{ $isFeatured ? 'text-white' : 'text-slate-900 dark:text-white' }}">{{ $feature->value }}</span>
                                        @endif
                                    </li>
                                @empty
                                    <li class="{{ $isFeatured ? 'text-white/70' : 'text-slate-500 dark:text-slate-400' }}">
                                        Everything you need to get started.
                                    </li>
                                @endforelse
                            </ul>

                            <a href="{{ Route::has('filament.tenant.auth.register') ? route('filament.tenant.auth.register') : (Route::has('register') ? route('register') : '#') }}" class="mt-8 block rounded-xl px-5 py-3 text-center text-sm font-semibold transition {{ $isFeatured ? 'bg-white text-violet-700 hover:bg-slate-100' : 'bg-slate-900 text-white hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200' }}">
                                Get started
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ================= FINAL CTA ================= --}}
    <section class="bg-white py-24 dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-violet-600 via-indigo-600 to-fuchsia-600 px-6 py-16 text-center shadow-2xl shadow-violet-900/30 sm:px-16">
                <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                    <div class="absolute -left-16 -top-16 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                    <div class="absolute -bottom-20 -right-10 h-72 w-72 rounded-full bg-cyan-300/20 blur-3xl"></div>
                </div>
                <div class="relative mx-auto max-w-2xl">
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Ready to build your SaaS?
                    </h2>
                    <p class="mt-4 text-lg text-white/80">
                        Start your free trial today. No credit card required.
                    </p>
                    <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-7 py-3.5 text-sm font-semibold text-violet-700 shadow-lg transition hover:bg-slate-100 sm:w-auto">
                                Start free trial
                                <x-heroicon-o-arrow-right class="h-4 w-4 transition group-hover:translate-x-0.5" />
                            </a>
                        @endif
                        <a href="#features" class="inline-flex w-full items-center justify-center rounded-xl border border-white/25 bg-white/10 px-7 py-3.5 text-sm font-semibold text-white backdrop-blur transition hover:bg-white/20 sm:w-auto">
                            Explore features
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
