<!DOCTYPE html>
@if (request()->routeIs('home'))
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark scroll-smooth" @if(in_array(app()->getLocale(), config('app.rtl_locales'))) dir="rtl" @endif>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'OBSIDRA') }} — High-Performance Cloud &amp; Hosting Infrastructure</title>
  @if (config('settings.favicon'))
  <link rel="icon" href="{{ Storage::url(config('settings.favicon')) }}">
  @endif
  @livewireStyles
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'obsidian-black': '#06070A',
        'deep-violet': '#25005A',
        'electric-purple': '#7C3AED',
        'soft-lavender': '#D2BBFF',
        'white': '#FFFFFF',
        'light-grey': '#A1A1B5',
        'success': '#34D399',
        'on-success': '#022C22',
        'warning': '#FBBF24',
        'on-warning': '#451A03',
        'error': '#F87171',
        'on-error': '#450A0A',
        'light-primary': '#630ED4',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#7C3AED',
        'light-on-primary-container': '#EDE0FF',
        'light-secondary': '#3B1E6F',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#EADDFF',
        'light-on-secondary-container': '#25005A',
        'light-background': '#FAF9FE',
        'light-on-background': '#1A1B1F',
        'light-surface': '#FAF9FE',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F4F3F8',
        'light-surface-container': '#EEEDF2',
        'light-surface-container-high': '#E9E7EC',
        'light-surface-container-highest': '#E3E2E7',
        'light-on-surface': '#1A1B1F',
        'light-on-surface-variant': '#4A4455',
        'light-outline': '#7B7487',
        'light-outline-variant': '#CCC3D8',
        'dark-primary': '#D2BBFF',
        'dark-on-primary': '#25005A',
        'dark-primary-container': '#7C3AED',
        'dark-on-primary-container': '#F7EDFF',
        'dark-secondary': '#FFFFFF',
        'dark-on-secondary': '#06070A',
        'dark-secondary-container': '#1E1A33',
        'dark-on-secondary-container': '#EADDFF',
        'dark-background': '#06070A',
        'dark-on-background': '#F4F3F8',
        'dark-surface': '#06070A',
        'dark-surface-container-lowest': '#090A0F',
        'dark-surface-container-low': '#0E1017',
        'dark-surface-container': '#13151E',
        'dark-surface-container-high': '#1A1D29',
        'dark-surface-container-highest': '#232736',
        'dark-on-surface': '#F4F3F8',
        'dark-on-surface-variant': '#A1A1B5',
        'dark-outline': '#4A4663',
        'dark-outline-variant': '#242236',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '12px',
        'md': '16px',
        'lg': '20px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section-sm': '48px',
        'section-md': '64px',
        'section-lg': '96px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
        'title': ['"Instrument Sans"', 'sans-serif'],
        'body': ['"Instrument Sans"', 'sans-serif'],
        'label': ['"Instrument Sans"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['72px', { lineHeight: '76px', letterSpacing: '-2.1px', fontWeight: '600' }],
        'display-lg-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-0.8px', fontWeight: '600' }],
        'display-md': ['48px', { lineHeight: '54px', letterSpacing: '-1.2px', fontWeight: '600' }],
        'display-md-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.6px', fontWeight: '600' }],
        'headline-lg': ['36px', { lineHeight: '42px', letterSpacing: '-0.7px', fontWeight: '600' }],
        'headline-lg-mobile': ['24px', { lineHeight: '30px', letterSpacing: '-0.4px', fontWeight: '600' }],
        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.4px', fontWeight: '600' }],
        'headline-sm': ['20px', { lineHeight: '28px', letterSpacing: '-0.2px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['15px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'surface-enter': '400ms',
        'surface-exit': '200ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
    [hidden] { display: none !important; }
    .hero-radial {
      background: radial-gradient(60% 55% at 50% 0%, rgba(124, 58, 237, 0.16) 0%, rgba(37, 0, 90, 0.08) 45%, rgba(6, 7, 10, 0) 100%);
    }
    .cta-radial {
      background: radial-gradient(75% 85% at 50% 100%, rgba(124, 58, 237, 0.18) 0%, rgba(37, 0, 90, 0.12) 45%, rgba(14, 16, 23, 0.95) 100%);
    }
    .reveal-section {
      opacity: 1;
      transform: translateY(0);
      transition: opacity 400ms cubic-bezier(0.2, 0, 0, 1), transform 400ms cubic-bezier(0.2, 0, 0, 1);
    }
  </style>
  {!! hook('head') !!}
</head>
<body class="bg-dark-surface text-dark-on-surface font-body antialiased selection:bg-electric-purple selection:text-white">
  {!! hook('body') !!}
  {{ $slot }}
  @livewireScriptConfig
  {!! hook('footer') !!}
</body>
</html>
@else
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if(in_array(app()->getLocale(), config('app.rtl_locales'))) dir="rtl" @endif>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        {{ config('app.name', 'Paymenter') }}
        @isset($title)
        - {{ $title }}
        @endisset
    </title>
    @livewireStyles
    @vite(['themes/' . config('settings.theme') . '/js/app.js', 'themes/' . config('settings.theme') . '/css/app.css'], config('settings.theme'))
    @include('layouts.colors')

    @if (config('settings.favicon'))
    <link rel="icon" href="{{ Storage::url(config('settings.favicon')) }}">
    @endif
    @isset($title)
    <meta content="{{ isset($title) ? config('app.name', 'Paymenter') . ' - ' . $title : config('app.name', 'Paymenter') }}" property="og:title">
    <meta content="{{ isset($title) ? config('app.name', 'Paymenter') . ' - ' . $title : config('app.name', 'Paymenter') }}" name="title">
    @endisset
    @isset($description)
    <meta content="{{ $description }}" property="og:description">
    <meta content="{{ $description }}" name="description">
    @endisset
    @isset($image)
    <meta content="{{ $image }}" property="og:image">
    <meta content="{{ $image }}" name="image">
    @endisset

    <meta name="theme-color" content="{{ theme('primary') }}">

    {!! hook('head') !!}
</head>

<body class="w-full bg-background text-base min-h-screen flex flex-col antialiased"
    x-cloak
    x-data="{
        theme: $persist('dark').as('theme_mode'),
        systemDark: window.matchMedia('(prefers-color-scheme: dark)').matches,
        init() {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
                this.systemDark = e.matches;
            });
        },
        get isDark() {
            return this.theme === 'dark' || (this.theme === 'system' && this.systemDark);
        }
    }"
    :class="{'dark': isDark}"
>
    {!! hook('body') !!}
    <x-navigation />
    <div class="w-full flex flex-grow">
        @if (isset($sidebar) && $sidebar)
        <x-navigation.sidebar title="$title" />
        @endif
        <div class="{{ (isset($sidebar) && $sidebar) ? 'md:ml-64 rtl:ml-0 rtl:md:mr-64' : '' }} flex flex-col flex-grow overflow-auto">
            <main class="mt-16 grow">
                {{ $slot }}
            </main>
            <x-notification />
            <x-confirmation />
            <div class="flex">
                <x-navigation.footer />
            </div>
        </div>
        <x-impersonating />
    </div>
    @livewireScriptConfig
    {!! hook('footer') !!}
</body>

</html>
@endif
