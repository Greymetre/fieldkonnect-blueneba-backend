<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

<style>
    .bn-dash {
        --brand: #2563eb; --ink: #0b1324; --ease: cubic-bezier(.22,.8,.25,1);
        --surface: #fff; --surface2: #f8fafc; --surface3: #f1f5f9; --border: #e6eaf2; --border2: #cbd5e1;
        --txt1: #0f172a; --txt2: #475569; --txt3: #94a3b8;
        --shadow: 0 1px 2px rgba(11,19,36,.04), 0 4px 14px -6px rgba(11,19,36,.08);
        --shadow-h: 0 22px 40px -22px rgba(11,19,36,.35);
        background: #f1f5f9; color: var(--txt1); font-family: 'Inter', sans-serif; min-height: calc(100vh - 80px); margin: -10px -15px 0;
    }
    .bn-dash * { box-sizing: border-box; letter-spacing: 0; }
    .bn-content { padding: 20px 24px 30px; }

    /* loader bar */
    .bn-loadbar { position: fixed; left: 0; top: 0; height: 3px; width: 0; z-index: 9999; opacity: 0; background: linear-gradient(90deg,#60a5fa,#6366f1,#a855f7); box-shadow: 0 0 12px rgba(99,102,241,.6); transition: width .4s, opacity .4s; }

    /* top bar: tabs + filters */
    .bn-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; }
    .bn-tabs, .bn-seg { position: relative; display: flex; gap: 3px; padding: 5px; background: #fff; border: 1px solid #e3e8f1; border-radius: 14px; box-shadow: var(--shadow); max-width: 100%; overflow-x: auto; }
    .bn-ink { position: absolute; left: 0; top: 5px; bottom: 5px; width: 0; border-radius: 10px; background: var(--ink); box-shadow: 0 8px 18px -8px rgba(11,19,36,.65); transition: transform .5s var(--ease), width .5s var(--ease); z-index: 0; pointer-events: none; }
    .bn-seg .bn-ink { top: 4px; bottom: 4px; border-radius: 9px; background: linear-gradient(135deg,#2563eb,#4f46e5); box-shadow: 0 8px 16px -8px rgba(37,99,235,.8); }
    .bn-seg { padding: 4px; border-radius: 12px; }
    .bn-tab, .bn-pbtn { position: relative; z-index: 1; border: 0; background: transparent; cursor: pointer; white-space: nowrap; display: flex; align-items: center; gap: 6px; font-family: inherit; outline: none; transition: color .35s var(--ease), background .2s; }
    .bn-tab { padding: 9px 17px; border-radius: 10px; font-size: 12.5px; font-weight: 600; color: var(--txt2); }
    .bn-tab i { font-size: 16px; transition: color .35s, transform .35s var(--ease); }
    .bn-tab.active { color: #fff; }
    .bn-tab.active i { color: #60a5fa; transform: scale(1.08); }
    .bn-tab:not(.active):hover { background: var(--surface3); color: var(--txt1); }
    .bn-pbtn { padding: 7px 14px; border-radius: 9px; font-size: 11.5px; font-weight: 600; color: var(--txt2); }
    .bn-pbtn.active { color: #fff; }
    .bn-tabs:not(.has-ink) .bn-tab.active { background: var(--ink); }
    .bn-seg:not(.has-ink) .bn-pbtn.active { background: #2563eb; }
    .bn-tabs:not(.has-ink) .bn-ink, .bn-seg:not(.has-ink) .bn-ink { opacity: 0; }
    .bn-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .bn-dates { display: none; align-items: center; gap: 6px; }
    .bn-dates.show { display: flex; animation: bnFade .35s var(--ease) both; }
    .bn-date { height: 38px; border: 1px solid #e3e8f1; border-radius: 11px; padding: 0 10px; font: 600 11.5px 'Inter', sans-serif; color: var(--txt1); background: #fff; box-shadow: var(--shadow); outline: none; }
    .bn-date:focus { border-color: #93c5fd; box-shadow: 0 0 0 4px rgba(59,130,246,.12); }
    .bn-apply { height: 38px; padding: 0 16px; border: 0; border-radius: 11px; color: #fff; font: 700 11.5px 'Inter', sans-serif; cursor: pointer; background: linear-gradient(135deg,#2563eb,#4f46e5); box-shadow: 0 8px 16px -8px rgba(37,99,235,.8); transition: transform .2s; }
    .bn-apply:hover { transform: translateY(-1px); }

    /* greeting */
    .bn-greet { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 18px; animation: bnFade .6s var(--ease) both; }
    .bn-greet-l { display: flex; align-items: center; gap: 13px; }
    .bn-avatar { position: relative; width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; color: #fff; background: linear-gradient(135deg,#1e3a8a,#3b82f6 60%,#818cf8); box-shadow: 0 0 0 3px #fff, 0 0 0 4px #dbeafe, 0 10px 20px -10px rgba(37,99,235,.7); }
    .bn-avatar::after { content: ''; position: absolute; right: 0; bottom: 1px; width: 11px; height: 11px; border-radius: 50%; background: #22c55e; border: 2px solid #fff; }
    .bn-hello { font-size: 12px; color: var(--txt3); font-weight: 500; }
    .bn-hello b { display: block; font-size: 19px; color: var(--txt1); font-weight: 700; margin-top: 2px; }
    .bn-gsub { font-size: 11px; color: var(--txt3); font-weight: 500; margin-top: 3px; display: flex; gap: 6px; align-items: center; flex-wrap: wrap; }
    .bn-role { font-size: 10px; font-weight: 700; color: #1d4ed8; background: #eff6ff; border: 1px solid #dbeafe; padding: 1px 8px; border-radius: 20px; text-transform: capitalize; }
    .bn-greet-r { display: flex; align-items: center; gap: 10px; }
    .bn-ptag { display: inline-flex; align-items: center; gap: 7px; height: 36px; padding: 0 13px; background: #fff; border: 1px solid #e3e8f1; border-radius: 11px; box-shadow: var(--shadow); font-size: 11.5px; font-weight: 600; color: var(--txt2); white-space: nowrap; }
    .bn-ptag i { color: var(--brand); font-size: 15px; }
    .bn-updated { display: inline-flex; align-items: center; gap: 7px; font-size: 11px; color: var(--txt3); font-weight: 500; }
    .bn-updated b { color: var(--txt2); font-weight: 600; }
    .bn-live { width: 7px; height: 7px; border-radius: 50%; background: #22c55e; animation: bnPulse 2s infinite; }
    .bn-iconbtn { width: 36px; height: 36px; border-radius: 11px; border: 1px solid #e3e8f1; background: #fff; color: var(--txt2); display: inline-flex; align-items: center; justify-content: center; font-size: 16px; cursor: pointer; box-shadow: var(--shadow); transition: color .2s, border-color .2s, transform .2s; }
    .bn-iconbtn:hover { color: var(--brand); border-color: #93c5fd; transform: translateY(-1px); }
    .bn-iconbtn.spin i { animation: bnSpin .8s linear infinite; }
    .bn-error { display: none; margin-bottom: 14px; padding: 10px 12px; border-radius: 10px; border: 1px solid #fecaca; background: #fef2f2; color: #b91c1c; font-size: 12px; font-weight: 600; }

    /* panels */
    .bn-panel { display: none; }
    .bn-panel.active { display: block; animation: bnPanel .55s var(--ease) both; }
    .bn-reveal { opacity: 0; transform: translateY(18px); }
    .bn-reveal.in { animation: bnUp .75s var(--ease) both; animation-delay: var(--d, 0s); }

    /* hero */
    .bn-hero { --glow: #3b82f6; position: relative; overflow: hidden; display: grid; grid-template-columns: minmax(0,1.25fr) minmax(0,1fr); gap: 18px; padding: 22px 24px; margin-bottom: 6px; border-radius: 20px; color: #fff; border: 1px solid rgba(255,255,255,.06);
        background: radial-gradient(620px 280px at 12% 125%, color-mix(in srgb, var(--glow) 38%, transparent), transparent 70%),
                    radial-gradient(520px 300px at 105% -25%, color-mix(in srgb, var(--glow) 24%, transparent), transparent 70%),
                    linear-gradient(135deg,#0b1324 0%,#111b31 55%,#0c1427 100%);
        box-shadow: 0 28px 50px -28px rgba(11,19,36,.75); }
    .bn-hero.green { --glow: #22c55e; } .bn-hero.purple { --glow: #a855f7; } .bn-hero.cyan { --glow: #06b6d4; } .bn-hero.amber { --glow: #f59e0b; }
    .bn-hero::after { content: ''; position: absolute; inset: 0; pointer-events: none;
        background-image: linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
        background-size: 30px 30px; -webkit-mask-image: radial-gradient(ellipse 70% 90% at 75% 0%, #000, transparent 75%); mask-image: radial-gradient(ellipse 70% 90% at 75% 0%, #000, transparent 75%); }
    .bn-hero::before { content: ''; position: absolute; inset: 0; pointer-events: none; background: linear-gradient(105deg, transparent 38%, rgba(255,255,255,.07) 50%, transparent 62%); animation: bnShine 8s ease-in-out infinite 1.2s; }
    .bn-orb { position: absolute; width: 220px; height: 220px; border-radius: 50%; right: 34%; bottom: -120px; background: radial-gradient(circle, color-mix(in srgb, var(--glow) 40%, transparent), transparent 70%); filter: blur(10px); animation: bnFloat 9s ease-in-out infinite; pointer-events: none; }
    .bn-hero-main { position: relative; z-index: 1; display: flex; flex-direction: column; min-width: 0; }
    .bn-eyebrow { display: flex; align-items: center; gap: 8px; font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; color: color-mix(in srgb, var(--glow) 55%, #fff); }
    .bn-eyebrow .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--glow); animation: bnDot 2.2s infinite; }
    .bn-hero-big { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-top: 12px; }
    .bn-hero-big b { font-size: 40px; font-weight: 700; line-height: 1; color: #fff; letter-spacing: -.02em; font-variant-numeric: tabular-nums; text-shadow: 0 6px 24px color-mix(in srgb, var(--glow) 45%, transparent); }
    .bn-growth { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; color: #e2e8f0; background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .bn-growth.up { color: #4ade80; background: rgba(34,197,94,.13); border-color: rgba(74,222,128,.35); }
    .bn-growth.down { color: #f87171; background: rgba(239,68,68,.13); border-color: rgba(248,113,113,.35); }
    .bn-growth .ly { color: #94a3b8; font-weight: 500; }
    .bn-hero p { margin: 9px 0 0; font-size: 11.5px; color: #94a3b8; font-weight: 500; }
    .bn-spark { display: block; width: 100%; height: 74px; margin-top: auto; padding-top: 12px; color: var(--glow); overflow: visible; filter: drop-shadow(0 8px 14px color-mix(in srgb, var(--glow) 45%, transparent)); }
    .bn-spark.play { animation: bnRevealX 1.6s cubic-bezier(.65,0,.35,1) both .15s; }
    .bn-hero-stat { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 10px; }
    .bn-htile { position: relative; overflow: hidden; min-width: 0; padding: 14px 15px; border-radius: 14px; background: rgba(255,255,255,.045); border: 1px solid rgba(255,255,255,.08); backdrop-filter: blur(6px); transition: transform .35s var(--ease), background .35s, border-color .35s; }
    .bn-htile:hover { transform: translateY(-3px); background: rgba(255,255,255,.075); border-color: color-mix(in srgb, var(--glow) 45%, transparent); }
    .bn-htile .lbl { display: block; padding-right: 32px; font-size: 9.5px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #94a3b8; }
    .bn-htile b { display: block; margin-top: 8px; font-size: 22px; font-weight: 700; color: #fff; line-height: 1.1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-variant-numeric: tabular-nums; }
    .bn-htile small { display: block; margin-top: 4px; font-size: 10px; color: #64748b; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bn-htile .ic { position: absolute; right: 12px; top: 12px; width: 28px; height: 28px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 15px; color: color-mix(in srgb, var(--glow) 50%, #fff); background: color-mix(in srgb, var(--glow) 16%, transparent); }

    /* section label */
    .bn-slabel { display: flex; align-items: center; gap: 10px; margin: 28px 0 14px; font-size: 11px; font-weight: 700; color: var(--txt2); letter-spacing: .14em; text-transform: uppercase; }
    .bn-slabel::before { content: ''; width: 16px; height: 3px; border-radius: 3px; background: linear-gradient(90deg,#2563eb,#818cf8); flex-shrink: 0; }
    .bn-slabel::after { content: ''; flex: 1; height: 1px; background: linear-gradient(90deg,#e2e8f0,transparent); }

    /* grids */
    .bn-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 14px; }
    .bn-g2 { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 14px; margin-bottom: 14px; }
    .bn-g3 { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 14px; margin-bottom: 14px; }
    .bn-g21 { display: grid; grid-template-columns: minmax(0,2fr) minmax(0,1fr); gap: 14px; margin-bottom: 14px; }

    /* cards */
    .bn-card { position: relative; background: var(--surface); border: 1px solid var(--border); border-radius: 16px; box-shadow: var(--shadow); min-width: 0; transition: box-shadow .35s var(--ease), transform .35s var(--ease), border-color .35s; }
    .bn-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-h); border-color: #cddaf3; background-image: radial-gradient(460px circle at var(--mx,50%) var(--my,0), rgba(59,130,246,.07), transparent 45%); }

    /* KPI card */
    .bn-kcard { --tone: #2563eb; display: flex; flex-direction: column; padding: 18px 20px 16px; min-height: 160px; overflow: hidden; isolation: isolate; }
    .bn-kcard.green { --tone: #16a34a; } .bn-kcard.amber { --tone: #d97706; } .bn-kcard.purple { --tone: #7c3aed; } .bn-kcard.cyan { --tone: #0891b2; } .bn-kcard.red { --tone: #e11d48; }
    .bn-kcard::before { content: ''; position: absolute; left: 0; right: 0; top: 0; height: 3px; z-index: 2; background: linear-gradient(90deg, var(--tone), color-mix(in srgb, var(--tone) 35%, #fff)); transform-origin: left; transform: scaleX(.22); transition: transform .6s var(--ease); }
    .bn-kcard:hover::before { transform: scaleX(1); }
    .bn-kcard::after { content: ''; position: absolute; right: -40px; top: -60px; width: 190px; height: 190px; border-radius: 50%; z-index: 0; opacity: .9; background: radial-gradient(circle, color-mix(in srgb, var(--tone) 13%, transparent), transparent 68%); transition: transform .6s var(--ease); }
    .bn-kcard:hover::after { transform: scale(1.35); }
    .bn-kcard:hover { border-color: color-mix(in srgb, var(--tone) 30%, #e6eaf2); box-shadow: 0 24px 44px -22px color-mix(in srgb, var(--tone) 55%, transparent); }
    .bn-kcard > * { position: relative; z-index: 1; }
    .bn-khead { display: flex; align-items: center; gap: 11px; margin-bottom: 16px; }
    .bn-kicon { width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 19px; color: #fff; flex-shrink: 0; background: linear-gradient(135deg, color-mix(in srgb, var(--tone) 70%, #fff), var(--tone)); box-shadow: 0 10px 18px -10px var(--tone); transition: transform .35s var(--ease); }
    .bn-card:hover .bn-kicon, .bn-card:hover .bn-chicon { transform: scale(1.08) rotate(-4deg); }
    .bn-klabel { font-size: 10.5px; font-weight: 700; color: var(--txt3); text-transform: uppercase; letter-spacing: .06em; }
    .bn-kval { font-size: 28px; font-weight: 700; color: var(--txt1); line-height: 1; letter-spacing: -.01em; font-variant-numeric: tabular-nums; }
    .bn-ksub { font-size: 11px; color: var(--txt3); margin-top: 6px; font-weight: 500; }
    .bn-kfoot { margin-top: auto; padding-top: 12px; }
    .bn-pill { display: inline-flex; align-items: center; gap: 4px; font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 20px; background: var(--surface3); color: var(--txt2); }
    .bn-pill.up { background: #f0fdf4; color: #15803d; } .bn-pill.down { background: #fef2f2; color: #b91c1c; }
    .bn-track { height: 6px; border-radius: 6px; background: var(--surface3); overflow: hidden; margin-top: 10px; }
    .bn-fill { height: 100%; width: 0; border-radius: 6px; background: linear-gradient(90deg, color-mix(in srgb, var(--tone) 45%, #fff), var(--tone)); transition: width 1.2s var(--ease); }
    .bn-ring-wrap { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .bn-ring { width: 70px; height: 70px; position: relative; flex-shrink: 0; }
    .bn-ring svg { transform: rotate(-90deg); }
    .bn-ring circle { fill: none; stroke-width: 7; }
    .bn-ring .bg { stroke: var(--surface3); }
    .bn-ring .fg { stroke: var(--tone); stroke-linecap: round; transition: stroke-dashoffset 1.3s var(--ease); }
    .bn-ring span { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 700; color: var(--tone); }

    /* chart card */
    .bn-chart { padding: 16px 18px; display: flex; flex-direction: column; }
    .bn-chtitle { display: flex; align-items: center; justify-content: space-between; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; font-size: 13px; font-weight: 600; color: var(--txt1); }
    .bn-tleft { display: flex; align-items: center; min-width: 0; }
    .bn-chtitle small { display: block; font-size: 10.5px; font-weight: 500; color: var(--txt3); margin-top: 2px; }
    .bn-chicon { --c: #2563eb; width: 30px; height: 30px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 16px; flex-shrink: 0; color: var(--c); background: color-mix(in srgb, var(--c) 12%, #fff); transition: transform .35s var(--ease); }
    .bn-badge { font-size: 9.5px; font-weight: 700; padding: 3px 9px; border-radius: 20px; color: #1d4ed8; background: #eff6ff; white-space: nowrap; }
    .bn-canvas { position: relative; height: 260px; flex: 1; }
    .bn-canvas.sm { height: 220px; }
    .bn-canvas.tall { height: 320px; }
    .bn-empty { position: absolute; inset: 0; display: none; align-items: center; justify-content: center; flex-direction: column; gap: 6px; color: var(--txt3); font-size: 12px; font-weight: 600; background: var(--surface2); border: 1px dashed var(--border2); border-radius: 10px; }
    .bn-empty i { font-size: 24px; }
    .bn-empty.show { display: flex; }

    /* donut with centre + legend list */
    .bn-donut-wrap { display: flex; align-items: center; gap: 18px; flex: 1; }
    .bn-donut { position: relative; width: 180px; height: 180px; flex-shrink: 0; }
    .bn-donut-c { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; }
    .bn-donut-c b { font-size: 20px; font-weight: 700; font-variant-numeric: tabular-nums; }
    .bn-donut-c span { font-size: 10px; color: var(--txt3); font-weight: 600; text-transform: uppercase; letter-spacing: .08em; }
    .bn-leglist { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 4px; max-height: 220px; overflow-y: auto; }
    .bn-legrow { display: flex; align-items: center; gap: 8px; padding: 6px 8px; border-radius: 8px; font-size: 12px; animation: bnUp .45s var(--ease) both; animation-delay: calc(var(--i) * 50ms + .2s); }
    .bn-legrow:hover { background: var(--surface2); }
    .bn-legrow .sq { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }
    .bn-legrow .nm { flex: 1; min-width: 0; color: var(--txt2); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bn-legrow .vl { font-weight: 700; font-variant-numeric: tabular-nums; }
    .bn-legrow .pc { font-size: 10.5px; color: var(--txt3); font-weight: 600; width: 40px; text-align: right; }

    /* leaderboard */
    .bn-lb { display: flex; flex-direction: column; gap: 4px; max-height: 420px; overflow-y: auto; scrollbar-width: thin; }
    .bn-lbrow { display: flex; align-items: center; gap: 11px; padding: 8px 10px; border-radius: 10px; transition: background .2s; animation: bnUp .45s var(--ease) both; animation-delay: calc(var(--i) * 55ms + .15s); }
    .bn-lbrow:hover { background: var(--surface2); }
    .bn-rank { width: 26px; height: 26px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: var(--txt2); background: var(--surface3); flex-shrink: 0; }
    .bn-rank.r1 { background: linear-gradient(135deg,#fde68a,#f59e0b); color: #78350f; }
    .bn-rank.r2 { background: linear-gradient(135deg,#e2e8f0,#94a3b8); color: #1e293b; }
    .bn-rank.r3 { background: linear-gradient(135deg,#fed7aa,#ea580c); color: #fff; }
    .bn-lbmain { flex: 1; min-width: 0; }
    .bn-lbhead { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; }
    .bn-lbname { font-size: 12.5px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .bn-lbval { font-size: 12.5px; font-weight: 700; color: var(--brand); white-space: nowrap; font-variant-numeric: tabular-nums; }
    .bn-lbmeta { font-size: 10.5px; color: var(--txt3); font-weight: 500; margin: 2px 0 5px; display: flex; justify-content: space-between; }
    .bn-lbtrack { height: 5px; border-radius: 5px; background: var(--surface3); overflow: hidden; }
    .bn-lbfill { height: 100%; width: var(--w); border-radius: 5px; background: linear-gradient(90deg,#93c5fd,#2563eb); animation: bnGrow 1s var(--ease) both; animation-delay: calc(var(--i) * 55ms + .3s); }
    .bn-lb.green .bn-lbfill { background: linear-gradient(90deg,#86efac,#16a34a); } .bn-lb.green .bn-lbval { color: #15803d; }
    .bn-lb.purple .bn-lbfill { background: linear-gradient(90deg,#c4b5fd,#7c3aed); } .bn-lb.purple .bn-lbval { color: #6d28d9; }
    .bn-lb.amber .bn-lbfill { background: linear-gradient(90deg,#fde68a,#d97706); } .bn-lb.amber .bn-lbval { color: #b45309; }
    .bn-lb.cyan .bn-lbfill { background: linear-gradient(90deg,#a5f3fc,#0891b2); } .bn-lb.cyan .bn-lbval { color: #0e7490; }
    .bn-feed .bn-lbrow { padding: 9px 10px; }
    .bn-feed .bn-av { width: 32px; height: 32px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; color: #fff; flex-shrink: 0; }

    /* skeleton while loading */
    .bn-dash.is-loading [data-k], .bn-dash.is-loading .bn-hero-big b, .bn-dash.is-loading .bn-htile b { color: transparent !important; text-shadow: none; border-radius: 6px; background: linear-gradient(90deg, #eef2f7 0, #e2e8f0 40%, #eef2f7 80%); background-size: 800px 100%; animation: bnShimmer 1.2s linear infinite; }
    .bn-dash.is-loading .bn-hero b { background: linear-gradient(90deg, rgba(255,255,255,.06) 0, rgba(255,255,255,.16) 40%, rgba(255,255,255,.06) 80%); background-size: 800px 100%; }

    @keyframes bnUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
    @keyframes bnFade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    @keyframes bnPanel { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    @keyframes bnGrow { from { width: 0; } }
    @keyframes bnShimmer { 0% { background-position: -400px 0; } 100% { background-position: 400px 0; } }
    @keyframes bnPulse { 0%,100% { box-shadow: 0 0 0 0 rgba(22,163,74,.35); } 50% { box-shadow: 0 0 0 6px rgba(22,163,74,0); } }
    @keyframes bnDot { 0%,100% { box-shadow: 0 0 0 0 color-mix(in srgb, var(--glow) 60%, transparent); } 50% { box-shadow: 0 0 0 6px transparent; } }
    @keyframes bnSpin { to { transform: rotate(360deg); } }
    @keyframes bnShine { 0%, 62% { transform: translateX(-120%); } 100% { transform: translateX(120%); } }
    @keyframes bnRevealX { from { clip-path: inset(0 100% 0 0); } to { clip-path: inset(0 0 0 0); } }
    @keyframes bnFloat { 0%,100% { transform: translate(0,0); } 50% { transform: translate(-18px,12px); } }

    @media (max-width: 1200px) { .bn-kgrid { grid-template-columns: repeat(2, minmax(0,1fr)); } .bn-g3 { grid-template-columns: repeat(2, minmax(0,1fr)); } }
    @media (max-width: 1100px) { .bn-hero { grid-template-columns: 1fr; } .bn-hero-big b { font-size: 34px; } .bn-g21 { grid-template-columns: 1fr; } }
    @media (max-width: 900px) { .bn-g2, .bn-g3 { grid-template-columns: 1fr; } .bn-dash { margin: 0; } }
    @media (max-width: 640px) {
        .bn-content { padding: 14px 12px 24px; }
        .bn-kgrid { grid-template-columns: 1fr; }
        .bn-top, .bn-filters, .bn-tabs { width: 100%; }
        .bn-hero { padding: 18px; } .bn-hero-big b { font-size: 28px; } .bn-htile b { font-size: 18px; }
        .bn-donut-wrap { flex-direction: column; align-items: stretch; } .bn-donut { margin: 0 auto; }
    }
    @media (prefers-reduced-motion: reduce) { .bn-dash *, .bn-dash *::before, .bn-dash *::after { animation: none !important; transition: none !important; } .bn-reveal { opacity: 1; transform: none; } }

    /* overview: jump cards, alerts */
    .bn-jump { cursor: pointer; }
    .bn-more { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 700; color: var(--tone); opacity: .75; transition: gap .3s var(--ease), opacity .3s; }
    .bn-jump:hover .bn-more { gap: 8px; opacity: 1; }
    .bn-alerts { display: flex; flex-direction: column; gap: 8px; }
    .bn-alert { --tone: #2563eb; display: flex; align-items: center; gap: 12px; padding: 11px 12px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface); text-decoration: none !important; color: var(--txt1); transition: transform .3s var(--ease), border-color .3s, box-shadow .3s; animation: bnUp .45s var(--ease) both; animation-delay: calc(var(--i) * 60ms + .15s); }
    .bn-alert:hover { transform: translateX(4px); border-color: color-mix(in srgb, var(--tone) 35%, #e6eaf2); box-shadow: 0 10px 22px -14px var(--tone); color: var(--txt1); }
    .bn-alert.red { --tone: #e11d48; } .bn-alert.amber { --tone: #d97706; } .bn-alert.purple { --tone: #7c3aed; } .bn-alert.cyan { --tone: #0891b2; } .bn-alert.blue { --tone: #2563eb; }
    .bn-alert .ic { width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; color: var(--tone); background: color-mix(in srgb, var(--tone) 12%, #fff); }
    .bn-alert .tx { flex: 1; min-width: 0; font-size: 12px; font-weight: 600; color: var(--txt2); }
    .bn-alert b { font-size: 18px; font-weight: 700; color: var(--tone); font-variant-numeric: tabular-nums; }
    .bn-alert .go { color: var(--txt3); font-size: 16px; transition: transform .3s var(--ease); }
    .bn-alert:hover .go { transform: translateX(3px); color: var(--tone); }
    .bn-feed .bn-av i { font-size: 15px; }
    .bn-age { width: 46px; height: 40px; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; flex-shrink: 0; font-size: 14px; font-weight: 700; line-height: 1; color: #1d4ed8; background: #eff6ff; }
    .bn-age small { font-size: 8.5px; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: .06em; }
    .bn-age.late { color: #be123c; background: #fff1f2; }
    .bn-tabs::-webkit-scrollbar { height: 0; }
</style>

@php
    $bnUser = auth()->user();
    $bnName = trim((string) ($bnUser->name ?? '')) ?: 'there';
    $bnParts = preg_split('/\s+/', $bnName) ?: [$bnName];
    $bnFirst = \Illuminate\Support\Str::title($bnParts[0]);
    $bnInitials = collect($bnParts)->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $bnRole = ($bnUser && method_exists($bnUser, 'getRoleNames')) ? $bnUser->getRoleNames()->first() : null;
@endphp

<div class="bn-dash is-loading" id="bnDash" data-url="{{ route('home-dashboard.data') }}">
    <div class="bn-loadbar" id="bnLoadbar"></div>
    <div class="bn-content">

        {{-- ===== Tabs + period filter ===== --}}
        <div class="bn-top">
            <div class="bn-tabs" id="bnTabs" role="tablist">
                <span class="bn-ink"></span>
                <button type="button" class="bn-tab active" data-tab="overview"><i class="ti ti-layout-dashboard"></i>Overview</button>
                <button type="button" class="bn-tab" data-tab="leads"><i class="ti ti-target-arrow"></i>Leads</button>
                <button type="button" class="bn-tab" data-tab="customers"><i class="ti ti-users-group"></i>Customers</button>
                <button type="button" class="bn-tab" data-tab="employees"><i class="ti ti-id-badge-2"></i>Employees</button>
                <button type="button" class="bn-tab" data-tab="complaints"><i class="ti ti-tool"></i>Complaints</button>
                <button type="button" class="bn-tab" data-tab="process"><i class="ti ti-git-branch"></i>Process</button>
            </div>
            <div class="bn-filters">
                <div class="bn-dates" id="bnDates">
                    <input type="date" class="bn-date" id="bnFrom" value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    <span style="font-size:11px;color:var(--txt3)">to</span>
                    <input type="date" class="bn-date" id="bnTo" value="{{ now()->format('Y-m-d') }}">
                    <button type="button" class="bn-apply" id="bnApply">Apply</button>
                </div>
                <div class="bn-seg" id="bnPeriod">
                    <span class="bn-ink"></span>
                    <button type="button" class="bn-pbtn active" data-period="MTD">MTD</button>
                    <button type="button" class="bn-pbtn" data-period="YTD">YTD (Apr-Mar)</button>
                    <button type="button" class="bn-pbtn" data-period="CUSTOM">Custom</button>
                </div>
            </div>
        </div>

        {{-- ===== Greeting ===== --}}
        <div class="bn-greet">
            <div class="bn-greet-l">
                <span class="bn-avatar">{{ $bnInitials ?: 'U' }}</span>
                <div>
                    <div class="bn-hello"><span id="bnHello">Welcome back</span>,<b>{{ $bnFirst }}</b></div>
                    <div class="bn-gsub">@if($bnRole)<span class="bn-role">{{ $bnRole }}</span>@endif<span>{{ now()->format('l, d M Y') }}</span></div>
                </div>
            </div>
            <div class="bn-greet-r">
                <span class="bn-ptag"><i class="ti ti-calendar-event"></i><span id="bnPeriodTag">This month</span></span>
                <span class="bn-updated"><span class="bn-live"></span>Updated <b id="bnUpdated">—</b></span>
                <button type="button" class="bn-iconbtn" id="bnRefresh" title="Refresh"><i class="ti ti-refresh"></i></button>
            </div>
        </div>
        <div class="bn-error" id="bnError"></div>

        {{-- ================= OVERVIEW ================= --}}
        <div class="bn-panel active" id="panel-overview">
            <div class="bn-hero bn-reveal">
                <span class="bn-orb"></span>
                <div class="bn-hero-main">
                    <div class="bn-eyebrow"><span class="dot"></span>Blueneba · Business Snapshot</div>
                    <div class="bn-hero-big"><b data-h="leads.new">—</b><span class="bn-growth" data-growth="leads"></span></div>
                    <p>New leads in the selected period · your team's pipeline at a glance</p>
                    <svg class="bn-spark" data-spark="leads.trend" viewBox="0 0 600 80" preserveAspectRatio="none"></svg>
                </div>
                <div class="bn-hero-stat">
                    <div class="bn-htile"><span class="lbl">New customers</span><i class="ti ti-user-plus ic"></i><b data-h="customers.new">—</b><small>added in period</small></div>
                    <div class="bn-htile"><span class="lbl">Present today</span><i class="ti ti-fingerprint ic"></i><b data-h="employees.present">—</b><small>of <span data-h="employees.size">—</span> employees</small></div>
                    <div class="bn-htile"><span class="lbl">Open complaints</span><i class="ti ti-alert-circle ic"></i><b data-h="complaints.open">—</b><small>open + pending</small></div>
                    <div class="bn-htile"><span class="lbl">Running processes</span><i class="ti ti-git-branch ic"></i><b data-h="process.running">—</b><small>pending + in progress</small></div>
                </div>
            </div>

            <div class="bn-slabel">At a Glance</div>
            <div class="bn-kgrid">
                <div class="bn-card bn-kcard amber bn-reveal bn-jump" data-jump="leads" style="--d:.05s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-target-arrow"></i></span><span class="bn-klabel">Lead Conversion</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="leads.converted">—</div><div class="bn-ksub">converted of <span data-k="leads.new">—</span> new</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="leads.conversion" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="leads.conversion" data-fmt="pct">—</span></div>
                    </div>
                    <div class="bn-kfoot"><span class="bn-more">Open Leads <i class="ti ti-arrow-right"></i></span></div>
                </div>
                <div class="bn-card bn-kcard green bn-reveal bn-jump" data-jump="customers" style="--d:.1s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-users-group"></i></span><span class="bn-klabel">Customers</span></div>
                    <div class="bn-kval" data-k="customers.total">—</div>
                    <div class="bn-ksub"><span data-k="customers.active">—</span> active · <span data-k="customers.inactive">—</span> inactive</div>
                    <div class="bn-kfoot"><span class="bn-pill" data-pill="customers"></span></div>
                </div>
                <div class="bn-card bn-kcard purple bn-reveal bn-jump" data-jump="employees" style="--d:.15s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-id-badge-2"></i></span><span class="bn-klabel">Attendance Today</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="employees.present">—</div><div class="bn-ksub"><span data-k="employees.on_leave">—</span> on leave · <span data-k="employees.absent">—</span> not in</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="employees.present_pct" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="employees.present_pct" data-fmt="pct">—</span></div>
                    </div>
                    <div class="bn-kfoot"><span class="bn-more">Open Employees <i class="ti ti-arrow-right"></i></span></div>
                </div>
                <div class="bn-card bn-kcard cyan bn-reveal bn-jump" data-jump="process" style="--d:.2s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-git-branch"></i></span><span class="bn-klabel">Process Completed</span></div>
                    <div class="bn-kval" data-k="process.completed">—</div>
                    <div class="bn-ksub">in period · avg <span data-k="process.avg_days">—</span> days to close</div>
                    <div class="bn-kfoot"><span class="bn-more">Open Process <i class="ti ti-arrow-right"></i></span></div>
                </div>
            </div>

            <div class="bn-slabel">Activity &amp; Attention</div>
            <div class="bn-g21">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon"><i class="ti ti-activity"></i></span><span>Business activity<small>New leads, customers and complaints over time</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas tall"><canvas id="cActivity"></canvas><div class="bn-empty"><i class="ti ti-chart-line"></i>No activity in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#e11d48"><i class="ti ti-bell-ringing"></i></span><span>Needs attention<small>Items waiting for action</small></span></span></div>
                    <div class="bn-alerts" id="ovAlerts"></div>
                </div>
            </div>
            <div class="bn-g3">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#d97706"><i class="ti ti-chart-donut"></i></span><span>Lead status<small>All leads</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cOvLead"></canvas><div class="bn-donut-c"><b data-k="leads.total">—</b><span>Leads</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lOvLead" style="width:100%"></div>
                    </div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#0891b2"><i class="ti ti-progress"></i></span><span>Complaint status<small>In selected period</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cOvCmp"></canvas><div class="bn-donut-c"><b data-k="complaints.new">—</b><span>Complaints</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lOvCmp" style="width:100%"></div>
                    </div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.16s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-git-branch"></i></span><span>Process status<small>All customer processes</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cOvProc"></canvas><div class="bn-donut-c"><b data-k="process.total">—</b><span>Processes</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lOvProc" style="width:100%"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= LEADS ================= --}}
        <div class="bn-panel" id="panel-leads">
            <div class="bn-hero amber bn-reveal">
                <span class="bn-orb"></span>
                <div class="bn-hero-main">
                    <div class="bn-eyebrow"><span class="dot"></span>Blueneba · Lead Pipeline</div>
                    <div class="bn-hero-big"><b data-h="leads.new">—</b><span class="bn-growth" data-growth="leads"></span></div>
                    <p>New leads generated in the selected period</p>
                    <svg class="bn-spark" data-spark="leads.trend" viewBox="0 0 600 80" preserveAspectRatio="none"></svg>
                </div>
                <div class="bn-hero-stat">
                    <div class="bn-htile"><span class="lbl">Converted</span><i class="ti ti-circle-check ic"></i><b data-h="leads.converted">—</b><small>leads won in period</small></div>
                    <div class="bn-htile"><span class="lbl">Conversion</span><i class="ti ti-percentage ic"></i><b data-h="leads.conversion" data-fmt="pct">—</b><small>converted / new</small></div>
                    <div class="bn-htile"><span class="lbl">Opportunities</span><i class="ti ti-bulb ic"></i><b data-h="leads.opp_count">—</b><small>created in period</small></div>
                    <div class="bn-htile"><span class="lbl">Pipeline value</span><i class="ti ti-currency-rupee ic"></i><b data-h="leads.opp_value" data-fmt="money">—</b><small>opportunity amount</small></div>
                </div>
            </div>

            <div class="bn-slabel">Key Metrics</div>
            <div class="bn-kgrid">
                <div class="bn-card bn-kcard amber bn-reveal" style="--d:.05s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-user-plus"></i></span><span class="bn-klabel">New Leads</span></div>
                    <div class="bn-kval" data-k="leads.new">—</div>
                    <div class="bn-ksub">Prev. period <span data-k="leads.prev">—</span></div>
                    <div class="bn-kfoot"><span class="bn-pill" data-pill="leads"></span></div>
                </div>
                <div class="bn-card bn-kcard bn-reveal" style="--d:.1s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-database"></i></span><span class="bn-klabel">Total Leads</span></div>
                    <div class="bn-kval" data-k="leads.total">—</div>
                    <div class="bn-ksub">All leads assigned to your team</div>
                </div>
                <div class="bn-card bn-kcard green bn-reveal" style="--d:.15s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-circle-check"></i></span><span class="bn-klabel">Conversion Rate</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="leads.converted">—</div><div class="bn-ksub">leads converted</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="leads.conversion" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="leads.conversion" data-fmt="pct">—</span></div>
                    </div>
                </div>
                <div class="bn-card bn-kcard purple bn-reveal" style="--d:.2s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-bulb"></i></span><span class="bn-klabel">Pipeline Value</span></div>
                    <div class="bn-kval" data-k="leads.opp_value" data-fmt="money">—</div>
                    <div class="bn-ksub"><span data-k="leads.opp_count">—</span> opportunities in period</div>
                </div>
            </div>

            <div class="bn-slabel">Pipeline Analysis</div>
            <div class="bn-g21">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#d97706"><i class="ti ti-chart-bar"></i></span><span>Lead inflow<small>New leads over time</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas tall"><canvas id="cLeadTrend"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No leads in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-chart-donut"></i></span><span>Lead status<small>All leads</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cLeadStatus"></canvas><div class="bn-donut-c"><b data-k="leads.total">—</b><span>Leads</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lLeadStatus" style="width:100%"></div>
                    </div>
                </div>
            </div>
            <div class="bn-g3">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#0891b2"><i class="ti ti-world"></i></span><span>Lead sources<small>Where leads come from</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas"><canvas id="cLeadSource"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No data</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-trophy"></i></span><span>Top lead owners<small>Leads · converted</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-lb green" id="lbOwners"></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.16s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#d97706"><i class="ti ti-clock"></i></span><span>Latest leads<small>Most recent first</small></span></span><a href="{{ url('leads') }}" class="bn-badge">View all</a></div>
                    <div class="bn-lb bn-feed" id="lbRecentLeads"></div>
                </div>
            </div>
        </div>

        {{-- ================= CUSTOMERS ================= --}}
        <div class="bn-panel" id="panel-customers">
            <div class="bn-hero green bn-reveal">
                <span class="bn-orb"></span>
                <div class="bn-hero-main">
                    <div class="bn-eyebrow"><span class="dot"></span>Blueneba · Customer Network</div>
                    <div class="bn-hero-big"><b data-h="customers.new">—</b><span class="bn-growth" data-growth="customers"></span></div>
                    <p>New customers added in the selected period</p>
                    <svg class="bn-spark" data-spark="customers.trend" viewBox="0 0 600 80" preserveAspectRatio="none"></svg>
                </div>
                <div class="bn-hero-stat">
                    <div class="bn-htile"><span class="lbl">Total customers</span><i class="ti ti-users-group ic"></i><b data-h="customers.total">—</b><small>in your network</small></div>
                    <div class="bn-htile"><span class="lbl">Active</span><i class="ti ti-user-check ic"></i><b data-h="customers.active">—</b><small><span data-h="customers.active_pct" data-fmt="pct">—</span> of total</small></div>
                    <div class="bn-htile"><span class="lbl">Inactive</span><i class="ti ti-user-off ic"></i><b data-h="customers.inactive">—</b><small>marked inactive</small></div>
                    <div class="bn-htile"><span class="lbl">Warranty ending</span><i class="ti ti-shield-x ic"></i><b data-h="customers.warranty_30">—</b><small>in next 30 days</small></div>
                </div>
            </div>

            <div class="bn-slabel">Key Metrics</div>
            <div class="bn-kgrid">
                <div class="bn-card bn-kcard green bn-reveal" style="--d:.05s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-user-plus"></i></span><span class="bn-klabel">New Customers</span></div>
                    <div class="bn-kval" data-k="customers.new">—</div>
                    <div class="bn-ksub">Prev. period <span data-k="customers.prev">—</span></div>
                    <div class="bn-kfoot"><span class="bn-pill" data-pill="customers"></span></div>
                </div>
                <div class="bn-card bn-kcard bn-reveal" style="--d:.1s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-users-group"></i></span><span class="bn-klabel">Total Customers</span></div>
                    <div class="bn-kval" data-k="customers.total">—</div>
                    <div class="bn-ksub">Registered in your network</div>
                </div>
                <div class="bn-card bn-kcard cyan bn-reveal" style="--d:.15s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-user-check"></i></span><span class="bn-klabel">Active Customers</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="customers.active">—</div><div class="bn-ksub"><span data-k="customers.inactive">—</span> inactive</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="customers.active_pct" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="customers.active_pct" data-fmt="pct">—</span></div>
                    </div>
                </div>
                <div class="bn-card bn-kcard red bn-reveal" style="--d:.2s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-shield-x"></i></span><span class="bn-klabel">Warranty Expiring</span></div>
                    <div class="bn-kval" data-k="customers.warranty_30">—</div>
                    <div class="bn-ksub">Warranty ends in next 30 days</div>
                </div>
            </div>

            <div class="bn-slabel">Customer Analysis</div>
            <div class="bn-g21">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-chart-area-line"></i></span><span>Customer growth<small>New customers over time</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas tall"><canvas id="cCustTrend"></canvas><div class="bn-empty"><i class="ti ti-chart-line"></i>No new customers in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-category"></i></span><span>Customer type<small>Network mix</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cCustType"></canvas><div class="bn-donut-c"><b data-k="customers.total">—</b><span>Customers</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lCustType" style="width:100%"></div>
                    </div>
                </div>
            </div>
            <div class="bn-g2">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon"><i class="ti ti-map-2"></i></span><span>State wise<small>Top 10 states by customers</small></span></span></div>
                    <div class="bn-canvas tall"><canvas id="cCustState"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No address data</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-trophy"></i></span><span>Top customer creators<small>Employees adding customers in period</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-lb green" id="lbCreators"></div>
                </div>
            </div>
            <div class="bn-g2">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#e11d48"><i class="ti ti-shield-x"></i></span><span>Warranty expiring soon<small>Next 30 days</small></span></span></div>
                    <div class="bn-lb bn-feed" id="lbWarranty"></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#0891b2"><i class="ti ti-clock"></i></span><span>Recently added<small>Newest customers</small></span></span><a href="{{ url('customers') }}" class="bn-badge">View all</a></div>
                    <div class="bn-lb bn-feed" id="lbRecentCust"></div>
                </div>
            </div>
        </div>

        {{-- ================= EMPLOYEES ================= --}}
        <div class="bn-panel" id="panel-employees">
            <div class="bn-hero purple bn-reveal">
                <span class="bn-orb"></span>
                <div class="bn-hero-main">
                    <div class="bn-eyebrow"><span class="dot"></span>Blueneba · Workforce Today</div>
                    <div class="bn-hero-big"><b data-h="employees.present">—</b><span class="bn-growth"><i class="ti ti-users"></i><span>of <span data-h="employees.size">—</span> active · <span data-h="employees.present_pct" data-fmt="pct">—</span></span></span></div>
                    <p>Employees who punched in today</p>
                    <svg class="bn-spark" data-spark="employees.att_trend" viewBox="0 0 600 80" preserveAspectRatio="none"></svg>
                </div>
                <div class="bn-hero-stat">
                    <div class="bn-htile"><span class="lbl">On leave</span><i class="ti ti-beach ic"></i><b data-h="employees.on_leave">—</b><small>approved leave today</small></div>
                    <div class="bn-htile"><span class="lbl">Not punched in</span><i class="ti ti-user-x ic"></i><b data-h="employees.absent">—</b><small>no attendance today</small></div>
                    <div class="bn-htile"><span class="lbl">Check-ins today</span><i class="ti ti-map-pin ic"></i><b data-h="employees.checkins_today">—</b><small>customer visits</small></div>
                    <div class="bn-htile"><span class="lbl">Avg. daily present</span><i class="ti ti-calendar-stats ic"></i><b data-h="employees.avg_present">—</b><small>on working days in period</small></div>
                </div>
            </div>

            <div class="bn-slabel">Key Metrics</div>
            <div class="bn-kgrid">
                <div class="bn-card bn-kcard purple bn-reveal" style="--d:.05s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-fingerprint"></i></span><span class="bn-klabel">Attendance Today</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="employees.present">—</div><div class="bn-ksub">of <span data-k="employees.size">—</span> employees</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="employees.present_pct" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="employees.present_pct" data-fmt="pct">—</span></div>
                    </div>
                </div>
                <div class="bn-card bn-kcard cyan bn-reveal" style="--d:.1s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-map-pin-check"></i></span><span class="bn-klabel">Customer Visits</span></div>
                    <div class="bn-kval" data-k="employees.checkins">—</div>
                    <div class="bn-ksub">Check-ins in selected period</div>
                </div>
                <div class="bn-card bn-kcard green bn-reveal" style="--d:.15s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-checks"></i></span><span class="bn-klabel">Tasks Completed</span></div>
                    <div class="bn-kval" data-k="employees.tasks_done">—</div>
                    <div class="bn-ksub"><span data-k="employees.tasks_open">—</span> still open</div>
                </div>
                <div class="bn-card bn-kcard amber bn-reveal" style="--d:.2s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-receipt-rupee"></i></span><span class="bn-klabel">Expenses Claimed</span></div>
                    <div class="bn-kval" data-k="employees.expenses.claimed" data-fmt="money">—</div>
                    <div class="bn-ksub"><span data-k="employees.expenses.pending_count">—</span> claims pending · <span data-k="employees.expenses.pending" data-fmt="money">—</span></div>
                </div>
            </div>

            <div class="bn-slabel">Field Activity</div>
            <div class="bn-g21">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-calendar-stats"></i></span><span>Attendance &amp; visits<small>Present employees vs customer check-ins</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas tall"><canvas id="cAttendance"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No attendance in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#e11d48"><i class="ti ti-user-x"></i></span><span>Not punched in today<small>Excludes employees on leave</small></span></span></div>
                    <div class="bn-lb bn-feed" id="lbNotPunched"></div>
                </div>
            </div>
            <div class="bn-g3">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#0891b2"><i class="ti ti-walk"></i></span><span>Top field visitors<small>Check-ins · unique customers</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-lb cyan" id="lbVisitors"></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-list-check"></i></span><span>Tasks by status<small>All tasks of your team</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cTasks"></canvas><div class="bn-donut-c"><b id="tasksTotal">—</b><span>Tasks</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No tasks</div></div>
                        <div class="bn-leglist" id="lTasks" style="width:100%"></div>
                    </div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.16s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-hierarchy-2"></i></span><span>Team by designation<small>Active employees</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cDesig"></canvas><div class="bn-donut-c"><b data-k="employees.size">—</b><span>Employees</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lDesig" style="width:100%"></div>
                    </div>
                </div>
            </div>
            <div class="bn-g2">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#d97706"><i class="ti ti-receipt"></i></span><span>Expenses by status<small>Claim amount in period</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas"><canvas id="cExpenses"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No expenses in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#0891b2"><i class="ti ti-map-pin"></i></span><span>Customer visits trend<small>Check-ins over time</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas"><canvas id="cVisits"></canvas><div class="bn-empty"><i class="ti ti-chart-line"></i>No check-ins in this period</div></div>
                </div>
            </div>
        </div>

        {{-- ================= COMPLAINTS ================= --}}
        <div class="bn-panel" id="panel-complaints">
            <div class="bn-hero cyan bn-reveal">
                <span class="bn-orb"></span>
                <div class="bn-hero-main">
                    <div class="bn-eyebrow"><span class="dot"></span>Blueneba · Service &amp; Complaints</div>
                    <div class="bn-hero-big"><b data-h="complaints.new">—</b><span class="bn-growth" data-growth="complaints" data-invert="1"></span></div>
                    <p>Complaints registered in the selected period</p>
                    <svg class="bn-spark" data-spark="complaints.trend" viewBox="0 0 600 80" preserveAspectRatio="none"></svg>
                </div>
                <div class="bn-hero-stat">
                    <div class="bn-htile"><span class="lbl">Open now</span><i class="ti ti-alert-circle ic"></i><b data-h="complaints.open">—</b><small>open + pending</small></div>
                    <div class="bn-htile"><span class="lbl">Resolved</span><i class="ti ti-circle-check ic"></i><b data-h="complaints.resolved">—</b><small>work done / completed / closed</small></div>
                    <div class="bn-htile"><span class="lbl">Resolution rate</span><i class="ti ti-percentage ic"></i><b data-h="complaints.resolution" data-fmt="pct">—</b><small>of period complaints</small></div>
                    <div class="bn-htile"><span class="lbl">All time</span><i class="ti ti-archive ic"></i><b data-h="complaints.total">—</b><small>total complaints</small></div>
                </div>
            </div>

            <div class="bn-slabel">Key Metrics</div>
            <div class="bn-kgrid">
                <div class="bn-card bn-kcard cyan bn-reveal" style="--d:.05s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-message-report"></i></span><span class="bn-klabel">New Complaints</span></div>
                    <div class="bn-kval" data-k="complaints.new">—</div>
                    <div class="bn-ksub">Prev. period <span data-k="complaints.prev">—</span></div>
                    <div class="bn-kfoot"><span class="bn-pill" data-pill="complaints" data-invert="1"></span></div>
                </div>
                <div class="bn-card bn-kcard red bn-reveal" style="--d:.1s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-alert-triangle"></i></span><span class="bn-klabel">Open Complaints</span></div>
                    <div class="bn-kval" data-k="complaints.open">—</div>
                    <div class="bn-ksub">Open + pending (all time)</div>
                </div>
                <div class="bn-card bn-kcard green bn-reveal" style="--d:.15s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-circle-check"></i></span><span class="bn-klabel">Resolution Rate</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="complaints.resolved">—</div><div class="bn-ksub">resolved in period</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="complaints.resolution" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="complaints.resolution" data-fmt="pct">—</span></div>
                    </div>
                </div>
                <div class="bn-card bn-kcard bn-reveal" style="--d:.2s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-archive"></i></span><span class="bn-klabel">Total Complaints</span></div>
                    <div class="bn-kval" data-k="complaints.total">—</div>
                    <div class="bn-ksub">All time</div>
                </div>
            </div>

            <div class="bn-slabel">Complaint Analysis</div>
            <div class="bn-g21">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#0891b2"><i class="ti ti-chart-line"></i></span><span>Complaint inflow<small>Registered over time</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas tall"><canvas id="cCmpTrend"></canvas><div class="bn-empty"><i class="ti ti-chart-line"></i>No complaints in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#e11d48"><i class="ti ti-progress"></i></span><span>Status<small>Complaints in period</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cCmpStatus"></canvas><div class="bn-donut-c"><b data-k="complaints.new">—</b><span>Complaints</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lCmpStatus" style="width:100%"></div>
                    </div>
                </div>
            </div>
            <div class="bn-g3">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-category"></i></span><span>By division<small>Complaints in period</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas"><canvas id="cCmpDivision"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No data</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#d97706"><i class="ti ti-tool"></i></span><span>By service type<small>Complaints in period</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas"><canvas id="cCmpType"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No data</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.16s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-building-warehouse"></i></span><span>Service centres<small>Assigned · resolved</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-lb green" id="lbCenters"></div>
                </div>
            </div>
        </div>

        {{-- ================= PROCESS MANAGEMENT ================= --}}
        <div class="bn-panel" id="panel-process">
            <div class="bn-hero bn-reveal">
                <span class="bn-orb"></span>
                <div class="bn-hero-main">
                    <div class="bn-eyebrow"><span class="dot"></span>Blueneba · Process Management</div>
                    <div class="bn-hero-big"><b data-h="process.running">—</b><span class="bn-growth"><i class="ti ti-git-branch"></i><span><span data-h="process.pending">—</span> pending · <span data-h="process.in_progress">—</span> in progress</span></span></div>
                    <p>Customer processes currently running</p>
                    <svg class="bn-spark" data-spark="process.started_trend" viewBox="0 0 600 80" preserveAspectRatio="none"></svg>
                </div>
                <div class="bn-hero-stat">
                    <div class="bn-htile"><span class="lbl">Started</span><i class="ti ti-player-play ic"></i><b data-h="process.started">—</b><small>assigned in period</small></div>
                    <div class="bn-htile"><span class="lbl">Completed</span><i class="ti ti-flag-check ic"></i><b data-h="process.completed">—</b><small>closed in period</small></div>
                    <div class="bn-htile"><span class="lbl">Avg. turnaround</span><i class="ti ti-clock-hour-4 ic"></i><b><span data-h="process.avg_days">—</span> days</b><small>start to completion</small></div>
                    <div class="bn-htile"><span class="lbl">Overdue</span><i class="ti ti-hourglass-high ic"></i><b data-h="process.overdue">—</b><small>running 30+ days</small></div>
                </div>
            </div>

            <div class="bn-slabel">Key Metrics</div>
            <div class="bn-kgrid">
                <div class="bn-card bn-kcard bn-reveal" style="--d:.05s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-player-play"></i></span><span class="bn-klabel">Processes Started</span></div>
                    <div class="bn-kval" data-k="process.started">—</div>
                    <div class="bn-ksub">Prev. period <span data-k="process.prev">—</span></div>
                    <div class="bn-kfoot"><span class="bn-pill" data-pill="process"></span></div>
                </div>
                <div class="bn-card bn-kcard green bn-reveal" style="--d:.1s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-flag-check"></i></span><span class="bn-klabel">Overall Completion</span></div>
                    <div class="bn-ring-wrap">
                        <div><div class="bn-kval" data-k="process.completed_all">—</div><div class="bn-ksub">of <span data-k="process.total">—</span> processes</div></div>
                        <div class="bn-ring"><svg width="70" height="70" viewBox="0 0 70 70"><circle class="bg" cx="35" cy="35" r="29"/><circle class="fg" data-ring="process.completion_rate" cx="35" cy="35" r="29" stroke-dasharray="182.2" stroke-dashoffset="182.2"/></svg><span data-k="process.completion_rate" data-fmt="pct">—</span></div>
                    </div>
                </div>
                <div class="bn-card bn-kcard amber bn-reveal" style="--d:.15s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-clock-hour-4"></i></span><span class="bn-klabel">Avg. Turnaround</span></div>
                    <div class="bn-kval"><span data-k="process.avg_days">—</span> <small style="font-size:14px;color:var(--txt3)">days</small></div>
                    <div class="bn-ksub">For processes completed in period</div>
                </div>
                <div class="bn-card bn-kcard red bn-reveal" style="--d:.2s">
                    <div class="bn-khead"><span class="bn-kicon"><i class="ti ti-hourglass-high"></i></span><span class="bn-klabel">Overdue</span></div>
                    <div class="bn-kval" data-k="process.overdue">—</div>
                    <div class="bn-ksub">Running for more than 30 days</div>
                </div>
            </div>

            <div class="bn-slabel">Process Analysis</div>
            <div class="bn-g21">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon"><i class="ti ti-chart-bar"></i></span><span>Started vs completed<small>Processes over time</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-canvas tall"><canvas id="cProcTrend"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No process activity in this period</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#7c3aed"><i class="ti ti-chart-donut"></i></span><span>Status<small>All customer processes</small></span></span></div>
                    <div class="bn-donut-wrap" style="flex-direction:column">
                        <div class="bn-donut"><canvas id="cProcStatus"></canvas><div class="bn-donut-c"><b data-k="process.total">—</b><span>Processes</span></div><div class="bn-empty"><i class="ti ti-chart-donut"></i>No data</div></div>
                        <div class="bn-leglist" id="lProcStatus" style="width:100%"></div>
                    </div>
                </div>
            </div>
            <div class="bn-g2">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-git-branch"></i></span><span>By process<small>Running vs completed</small></span></span></div>
                    <div class="bn-canvas tall"><canvas id="cByProcess"></canvas><div class="bn-empty"><i class="ti ti-chart-bar"></i>No processes yet</div></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#d97706"><i class="ti ti-stairs"></i></span><span>Where processes are waiting<small>Current pending step of running processes</small></span></span></div>
                    <div class="bn-lb amber" id="lbStages"></div>
                </div>
            </div>
            <div class="bn-g2">
                <div class="bn-card bn-chart bn-reveal">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#e11d48"><i class="ti ti-hourglass-high"></i></span><span>Longest running<small>Oldest open processes with progress</small></span></span><a href="{{ url('active_customer_process') }}" class="bn-badge">View all</a></div>
                    <div class="bn-lb" id="lbOldest"></div>
                </div>
                <div class="bn-card bn-chart bn-reveal" style="--d:.08s">
                    <div class="bn-chtitle"><span class="bn-tleft"><span class="bn-chicon" style="--c:#16a34a"><i class="ti ti-trophy"></i></span><span>Top step completers<small>Steps closed · processes touched</small></span></span><span class="bn-badge" data-badge></span></div>
                    <div class="bn-lb green" id="lbProcPerf"></div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const root = document.getElementById('bnDash');
    const PALETTE = ['#2563eb', '#16a34a', '#d97706', '#7c3aed', '#0891b2', '#e11d48', '#0d9488', '#64748b', '#db2777', '#65a30d'];
    const state = { period: 'MTD', tab: 'overview', data: null, charts: {}, periodLabel: '' };

    /* ---------- formatting ---------- */
    const num = n => { n = Number(n) || 0; return (Number.isInteger(n) ? n : Math.round(n * 10) / 10).toLocaleString('en-IN'); };
    function money(n) {
        n = Number(n) || 0; const a = Math.abs(n);
        if (a >= 1e7) return '₹' + (n / 1e7).toFixed(2) + ' Cr';
        if (a >= 1e5) return '₹' + (n / 1e5).toFixed(2) + ' L';
        if (a >= 1e3) return '₹' + (n / 1e3).toFixed(1) + ' K';
        return '₹' + Math.round(n).toLocaleString('en-IN');
    }
    const fmt = (v, f, final) => f === 'money' ? money(v) : f === 'pct' ? Math.round(Number(v) || 0) + '%' : (final ? num(v) : Math.round(Number(v) || 0).toLocaleString('en-IN'));
    const get = (o, path) => path.split('.').reduce((a, k) => (a == null ? undefined : a[k]), o);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    /* ---------- count-up ---------- */
    function countUp(el, target, f) {
        target = Number(target) || 0;
        const dur = 1100, start = performance.now();
        cancelAnimationFrame(el._raf);
        const step = now => {
            const p = Math.min((now - start) / dur, 1), e = 1 - Math.pow(1 - p, 3);
            el.textContent = p < 1 ? fmt(target * e, f) : fmt(target, f, true);
            if (p < 1) el._raf = requestAnimationFrame(step);
        };
        el._raf = requestAnimationFrame(step);
    }

    /* ---------- sliding ink ---------- */
    function moveInk(wrap) {
        const ink = wrap.querySelector('.bn-ink'), act = wrap.querySelector('.active');
        if (!ink || !act) return;
        ink.style.width = act.offsetWidth + 'px';
        ink.style.transform = 'translateX(' + act.offsetLeft + 'px)';
    }

    /* ---------- reveal on scroll ---------- */
    const io = 'IntersectionObserver' in window ? new IntersectionObserver(es => es.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
    }), { threshold: .08 }) : null;
    function reveal(panel) {
        panel.querySelectorAll('.bn-reveal').forEach(el => { el.classList.remove('in'); io ? io.observe(el) : el.classList.add('in'); });
    }

    /* ---------- card spotlight ---------- */
    root.addEventListener('mousemove', e => {
        const c = e.target.closest('.bn-card'); if (!c) return;
        const r = c.getBoundingClientRect();
        c.style.setProperty('--mx', (e.clientX - r.left) + 'px'); c.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });

    /* ---------- chart helpers ---------- */
    if (window.Chart) {
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.plugins.tooltip.backgroundColor = '#0b1324';
        Chart.defaults.plugins.tooltip.padding = 10;
        Chart.defaults.plugins.tooltip.cornerRadius = 10;
        Chart.defaults.plugins.tooltip.titleFont = { weight: '600' };
    }
    const grid = { color: '#eef2f7', drawTicks: false };
    const hasData = arr => (arr || []).some(v => Number(v) > 0);
    const xAxis = { grid: { display: false }, border: { display: false }, ticks: { maxTicksLimit: 15, maxRotation: 0 } };
    const legendTop = { position: 'top', align: 'end', labels: { usePointStyle: true, boxWidth: 8 } };
    function toggleEmpty(id, empty) {
        const e = document.getElementById(id).parentElement.querySelector('.bn-empty');
        if (e) e.classList.toggle('show', empty);
        document.getElementById(id).style.visibility = empty ? 'hidden' : 'visible';
    }
    function make(id, cfg, values) {
        if (state.charts[id]) { state.charts[id].destroy(); delete state.charts[id]; }
        const empty = !hasData(values);
        toggleEmpty(id, empty);
        if (empty || !window.Chart) return;
        state.charts[id] = new Chart(document.getElementById(id), cfg);
    }
    function gradient(id, color) {
        const g = document.getElementById(id).getContext('2d').createLinearGradient(0, 0, 0, 320);
        g.addColorStop(0, color + '55'); g.addColorStop(1, color + '00'); return g;
    }
    const moneyAxis = () => ({ grid, border: { display: false }, beginAtZero: true, ticks: { padding: 8, callback: v => money(v) } });
    const countAxis = () => ({ grid, border: { display: false }, beginAtZero: true, ticks: { padding: 8, precision: 0 } });

    function area(id, label, series, color) {
        make(id, {
            type: 'line',
            data: { labels: series.labels, datasets: [{ label, data: series.data, borderColor: color, backgroundColor: gradient(id, color), fill: true, tension: .4, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 6 }] },
            options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { display: false } }, scales: { y: countAxis(), x: xAxis } }
        }, series.data);
    }
    function donut(id, legendId, rows, isMoney, colors) {
        rows = (rows || []).filter(r => Number(r.value) > 0);
        const vals = rows.map(r => Number(r.value)), total = vals.reduce((a, b) => a + b, 0), pal = colors || PALETTE;
        make(id, {
            type: 'doughnut',
            data: { labels: rows.map(r => r.name), datasets: [{ data: vals, backgroundColor: pal, borderColor: '#fff', borderWidth: 3, hoverOffset: 8 }] },
            options: { maintainAspectRatio: false, cutout: '72%', animation: { animateRotate: true, animateScale: true, duration: 1200 },
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => ' ' + c.label + ': ' + (isMoney ? money(c.parsed) : num(c.parsed)) } } } }
        }, vals);
        const lg = document.getElementById(legendId);
        if (lg) lg.innerHTML = rows.map((r, i) => `<div class="bn-legrow" style="--i:${i}"><span class="sq" style="background:${pal[i % pal.length]}"></span><span class="nm" title="${esc(r.name)}">${esc(r.name)}</span><span class="vl">${isMoney ? money(r.value) : num(r.value)}</span><span class="pc">${total ? Math.round(r.value / total * 100) : 0}%</span></div>`).join('');
    }
    function hbar(id, rows, color, isMoney) {
        rows = rows || [];
        const vals = rows.map(r => Number(r.value));
        make(id, {
            type: 'bar',
            data: { labels: rows.map(r => r.name), datasets: [{ data: vals, backgroundColor: color || PALETTE, borderRadius: 6, borderSkipped: false, maxBarThickness: 22 }] },
            options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => ' ' + (isMoney ? money(c.parsed.x) : num(c.parsed.x)) } } },
                scales: { x: isMoney ? moneyAxis() : countAxis(), y: { grid: { display: false }, border: { display: false }, ticks: { callback(v) { const l = this.getLabelForValue(v); return l.length > 24 ? l.slice(0, 23) + '…' : l; } } } } }
        }, vals);
    }
    const emptyBox = msg => `<div class="bn-empty show" style="position:relative;min-height:160px"><i class="ti ti-mood-empty"></i>${msg}</div>`;
    function leaderboard(elId, rows, opts) {
        const el = document.getElementById(elId); rows = rows || []; opts = opts || {};
        if (!rows.length) { el.innerHTML = emptyBox(opts.empty || 'No data for this period'); return; }
        const max = Math.max(...rows.map(r => Number(r.value) || 0)) || 1;
        el.innerHTML = rows.map((r, i) => `
            <div class="bn-lbrow" style="--i:${i}">
                <span class="bn-rank ${opts.noRank ? '' : (i < 3 ? 'r' + (i + 1) : '')}">${i + 1}</span>
                <div class="bn-lbmain">
                    <div class="bn-lbhead"><span class="bn-lbname" title="${esc(r.name)}">${esc(r.name || '—')}</span><span class="bn-lbval">${opts.money ? money(r.value) : num(r.value)}</span></div>
                    <div class="bn-lbmeta"><span>${opts.meta ? opts.meta(r) : ''}</span></div>
                    <div class="bn-lbtrack"><div class="bn-lbfill" style="--w:${Math.max(3, (Number(r.value) || 0) / max * 100)}%"></div></div>
                </div>
            </div>`).join('');
    }
    function feed(elId, rows, empty, icon) {
        const el = document.getElementById(elId); rows = rows || [];
        if (!rows.length) { el.innerHTML = emptyBox(empty); return; }
        el.innerHTML = rows.map((r, i) => `
            <div class="bn-lbrow" style="--i:${i}">
                <span class="bn-av" style="background:${PALETTE[i % PALETTE.length]}">${icon ? `<i class="ti ${icon}"></i>` : esc((r.name || '?').trim().charAt(0).toUpperCase())}</span>
                <div class="bn-lbmain"><div class="bn-lbname">${esc(r.name)}</div><div class="bn-lbmeta" style="margin:2px 0 0"><span>${esc(r.meta)}</span></div></div>
            </div>`).join('');
    }

    /* ---------- hero sparkline ---------- */
    function spark(svg, series) {
        const d = (series && series.data) || [];
        if (d.length < 2 || !hasData(d)) { svg.innerHTML = ''; return; }
        const max = Math.max(...d), W = 600, H = 70;
        const pts = d.map((v, i) => [i / (d.length - 1) * W, H - (v / max) * (H - 8) + 2]);
        let path = 'M' + pts[0].join(',');
        for (let i = 1; i < pts.length; i++) {
            const [x0, y0] = pts[i - 1], [x1, y1] = pts[i], cx = (x0 + x1) / 2;
            path += ` C${cx},${y0} ${cx},${y1} ${x1},${y1}`;
        }
        const gid = 'g' + Math.random().toString(36).slice(2, 8);
        svg.innerHTML = `<defs><linearGradient id="${gid}" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="currentColor" stop-opacity=".35"/><stop offset="1" stop-color="currentColor" stop-opacity="0"/></linearGradient></defs>
            <path d="${path} L${W},80 L0,80 Z" fill="url(#${gid})"/><path d="${path}" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>`;
        svg.classList.remove('play'); void svg.offsetWidth; svg.classList.add('play');
    }

    /* ---------- generic bindings ---------- */
    function growthInfo(g, invert) {
        if (g === null || g === undefined) return { cls: '', html: '<i class="ti ti-minus"></i>No previous data', short: '<i class="ti ti-minus"></i>No previous data' };
        const up = g >= 0, good = invert ? !up : up, arrow = `<i class="ti ti-trending-${up ? 'up' : 'down'}"></i><b>${up ? '+' : ''}${g}%</b>`;
        return { cls: good ? 'up' : 'down', html: arrow + '<span class="ly">vs prev. period</span>', short: arrow + ' vs prev.' };
    }
    function bindCommon(panel, d) {
        panel.querySelectorAll('[data-k],[data-h]').forEach(el => {
            const v = get(d, el.dataset.k || el.dataset.h);
            if (v !== undefined && v !== null) countUp(el, v, el.dataset.fmt);
        });
        panel.querySelectorAll('[data-growth]').forEach(el => {
            const g = growthInfo(get(d, el.dataset.growth + '.growth'), el.dataset.invert);
            el.className = 'bn-growth ' + g.cls; el.innerHTML = g.html;
        });
        panel.querySelectorAll('[data-pill]').forEach(el => {
            const g = growthInfo(get(d, el.dataset.pill + '.growth'), el.dataset.invert);
            el.className = 'bn-pill ' + g.cls; el.innerHTML = g.short;
        });
        panel.querySelectorAll('[data-ring]').forEach(el => {
            const p = Math.max(0, Math.min(100, Number(get(d, el.dataset.ring)) || 0));
            el.style.strokeDashoffset = 182.2 * (1 - p / 100);
        });
        panel.querySelectorAll('[data-spark]').forEach(el => spark(el, get(d, el.dataset.spark)));
        panel.querySelectorAll('[data-badge]').forEach(el => el.textContent = state.periodLabel);
    }

    const CMP_COLORS = ['#94a3b8', '#f59e0b', '#0891b2', '#16a34a', '#2563eb', '#e11d48'];
    const PROC_COLORS = ['#f59e0b', '#2563eb', '#16a34a', '#94a3b8'];

    /* ---------- per-tab renderers ---------- */
    const render = {
        overview(d) {
            const a = d.overview.activity;
            make('cActivity', {
                type: 'line',
                data: { labels: a.labels, datasets: [
                    { label: 'Leads', data: a.leads, borderColor: '#d97706', backgroundColor: gradient('cActivity', '#d97706'), fill: true, tension: .4, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 },
                    { label: 'Customers', data: a.customers, borderColor: '#16a34a', backgroundColor: 'transparent', tension: .4, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5 },
                    { label: 'Complaints', data: a.complaints, borderColor: '#0891b2', backgroundColor: 'transparent', borderDash: [5, 4], tension: .4, borderWidth: 2, pointRadius: 0, pointHoverRadius: 5 }
                ] },
                options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: legendTop }, scales: { y: countAxis(), x: xAxis } }
            }, [...a.leads, ...a.customers, ...a.complaints]);

            const al = document.getElementById('ovAlerts'), alerts = d.overview.alerts || [];
            al.innerHTML = alerts.length ? alerts.map((x, i) => `
                <a class="bn-alert ${x.tone}" href="${esc(x.link)}" style="--i:${i}">
                    <span class="ic"><i class="ti ${esc(x.icon)}"></i></span>
                    <span class="tx">${esc(x.label)}</span>
                    <b>${num(x.value)}</b><i class="ti ti-chevron-right go"></i>
                </a>`).join('')
                : `<div class="bn-empty show" style="position:relative;min-height:200px"><i class="ti ti-circle-check" style="color:#16a34a"></i>All clear — nothing pending</div>`;

            donut('cOvLead', 'lOvLead', d.leads.by_status);
            donut('cOvCmp', 'lOvCmp', d.complaints.by_status, false, CMP_COLORS);
            donut('cOvProc', 'lOvProc', d.process.by_status, false, PROC_COLORS);
        },
        leads(d) {
            const l = d.leads;
            make('cLeadTrend', {
                type: 'bar',
                data: { labels: l.trend.labels, datasets: [{ label: 'Leads', data: l.trend.data, backgroundColor: '#f59e0b', hoverBackgroundColor: '#d97706', borderRadius: 6, maxBarThickness: 26 }] },
                options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: countAxis(), x: xAxis } }
            }, l.trend.data);
            donut('cLeadStatus', 'lLeadStatus', l.by_status);
            hbar('cLeadSource', l.by_source, '#0891b2');
            leaderboard('lbOwners', l.owners, { meta: r => num(r.meta) + ' converted' });
            feed('lbRecentLeads', l.recent, 'No leads yet');
        },
        customers(d) {
            const c = d.customers;
            area('cCustTrend', 'New customers', c.trend, '#16a34a');
            donut('cCustType', 'lCustType', c.by_type);
            hbar('cCustState', c.by_state, '#2563eb');
            leaderboard('lbCreators', c.creators, { meta: () => 'customers added' });
            feed('lbWarranty', c.warranty_list, 'No warranty expiring in next 30 days', 'ti-shield-x');
            feed('lbRecentCust', c.recent, 'No customers yet');
        },
        employees(d) {
            const t = d.employees;
            make('cAttendance', {
                type: 'bar',
                data: { labels: t.att_trend.labels, datasets: [
                    { type: 'bar', label: 'Present', data: t.att_trend.data, backgroundColor: '#a78bfa', hoverBackgroundColor: '#7c3aed', borderRadius: 6, maxBarThickness: 22, yAxisID: 'y' },
                    { type: 'line', label: 'Check-ins', data: t.chk_trend.data, borderColor: '#0891b2', backgroundColor: '#0891b2', tension: .4, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5, yAxisID: 'y1' }
                ] },
                options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: legendTop },
                    scales: { y: countAxis(), y1: Object.assign(countAxis(), { position: 'right', grid: { display: false } }), x: xAxis } }
            }, [...t.att_trend.data, ...t.chk_trend.data]);
            feed('lbNotPunched', t.not_punched, 'Everyone has punched in 🎉');
            leaderboard('lbVisitors', t.visitors, { meta: r => num(r.meta) + ' unique customers' });
            countUp(document.getElementById('tasksTotal'), (t.tasks_by_status || []).reduce((a, r) => a + Number(r.value), 0));
            donut('cTasks', 'lTasks', t.tasks_by_status);
            donut('cDesig', 'lDesig', t.by_designation);
            const ex = t.expenses.by_status;
            make('cExpenses', {
                type: 'bar',
                data: { labels: ex.map(r => r.name), datasets: [{ data: ex.map(r => r.value), backgroundColor: ['#f59e0b', '#16a34a', '#e11d48', '#2563eb'], borderRadius: 8, maxBarThickness: 46 }] },
                options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => ' ' + money(c.parsed.y) } } }, scales: { y: moneyAxis(), x: xAxis } }
            }, ex.map(r => r.value));
            area('cVisits', 'Check-ins', t.chk_trend, '#0891b2');
        },
        complaints(d) {
            const s = d.complaints;
            area('cCmpTrend', 'Complaints', s.trend, '#0891b2');
            donut('cCmpStatus', 'lCmpStatus', s.by_status, false, CMP_COLORS);
            hbar('cCmpDivision', s.by_division, '#7c3aed');
            hbar('cCmpType', s.by_type, '#d97706');
            leaderboard('lbCenters', s.centers, { meta: r => num(r.meta) + ' resolved' });
        },
        process(d) {
            const p = d.process;
            make('cProcTrend', {
                type: 'bar',
                data: { labels: p.started_trend.labels, datasets: [
                    { label: 'Started', data: p.started_trend.data, backgroundColor: '#93c5fd', hoverBackgroundColor: '#2563eb', borderRadius: 6, maxBarThickness: 20 },
                    { label: 'Completed', data: p.completed_trend.data, backgroundColor: '#86efac', hoverBackgroundColor: '#16a34a', borderRadius: 6, maxBarThickness: 20 }
                ] },
                options: { maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: legendTop }, scales: { y: countAxis(), x: xAxis } }
            }, [...p.started_trend.data, ...p.completed_trend.data]);
            donut('cProcStatus', 'lProcStatus', p.by_status, false, PROC_COLORS);
            const bp = p.by_process || [];
            make('cByProcess', {
                type: 'bar',
                data: { labels: bp.map(r => r.name), datasets: [
                    { label: 'Running', data: bp.map(r => Number(r.running)), backgroundColor: '#f59e0b', borderRadius: 6, maxBarThickness: 22 },
                    { label: 'Completed', data: bp.map(r => Number(r.completed)), backgroundColor: '#16a34a', borderRadius: 6, maxBarThickness: 22 }
                ] },
                options: { indexAxis: 'y', maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: legendTop },
                    scales: { x: Object.assign(countAxis(), { stacked: true }), y: { stacked: true, grid: { display: false }, border: { display: false } } } }
            }, bp.map(r => Number(r.running) + Number(r.completed)));
            leaderboard('lbStages', p.stages, { meta: () => 'processes waiting at this step', noRank: true, empty: 'No running processes' });
            leaderboard('lbProcPerf', p.performers, { meta: r => num(r.meta) + ' processes' });

            const el = document.getElementById('lbOldest'), rows = p.oldest || [];
            el.innerHTML = rows.length ? rows.map((r, i) => `
                <div class="bn-lbrow" style="--i:${i}">
                    <span class="bn-age ${r.days > 30 ? 'late' : ''}">${num(r.days)}<small>days</small></span>
                    <div class="bn-lbmain">
                        <div class="bn-lbhead"><span class="bn-lbname" title="${esc(r.name)}">${esc(r.name)}</span><span class="bn-lbval">${r.pct}%</span></div>
                        <div class="bn-lbmeta"><span>${esc(r.process)}</span><span>${esc(r.steps)} steps</span></div>
                        <div class="bn-lbtrack"><div class="bn-lbfill" style="--w:${Math.max(3, r.pct)}%"></div></div>
                    </div>
                </div>`).join('') : emptyBox('No running processes');
        }
    };

    function renderTab(tab) {
        if (!state.data) return;
        bindCommon(document.getElementById('panel-' + tab), state.data);
        try { render[tab](state.data); } catch (e) { console.error('Dashboard render failed:', tab, e); }
    }

    /* ---------- loading ---------- */
    const bar = document.getElementById('bnLoadbar'), errBox = document.getElementById('bnError'), refreshBtn = document.getElementById('bnRefresh');
    let loadedAt = null;
    function load() {
        root.classList.add('is-loading'); refreshBtn.classList.add('spin'); errBox.style.display = 'none';
        bar.style.opacity = 1; bar.style.width = '35%'; setTimeout(() => bar.style.width = '70%', 300);
        const p = new URLSearchParams({ period: state.period });
        if (state.period === 'CUSTOM') { p.set('from', document.getElementById('bnFrom').value); p.set('to', document.getElementById('bnTo').value); }
        fetch(root.dataset.url + '?' + p, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(r => { if (!r.ok) throw new Error('Server returned ' + r.status); return r.json(); })
            .then(d => {
                state.data = d; state.periodLabel = d.period.label;
                document.getElementById('bnPeriodTag').textContent = d.period.label;
                root.classList.remove('is-loading');
                renderTab(state.tab);
                loadedAt = Date.now(); tick();
            })
            .catch(e => { root.classList.remove('is-loading'); errBox.textContent = 'Could not load dashboard data (' + e.message + '). Please refresh.'; errBox.style.display = 'block'; })
            .finally(() => { refreshBtn.classList.remove('spin'); bar.style.width = '100%'; setTimeout(() => { bar.style.opacity = 0; setTimeout(() => bar.style.width = 0, 400); }, 250); });
    }
    function tick() {
        if (!loadedAt) return;
        const s = Math.round((Date.now() - loadedAt) / 1000);
        document.getElementById('bnUpdated').textContent = s < 10 ? 'just now' : s < 60 ? s + 's ago' : Math.floor(s / 60) + ' min ago';
    }
    setInterval(tick, 15000);

    /* ---------- events ---------- */
    const tabs = document.getElementById('bnTabs'), seg = document.getElementById('bnPeriod');
    function showTab(name) {
        const b = tabs.querySelector(`[data-tab="${name}"]`); if (!b) return;
        tabs.querySelectorAll('.bn-tab').forEach(x => x.classList.toggle('active', x === b)); moveInk(tabs);
        state.tab = name;
        document.querySelectorAll('.bn-panel').forEach(p => p.classList.toggle('active', p.id === 'panel-' + name));
        reveal(document.getElementById('panel-' + name));
        renderTab(name);
        try { history.replaceState(null, '', '#' + name); } catch (e) {}
    }
    tabs.addEventListener('click', e => { const b = e.target.closest('.bn-tab'); if (b && !b.classList.contains('active')) showTab(b.dataset.tab); });
    root.addEventListener('click', e => { const j = e.target.closest('.bn-jump'); if (j) { showTab(j.dataset.jump); window.scrollTo({ top: 0, behavior: 'smooth' }); } });
    seg.addEventListener('click', e => {
        const b = e.target.closest('.bn-pbtn'); if (!b) return;
        seg.querySelectorAll('.bn-pbtn').forEach(x => x.classList.toggle('active', x === b)); moveInk(seg);
        document.getElementById('bnDates').classList.toggle('show', b.dataset.period === 'CUSTOM');
        if (b.dataset.period === 'CUSTOM') return;
        state.period = b.dataset.period; load();
    });
    document.getElementById('bnApply').addEventListener('click', () => { state.period = 'CUSTOM'; load(); });
    refreshBtn.addEventListener('click', load);
    window.addEventListener('resize', () => { moveInk(tabs); moveInk(seg); });

    const h = new Date().getHours();
    document.getElementById('bnHello').textContent = h < 12 ? 'Good morning' : h < 17 ? 'Good afternoon' : 'Good evening';

    requestAnimationFrame(() => { tabs.classList.add('has-ink'); seg.classList.add('has-ink'); moveInk(tabs); moveInk(seg); });
    const initial = (location.hash || '').slice(1);
    if (initial && initial !== 'overview' && tabs.querySelector(`[data-tab="${initial}"]`)) {
        state.tab = initial;
        tabs.querySelectorAll('.bn-tab').forEach(x => x.classList.toggle('active', x.dataset.tab === initial));
        document.querySelectorAll('.bn-panel').forEach(p => p.classList.toggle('active', p.id === 'panel-' + initial));
    }
    reveal(document.getElementById('panel-' + state.tab));
    load();
})();
</script>
</x-app-layout>
