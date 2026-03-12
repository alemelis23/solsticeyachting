<?php
/**
 * Template Name: Home Page
 */
get_header();
?>

<!-- ============================================================
     LUXURY HOME PAGE — Solstice Yachting
     Font e stili inline: non modificano lo style.css globale.
     Le altre pagine rimangono invariate.
     ============================================================ -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">

<style>
/* ── Variabili luxury — scope solo home ── */
.lux-home {
  --gold:       #b8975a;
  --gold-light: #d4b483;
  --navy:       #08111f;
  --navy-mid:   #0d1e33;
  --cream:      #faf8f4;
  --border:     rgba(184,151,90,0.22);
  font-family: 'Jost', sans-serif;
  color: #1e293b;
}

/* reset per conflitti con style.css globale */
.lux-home *, .lux-home *::before, .lux-home *::after {
  box-sizing: border-box;
}
.lux-home a { text-decoration: none; }
.lux-home img { display: block; max-width: 100%; }

/* ── HERO ── */
.lux-hero {
  position: relative;
  height: 100vh;
  min-height: 680px;
  display: flex;
  align-items: flex-end;
  padding-bottom: 6.5rem;
  overflow: hidden;
}
.lux-hero-bg {
  position: absolute;
  inset: 0;
  background:
    linear-gradient(to bottom,
      rgba(8,17,31,.2) 0%,
      rgba(8,17,31,.05) 35%,
      rgba(8,17,31,.72) 80%,
      rgba(8,17,31,.95) 100%),
    url('https://images.unsplash.com/photo-1523496922380-91d5afba98a3?w=1920&q=90') center/cover no-repeat;
  transform: scale(1.06);
  animation: lux-zoom 22s ease-in-out infinite alternate;
}
@keyframes lux-zoom {
  from { transform: scale(1.06); }
  to   { transform: scale(1.13); }
}
.lux-hero-content {
  position: relative;
  z-index: 2;
  padding: 0 5rem;
  max-width: 980px;
  color: white;
}
.lux-eyebrow {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.8rem;
  opacity: 0;
  animation: lux-fadeup .9s ease .4s forwards;
}
.lux-eyebrow::before {
  content:''; display:block;
  width: 34px; height: 1px;
  background: var(--gold);
  flex-shrink: 0;
}
.lux-eyebrow span {
  font-size: .6rem;
  letter-spacing: .3em;
  text-transform: uppercase;
  color: var(--gold);
  font-weight: 400;
}
.lux-hero h1 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(3.4rem, 7vw, 6.5rem);
  font-weight: 300;
  line-height: 1.04;
  color: white;
  margin-bottom: 1.8rem;
  opacity: 0;
  animation: lux-fadeup .9s ease .6s forwards;
}
.lux-hero h1 em {
  font-style: italic;
  color: var(--gold-light);
}
.lux-hero-sub {
  font-size: .83rem;
  font-weight: 300;
  letter-spacing: .05em;
  color: rgba(255,255,255,.58);
  line-height: 1.9;
  max-width: 540px;
  margin-bottom: 2.8rem;
  opacity: 0;
  animation: lux-fadeup .9s ease .8s forwards;
}
.lux-hero-btns {
  display: flex;
  gap: 1.2rem;
  align-items: center;
  flex-wrap: wrap;
  opacity: 0;
  animation: lux-fadeup .9s ease 1s forwards;
}
.lux-btn-gold {
  display: inline-flex;
  align-items: center;
  gap: .7rem;
  padding: .95rem 2.4rem;
  background: var(--gold);
  color: var(--navy);
  font-family: 'Jost', sans-serif;
  font-size: .65rem;
  font-weight: 500;
  letter-spacing: .22em;
  text-transform: uppercase;
  transition: background .3s, transform .3s;
}
.lux-btn-gold:hover { background: var(--gold-light); transform: translateY(-2px); color: var(--navy); }
.lux-btn-ghost {
  display: inline-flex;
  align-items: center;
  gap: .6rem;
  font-family: 'Jost', sans-serif;
  font-size: .65rem;
  font-weight: 300;
  letter-spacing: .2em;
  text-transform: uppercase;
  color: rgba(255,255,255,.6);
  border: 1px solid rgba(255,255,255,.25);
  padding: .95rem 2rem;
  transition: color .3s, border-color .3s;
}
.lux-btn-ghost:hover { color: var(--gold-light); border-color: rgba(184,151,90,.5); }

/* Scroll line */
.lux-scroll-ind {
  position: absolute;
  bottom: 2.5rem; right: 5rem;
  z-index: 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: .6rem;
  opacity: 0;
  animation: lux-fadein 1s ease 1.5s forwards;
}
.lux-scroll-ind span {
  font-family: 'Jost', sans-serif;
  font-size: .55rem;
  letter-spacing: .3em;
  text-transform: uppercase;
  color: rgba(255,255,255,.3);
  writing-mode: vertical-rl;
}
.lux-scroll-line {
  width: 1px; height: 55px;
  background: linear-gradient(to bottom, var(--gold), transparent);
  animation: lux-pulse 2.2s ease-in-out infinite;
}
@keyframes lux-pulse {
  0%,100% { opacity:.3; } 50% { opacity:1; }
}

/* Stats bar */
.lux-stats-bar {
  position: absolute;
  bottom: 0; left: 0; right: 0;
  z-index: 3;
  background: rgba(8,17,31,.9);
  backdrop-filter: blur(14px);
  border-top: 1px solid var(--border);
  display: flex;
  padding: 1.4rem 5rem;
  opacity: 0;
  animation: lux-fadein .8s ease 1.3s forwards;
}
.lux-stat {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: .2rem;
  padding-right: 2.5rem;
  border-right: 1px solid var(--border);
}
.lux-stat:last-child { border-right: none; padding-left: 2.5rem; padding-right: 0; }
.lux-stat:not(:first-child) { padding-left: 2.5rem; }
.lux-stat-num {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.9rem;
  font-weight: 300;
  color: var(--gold);
  line-height: 1;
}
.lux-stat-lbl {
  font-family: 'Jost', sans-serif;
  font-size: .58rem;
  letter-spacing: .15em;
  text-transform: uppercase;
  color: rgba(255,255,255,.32);
  font-weight: 300;
}

/* ── SECTION LABEL ── */
.lux-label {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.4rem;
}
.lux-label::before {
  content:''; display:block;
  width: 28px; height: 1px;
  background: var(--gold);
  flex-shrink: 0;
}
.lux-label span {
  font-family: 'Jost', sans-serif;
  font-size: .58rem;
  letter-spacing: .3em;
  text-transform: uppercase;
  color: var(--gold);
  font-weight: 400;
}

/* ── ABOUT / INTRO ── */
.lux-about {
  background: var(--navy);
  padding: 9rem 5rem;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 7rem;
  align-items: center;
}
.lux-about-text h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.4rem, 4vw, 3.8rem);
  font-weight: 300;
  line-height: 1.1;
  color: white;
  margin-bottom: 1.8rem;
}
.lux-about-text h2 em { font-style: italic; color: var(--gold-light); }
.lux-about-text p {
  font-family: 'Jost', sans-serif;
  font-size: .84rem;
  font-weight: 300;
  line-height: 1.95;
  color: rgba(255,255,255,.52);
  margin-bottom: 1.3rem;
}
.lux-gold-link {
  display: inline-flex;
  align-items: center;
  gap: .6rem;
  font-family: 'Jost', sans-serif;
  font-size: .62rem;
  letter-spacing: .22em;
  text-transform: uppercase;
  color: var(--gold);
  margin-top: 1rem;
  transition: gap .3s;
}
.lux-gold-link:hover { gap: 1rem; }
.lux-about-visual { position: relative; }
.lux-about-visual img.main {
  width: 100%;
  aspect-ratio: 3/4;
  object-fit: cover;
}
.lux-about-accent {
  position: absolute;
  bottom: -2rem; left: -2rem;
  background: var(--gold);
  padding: 1.8rem 2.2rem;
  color: var(--navy);
  min-width: 185px;
}
.lux-about-accent strong {
  font-family: 'Cormorant Garamond', serif;
  font-size: 2.6rem;
  font-weight: 300;
  display: block;
  line-height: 1;
}
.lux-about-accent span {
  font-family: 'Jost', sans-serif;
  font-size: .6rem;
  letter-spacing: .15em;
  text-transform: uppercase;
  opacity: .65;
  display: block;
  margin-top: .3rem;
}
.lux-about-secondary {
  position: absolute;
  top: 2rem; right: -2rem;
  width: 44%;
  aspect-ratio: 1;
  object-fit: cover;
  border: 4px solid var(--navy);
}

/* ── IMPACT AREAS ── */
.lux-impact {
  background: var(--cream);
  padding: 9rem 5rem;
}
.lux-impact-header {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 5rem;
  margin-bottom: 5rem;
  align-items: end;
}
.lux-impact-header h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.4rem, 4vw, 3.6rem);
  font-weight: 300;
  line-height: 1.12;
  color: var(--navy);
}
.lux-impact-header h2 em { font-style: italic; color: var(--gold); }
.lux-impact-header p {
  font-family: 'Jost', sans-serif;
  font-size: .83rem;
  font-weight: 300;
  line-height: 1.9;
  color: #555;
}
.lux-modules-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0;
  border: 1px solid rgba(184,151,90,.18);
}
/* Quinta card centrata */
.lux-modules-grid .lux-mod:nth-child(4) {
  border-bottom: none;
}
.lux-mod {
  background: var(--cream);
  border-right: 1px solid rgba(184,151,90,.18);
  border-bottom: 1px solid rgba(184,151,90,.18);
  overflow: hidden;
  transition: background .4s;
  position: relative;
}
.lux-mod:nth-child(3n) { border-right: none; }
.lux-mod::after {
  content:'';
  position: absolute;
  bottom: 0; left: 0;
  width: 100%; height: 2px;
  background: var(--gold);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform .4s;
}
.lux-mod:hover { background: var(--navy); }
.lux-mod:hover::after { transform: scaleX(1); }
.lux-mod:hover .lux-mod-title { color: white; }
.lux-mod:hover .lux-mod-desc  { color: rgba(255,255,255,.45); }
.lux-mod:hover .lux-mod-link  { color: var(--gold); }
.lux-mod:hover .lux-mod-num   { color: rgba(255,255,255,.06); }
.lux-mod-img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  display: block;
  transition: transform .6s ease;
  filter: brightness(.85);
}
.lux-mod:hover .lux-mod-img { transform: scale(1.04); filter: brightness(.7); }
.lux-mod-body { padding: 2rem 2rem 2.2rem; }
.lux-mod-num {
  font-family: 'Cormorant Garamond', serif;
  font-size: 2.5rem;
  font-weight: 300;
  color: rgba(8,17,31,.07);
  line-height: 1;
  margin-bottom: 1rem;
  transition: color .4s;
}
.lux-mod-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.2rem;
  font-weight: 400;
  color: var(--navy);
  margin-bottom: .75rem;
  line-height: 1.3;
  transition: color .4s;
}
.lux-mod-desc {
  font-family: 'Jost', sans-serif;
  font-size: .76rem;
  font-weight: 300;
  line-height: 1.8;
  color: #5a5a5a;
  margin-bottom: 1.2rem;
  transition: color .4s;
}
.lux-mod-link {
  font-family: 'Jost', sans-serif;
  font-size: .62rem;
  letter-spacing: .18em;
  text-transform: uppercase;
  color: var(--gold);
  transition: color .3s;
  display: inline-flex;
  align-items: center;
  gap: .4rem;
}

/* ── YRM FEATURE SPLIT ── */
.lux-feature {
  display: grid;
  grid-template-columns: 1fr 1fr;
  min-height: 620px;
}
.lux-feature-img {
  overflow: hidden;
  position: relative;
}
.lux-feature-img img {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 10s ease;
}
.lux-feature:hover .lux-feature-img img { transform: scale(1.05); }
.lux-feature-body {
  background: var(--navy-mid);
  padding: 6rem 5rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  border-left: 1px solid var(--border);
}
.lux-feature-body h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2rem, 3.5vw, 3.2rem);
  font-weight: 300;
  line-height: 1.15;
  color: white;
  margin-bottom: 1.8rem;
}
.lux-feature-body h2 em { font-style: italic; color: var(--gold-light); }
.lux-feature-body p {
  font-family: 'Jost', sans-serif;
  font-size: .83rem;
  font-weight: 300;
  line-height: 1.9;
  color: rgba(255,255,255,.5);
  margin-bottom: 2rem;
}
.lux-feat-list { list-style: none; margin-bottom: 3rem; }
.lux-feat-list li {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: .7rem 0;
  border-bottom: 1px solid var(--border);
  font-family: 'Jost', sans-serif;
  font-size: .74rem;
  font-weight: 300;
  letter-spacing: .06em;
  color: rgba(255,255,255,.52);
}
.lux-feat-list li::before {
  content:'';
  display: block;
  width: 4px; height: 4px;
  background: var(--gold);
  border-radius: 50%;
  flex-shrink: 0;
}

/* ── COMING SOON ── */
.lux-more {
  background: var(--cream);
  padding: 9rem 5rem;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 7rem;
  align-items: center;
}
.lux-more-text h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.2rem, 3.5vw, 3.2rem);
  font-weight: 300;
  line-height: 1.15;
  color: var(--navy);
  margin-bottom: 1.4rem;
}
.lux-more-text h2 em { font-style: italic; color: var(--gold); }
.lux-more-text > p {
  font-family: 'Jost', sans-serif;
  font-size: .84rem;
  font-weight: 300;
  line-height: 1.9;
  color: #555;
  margin-bottom: 2.5rem;
}
.lux-more-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: .8rem;
  margin-bottom: 2rem;
}
.lux-more-item {
  display: flex;
  gap: .9rem;
  padding: 1.1rem;
  background: white;
  border: 1px solid rgba(184,151,90,.15);
  transition: border-color .3s, background .3s;
}
.lux-more-item:hover { border-color: rgba(184,151,90,.5); background: var(--gold-pale, #f9f1e4); }
.lux-more-icon { font-size: 1.3rem; flex-shrink: 0; }
.lux-more-item h4 {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1rem;
  font-weight: 500;
  color: var(--navy);
  margin-bottom: .25rem;
}
.lux-more-item p {
  font-family: 'Jost', sans-serif;
  font-size: .74rem;
  font-weight: 300;
  color: #666;
  line-height: 1.6;
  margin: 0;
}
.lux-partnership {
  background: var(--navy);
  padding: 1.5rem 2rem;
  border-left: 3px solid var(--gold);
}
.lux-partnership p {
  font-family: 'Jost', sans-serif;
  font-size: .8rem;
  font-weight: 300;
  line-height: 1.8;
  color: rgba(255,255,255,.55);
  margin: 0;
}
.lux-partnership strong { color: white; font-weight: 400; }
.lux-more-visual { position: relative; }
.lux-more-visual img {
  width: 100%;
  aspect-ratio: 4/5;
  object-fit: cover;
  display: block;
}

/* ── QUOTE ── */
.lux-quote {
  background: var(--gold);
  padding: 7rem 5rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}
.lux-quote::before {
  content:'\201C';
  position: absolute;
  top: -3rem; left: 50%;
  transform: translateX(-50%);
  font-family: 'Cormorant Garamond', serif;
  font-size: 22rem;
  font-weight: 300;
  color: rgba(8,17,31,.06);
  line-height: 1;
  pointer-events: none;
}
.lux-quote-text {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(1.8rem, 3.5vw, 3rem);
  font-weight: 300;
  font-style: italic;
  color: var(--navy);
  max-width: 900px;
  margin: 0 auto 1.5rem;
  line-height: 1.4;
  position: relative;
  z-index: 1;
}
.lux-quote-attr {
  font-family: 'Jost', sans-serif;
  font-size: .6rem;
  letter-spacing: .28em;
  text-transform: uppercase;
  color: rgba(8,17,31,.5);
  position: relative;
  z-index: 1;
}

/* ── CTA ── */
.lux-cta {
  position: relative;
  min-height: 560px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}
.lux-cta-bg {
  position: absolute; inset: 0;
  background:
    linear-gradient(rgba(8,17,31,.62), rgba(8,17,31,.82)),
    url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&q=90') center/cover no-repeat;
}
.lux-cta-inner {
  position: relative;
  z-index: 2;
  text-align: center;
  max-width: 660px;
  padding: 4rem 2rem;
  color: white;
}
.lux-cta-inner h2 {
  font-family: 'Cormorant Garamond', serif;
  font-size: clamp(2.5rem, 5vw, 4.5rem);
  font-weight: 300;
  line-height: 1.08;
  color: white;
  margin-bottom: 1.4rem;
}
.lux-cta-inner h2 em { font-style: italic; color: var(--gold-light); }
.lux-cta-inner p {
  font-family: 'Jost', sans-serif;
  font-size: .82rem;
  font-weight: 300;
  line-height: 1.85;
  color: rgba(255,255,255,.5);
  margin-bottom: 2.8rem;
  letter-spacing: .04em;
}

/* ── ANIMATIONS ── */
@keyframes lux-fadeup {
  from { opacity:0; transform: translateY(26px); }
  to   { opacity:1; transform: translateY(0); }
}
@keyframes lux-fadein {
  from { opacity:0; } to { opacity:1; }
}
.lux-reveal {
  opacity: 0;
  transform: translateY(32px);
  transition: opacity .9s ease, transform .9s ease;
}
.lux-reveal.lux-visible { opacity:1; transform: translateY(0); }
.lux-d1 { transition-delay: .15s; }
.lux-d2 { transition-delay: .3s; }
.lux-d3 { transition-delay: .45s; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
  .lux-about, .lux-more { grid-template-columns: 1fr; gap: 3rem; padding: 6rem 2.5rem; }
  .lux-about-secondary { display: none; }
  .lux-impact { padding: 6rem 2.5rem; }
  .lux-impact-header { grid-template-columns: 1fr; gap: 1.5rem; }
  .lux-modules-grid { grid-template-columns: 1fr 1fr; }
  .lux-feature { grid-template-columns: 1fr; }
  .lux-feature-img { height: 400px; }
  .lux-feature-body { padding: 4rem 2.5rem; }
  .lux-quote { padding: 5rem 2.5rem; }
}
@media (max-width: 768px) {
  .lux-hero-content { padding: 0 1.5rem; }
  .lux-hero h1 { font-size: 2.6rem; }
  .lux-stats-bar { padding: 1.2rem 1.5rem; flex-wrap: wrap; }
  .lux-stat { padding: .5rem 1rem; border: none; }
  .lux-modules-grid { grid-template-columns: 1fr; }
  .lux-more-grid { grid-template-columns: 1fr; }
  .lux-about, .lux-more { padding: 5rem 1.5rem; }
  .lux-impact { padding: 5rem 1.5rem; }
  .lux-scroll-ind { display: none; }
  .lux-hero-btns { flex-direction: column; align-items: flex-start; }
}
</style>

<!-- ============================================================
     MARKUP
     ============================================================ -->
<div class="lux-home">

  <!-- ═══ HERO ═══ -->
  <section class="lux-hero">
    <div class="lux-hero-bg"></div>

    <div class="lux-hero-content">
      <div class="lux-eyebrow">
        <span>Independent Yacht Consultancy &amp; Crew Development</span>
      </div>
      <h1>Where <em>Expertise</em><br>Meets the<br>Open Sea</h1>
      <p class="lux-hero-sub">
        Specialist consultancy dedicated to enhancing safety, efficiency, and
        performance in the yachting sector — through a fully bespoke YRM program
        and an extensive range of technical &amp; operational support services.
      </p>
      <div class="lux-hero-btns">
        <a href="<?php echo home_url('/crew-training'); ?>" class="lux-btn-gold">
          YRM Program
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="<?php echo home_url('/technical-support'); ?>" class="lux-btn-ghost">
          Technical &amp; Operational Support
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>

    <div class="lux-scroll-ind">
      <div class="lux-scroll-line"></div>
      <span>Scroll</span>
    </div>

    <div class="lux-stats-bar">
      <div class="lux-stat">
        <div class="lux-stat-num">30<small style="font-size:.85rem">+</small></div>
        <div class="lux-stat-lbl">Years of Experience</div>
      </div>
      <div class="lux-stat">
        <div class="lux-stat-num">100<small style="font-size:.85rem">+</small></div>
        <div class="lux-stat-lbl">Vessels Supported</div>
      </div>
      <div class="lux-stat">
        <div class="lux-stat-num">Global</div>
        <div class="lux-stat-lbl">Worldwide Coverage</div>
      </div>
      <div class="lux-stat">
        <div class="lux-stat-num">4</div>
        <div class="lux-stat-lbl">Service Pillars</div>
      </div>
    </div>
  </section>

  <!-- ═══ ABOUT ═══ -->
  <section class="lux-about">
    <div class="lux-about-text lux-reveal">
      <div class="lux-label"><span>Our Philosophy</span></div>
      <h2>Operational<br>mastery, <em>delivered</em><br>with discretion</h2>
      <p>
        We are an independent team of Masters and Chief Engineers who have spent
        careers at the helm of the world's most prestigious vessels — and now place
        that knowledge entirely at your service.
      </p>
      <p>
        Our approach is built around the human element and the belief that a strong
        safety culture is the most valuable asset on board any vessel.
      </p>
      <a href="<?php echo home_url('/why-solstice'); ?>" class="lux-gold-link">
        Why Solstice &nbsp;
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>

    <div class="lux-about-visual lux-reveal lux-d1">
      <img
        class="main"
        src="https://images.unsplash.com/photo-1569263979104-865ab7cd8d13?w=800&q=90"
        alt="Superyacht at sea"
      >
      <div class="lux-about-accent">
        <strong>30+</strong>
        <span>Years of maritime expertise</span>
      </div>
      <img
        class="lux-about-secondary"
        src="https://images.unsplash.com/photo-1562281302-809108fd533c?w=400&q=90"
        alt="Yacht detail"
      >
    </div>
  </section>

  <!-- ═══ IMPACT AREAS ═══ -->
  <section class="lux-impact">
    <div class="lux-impact-header lux-reveal">
      <div>
        <div class="lux-label"><span>Our Impact Areas</span></div>
        <h2>Five pillars of<br><em>crew excellence</em></h2>
      </div>
      <p>Driving operational excellence through targeted crew development — each module is tailored to the vessel, its operation, and its people.</p>
    </div>

    <div class="lux-modules-grid">

      <a href="<?php echo home_url('/training-stress-fatigue'); ?>" class="lux-mod lux-reveal">
        <img class="lux-mod-img" src="https://images.unsplash.com/photo-1540946485063-a40da27545f8?w=600&q=80" alt="Stress & Fatigue">
        <div class="lux-mod-body">
          <div class="lux-mod-num">01</div>
          <div class="lux-mod-title">Stress, Fatigue & Mental Health</div>
          <p class="lux-mod-desc">Strategies to recognize, mitigate, and manage stress and fatigue, promoting a supportive environment that prioritizes resilience.</p>
          <span class="lux-mod-link">Learn More →</span>
        </div>
      </a>

      <a href="<?php echo home_url('/training-communication'); ?>" class="lux-mod lux-reveal lux-d1">
        <img class="lux-mod-img" src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=600&q=80" alt="Communication">
        <div class="lux-mod-body">
          <div class="lux-mod-num">02</div>
          <div class="lux-mod-title">High-Impact Communication</div>
          <p class="lux-mod-desc">Briefings, debriefings, teamwork, and leadership communication for effective and safe onboard operations.</p>
          <span class="lux-mod-link">Learn More →</span>
        </div>
      </a>

      <a href="<?php echo home_url('/training-systems-thinking'); ?>" class="lux-mod lux-reveal lux-d2">
        <img class="lux-mod-img" src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?w=600&q=80" alt="Systems Thinking">
        <div class="lux-mod-body">
          <div class="lux-mod-num">03</div>
          <div class="lux-mod-title">Human Element & Systems Thinking</div>
          <p class="lux-mod-desc">Understanding the interplay between human behaviour and technical systems to upgrade safety and performance.</p>
          <span class="lux-mod-link">Learn More →</span>
        </div>
      </a>

      <a href="<?php echo home_url('/training-decision-making'); ?>" class="lux-mod lux-reveal">
        <img class="lux-mod-img" src="https://images.unsplash.com/photo-1530053969600-caed2596d242?w=600&q=80" alt="Decision Making">
        <div class="lux-mod-body">
          <div class="lux-mod-num">04</div>
          <div class="lux-mod-title">Situational Awareness & Decision Making</div>
          <p class="lux-mod-desc">Developing the ability to assess situations accurately and make informed decisions under pressure.</p>
          <span class="lux-mod-link">Learn More →</span>
        </div>
      </a>

      <a href="<?php echo home_url('/training-conflict-management'); ?>" class="lux-mod lux-reveal lux-d1">
        <img class="lux-mod-img" src="https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=600&q=80" alt="Conflict Management">
        <div class="lux-mod-body">
          <div class="lux-mod-num">05</div>
          <div class="lux-mod-title">Conflict Management</div>
          <p class="lux-mod-desc">Techniques for resolving disputes and maintaining an assertive, cohesive onboard environment.</p>
          <span class="lux-mod-link">Learn More →</span>
        </div>
      </a>

      <!-- Sesta cella: CTA -->
      <div class="lux-mod lux-reveal lux-d2" style="display:flex; flex-direction:column; justify-content:center; align-items:flex-start; padding:2.5rem; background:var(--navy); border:none;">
        <div class="lux-label"><span>Full Programme</span></div>
        <p style="font-family:'Cormorant Garamond',serif; font-size:1.6rem; font-weight:300; color:white; line-height:1.3; margin-bottom:2rem;">Explore the complete <em style="font-style:italic; color:var(--gold-light);">YRM Program</em></p>
        <a href="<?php echo home_url('/crew-training'); ?>" class="lux-btn-gold" style="font-size:.6rem;">
          View Full Program
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>

    </div>
  </section>

  <!-- ═══ YRM FEATURE ═══ -->
  <section class="lux-feature">
    <div class="lux-feature-img">
      <img
        src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=900&q=90"
        alt="YRM Program — crew training"
      >
    </div>
    <div class="lux-feature-body">
      <div class="lux-label"><span>Signature Programme</span></div>
      <h2>Yacht Resource<br><em>Management</em></h2>
      <p>
        The YRM Program is our flagship crew development initiative — a structured,
        practical framework built around the realities of life aboard high-profile
        private and charter yachts. Fully tailored to each vessel and crew.
      </p>
      <ul class="lux-feat-list">
        <li>Leadership &amp; Teamwork Development</li>
        <li>Fatigue, Stress &amp; Mental Health Management</li>
        <li>Situational Awareness &amp; Decision-Making</li>
        <li>Communication &amp; Coordination Under Pressure</li>
        <li>Train the Trainer Certification</li>
      </ul>
      <a href="<?php echo home_url('/crew-training'); ?>" class="lux-btn-gold" style="align-self:flex-start;">
        Explore the YRM Program
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </section>

  <!-- ═══ MUCH MORE TO COME ═══ -->
  <section class="lux-more">
    <div class="lux-more-text lux-reveal">
      <div class="lux-label"><span>What's Coming</span></div>
      <h2>Much More<br><em>to Come</em></h2>
      <p>Solstice Yachting remains dedicated to evolving with the yachting industry. We will keep expanding our portfolio with new modules and services.</p>

      <div class="lux-more-grid">
        <div class="lux-more-item">
          <span class="lux-more-icon">🎯</span>
          <div>
            <h4>Advanced Human Factors</h4>
            <p>Deep-dive sessions on human performance and safety psychology.</p>
          </div>
        </div>
        <div class="lux-more-item">
          <span class="lux-more-icon">⚓</span>
          <div>
            <h4>Specialised Courses</h4>
            <p>Tailored courses for particular yacht types and operations.</p>
          </div>
        </div>
        <div class="lux-more-item">
          <span class="lux-more-icon">💻</span>
          <div>
            <h4>Digital &amp; Blended Learning</h4>
            <p>Online options to support ongoing development between sessions.</p>
          </div>
        </div>
        <div class="lux-more-item">
          <span class="lux-more-icon">🔍</span>
          <div>
            <h4>Incident Investigation</h4>
            <p>Assistance with lessons learned and corrective actions.</p>
          </div>
        </div>
      </div>

      <div class="lux-partnership">
        <p><strong>We see every collaboration as a partnership</strong> — dedicated to helping our clients raise standards, protect their people, and operate responsibly in a changing world.</p>
      </div>
    </div>

    <div class="lux-more-visual lux-reveal lux-d1">
      <img
        src="https://images.unsplash.com/photo-1562281302-809108fd533c?w=800&q=90"
        alt="Future of yachting"
      >
    </div>
  </section>

  <!-- ═══ QUOTE ═══ -->
  <section class="lux-quote">
    <p class="lux-quote-text">
      "The measure of true service is not what is delivered —<br>
      it is what the client never has to think about."
    </p>
    <p class="lux-quote-attr">Solstice Yachting — Our Operating Principle</p>
  </section>

  <!-- ═══ CTA ═══ -->
  <section class="lux-cta">
    <div class="lux-cta-bg"></div>
    <div class="lux-cta-inner lux-reveal">
      <div class="lux-label" style="justify-content:center;">
        <span>Begin the Conversation</span>
      </div>
      <h2>Ready to <em>Elevate</em><br>Your Crew?</h2>
      <p>
        Contact us to discuss your crew's unique needs and design a programme
        that elevates performance, safety, and wellbeing on board.
      </p>
      <a href="<?php echo home_url('/contact'); ?>" class="lux-btn-gold">
        Contact Us
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </section>

</div><!-- /.lux-home -->

<script>
(function() {
  // Scroll reveal
  var els = document.querySelectorAll('.lux-reveal');
  var obs = new IntersectionObserver(function(entries) {
    entries.forEach(function(e) {
      if (e.isIntersecting) {
        e.target.classList.add('lux-visible');
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });
  els.forEach(function(el) { obs.observe(el); });
})();
</script>

<?php get_footer(); ?>
