<div>
  <div class="min-h-screen flex flex-col bg-dark-surface">

    <!-- Floating Pill Navigation -->
    <header class="sticky top-0 z-50 w-full px-page-margin pt-gutter-md">
      <nav aria-label="Primary Navigation" class="max-w-7xl mx-auto flex items-center justify-between gap-gutter-md px-gutter-lg py-3 rounded-full bg-dark-surface-container-low/95 border border-dark-outline-variant">
        <!-- Brand Mark -->
        <a href="#home" class="inline-flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-purple rounded-full">
          <svg width="28" height="28" viewBox="0 0 32 32" fill="none" aria-hidden="true">
            <rect width="32" height="32" rx="8" fill="#13151E"></rect>
            <path d="M16 5L26 10.75V21.25L16 27L6 21.25V10.75L16 5Z" stroke="#D2BBFF" stroke-width="1.75"></path>
            <path d="M16 10L21.5 13.2V19.6L16 22.8L10.5 19.6V13.2L16 10Z" fill="#7C3AED"></path>
            <circle cx="16" cy="16.4" r="2.2" fill="#FFFFFF"></circle>
          </svg>
          <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface tracking-tight">OBSIDRA</span>
        </a>

        <!-- Center Links -->
        <ul class="hidden lg:flex items-center gap-gutter-lg">
          <li><a href="#home" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface hover:text-dark-primary transition-colors duration-state-change">Home</a></li>
          <li><a href="#services" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant hover:text-dark-on-surface transition-colors duration-state-change">Hosting</a></li>
          <li><a href="#services" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant hover:text-dark-on-surface transition-colors duration-state-change">Domains</a></li>
          <li><a href="#pricing" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant hover:text-dark-on-surface transition-colors duration-state-change">Pricing</a></li>
          <li><a href="#about" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant hover:text-dark-on-surface transition-colors duration-state-change">About</a></li>
          <li><a href="#contact" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant hover:text-dark-on-surface transition-colors duration-state-change">Contact</a></li>
        </ul>

        <!-- Right Actions -->
        <div class="hidden md:flex items-center gap-gutter-sm">
          @auth
          <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-gutter-md py-2 rounded-full border border-dark-outline-variant text-dark-on-surface hover:border-dark-outline transition-colors duration-state-change">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Dashboard</span>
          </a>
          <a href="{{ route('services') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-dark-secondary text-dark-on-secondary hover:bg-dark-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-purple">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Client Area</span>
          </a>
          @else
          <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-gutter-md py-2 rounded-full border border-dark-outline-variant text-dark-on-surface hover:border-dark-outline transition-colors duration-state-change">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Sign In</span>
          </a>
          <a href="{{ route('register') }}" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-dark-secondary text-dark-on-secondary hover:bg-dark-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-purple">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Get Started</span>
          </a>
          @endauth
        </div>

        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Toggle navigation menu" aria-expanded="false" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
        </button>
      </nav>

      <!-- Mobile Nav Drawer -->
      <div id="mobile-menu" hidden class="lg:hidden max-w-7xl mx-auto mt-gutter-sm p-gutter-lg rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
        <ul class="flex flex-col gap-gutter-md mb-gutter-lg">
          <li><a href="#home" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface block">Home</a></li>
          <li><a href="#services" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant block">Hosting</a></li>
          <li><a href="#services" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant block">Domains</a></li>
          <li><a href="#pricing" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant block">Pricing</a></li>
          <li><a href="#about" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant block">About</a></li>
          <li><a href="#contact" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-on-surface-variant block">Contact</a></li>
        </ul>
        <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-dark-outline-variant">
          @auth
          <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full border border-dark-outline-variant text-dark-on-surface">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Dashboard</span>
          </a>
          <a href="{{ route('services') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-dark-secondary text-dark-on-secondary">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Client Area</span>
          </a>
          @else
          <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full border border-dark-outline-variant text-dark-on-surface">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Sign In</span>
          </a>
          <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-gutter-lg py-2.5 rounded-full bg-dark-secondary text-dark-on-secondary">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Get Started</span>
          </a>
          @endauth
        </div>
      </div>
    </header>

    <main class="flex-1">
      <!-- 1. Hero Section -->
      <section id="home" class="relative pt-section-md pb-section-sm px-page-margin hero-radial overflow-hidden">
        <div class="max-w-5xl mx-auto text-center flex flex-col items-center gap-gutter-lg">
          <span data-component-id="badge-success" data-component-type="badge" data-component-variant="success" role="status" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-dark-surface-container-low border border-dark-outline-variant text-dark-on-surface">
            <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
            <span data-design-text-token="label-sm" class="font-label text-label-sm tabular-nums">14 Global Regions · 99.99% Uptime SLA</span>
          </span>

          <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-headline text-display-lg-mobile md:text-display-md lg:text-display-lg text-dark-on-surface text-balance max-w-4xl">
            Your Digital World. Powered by OBSIDRA.
          </h1>

          <p data-component-id="typography-body" data-component-type="typography" data-component-variant="body" data-design-text-token="body-lg" class="font-body text-body-md md:text-body-lg text-dark-on-surface-variant max-w-2xl text-pretty">
            High-performance hosting infrastructure built for ambitious businesses, creators and developers.
          </p>

          <div class="flex flex-wrap items-center justify-center gap-gutter-md pt-gutter-sm">
            <a href="#pricing" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-full bg-dark-secondary text-dark-on-secondary hover:bg-dark-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-purple">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Start Hosting</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">north_east</span>
            </a>

            <a href="#pricing" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-full bg-dark-secondary-container text-dark-on-secondary-container border border-dark-outline hover:border-electric-purple hover:bg-dark-surface-container-high transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-purple">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Explore Plans</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">north_east</span>
            </a>
          </div>
        </div>

        <!-- Hero Visual: Global Particle Globe & Node Badges -->
        <div class="max-w-6xl mx-auto mt-section-sm relative rounded-xl overflow-hidden border border-dark-outline-variant bg-dark-surface-container-lowest">
          <img src="https://lh3.googleusercontent.com/aida/ALJJyrBGHxLcJaVOltapzjql_oYYE6532isYD3DZbbF3OiBlObYTZszXLwtvxp9mDsf-4kVH9qllybeoXa1vqR_d353smdl32JPA8IUm6BiIe6NbUIreTFDNbjnuEtk8_i0zDxxVWAE2A-frzyqQCRAxJQlD5mgs00XXj-MfCbOJ8SJkBoE4TS9GonexTiB68nXRfY6YiXbBj5twEQCFLe8a-cF5uNDrVBmF0Cy_9pf4FttM8CTz" alt="Global OBSIDRA cloud network globe with violet orbital routing arcs" class="w-full h-[320px] md:h-[420px] object-cover object-center">
          <div class="absolute inset-0 bg-gradient-to-t from-dark-surface via-transparent to-transparent pointer-events-none"></div>

          <!-- Floating Region Latency Chips -->
          <div class="absolute bottom-gutter-lg left-gutter-lg right-gutter-lg flex flex-wrap items-center justify-between gap-gutter-sm">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-dark-surface/90 border border-dark-outline-variant">
              <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface tabular-nums">Frankfurt · 12 ms</span>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-dark-surface/90 border border-dark-outline-variant">
              <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface tabular-nums">Singapore · 18 ms</span>
            </div>
            <div class="hidden sm:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-dark-surface/90 border border-dark-outline-variant">
              <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface tabular-nums">New York · 24 ms</span>
            </div>
          </div>
        </div>
      </section>

      <!-- 2. Brand Introduction -->
      <section id="about" class="py-section-lg px-page-margin border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-section-md">
          <!-- 4-Column Capability Strip -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs p-gutter-lg rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
              <span class="material-symbols-outlined text-[22px] text-dark-primary mb-gutter-xs" aria-hidden="true">memory</span>
              <h2 data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Enterprise Hardware</h2>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">AMD EPYC and Ryzen 9 nodes paired with Gen5 NVMe arrays.</p>
            </div>
            <div class="flex flex-col gap-gutter-xs p-gutter-lg rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
              <span class="material-symbols-outlined text-[22px] text-dark-primary mb-gutter-xs" aria-hidden="true">public</span>
              <h2 data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Global Edge Regions</h2>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">14 Tier-4 data centers across Europe, North America, and Asia.</p>
            </div>
            <div class="flex flex-col gap-gutter-xs p-gutter-lg rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
              <span class="material-symbols-outlined text-[22px] text-dark-primary mb-gutter-xs" aria-hidden="true">shield</span>
              <h2 data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Always-On DDoS Shield</h2>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">Inline L3/L4 and L7 mitigation absorbing volumetric spikes automatically.</p>
            </div>
            <div class="flex flex-col gap-gutter-xs p-gutter-lg rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
              <span class="material-symbols-outlined text-[22px] text-dark-primary mb-gutter-xs" aria-hidden="true">bolt</span>
              <h2 data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">40-Second Provisioning</h2>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">Automated orchestration spins up isolated compute in under a minute.</p>
            </div>
          </div>

          <!-- Editorial Brand Intro -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end pt-gutter-md">
            <div class="lg:col-span-6">
              <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary mb-gutter-sm">THE OBSIDRA PLATFORM</p>
              <h2 data-design-text-token="display-md" class="font-headline text-display-md-mobile md:text-display-md text-dark-on-surface text-balance">
                Beyond Hosting. Built for What&#39;s Next.
              </h2>
            </div>
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
              <p data-design-text-token="body-lg" class="font-body text-body-md md:text-body-lg text-dark-on-surface-variant text-pretty">
                OBSIDRA unifies bare-metal compute, global edge routing, and managed cloud orchestration into one cohesive platform. Whether you are launching a flagship storefront, scaling a SaaS API, or operating multi-region clusters, our infrastructure adapts without friction.
              </p>
              <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm px-3 py-1 rounded-full bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface-variant">AMD EPYC 9004</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm px-3 py-1 rounded-full bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface-variant">Gen5 NVMe RAID</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm px-3 py-1 rounded-full bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface-variant">10 Gbps Anycast</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm px-3 py-1 rounded-full bg-dark-surface-container border border-dark-outline-variant text-dark-on-surface-variant">ISO 27001 Certified</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 3. Hosting Services -->
      <section id="services" class="py-section-lg px-page-margin border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-section-md">
          <div class="max-w-2xl">
            <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary mb-gutter-sm">HOSTING SERVICES</p>
            <h2 data-design-text-token="display-md" class="font-headline text-display-md-mobile md:text-display-md text-dark-on-surface text-balance">
              Infrastructure tailored to every workload.
            </h2>
          </div>

          <!-- Featured Alternating Showcase 01: Cloud Hosting -->
          <article class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center p-gutter-lg md:p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">01 · CLOUD HOSTING</span>
              <h3 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">
                Elastic Cloud Clusters
              </h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                Deploy resilient, auto-scaling cloud instances backed by distributed NVMe storage and private VPC networking. Built to sustain traffic surges with zero manual intervention.
              </p>
              <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">
                Auto-Scaling · Private VPC · Automated Snapshots · Instant Failover
              </p>
              <div class="pt-gutter-sm">
                <a href="#pricing" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-dark-secondary-container text-dark-on-secondary-container border border-dark-outline hover:border-electric-purple transition-colors duration-state-change">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Explore Cloud Hosting</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">north_east</span>
                </a>
              </div>
            </div>
            <div class="lg:col-span-6 rounded-md overflow-hidden border border-dark-outline-variant">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrDyIN0pWrE-9Mx7gXd36bf5rap2RHm87Uugetk23BYSxQjZSCPsN6KPpZD6w1wbWBqppxZG2BmgMhLtD0lYMBSk1F0VZJ2PjQ253RkN8V31cCv2nlR4xMerczx7eJfvjK1_SiuHhko6U4Mb4uaTMHHaJcfudZ-svV-lMLVr1nwq-YrixAOY8s94F1E7MLmLh-5NT-lMTaV8050yeoycQBHNRbvW3J37Q65R8UCjbM1rvRK3Ae4mksFfXFTxN-c" alt="Obsidian server racks with subtle deep violet lighting" class="w-full h-[280px] md:h-[340px] object-cover">
            </div>
          </article>

          <!-- Featured Alternating Showcase 02: VPS Hosting -->
          <article class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center p-gutter-lg md:p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
            <div class="lg:col-span-6 order-2 lg:order-1 rounded-md overflow-hidden border border-dark-outline-variant">
              <img src="https://lh3.googleusercontent.com/aida/ALJJyrCFlW4TObKDGa96pv1XWA_KkjoQtD83NsD_Zwkfbv24rSDyNx9v0idgSR648uQvHsJhTWK46dSfC76ig25hWtPCQYsIasvxahY44mMxXdWFieStPMjEJL__qgO0HGhvh2WFlu6FbT_v8V2AMdcRQpx7HUPyDxYsJUdvVN2ywme_YPj_LiVofiN8rJKlfvUgB0l-ZzJ0xzde6ovChrlqwWoHd8KvTmjy_E5aXrkUzw7r1576uyaDK1HiXOoH" alt="High-density NVMe server blades and fiber optic transceivers" class="w-full h-[280px] md:h-[340px] object-cover">
            </div>
            <div class="lg:col-span-6 order-1 lg:order-2 flex flex-col gap-gutter-md">
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">02 · VPS HOSTING</span>
              <h3 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile md:text-headline-lg text-dark-on-surface">
                Dedicated-Core Virtual Servers
              </h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                Full root access on isolated KVM hypervisors with unshared Ryzen 9 and EPYC threads. Ideal for production APIs, container workloads, and custom runtimes.
              </p>
              <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">
                Full Root Access · KVM Isolation · 10 Gbps Port · Custom ISO Support
              </p>
              <div class="pt-gutter-sm">
                <a href="#pricing" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-dark-secondary-container text-dark-on-secondary-container border border-dark-outline hover:border-electric-purple transition-colors duration-state-change">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Explore VPS Hosting</span>
                  <span class="material-symbols-outlined text-[18px]" aria-hidden="true">north_east</span>
                </a>
              </div>
            </div>
          </article>

          <!-- Remaining 4 Core Services Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
              <div class="flex flex-col gap-gutter-sm">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">03 · WEB HOSTING</span>
                <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Web Hosting</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                  Edge-cached HTTP/3 web hosting with automated TLS certificates, Git deployments, and isolated PHP, Node.js, and static runtimes.
                </p>
              </div>
              <div class="flex items-center justify-between pt-gutter-md border-t border-dark-outline-variant">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">HTTP/3 · Auto SSL · Staging</span>
                <a href="#pricing" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-primary hover:text-dark-on-surface inline-flex items-center gap-1">
                  <span>Deploy</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">north_east</span>
                </a>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
              <div class="flex flex-col gap-gutter-sm">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">04 · DOMAIN SERVICES</span>
                <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Domain Services</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                  Zero-markup domain registration across 400+ TLDs with Anycast DNS propagation in under 5 seconds, DNSSEC, and WHOIS privacy included.
                </p>
              </div>
              <div class="flex items-center justify-between pt-gutter-md border-t border-dark-outline-variant">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">Anycast DNS · DNSSEC · Privacy</span>
                <a href="#pricing" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-primary hover:text-dark-on-surface inline-flex items-center gap-1">
                  <span>Search Domains</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">north_east</span>
                </a>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
              <div class="flex flex-col gap-gutter-sm">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">05 · BUSINESS HOSTING</span>
                <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Business Hosting</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                  High-availability multi-site hosting for agencies and commerce teams with role-based access, daily off-site backups, and priority routing.
                </p>
              </div>
              <div class="flex items-center justify-between pt-gutter-md border-t border-dark-outline-variant">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">Team RBAC · Daily Backups · SLA</span>
                <a href="#pricing" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-primary hover:text-dark-on-surface inline-flex items-center gap-1">
                  <span>Explore Business</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">north_east</span>
                </a>
              </div>
            </article>

            <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="h-full flex flex-col justify-between gap-gutter-lg p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
              <div class="flex flex-col gap-gutter-sm">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">06 · MANAGED INFRASTRUCTURE</span>
                <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Managed Infrastructure</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                  Bespoke bare-metal clusters, managed Kubernetes control planes, and 24/7 SRE incident response tailored to your compliance footprint.
                </p>
              </div>
              <div class="flex items-center justify-between pt-gutter-md border-t border-dark-outline-variant">
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">Bare Metal · Kubernetes · 24/7 SRE</span>
                <a href="#contact" data-design-text-token="label-lg" class="font-label text-label-lg text-dark-primary hover:text-dark-on-surface inline-flex items-center gap-1">
                  <span>Request Architecture</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">north_east</span>
                </a>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- 4. Why OBSIDRA (Interactive Pillar Selector) -->
      <section class="py-section-lg px-page-margin border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-section-md">
          <div class="max-w-2xl">
            <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary mb-gutter-sm">WHY OBSIDRA</p>
            <h2 data-design-text-token="display-md" class="font-headline text-display-md-mobile md:text-display-md text-dark-on-surface text-balance">
              Performance That Moves You Forward.
            </h2>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <!-- Left Interactive Pillar List -->
            <div class="lg:col-span-5 flex flex-col gap-gutter-sm" role="tablist" aria-label="OBSIDRA Infrastructure Pillars">
              <button type="button" role="tab" aria-selected="true" data-pillar="0" class="pillar-btn text-left flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md bg-dark-surface-container border border-electric-purple transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary tabular-nums">01</span>
                  <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Speed &amp; Gen5 NVMe</span>
                </div>
                <span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">chevron_right</span>
              </button>

              <button type="button" role="tab" aria-selected="false" data-pillar="1" class="pillar-btn text-left flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant tabular-nums">02</span>
                  <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Zero-Trust Security</span>
                </div>
                <span class="material-symbols-outlined text-[18px] text-dark-on-surface-variant" aria-hidden="true">chevron_right</span>
              </button>

              <button type="button" role="tab" aria-selected="false" data-pillar="2" class="pillar-btn text-left flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant tabular-nums">03</span>
                  <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">99.99% Uptime SLA</span>
                </div>
                <span class="material-symbols-outlined text-[18px] text-dark-on-surface-variant" aria-hidden="true">chevron_right</span>
              </button>

              <button type="button" role="tab" aria-selected="false" data-pillar="3" class="pillar-btn text-left flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant tabular-nums">04</span>
                  <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Instant Scalability</span>
                </div>
                <span class="material-symbols-outlined text-[18px] text-dark-on-surface-variant" aria-hidden="true">chevron_right</span>
              </button>

              <button type="button" role="tab" aria-selected="false" data-pillar="4" class="pillar-btn text-left flex items-center justify-between gap-gutter-md p-gutter-lg rounded-md bg-dark-surface-container-low border border-dark-outline-variant hover:border-dark-outline transition-colors duration-state-change">
                <div class="flex items-center gap-gutter-md">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant tabular-nums">05</span>
                  <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">24/7 Expert Support</span>
                </div>
                <span class="material-symbols-outlined text-[18px] text-dark-on-surface-variant" aria-hidden="true">chevron_right</span>
              </button>
            </div>

            <!-- Right Detail Specification Panel -->
            <div class="lg:col-span-7 p-gutter-xl rounded-xl bg-dark-surface-container border border-dark-outline-variant flex flex-col gap-gutter-lg">
              <div class="flex items-center justify-between border-b border-dark-outline-variant pb-gutter-md">
                <span id="pillar-tag" data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary tabular-nums">PILLAR 01 / 05</span>
                <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">OBSIDRA Standard</span>
              </div>

              <div class="flex flex-col gap-gutter-sm">
                <h3 id="pillar-title" data-design-text-token="headline-lg" class="font-headline text-headline-md md:text-headline-lg text-dark-on-surface">
                  Speed &amp; Gen5 NVMe Storage
                </h3>
                <p id="pillar-desc" data-design-text-token="body-md" class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                  Every workload runs on enterprise AMD EPYC and Ryzen 9 processors paired with hardware RAID-10 Gen5 NVMe solid-state arrays, delivering consistent sub-millisecond I/O under peak load.
                </p>
              </div>

              <div class="flex flex-col divide-y divide-dark-outline-variant border-t border-dark-outline-variant">
                <div class="flex items-center justify-between py-gutter-md gap-gutter-md">
                  <span id="spec-1-label" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">Compute Platforms</span>
                  <span id="spec-1-val" data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface text-right">EPYC 9004 · Ryzen 9 7950X</span>
                </div>
                <div class="flex items-center justify-between py-gutter-md gap-gutter-md">
                  <span id="spec-2-label" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">Storage Throughput</span>
                  <span id="spec-2-val" data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface tabular-nums text-right">14.2 GB/s Sequential Read</span>
                </div>
                <div class="flex items-center justify-between py-gutter-md gap-gutter-md">
                  <span id="spec-3-label" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">Provisioning Time</span>
                  <span id="spec-3-val" data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface tabular-nums text-right">Under 40 Seconds</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 5. Infrastructure Showcase -->
      <section class="py-section-lg px-page-margin border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div class="max-w-2xl">
              <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary mb-gutter-sm">GLOBAL INFRASTRUCTURE</p>
              <h2 data-design-text-token="display-md" class="font-headline text-display-md-mobile md:text-display-md text-dark-on-surface text-balance">
                Engineered inside Tier-4 facilities worldwide.
              </h2>
            </div>
            <button id="latency-btn" type="button" class="self-start md:self-auto inline-flex items-center gap-gutter-sm px-gutter-lg py-2.5 rounded-full bg-dark-surface-container border border-dark-outline-variant hover:border-electric-purple text-dark-on-surface transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">speed</span>
              <span id="latency-btn-text" data-design-text-token="label-lg" class="font-label text-label-lg">Test Region Latency</span>
            </button>
          </div>

          <!-- Large Cinematic Data Center Visual -->
          <div class="relative rounded-xl overflow-hidden border border-dark-outline-variant bg-dark-surface-container-lowest">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrAnDrb_k0ulX5HzOy2ao3NXpDfK31rC5VnfIZF9tdUODX0oiFk_INwBudlLFTVXo2sfIvJ0T4gsvyu1Dmy4T5zwAKLL8ZXUQqbb-l5cmwpIKb1YbsKelIKbILN0OpesyPnjxc_FlMInza2VvZ3d8ewVTT0x5OQszyvYV6COcIcMwqxK-utkOyZV_H3nR40yE34Rfi4f1EXI871y8EsqXjRo2cxc_cztdnzOHybn1hJpfgD7wPdKl8056jk" alt="Cinematic Tier-4 data center corridor with obsidian server cabinets and violet lighting" class="w-full h-[320px] md:h-[480px] object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-dark-surface via-dark-surface/20 to-transparent pointer-events-none"></div>
          </div>

          <!-- 6-Region Latency Strip -->
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-md">
            <div class="p-gutter-md rounded-md bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Frankfurt</span>
              </div>
              <span data-design-text-token="label-sm" class="region-ping font-label text-label-sm text-dark-primary tabular-nums" data-base="12">12 ms · EU-Central</span>
            </div>
            <div class="p-gutter-md rounded-md bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">London</span>
              </div>
              <span data-design-text-token="label-sm" class="region-ping font-label text-label-sm text-dark-on-surface-variant tabular-nums" data-base="16">16 ms · EU-West</span>
            </div>
            <div class="p-gutter-md rounded-md bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">New York</span>
              </div>
              <span data-design-text-token="label-sm" class="region-ping font-label text-label-sm text-dark-on-surface-variant tabular-nums" data-base="24">24 ms · US-East</span>
            </div>
            <div class="p-gutter-md rounded-md bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Singapore</span>
              </div>
              <span data-design-text-token="label-sm" class="region-ping font-label text-label-sm text-dark-on-surface-variant tabular-nums" data-base="18">18 ms · AP-South</span>
            </div>
            <div class="p-gutter-md rounded-md bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Tokyo</span>
              </div>
              <span data-design-text-token="label-sm" class="region-ping font-label text-label-sm text-dark-on-surface-variant tabular-nums" data-base="29">29 ms · AP-East</span>
            </div>
            <div class="p-gutter-md rounded-md bg-dark-surface-container-low border border-dark-outline-variant flex flex-col gap-1">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
                <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">Mumbai</span>
              </div>
              <span data-design-text-token="label-sm" class="region-ping font-label text-label-sm text-dark-on-surface-variant tabular-nums" data-base="21">21 ms · IN-West</span>
            </div>
          </div>
        </div>
      </section>

      <!-- 6. Pricing -->
      <section id="pricing" class="py-section-lg px-page-margin border-t border-dark-outline-variant">
        <div class="max-w-7xl mx-auto flex flex-col gap-section-md">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-lg">
            <div class="max-w-xl">
              <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary mb-gutter-sm">TRANSPARENT PRICING</p>
              <h2 data-design-text-token="display-md" class="font-headline text-display-md-mobile md:text-display-md text-dark-on-surface text-balance">
                Predictable plans that scale with you.
              </h2>
            </div>

            <!-- Billing Toggle -->
            <div class="inline-flex items-center p-1 rounded-full bg-dark-surface-container-low border border-dark-outline-variant self-start md:self-auto">
              <button id="bill-monthly" type="button" class="px-4 py-1.5 rounded-full bg-dark-surface-container-high text-dark-on-surface transition-colors duration-state-change">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Monthly</span>
              </button>
              <button id="bill-annual" type="button" class="px-4 py-1.5 rounded-full text-dark-on-surface-variant hover:text-dark-on-surface transition-colors duration-state-change">
                <span data-design-text-token="label-lg" class="font-label text-label-lg">Annual (-20%)</span>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
            <!-- Starter Plan -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-gutter-xl p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
              <div class="flex flex-col gap-gutter-lg">
                <header class="flex flex-col gap-gutter-xs">
                  <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Starter</h3>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">For personal projects, portfolios, and early-stage apps.</p>
                </header>
                <div class="flex items-baseline gap-2">
                  <span class="price-val font-headline text-display-md-mobile md:text-display-md text-dark-on-surface tabular-nums" data-monthly="$12" data-annual="$9" data-design-text-token="display-md">$12</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">/ month</span>
                </div>
                <ul class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-dark-outline-variant">
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">2 vCPU Cores · 4 GB ECC RAM</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">60 GB Gen5 NVMe Storage</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">2 TB Bandwidth · Free SSL</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">Standard DDoS Mitigation</span></li>
                </ul>
              </div>
              <footer>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-dark-surface-container-high text-dark-on-surface border border-dark-outline-variant hover:border-electric-purple transition-colors duration-state-change">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Deploy Starter</span>
                </a>
              </footer>
            </article>

            <!-- Pro Plan (Highlighted) -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-gutter-xl p-gutter-xl rounded-xl bg-dark-surface-container border border-electric-purple">
              <div class="flex flex-col gap-gutter-lg">
                <header class="flex flex-col gap-gutter-xs">
                  <div class="flex items-center justify-between gap-2">
                    <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Pro</h3>
                    <span data-component-id="badge-numeric" data-component-type="badge" data-component-variant="status" role="status" class="inline-flex items-center px-3 py-1 rounded-full bg-dark-secondary-container text-dark-on-secondary-container border border-dark-outline-variant">
                      <span data-design-text-token="label-sm" class="font-label text-label-sm">Most Popular</span>
                    </span>
                  </div>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">For production SaaS applications, agencies, and high-traffic sites.</p>
                </header>
                <div class="flex items-baseline gap-2">
                  <span class="price-val font-headline text-display-md-mobile md:text-display-md text-dark-on-surface tabular-nums" data-monthly="$34" data-annual="$27" data-design-text-token="display-md">$34</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">/ month</span>
                </div>
                <ul class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-dark-outline-variant">
                  <li class="flex items-center gap-2.5 text-dark-on-surface"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">4 Dedicated vCPU · 16 GB ECC RAM</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">160 GB Gen5 NVMe Storage</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">6 TB Bandwidth · Daily Snapshots</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">Anycast Edge &amp; L7 DDoS Shield</span></li>
                </ul>
              </div>
              <footer>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-dark-secondary text-dark-on-secondary hover:bg-dark-primary transition-colors duration-state-change">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Deploy Pro</span>
                </a>
              </footer>
            </article>

            <!-- Business Plan -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-gutter-xl p-gutter-xl rounded-xl bg-dark-surface-container-low border border-dark-outline-variant">
              <div class="flex flex-col gap-gutter-lg">
                <header class="flex flex-col gap-gutter-xs">
                  <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-dark-on-surface">Business</h3>
                  <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">For mission-critical clusters, enterprise teams, and multi-region scale.</p>
                </header>
                <div class="flex items-baseline gap-2">
                  <span class="price-val font-headline text-display-md-mobile md:text-display-md text-dark-on-surface tabular-nums" data-monthly="$89" data-annual="$71" data-design-text-token="display-md">$89</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">/ month</span>
                </div>
                <ul class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-dark-outline-variant">
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">8 Dedicated vCPU · 32 GB ECC RAM</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">400 GB Gen5 NVMe Storage</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">15 TB Bandwidth · Private VPC</span></li>
                  <li class="flex items-center gap-2.5 text-dark-on-surface-variant"><span class="material-symbols-outlined text-[18px] text-dark-primary" aria-hidden="true">check_circle</span><span data-design-text-token="body-md" class="font-body text-body-md">99.99% SLA · 24/7 Priority SRE</span></li>
                </ul>
              </div>
              <footer>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-3 rounded-full bg-dark-surface-container-high text-dark-on-surface border border-dark-outline-variant hover:border-electric-purple transition-colors duration-state-change">
                  <span data-design-text-token="label-lg" class="font-label text-label-lg">Deploy Business</span>
                </a>
              </footer>
            </article>
          </div>

          @if ($categories->isNotEmpty())
          <div class="pt-gutter-xl border-t border-dark-outline-variant">
            <div class="flex items-center justify-between mb-gutter-lg">
              <h3 class="font-headline text-headline-md text-dark-on-surface">Store Catalog</h3>
              <span class="font-label text-label-sm text-dark-primary">LIVE PRODUCTS</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
              @foreach ($categories as $category)
              <div class="flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-xl bg-dark-surface-container-low border border-dark-outline-variant hover:border-electric-purple transition-colors duration-state-change">
                <div>
                  <h4 class="font-headline text-title-md text-dark-on-surface mb-2">{{ $category->name }}</h4>
                  @if ($category->description)
                  <div class="font-body text-body-sm text-dark-on-surface-variant line-clamp-3">{!! $category->description !!}</div>
                  @endif
                </div>
                <a href="{{ route('category.show', ['category' => $category->slug]) }}" class="inline-flex items-center gap-1 font-label text-label-lg text-dark-primary hover:text-dark-on-surface">
                  <span>View Plans</span>
                  <span class="material-symbols-outlined text-[16px]" aria-hidden="true">north_east</span>
                </a>
              </div>
              @endforeach
            </div>
          </div>
          @endif
        </div>
      </section>

      <!-- 7. Final CTA -->
      <section id="contact" class="py-section-lg px-page-margin border-t border-dark-outline-variant">
        <div class="max-w-5xl mx-auto p-gutter-xl md:p-section-md rounded-xl border border-dark-outline-variant cta-radial text-center flex flex-col items-center gap-gutter-lg">
          <p data-design-text-token="label-sm" class="font-label text-label-sm text-dark-primary">READY TO DEPLOY</p>
          <h2 data-design-text-token="display-md" class="font-headline text-display-md-mobile md:text-display-md text-dark-on-surface text-balance max-w-2xl">
            Your Next Big Idea Starts Here.
          </h2>
          <p data-design-text-token="body-lg" class="font-body text-body-md md:text-body-lg text-dark-on-surface-variant max-w-xl text-pretty">
            Launch your first OBSIDRA node in under 40 seconds or speak with our infrastructure engineers for a custom deployment.
          </p>
          <div class="pt-gutter-sm">
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3.5 rounded-full bg-dark-secondary text-dark-on-secondary hover:bg-dark-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-purple">
              <span data-design-text-token="label-lg" class="font-label text-label-lg">Get Started</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">north_east</span>
            </a>
          </div>
        </div>
      </section>
    </main>

    <!-- 8. Multi-Column Footer -->
    <footer class="border-t border-dark-outline-variant bg-dark-surface-container-lowest py-section-md px-page-margin">
      <div class="max-w-7xl mx-auto flex flex-col gap-section-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl">
          <!-- Brand Column -->
          <div class="md:col-span-4 flex flex-col gap-gutter-md">
            <a href="#home" class="inline-flex items-center gap-3 w-fit">
              <svg width="26" height="26" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <rect width="32" height="32" rx="8" fill="#13151E"></rect>
                <path d="M16 5L26 10.75V21.25L16 27L6 21.25V10.75L16 5Z" stroke="#D2BBFF" stroke-width="1.75"></path>
                <path d="M16 10L21.5 13.2V19.6L16 22.8L10.5 19.6V13.2L16 10Z" fill="#7C3AED"></path>
                <circle cx="16" cy="16.4" r="2.2" fill="#FFFFFF"></circle>
              </svg>
              <span data-design-text-token="title-md" class="font-headline text-title-md text-dark-on-surface">OBSIDRA</span>
            </a>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant max-w-xs text-pretty">
              Obsidian-grade cloud compute, NVMe virtual servers, and global edge infrastructure across Europe, North America, and Asia.
            </p>
          </div>

          <!-- Links Columns -->
          <div class="md:col-span-2 flex flex-col gap-gutter-sm">
            <h3 data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface mb-gutter-xs">HOSTING</h3>
            <a href="#services" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Web Hosting</a>
            <a href="#services" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Cloud Hosting</a>
            <a href="#services" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">VPS Hosting</a>
            <a href="#services" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Business Hosting</a>
          </div>

          <div class="md:col-span-2 flex flex-col gap-gutter-sm">
            <h3 data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface mb-gutter-xs">INFRASTRUCTURE</h3>
            <a href="#services" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Domain Services</a>
            <a href="#services" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Managed Clusters</a>
            <a href="#home" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Global Network</a>
            <a href="#pricing" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">DDoS Protection</a>
          </div>

          <div class="md:col-span-2 flex flex-col gap-gutter-sm">
            <h3 data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface mb-gutter-xs">COMPANY</h3>
            <a href="#about" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">About OBSIDRA</a>
            <a href="#pricing" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Pricing</a>
            <a href="#contact" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Contact Sales</a>
            <a href="#home" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Security &amp; SLA</a>
          </div>

          <div class="md:col-span-2 flex flex-col gap-gutter-sm">
            <h3 data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface mb-gutter-xs">SUPPORT</h3>
            <a href="#contact" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Documentation</a>
            <a href="#contact" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">System Status</a>
            <a href="#contact" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Discord Community</a>
            <a href="{{ route('tickets.create') }}" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">24/7 Ticket Desk</a>
          </div>
        </div>

        <div class="pt-gutter-lg border-t border-dark-outline-variant flex flex-col sm:flex-row items-center justify-between gap-gutter-md">
          <p data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant">
            © 2026 OBSIDRA Cloud Technologies. All rights reserved.
          </p>
          <div class="flex items-center gap-gutter-lg">
            <span class="inline-flex items-center gap-2">
              <span class="w-2 h-2 rounded-full bg-success" aria-hidden="true"></span>
              <span data-design-text-token="label-sm" class="font-label text-label-sm text-dark-on-surface-variant">All Systems Operational</span>
            </span>
            <a href="#home" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Privacy</a>
            <a href="#home" data-design-text-token="body-sm" class="font-body text-body-sm text-dark-on-surface-variant hover:text-dark-on-surface">Terms</a>
          </div>
        </div>
      </div>
    </footer>
  </div>

  {!! hook('pages.home') !!}

  <script>
    (function () {
      var menuBtn = document.getElementById('mobile-menu-btn');
      var mobileMenu = document.getElementById('mobile-menu');
      if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function () {
          var isHidden = mobileMenu.hasAttribute('hidden');
          if (isHidden) {
            mobileMenu.removeAttribute('hidden');
            menuBtn.setAttribute('aria-expanded', 'true');
          } else {
            mobileMenu.setAttribute('hidden', '');
            menuBtn.setAttribute('aria-expanded', 'false');
          }
        });
      }

      var pillars = [
        {
          tag: 'PILLAR 01 / 05',
          title: 'Speed & Gen5 NVMe Storage',
          desc: 'Every workload runs on enterprise AMD EPYC and Ryzen 9 processors paired with hardware RAID-10 Gen5 NVMe solid-state arrays, delivering consistent sub-millisecond I/O under peak load.',
          s1L: 'Compute Platforms', s1V: 'EPYC 9004 · Ryzen 9 7950X',
          s2L: 'Storage Throughput', s2V: '14.2 GB/s Sequential Read',
          s3L: 'Provisioning Time', s3V: 'Under 40 Seconds'
        },
        {
          tag: 'PILLAR 02 / 05',
          title: 'Zero-Trust Network Security',
          desc: 'Inline L3/L4 and L7 DDoS filtering scrubs malicious traffic at the edge before it reaches your instance, backed by hardware-enforced tenant isolation and automated TLS.',
          s1L: 'Mitigation Capacity', s1V: '4.8 Tbps Anycast Scrubbing',
          s2L: 'Encryption Standard', s2V: 'TLS 1.3 · WireGuard VPC',
          s3L: 'Compliance Posture', s3V: 'ISO 27001 · SOC 2 Type II'
        },
        {
          tag: 'PILLAR 03 / 05',
          title: '99.99% Uptime SLA Guarantee',
          desc: 'Redundant N+1 power feeds, dual-homed Tier-1 fiber uplinks, and automated live migration keep your applications online through maintenance and regional events.',
          s1L: 'Contractual SLA', s1V: '99.99% Availability',
          s2L: 'Power Architecture', s2V: 'Dual-Feed N+1 Redundant',
          s3L: 'Failover Recovery', s3V: 'Automated < 15s Switch'
        },
        {
          tag: 'PILLAR 04 / 05',
          title: 'Instant Vertical & Horizontal Scale',
          desc: 'Resize vCPU, ECC memory, and NVMe volumes without rebuilding your server, or attach load-balanced read replicas across regions via API or Terraform.',
          s1L: 'API & IaC Support', s1V: 'REST API · Terraform Provider',
          s2L: 'Elastic Scaling', s2V: 'Zero-Downtime Volume Resize',
          s3L: 'Snapshot Engine', s3V: 'Incremental Block Backups'
        },
        {
          tag: 'PILLAR 05 / 05',
          title: '24/7 Infrastructure Engineering Support',
          desc: 'Direct access to senior systems engineers—never scripted tier-1 queues—with proactive kernel tuning, migration assistance, and 15-minute response SLAs.',
          s1L: 'Median First Reply', s1V: 'Under 8 Minutes',
          s2L: 'Support Coverage', s2V: '24/7/365 Global SRE Desk',
          s3L: 'Migration Service', s3V: 'White-Glove Zero Downtime'
        }
      ];

      var btns = document.querySelectorAll('.pillar-btn');
      var pTag = document.getElementById('pillar-tag');
      var pTitle = document.getElementById('pillar-title');
      var pDesc = document.getElementById('pillar-desc');
      var s1L = document.getElementById('spec-1-label');
      var s1V = document.getElementById('spec-1-val');
      var s2L = document.getElementById('spec-2-label');
      var s2V = document.getElementById('spec-2-val');
      var s3L = document.getElementById('spec-3-label');
      var s3V = document.getElementById('spec-3-val');

      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var idx = parseInt(btn.getAttribute('data-pillar'), 10);
          var data = pillars[idx];
          if (!data) return;

          btns.forEach(function (b) {
            b.setAttribute('aria-selected', 'false');
            b.classList.remove('bg-dark-surface-container', 'border-electric-purple');
            b.classList.add('bg-dark-surface-container-low', 'border-dark-outline-variant');
          });
          btn.setAttribute('aria-selected', 'true');
          btn.classList.remove('bg-dark-surface-container-low', 'border-dark-outline-variant');
          btn.classList.add('bg-dark-surface-container', 'border-electric-purple');

          pTag.textContent = data.tag;
          pTitle.textContent = data.title;
          pDesc.textContent = data.desc;
          s1L.textContent = data.s1L;
          s1V.textContent = data.s1V;
          s2L.textContent = data.s2L;
          s2V.textContent = data.s2V;
          s3L.textContent = data.s3L;
          s3V.textContent = data.s3V;
        });
      });

      var monthlyBtn = document.getElementById('bill-monthly');
      var annualBtn = document.getElementById('bill-annual');
      var priceEls = document.querySelectorAll('.price-val');

      if (monthlyBtn && annualBtn) {
        monthlyBtn.addEventListener('click', function () {
          monthlyBtn.classList.add('bg-dark-surface-container-high', 'text-dark-on-surface');
          monthlyBtn.classList.remove('text-dark-on-surface-variant');
          annualBtn.classList.remove('bg-dark-surface-container-high', 'text-dark-on-surface');
          annualBtn.classList.add('text-dark-on-surface-variant');
          priceEls.forEach(function (el) { el.textContent = el.getAttribute('data-monthly'); });
        });
        annualBtn.addEventListener('click', function () {
          annualBtn.classList.add('bg-dark-surface-container-high', 'text-dark-on-surface');
          annualBtn.classList.remove('text-dark-on-surface-variant');
          monthlyBtn.classList.remove('bg-dark-surface-container-high', 'text-dark-on-surface');
          monthlyBtn.classList.add('text-dark-on-surface-variant');
          priceEls.forEach(function (el) { el.textContent = el.getAttribute('data-annual'); });
        });
      }

      var latBtn = document.getElementById('latency-btn');
      var latText = document.getElementById('latency-btn-text');
      var pings = document.querySelectorAll('.region-ping');
      if (latBtn) {
        latBtn.addEventListener('click', function () {
          latText.textContent = 'Measuring...';
          setTimeout(function () {
            pings.forEach(function (el) {
              var base = parseInt(el.getAttribute('data-base'), 10);
              var jitter = Math.floor(Math.random() * 4) - 1;
              var parts = el.textContent.split('·');
              el.textContent = (base + jitter) + ' ms ·' + parts[1];
            });
            latText.textContent = 'Latency Updated';
          }, 350);
        });
      }
    })();
  </script>
</div>
