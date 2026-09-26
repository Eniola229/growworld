<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrowWorld — Social Media Growth, Delivered</title>
    <meta name="description" content="GrowWorld helps creators and brands grow real audiences on Instagram, TikTok, YouTube, Twitter and more. Fast, reliable, built for scale." />
    <meta name="keyword" content="social media growth, buy followers, Instagram growth, TikTok followers, Facebook likes, Twitter engagement, social media marketing" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/B.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Manrope:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --gw-bg:        #F5F7FF;
            --gw-bg-2:      #EEF1FA;
            --gw-surface:   #FFFFFF;
            --gw-accent:    #2563EB;
            --gw-electric:  #3B82F6;
            --gw-gold:      #D97706;
            --gw-ink:       #0F172A;
            --gw-ink-2:     #1E293B;
            --gw-muted:     #64748B;
            --gw-soft:      #94A3B8;
            --gw-line:      rgba(37, 99, 235, 0.14);
            --gw-line-2:    rgba(37, 99, 235, 0.22);
            --gw-shadow:    0 2px 20px rgba(15, 23, 42, 0.07);
            --gw-shadow-lg: 0 8px 40px rgba(15, 23, 42, 0.12);
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Manrope', sans-serif; background: var(--gw-bg); color: var(--gw-ink); overflow-x: hidden; }

        body::before {
            content: ''; position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='1'/%3E%3C/svg%3E");
            opacity: 0.018; pointer-events: none; z-index: 9999;
        }

        /* HEADER */
        header.gw-header {
            position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
            padding: 1.3rem 3rem; display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid transparent; transition: all 0.4s;
        }
        header.gw-header.gw-scrolled {
            background: rgba(245, 247, 255, 0.94); backdrop-filter: blur(16px);
            border-color: var(--gw-line); box-shadow: var(--gw-shadow);
        }
        .gw-brand { font-family: 'Anton', sans-serif; font-size: 1.7rem; letter-spacing: 1px; color: var(--gw-ink); text-decoration: none; text-transform: uppercase; }
        .gw-brand em { font-style: normal; color: var(--gw-accent); }
        .gw-nav { display: flex; gap: 2.4rem; list-style: none; }
        .gw-nav a { color: var(--gw-muted); text-decoration: none; font-size: 0.82rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; transition: color 0.3s; }
        .gw-nav a:hover { color: var(--gw-ink); }
        .gw-header-actions { display: flex; gap: 1rem; align-items: center; }
        .gw-btn { font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; padding: 0.7rem 1.7rem; border-radius: 8px; text-decoration: none; border: none; display: inline-block; transition: all 0.3s; cursor: pointer; }
        .gw-btn-outline { color: var(--gw-muted); background: transparent; border: 1px solid rgba(100,116,139,0.3); }
        .gw-btn-outline:hover { color: var(--gw-ink); border-color: var(--gw-ink); }
        .gw-btn-fill { background: var(--gw-accent); color: #fff; box-shadow: 0 4px 18px rgba(37,99,235,0.28); }
        .gw-btn-fill:hover { background: var(--gw-electric); box-shadow: 0 6px 28px rgba(59,130,246,0.38); transform: translateY(-2px); }
        .gw-btn-lg { padding: 1rem 2.4rem; font-size: 0.88rem; }

        /* HERO — centered, single column, no side panel */
        .gw-hero { padding: 11rem 3rem 5rem; text-align: center; position: relative; overflow: hidden; }
        .gw-hero::after {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(circle, rgba(37,99,235,0.1) 1px, transparent 1px);
            background-size: 34px 34px; pointer-events: none;
            mask-image: radial-gradient(ellipse 60% 60% at 50% 20%, black 30%, transparent 100%);
        }
        .gw-glow-a { position: absolute; width: 900px; height: 500px; background: radial-gradient(ellipse, rgba(37,99,235,0.1) 0%, transparent 70%); top: -160px; left: 50%; transform: translateX(-50%); pointer-events: none; }

        .gw-kicker {
            position: relative; font-family: 'Space Mono', monospace; font-size: 0.72rem; color: var(--gw-accent);
            letter-spacing: 2.5px; text-transform: uppercase; margin-bottom: 1.6rem;
            display: inline-flex; align-items: center; gap: 0.7rem; padding: 0.5rem 1.1rem;
            border: 1px solid var(--gw-line-2); border-radius: 30px; background: var(--gw-surface);
            opacity: 0; animation: gwRise 0.8s ease forwards 0.3s;
        }
        .gw-kicker i { color: #059669; font-size: 0.55rem; }

        .gw-hero h1 {
            position: relative; font-family: 'Anton', sans-serif; font-size: clamp(3rem, 7vw, 6.2rem);
            line-height: 1.02; letter-spacing: -0.5px; color: var(--gw-ink); text-transform: uppercase;
            max-width: 950px; margin: 0 auto;
            opacity: 0; animation: gwRise 1s ease forwards 0.5s;
        }
        .gw-hero h1 .pop { color: var(--gw-accent); }

        .gw-hero p.gw-sub {
            position: relative; color: var(--gw-muted); font-size: 1.08rem; line-height: 1.75; font-weight: 500;
            margin: 1.6rem auto 0; max-width: 560px;
            opacity: 0; animation: gwRise 1s ease forwards 0.7s;
        }
        .gw-hero-actions {
            position: relative; display: flex; gap: 1rem; align-items: center; justify-content: center;
            margin-top: 2.2rem; opacity: 0; animation: gwRise 1s ease forwards 0.9s;
        }

        .gw-chip-stats {
            position: relative; display: flex; justify-content: center; gap: 3rem; flex-wrap: wrap;
            margin-top: 3.5rem; padding-top: 2.5rem; border-top: 1px solid var(--gw-line-2);
            max-width: 800px; margin-left: auto; margin-right: auto;
            opacity: 0; animation: gwRise 1s ease forwards 1.05s;
        }
        .gw-chip-stat { text-align: center; }
        .gw-chip-stat .n { font-family: 'Anton', sans-serif; font-size: 2.2rem; color: var(--gw-ink); line-height: 1; }
        .gw-chip-stat .n em { font-style: normal; color: var(--gw-accent); }
        .gw-chip-stat .l { font-family: 'Space Mono', monospace; font-size: 0.62rem; letter-spacing: 1.4px; text-transform: uppercase; color: var(--gw-soft); margin-top: 0.4rem; }

        @keyframes gwRise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }

        /* GROWTH VISUAL — a live-looking bar chart instead of a scrolling card panel */
        .gw-growth-section { padding: 4rem 3rem 5.5rem; max-width: 1100px; margin: 0 auto; }
        .gw-growth-card { background: var(--gw-surface); border: 1px solid var(--gw-line-2); border-radius: 16px; padding: 2rem 2.2rem 1.4rem; box-shadow: var(--gw-shadow-lg); position: relative; overflow: hidden; }
        .gw-growth-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.6rem; flex-wrap: wrap; gap: 1rem; }
        .gw-growth-head h3 { font-size: 1rem; font-weight: 800; color: var(--gw-ink); }
        .gw-growth-live { display: flex; align-items: center; gap: 0.5rem; font-family: 'Space Mono', monospace; font-size: 0.65rem; letter-spacing: 1.2px; text-transform: uppercase; color: #059669; }
        .gw-growth-live .d { width: 6px; height: 6px; background: #059669; border-radius: 50%; animation: gwBlink 1.2s ease-in-out infinite; }
        @keyframes gwBlink { 0%,100% { opacity: 1; } 50% { opacity: 0.3; } }
        .gw-bars { display: flex; align-items: flex-end; gap: 0.7rem; height: 180px; padding: 0 0.2rem; }
        .gw-bar { flex: 1; background: linear-gradient(to top, var(--gw-accent), var(--gw-electric)); border-radius: 6px 6px 0 0; position: relative; animation: gwGrowUp 1.4s ease forwards; transform-origin: bottom; }
        @keyframes gwGrowUp { from { transform: scaleY(0); } to { transform: scaleY(1); } }
        .gw-bar-labels { display: flex; gap: 0.7rem; margin-top: 0.7rem; padding: 0 0.2rem; }
        .gw-bar-labels span { flex: 1; text-align: center; font-family: 'Space Mono', monospace; font-size: 0.6rem; color: var(--gw-soft); text-transform: uppercase; }
        .gw-growth-ticker { margin-top: 1.6rem; border-top: 1px solid var(--gw-line-2); padding-top: 1.1rem; display: flex; align-items: center; gap: 0.7rem; }
        .gw-growth-ticker .ic { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0; }
        .gw-growth-ticker p { font-size: 0.82rem; color: var(--gw-muted); flex: 1; }
        .gw-growth-ticker p strong { color: var(--gw-ink); }
        .gw-growth-ticker p .hl { color: #059669; font-weight: 700; }

        /* PLATFORM MARQUEE — horizontal scrolling capsules instead of a grid */
        .gw-platforms { padding: 1rem 0 5.5rem; }
        .gw-platforms-head { max-width: 1100px; margin: 0 auto 2.4rem; padding: 0 3rem; text-align: center; }
        .gw-platforms-head h2 { font-family: 'Anton', sans-serif; font-size: clamp(2rem, 4.4vw, 3.2rem); color: var(--gw-ink); text-transform: uppercase; }
        .gw-platforms-head p { color: var(--gw-muted); font-size: 0.9rem; margin-top: 0.6rem; }
        .gw-marquee-row { overflow: hidden; border-top: 1px solid var(--gw-line-2); border-bottom: 1px solid var(--gw-line-2); padding: 1.4rem 0; background: var(--gw-surface); }
        .gw-marquee-row.rev .gw-marquee-track { animation-direction: reverse; }
        .gw-marquee-track { display: flex; width: max-content; gap: 1rem; animation: gwMarquee 34s linear infinite; }
        @keyframes gwMarquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .gw-cap { display: flex; align-items: center; gap: 0.6rem; padding: 0.7rem 1.3rem; border: 1px solid var(--gw-line-2); border-radius: 30px; background: var(--gw-bg); white-space: nowrap; }
        .gw-cap i { color: var(--gw-accent); font-size: 1rem; }
        .gw-cap span { font-family: 'Space Mono', monospace; font-size: 0.72rem; letter-spacing: 0.5px; color: var(--gw-ink); font-weight: 700; }

        /* WHY US — alternating numbered list, not a card grid */
        .gw-why { padding: 5.5rem 3rem; background: var(--gw-surface); border-top: 1px solid var(--gw-line-2); border-bottom: 1px solid var(--gw-line-2); }
        .gw-why-inner { max-width: 950px; margin: 0 auto; }
        .gw-eyebrow { font-family: 'Space Mono', monospace; font-size: 0.68rem; letter-spacing: 3px; text-transform: uppercase; color: var(--gw-accent); margin-bottom: 3rem; text-align: center; }
        .gw-why-row { display: grid; grid-template-columns: 90px 1fr; gap: 1.8rem; align-items: start; padding: 2rem 0; border-bottom: 1px solid var(--gw-line-2); }
        .gw-why-row:first-of-type { padding-top: 0; }
        .gw-why-row:last-of-type { border-bottom: none; }
        .gw-why-row .num { font-family: 'Anton', sans-serif; font-size: 2.6rem; color: var(--gw-line-2); line-height: 1; }
        .gw-why-row .body { display: flex; gap: 1.4rem; align-items: flex-start; }
        .gw-why-row .body i { font-size: 1.3rem; color: var(--gw-accent); margin-top: 0.2rem; flex-shrink: 0; width: 28px; }
        .gw-why-row h3 { font-size: 1.1rem; font-weight: 800; color: var(--gw-ink); margin-bottom: 0.4rem; }
        .gw-why-row p { color: var(--gw-muted); font-size: 0.9rem; line-height: 1.65; font-weight: 500; max-width: 560px; }

        /* BUILDER SECTION — stacked, tabbed, not a 2-col grid */
        .gw-builder { padding: 5.5rem 3rem; background: var(--gw-ink); position: relative; overflow: hidden; }
        .gw-builder-glow { position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 900px; height: 500px; background: radial-gradient(ellipse, rgba(37,99,235,0.16) 0%, transparent 70%); pointer-events: none; }
        .gw-builder-inner { max-width: 950px; margin: 0 auto; position: relative; z-index: 1; text-align: center; }
        .gw-builder-inner > .gw-eyebrow { color: #60A5FA; }
        .gw-builder-inner h2 { font-family: 'Anton', sans-serif; font-size: clamp(2.2rem, 5vw, 3.6rem); color: #fff; text-transform: uppercase; margin-bottom: 1rem; line-height: 1.05; }
        .gw-builder-inner > p.lead { color: #94A3B8; font-size: 0.95rem; max-width: 560px; margin: 0 auto 3rem; line-height: 1.7; }
        .gw-tab-nav { display: inline-flex; gap: 0.4rem; padding: 0.35rem; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; margin-bottom: 2.2rem; }
        .gw-tab-btn { font-family: 'Manrope', sans-serif; font-weight: 700; font-size: 0.8rem; padding: 0.6rem 1.4rem; border-radius: 8px; border: none; background: transparent; color: #94A3B8; cursor: pointer; transition: all 0.25s; }
        .gw-tab-btn.active { background: var(--gw-accent); color: #fff; }
        .gw-tab-panel { display: none; text-align: left; background: #0F172A; border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: clamp(1.6rem, 4vw, 2.8rem); }
        .gw-tab-panel.active { display: block; }
        .gw-tab-panel h3 { color: #fff; font-size: 1.3rem; font-weight: 800; margin-bottom: 0.8rem; }
        .gw-tab-panel p.desc { color: #94A3B8; font-size: 0.9rem; line-height: 1.7; margin-bottom: 1.6rem; max-width: 620px; }
        .gw-check-row { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.65rem; }
        .gw-check-row i { width: 18px; height: 18px; min-width: 18px; background: rgba(5,150,105,0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #10B981; font-size: 0.5rem; }
        .gw-check-row span { color: #94A3B8; font-size: 0.83rem; }
        .gw-code-block { background: #020617; border: 1px solid rgba(139,92,246,0.2); border-radius: 8px; padding: 1rem 1.15rem; margin: 1.6rem 0; font-family: 'Space Mono', monospace; font-size: 0.72rem; line-height: 1.8; overflow-x: auto; }
        .gw-tab-actions { display: flex; gap: 0.7rem; flex-wrap: wrap; margin-top: 1.8rem; }

        /* CTA */
        .gw-cta { padding: 7.5rem 3rem; text-align: center; position: relative; overflow: hidden; background: var(--gw-bg-2); border-top: 1px solid var(--gw-line-2); }
        .gw-cta h2 { font-family: 'Anton', sans-serif; font-size: clamp(2.6rem, 6vw, 4.6rem); line-height: 1.02; margin-bottom: 1.4rem; color: var(--gw-ink); text-transform: uppercase; }
        .gw-cta h2 .pop { color: var(--gw-accent); }
        .gw-cta p { color: var(--gw-muted); font-size: 1rem; max-width: 440px; margin: 0 auto 2.4rem; line-height: 1.7; }

        /* FOOTER */
        .gw-footer { background: var(--gw-ink-2); border-top: 1px solid rgba(255,255,255,0.07); padding: 3.6rem 3rem 2rem; }
        .gw-footer-grid { max-width: 1400px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3.6rem; padding-bottom: 2.6rem; border-bottom: 1px solid rgba(255,255,255,0.07); }
        .gw-footer-brand span { font-family: 'Anton', sans-serif; font-size: 1.8rem; letter-spacing: 1px; margin-bottom: 0.9rem; display: block; color: #fff; text-transform: uppercase; }
        .gw-footer-brand em { font-style: normal; color: var(--gw-electric); }
        .gw-footer-brand p { color: #64748B; font-size: 0.87rem; line-height: 1.65; max-width: 280px; margin-bottom: 1.4rem; }
        .gw-social-row { display: flex; gap: 0.55rem; }
        .gw-social-btn { width: 36px; height: 36px; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #64748B; text-decoration: none; font-size: 0.88rem; transition: all 0.3s; }
        .gw-social-btn:hover { border-color: var(--gw-electric); color: var(--gw-electric); }
        .gw-footer-col h4 { font-size: 0.68rem; letter-spacing: 2.4px; text-transform: uppercase; color: #fff; margin-bottom: 1.4rem; font-weight: 800; }
        .gw-footer-col ul { list-style: none; }
        .gw-footer-col li { margin-bottom: 0.75rem; }
        .gw-footer-col a { color: #64748B; text-decoration: none; font-size: 0.87rem; transition: color 0.3s; }
        .gw-footer-col a:hover { color: #fff; }
        .gw-footer-col .gw-contact { color: #64748B; font-size: 0.84rem; display: flex; align-items: flex-start; gap: 0.55rem; margin-bottom: 0.75rem; }
        .gw-footer-col .gw-contact i { color: var(--gw-electric); margin-top: 2px; flex-shrink: 0; }
        .gw-footer-bottom { max-width: 1400px; margin: 1.8rem auto 0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
        .gw-footer-bottom p { color: #475569; font-size: 0.77rem; font-family: 'Space Mono', monospace; }

        .gw-reveal { opacity: 0; transform: translateY(22px); transition: opacity 0.7s ease, transform 0.7s ease; }
        .gw-reveal.gw-in { opacity: 1; transform: translateY(0); }

        @media (max-width: 900px) {
            header.gw-header { padding: 1.1rem 1.5rem; }
            .gw-nav { display: none; }
            .gw-hero { padding: 7.5rem 1.5rem 3.5rem; }
            .gw-chip-stats { gap: 1.8rem; }
            .gw-growth-section { padding: 3rem 1.5rem 4rem; }
            .gw-bars { height: 130px; }
            .gw-platforms-head { padding: 0 1.5rem; }
            .gw-why { padding: 3.6rem 1.5rem; }
            .gw-why-row { grid-template-columns: 50px 1fr; gap: 1rem; }
            .gw-why-row .num { font-size: 1.8rem; }
            .gw-why-row .body { flex-direction: column; gap: 0.6rem; }
            .gw-builder { padding: 3.6rem 1.5rem; }
            .gw-cta { padding: 4.6rem 1.5rem; }
            .gw-footer { padding: 2.6rem 1.5rem 1.8rem; }
            .gw-footer-grid { grid-template-columns: 1fr 1fr; gap: 1.8rem; }
            .gw-footer-bottom { flex-direction: column; align-items: flex-start; }
        }
        @media (max-width: 500px) {
            .gw-footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <header class="gw-header" id="gwHeader">
        <a href="#" class="gw-brand">Grow<em>World</em></a>
        <ul class="gw-nav">
            <li><a href="#gw-why">Why Us</a></li>
            <li><a href="#gw-platforms">Platforms</a></li>
            <li><a href="{{ route('api.docs') }}">Developers</a></li>
            <li><a href="#gw-contact">Contact</a></li>
        </ul>
        <div class="gw-header-actions">
            <a href="/login" class="gw-btn gw-btn-outline">Sign In</a>
            <a href="/register" class="gw-btn gw-btn-fill">Get Started</a>
        </div>
    </header>

    <section class="gw-hero">
        <div class="gw-glow-a"></div>
        <div class="gw-kicker"><i class="fas fa-circle"></i> Trusted by 42,000+ creators</div>
        <h1>Build A Bigger <span class="pop">Reach</span>, Without The Guesswork</h1>
        <p class="gw-sub">GrowWorld helps creators and brands grow Instagram, TikTok, YouTube and more with real, lasting engagement — fast turnaround, transparent pricing, and a team that actually answers.</p>
        <div class="gw-hero-actions">
            <a href="/register" class="gw-btn gw-btn-fill gw-btn-lg">Launch Your Growth</a>
            <a href="#gw-why" class="gw-btn gw-btn-outline gw-btn-lg">Explore Plans</a>
        </div>

        <div class="gw-chip-stats">
            <div class="gw-chip-stat"><div class="n">42K<em>+</em></div><div class="l">Creators Served</div></div>
            <div class="gw-chip-stat"><div class="n">8M<em>+</em></div><div class="l">Deliveries Done</div></div>
            <div class="gw-chip-stat"><div class="n">99.8<em>%</em></div><div class="l">Completion Rate</div></div>
            <div class="gw-chip-stat"><div class="n">&lt;220<em>ms</em></div><div class="l">Avg API Response</div></div>
        </div>
    </section>

    <section class="gw-growth-section">
        <div class="gw-growth-card gw-reveal">
            <div class="gw-growth-head">
                <h3>Deliveries this week</h3>
                <div class="gw-growth-live"><div class="d"></div> Live</div>
            </div>
            <div class="gw-bars" id="gwBars"></div>
            <div class="gw-bar-labels">
                <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
            </div>
            <div class="gw-growth-ticker">
                <div class="ic" id="gwTickerIcon" style="background:#E1306C18;border:1px solid #E1306C30;"><i class="fab fa-instagram" style="color:#E1306C"></i></div>
                <p id="gwTickerText"><strong>Tolani A.</strong> just received <span class="hl">+1,000 followers</span></p>
            </div>
        </div>
    </section>

    <section id="gw-platforms" class="gw-platforms">
        <div class="gw-platforms-head gw-reveal">
            <h2>Every Network, One Dashboard</h2>
            <p>Sixteen platforms, zero switching between tools.</p>
        </div>
        <div class="gw-marquee-row">
            <div class="gw-marquee-track" id="gwMarqueeA"></div>
        </div>
        <div class="gw-marquee-row rev">
            <div class="gw-marquee-track" id="gwMarqueeB"></div>
        </div>
    </section>

    <section id="gw-why" class="gw-why">
        <div class="gw-why-inner">
            <div class="gw-eyebrow gw-reveal">What Sets Us Apart</div>

            <div class="gw-why-row gw-reveal">
                <div class="num">01</div>
                <div class="body"><i class="fas fa-bolt"></i><div><h3>Starts Fast</h3><p>Most orders begin processing within minutes — an automated queue means no manual waiting on our end.</p></div></div>
            </div>
            <div class="gw-why-row gw-reveal">
                <div class="num">02</div>
                <div class="body"><i class="fas fa-user-shield"></i><div><h3>No Password Needed</h3><p>We never ask for your login credentials. Every delivery method stays within each platform's own rules.</p></div></div>
            </div>
            <div class="gw-why-row gw-reveal">
                <div class="num">03</div>
                <div class="body"><i class="fas fa-fingerprint"></i><div><h3>Genuine Engagement</h3><p>Real profiles, not throwaway bots — engagement that's built to actually hold and actually count.</p></div></div>
            </div>
            <div class="gw-why-row gw-reveal">
                <div class="num">04</div>
                <div class="body"><i class="fas fa-comments"></i><div><h3>Humans On Call</h3><p>Real replies from real people, any hour. No bouncing between bots to reach someone useful.</p></div></div>
            </div>
            <div class="gw-why-row gw-reveal">
                <div class="num">05</div>
                <div class="body"><i class="fas fa-percentage"></i><div><h3>Fair, Scalable Pricing</h3><p>Bulk discounts that actually scale with you, so growth never outpaces your budget.</p></div></div>
            </div>
            <div class="gw-why-row gw-reveal">
                <div class="num">06</div>
                <div class="body"><i class="fas fa-rotate-left"></i><div><h3>Backed By A Guarantee</h3><p>If a delivery falls short, we fix it or refund it. Simple policy, no runaround.</p></div></div>
            </div>
        </div>
    </section>

    <section class="gw-builder">
        <div class="gw-builder-glow"></div>
        <div class="gw-builder-inner">
            <div class="gw-eyebrow gw-reveal">For Partners &amp; Developers</div>
            <h2 class="gw-reveal">Extend GrowWorld</h2>
            <p class="lead gw-reveal">Launch your own reseller storefront or wire GrowWorld straight into your product with our API — your brand, our infrastructure.</p>

            <div class="gw-tab-nav gw-reveal">
                <button class="gw-tab-btn active" onclick="gwSwitchTab('reseller')">Reseller Storefront</button>
                <button class="gw-tab-btn" onclick="gwSwitchTab('api')">Developer API</button>
            </div>

            <div class="gw-tab-panel active gw-reveal" id="gw-tab-reseller">
                <h3>Run It As Your Own</h3>
                <p class="desc">White-label our catalog under your brand. Set your own prices, own your customer base, and keep every bit of margin — no setup cost, just fund your balance.</p>
                <div class="gw-check-row"><i class="fas fa-check"></i><span>Set your own pricing on every service</span></div>
                <div class="gw-check-row"><i class="fas fa-check"></i><span>Full customer &amp; order management</span></div>
                <div class="gw-check-row"><i class="fas fa-check"></i><span>Orders fulfilled automatically</span></div>
                <div class="gw-check-row"><i class="fas fa-check"></i><span>450+ services across every network</span></div>
                <div class="gw-tab-actions">
                    <a href="/register" class="gw-btn gw-btn-fill">Become A Reseller &nbsp;<i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="gw-tab-panel gw-reveal" id="gw-tab-api">
                <h3>Wire It Into Your App</h3>
                <p class="desc">Plug GrowWorld into your own bot, panel, or product with a clean REST API. Grab a key and you're placing orders within minutes.</p>
                <div class="gw-code-block">
                    <div style="color:#475569;margin-bottom:0.3rem;">// Fetch the service catalog</div>
                    <div><span style="color:#8B5CF6;">POST</span> <span style="color:#60A5FA;">{{ url('/api/v2') }}</span></div>
                    <div style="margin-top:0.5rem;"><span style="color:#94A3B8;">action</span> <span style="color:#475569;">=</span> <span style="color:#10B981;">"services"</span></div>
                    <div><span style="color:#94A3B8;">key</span> <span style="color:#475569;">=</span> <span style="color:#10B981;">"gwk_xxxxxxxxxxxx"</span></div>
                </div>
                <div class="gw-tab-actions">
                    <a href="{{ route('api.docs') }}" class="gw-btn" style="background:rgba(139,92,246,0.15);color:#A78BFA;border:1px solid rgba(139,92,246,0.3);"><i class="fas fa-book"></i>&nbsp; Read Docs</a>
                    <a href="/register" class="gw-btn gw-btn-fill">Get A Key &nbsp;<i class="fas fa-key"></i></a>
                    <a href="{{ route('api.test') }}" class="gw-btn" style="background:rgba(139,92,246,0.15);color:#A78BFA;border:1px solid rgba(139,92,246,0.3);"><i class="fas fa-flask"></i>&nbsp; Try It Live</a>
                </div>
            </div>
        </div>
    </section>

    <section class="gw-cta">
        <h2 class="gw-reveal">Ready To <span class="pop">Grow?</span></h2>
        <p class="gw-reveal">Join 42,000+ creators and brands already scaling their presence with GrowWorld.</p>
        <a href="/register" class="gw-btn gw-btn-fill gw-btn-lg gw-reveal">Create Free Account</a>
    </section>

    <footer class="gw-footer" id="gw-contact">
        <div class="gw-footer-grid">
            <div class="gw-footer-brand">
                <span>Grow<em>World</em></span>
                <p>Real growth for creators and brands worldwide — fast, safe, and built to last.</p>
                <div class="gw-social-row">
                    <a href="#" target="_blank" class="gw-social-btn"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" target="_blank" class="gw-social-btn"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="gw-social-btn"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="gw-social-btn"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="gw-footer-col">
                <h4>Explore</h4>
                <ul>
                    <li><a href="/login">Sign In</a></li>
                    <li><a href="/register">Create Account</a></li>
                    <li><a href="#gw-why">Why Us</a></li>
                    <li><a href="#gw-platforms">Platforms</a></li>
                </ul>
            </div>
            <div class="gw-footer-col">
                <h4>Policies</h4>
                <ul>
                    <li><a href="/faq">FAQ</a></li>
                    <li><a href="/terms-of-use">Terms of Use</a></li>
                    <li><a href="/refund-policy">Refund Policy</a></li>
                </ul>
            </div>
            <div class="gw-footer-col">
                <h4>Reach Us</h4>
                <div class="gw-contact"><i class="fas fa-envelope"></i> hello@growworld.co</div>
            </div>
        </div>
        <div class="gw-footer-bottom">
            <p>© 2025 GrowWorld. All rights reserved.</p>
            <p>GrowWorld is operated independently.</p>
        </div>
    </footer>

    <script>
    // GROWTH BARS
    const gwBarsEl = document.getElementById('gwBars');
    const gwBarValues = [58, 72, 65, 88, 76, 94, 100];
    gwBarsEl.innerHTML = gwBarValues.map((v, i) => `<div class="gw-bar" style="height:${v}%;animation-delay:${i * 0.08}s"></div>`).join('');

    // GROWTH TICKER TEXT ROTATION
    const gwTickerEvents = [
        { icon: 'fab fa-instagram', color: '#E1306C', text: '<strong>Tolani A.</strong> just received <span class="hl">+1,000 followers</span>' },
        { icon: 'fab fa-tiktok', color: '#111827', text: '<strong>Sofia R.</strong> gained <span class="hl">+5,000 likes</span> on a video' },
        { icon: 'fab fa-youtube', color: '#FF0000', text: '<strong>KwameBuilds</strong> hit <span class="hl">+2,000 subscribers</span>' },
        { icon: 'fab fa-whatsapp', color: '#25D366', text: '<strong>Emeka B.</strong> added <span class="hl">+500 group members</span>' },
        { icon: 'fab fa-twitter', color: '#1DA1F2', text: '<strong>Ryan B.</strong> got <span class="hl">+800 followers</span>' },
        { icon: 'fab fa-spotify', color: '#1DB954', text: '<strong>Luca F.</strong> picked up <span class="hl">+10,000 streams</span>' },
    ];
    let gwTickerIndex = 0;
    const gwTickerIcon = document.getElementById('gwTickerIcon');
    const gwTickerText = document.getElementById('gwTickerText');
    setInterval(() => {
        gwTickerIndex = (gwTickerIndex + 1) % gwTickerEvents.length;
        const e = gwTickerEvents[gwTickerIndex];
        gwTickerIcon.style.background = e.color + '18';
        gwTickerIcon.style.border = '1px solid ' + e.color + '30';
        gwTickerIcon.innerHTML = `<i class="${e.icon}" style="color:${e.color}"></i>`;
        gwTickerText.innerHTML = e.text;
    }, 3200);

    // PLATFORM MARQUEE
    const gwPlatformsA = [
        ['fa-instagram','Instagram'], ['fa-tiktok','TikTok'], ['fa-youtube','YouTube'], ['fa-facebook','Facebook'],
        ['fa-twitter','Twitter / X'], ['fa-spotify','Spotify'], ['fa-telegram','Telegram'], ['fa-soundcloud','SoundCloud'],
    ];
    const gwPlatformsB = [
        ['fa-linkedin','LinkedIn'], ['fa-pinterest','Pinterest'], ['fa-snapchat','Snapchat'], ['fa-twitch','Twitch'],
        ['fa-discord','Discord'], ['fa-reddit','Reddit'], ['fa-whatsapp','WhatsApp'],
    ];
    function gwBuildMarquee(list) {
        const caps = list.map(([icon, name]) => `<div class="gw-cap"><i class="fab ${icon}"></i><span>${name}</span></div>`).join('');
        return caps + caps;
    }
    document.getElementById('gwMarqueeA').innerHTML = gwBuildMarquee(gwPlatformsA);
    document.getElementById('gwMarqueeB').innerHTML = gwBuildMarquee(gwPlatformsB);

    // TABS
    function gwSwitchTab(name) {
        document.querySelectorAll('.gw-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.gw-tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelector(`.gw-tab-btn[onclick="gwSwitchTab('${name}')"]`).classList.add('active');
        document.getElementById(`gw-tab-${name}`).classList.add('active');
    }

    // HEADER SCROLL STATE
    const gwHeader = document.getElementById('gwHeader');
    window.addEventListener('scroll', () => { gwHeader.classList.toggle('gw-scrolled', window.scrollY > 60); });

    // REVEAL ON SCROLL
    const gwReveals = document.querySelectorAll('.gw-reveal');
    const gwObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => entry.target.classList.add('gw-in'), i * 80);
                gwObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    gwReveals.forEach(el => gwObserver.observe(el));

    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });
    </script>
</body>
</html>