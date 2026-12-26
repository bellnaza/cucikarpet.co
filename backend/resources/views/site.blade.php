<!doctype html>
<html lang="{{ $lang }}">
<head>
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<script>/* motion on? (set before first paint so nothing flashes) */try{if(matchMedia("(prefers-reduced-motion: no-preference)").matches&&"IntersectionObserver" in window)document.documentElement.classList.add("anim")}catch(e){}</script>
@include('partials.meta')
@include('partials.gtm', ['part' => 'head'])
<style>:root{color-scheme:light;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}body{margin:0}img{max-width:100%}[hidden]{display:none!important}
/* booking form */
.book{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:14px}
.book .full{grid-column:1/-1}
@media (max-width:640px){.book{grid-template-columns:1fr}}
input[type=text],input[type=email],input[type=tel],input[type=date],textarea{font:inherit;font-size:.95rem;color:var(--fg);background:var(--bg);border:1px solid var(--line);border-radius:10px;padding:9px 10px;width:100%;min-width:0}
textarea{min-height:72px;resize:vertical}
.okbox{background:var(--sky-soft);border:1.5px solid var(--accent);border-radius:var(--r);padding:16px 18px;display:flex;flex-direction:column;gap:4px}
.okbox b{font-family:var(--f-display);font-size:1.2rem}
.errbox{background:var(--ph-bg);color:var(--ph-fg);border-radius:10px;padding:12px 14px;font-size:.9rem}
.errbox ul{margin:6px 0 0;padding-left:18px}
.hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.bookitems{font-size:.92rem;color:var(--muted)}
select option:disabled{color:#999}
.support{font-size:.85rem;opacity:.85}
.support a{color:inherit}
</style>
@include('partials.schema')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Figtree:wght@400;500;600;700&display=swap">
<style>
/* Layout: brand-blue hero band with a measured rug, care-tag price cards, a working estimate calculator; a second #plan view holds the build plan. */
:root{
  --bg:#F4F7FC; --surface:#FFFFFF; --fg:#0B1A3A; --muted:#55648A; --line:#D8E1F0;
  --brand:#0B3BA8; --brand-deep:#082C80; --on-brand:#FFFFFF; --sky:#BFE4FF; --sky-soft:#E6F3FF;
  --accent:#0B3BA8; --accent-ink:#FFFFFF; --wa:#128C4A; --ph-bg:#FFF3C4; --ph-fg:#6B4E00;
  --rug:#E8F3FF; --rug-line:#0B3BA8;
  --f-display:"Lexend",ui-rounded,"Segoe UI",system-ui,sans-serif;
  --f-body:"Figtree",system-ui,-apple-system,"Segoe UI",sans-serif;
  --r:14px;
}
@media (prefers-color-scheme:dark){:root:not([data-theme="light"]){
  --bg:#060F24; --surface:#0C1A3A; --fg:#E7EDFA; --muted:#9AA9CC; --line:#1E2E57;
  --brand:#0A2F88; --brand-deep:#061E5C; --on-brand:#FFFFFF; --sky:#9FD4FF; --sky-soft:#12264F;
  --accent:#7DB2FF; --accent-ink:#06132E; --wa:#3CCB7F; --ph-bg:#4A3A08; --ph-fg:#FFE48A;
  --rug:#DCEBFF; --rug-line:#0A2F88; color-scheme:dark}}
:root[data-theme="dark"]{
  --bg:#060F24; --surface:#0C1A3A; --fg:#E7EDFA; --muted:#9AA9CC; --line:#1E2E57;
  --brand:#0A2F88; --brand-deep:#061E5C; --on-brand:#FFFFFF; --sky:#9FD4FF; --sky-soft:#12264F;
  --accent:#7DB2FF; --accent-ink:#06132E; --wa:#3CCB7F; --ph-bg:#4A3A08; --ph-fg:#FFE48A;
  --rug:#DCEBFF; --rug-line:#0A2F88; color-scheme:dark}

*{box-sizing:border-box}
body{background:var(--bg);color:var(--fg);font-family:var(--f-body);font-size:16px;line-height:1.6}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);z-index:10;background:var(--brand-deep)}
html[lang="en"] .ms, html:not([lang="en"]) .en{display:none!important}
h1,h2,h3{font-family:var(--f-display);line-height:1.15;text-wrap:balance;margin:0;letter-spacing:-.01em}
h2{font-size:clamp(1.6rem,3.2vw,2.3rem);font-weight:600}
h3{font-size:1.15rem;font-weight:600}
p{margin:0}
a{color:var(--accent)}
:focus-visible{outline:3px solid var(--sky);outline-offset:2px;border-radius:6px}
.wrap{max-width:1120px;margin-inline:auto;padding-left:max(16px,env(safe-area-inset-left,0px));padding-right:max(16px,env(safe-area-inset-right,0px))}
.eyebrow{font-family:var(--f-display);font-size:.78rem;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.lede{color:var(--muted);max-width:60ch}
.tnum{font-variant-numeric:tabular-nums}
mark.ph{background:var(--ph-bg);color:var(--ph-fg);padding:0 .3em;border-radius:4px;font-weight:600}

/* draft strip + header */
.draft{background:var(--ph-bg);color:var(--ph-fg);font-size:.85rem}
.draft .wrap{padding-block:8px}
header.top{position:sticky;top:env(safe-area-inset-top,0px);z-index:20;background:var(--brand-deep);color:var(--on-brand)}
header.top .wrap{display:flex;align-items:center;gap:16px;padding-block:10px;flex-wrap:wrap}
.logo{height:38px;width:auto;display:block}
@media (max-width:640px){.logo{height:32px}}
nav.links{display:flex;gap:4px;margin-left:auto;flex-wrap:wrap}
nav.links a{color:var(--on-brand);text-decoration:none;font-size:.92rem;padding:6px 10px;border-radius:8px;opacity:.88}
nav.links a:hover{opacity:1;background:rgba(255,255,255,.1)}
.seg{display:inline-flex;border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:2px}
.seg a{text-decoration:none;cursor:pointer;font-size:.8rem;font-weight:600;padding:4px 10px;border-radius:999px;color:var(--on-brand)}
.seg a[aria-current]{background:var(--on-brand);color:var(--brand-deep)}
.seg a:focus-visible{outline:2px solid var(--sky)}
.viewtabs{display:flex;gap:6px}
.viewtabs a{color:var(--on-brand);font-size:.8rem;text-decoration:none;padding:4px 10px;border-radius:999px;border:1px solid rgba(255,255,255,.3)}
.viewtabs a[aria-current="page"]{background:var(--sky);color:var(--brand-deep);border-color:var(--sky);font-weight:600}
@media (max-width:820px){nav.links{display:none}.viewtabs{margin-left:auto}}

/* buttons */
.btn{display:inline-flex;align-items:center;gap:8px;font-family:var(--f-display);font-weight:500;font-size:1rem;padding:12px 20px;border-radius:999px;text-decoration:none;border:0;cursor:pointer;line-height:1.2}
.btn-wa{background:var(--wa);color:#fff}
.btn-wa:hover{filter:brightness(1.08)}
.btn-light{background:var(--on-brand);color:var(--brand-deep)}
.btn-go{background:var(--brand);color:#fff;font-weight:600}
.btn-go:hover{filter:brightness(1.12)}
.hero .btn-go{background:var(--sky);color:var(--brand-deep)}
.btn-ghost{background:transparent;color:var(--accent);border:1.5px solid var(--line)}
.btn-ghost:hover{border-color:var(--accent)}
.btn svg{width:18px;height:18px;flex:none}

/* hero */
.hero{background:var(--brand);color:var(--on-brand);overflow:hidden}
.hero .wrap{display:grid;grid-template-columns:1.05fr .95fr;gap:40px;align-items:center;padding-block:56px 64px}
.hero .eyebrow{color:var(--sky)}
.hero h1{font-size:clamp(2.2rem,5.2vw,3.7rem);font-weight:600}
.hero h1 .eyebrow{display:block;margin-bottom:14px;line-height:1.6}
.hero h1 em{font-style:normal;color:var(--sky)}
.hero p.sub{margin-top:18px;font-size:1.12rem;max-width:46ch;opacity:.92}
.hero .ctas{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
.hero .facts{display:flex;gap:24px;flex-wrap:wrap;margin-top:32px;font-size:.9rem}
.hero .facts div{display:flex;flex-direction:column}
.hero .facts b{font-family:var(--f-display);font-size:1.4rem;font-weight:600}
.hero .facts span{opacity:.8}
.rugfig{max-width:100%;width:100%;height:auto;display:block}
@media (max-width:860px){.hero .wrap{grid-template-columns:1fr;padding-block:40px 48px}.rugfig{max-width:440px}}

section.blk{padding-block:72px}
section.blk .head{display:flex;flex-direction:column;gap:10px;margin-bottom:32px}

/* price tags */
.tags{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
@media (max-width:980px){.tags{grid-template-columns:repeat(2,1fr)}}
@media (max-width:520px){.tags{grid-template-columns:1fr}}
.tag{position:relative;background:var(--surface);border:1.5px solid var(--line);border-radius:10px 10px 22px 22px;padding:44px 22px 22px;display:flex;flex-direction:column;gap:6px}
.tag::before{content:"";position:absolute;top:14px;left:50%;width:14px;height:14px;margin-left:-7px;border-radius:50%;background:var(--bg);border:1.5px solid var(--line)}
.tag::after{content:"";position:absolute;top:36px;left:16px;right:16px;border-top:1.5px dashed var(--line)}
.tag .kind{font-family:var(--f-display);font-weight:600;font-size:1.05rem;margin-top:6px}
.tag .rate{font-family:var(--f-display);font-weight:600;font-size:2.4rem;color:var(--accent);line-height:1.1;margin-top:8px}
.tag .rate small{font-size:.95rem;font-weight:500;color:var(--muted)}
.tag .eg{font-size:.88rem;color:var(--muted);margin-top:auto;padding-top:12px;border-top:1px solid var(--line)}
.tag .desc{font-size:.92rem;color:var(--muted)}
.tag.hl{border-color:var(--accent)}
.tag.hl .badge{position:absolute;top:-11px;right:16px;background:var(--accent);color:var(--accent-ink);font-size:.72rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:3px 10px;border-radius:999px}
.note{font-size:.9rem;color:var(--muted);margin-top:20px}

/* calculator */
.calcband{background:var(--sky-soft)}
.calc{display:grid;grid-template-columns:1.6fr 1fr;gap:24px;align-items:start}
@media (max-width:900px){.calc{grid-template-columns:1fr}}
.panel{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:22px;min-width:0}
.row{display:grid;grid-template-columns:minmax(0,1.6fr) 74px 14px 74px 64px minmax(0,1fr) 36px;gap:8px;align-items:end;padding-block:14px;border-bottom:1px solid var(--line)}
.row:first-child{padding-top:0}
.row .x{text-align:center;padding-bottom:10px;color:var(--muted)}
.row .out{text-align:right;padding-bottom:8px;font-variant-numeric:tabular-nums}
.row .out b{display:block;font-family:var(--f-display);font-weight:600}
.row .out span{font-size:.8rem;color:var(--muted)}
label.f{display:flex;flex-direction:column;gap:4px;font-size:.75rem;color:var(--muted);font-weight:600;letter-spacing:.03em;min-width:0}
select,input[type=number]{font:inherit;font-size:.95rem;color:var(--fg);background:var(--bg);border:1px solid var(--line);border-radius:10px;padding:9px 10px;width:100%;min-width:0}
input[type=number]{font-variant-numeric:tabular-nums}
.rm{all:unset;cursor:pointer;width:36px;height:38px;display:grid;place-items:center;border-radius:10px;color:var(--muted)}
.rm:hover{background:var(--bg);color:var(--fg)}
.rm:focus-visible{outline:2px solid var(--accent)}
@media (max-width:560px){
  .row{grid-template-columns:1fr 1fr 1fr;row-gap:10px}
  .row .ftype{grid-column:1 / -1}
  .row .x{display:none}
  .row .out{grid-column:1 / 3;text-align:left;padding:0}
  .row .rm{justify-self:end}
}
.presets{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin-top:16px;font-size:.85rem;color:var(--muted)}
.chip{all:unset;cursor:pointer;font-size:.82rem;font-weight:600;padding:5px 11px;border-radius:999px;border:1px solid var(--line);color:var(--fg);background:var(--bg);font-variant-numeric:tabular-nums}
.chip:hover{border-color:var(--accent)}
.chip:focus-visible{outline:2px solid var(--accent)}
.addrow{margin-top:14px}
.sum{display:flex;flex-direction:column;gap:14px;position:sticky;top:calc(env(safe-area-inset-top,0px) + 72px)}
.sum .line{display:flex;justify-content:space-between;gap:12px;font-variant-numeric:tabular-nums}
.sum .line span:first-child{color:var(--muted)}
.sum .total{font-family:var(--f-display);font-size:2.4rem;font-weight:600;color:var(--accent);line-height:1}
.sum .small{font-size:.85rem;color:var(--muted)}
.copyline{display:flex;gap:8px;flex-wrap:wrap}
.status{font-size:.85rem;color:var(--wa);min-height:1.3em}

/* steps */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;list-style:none;padding:0;margin:0;counter-reset:s}
@media (max-width:900px){.steps{grid-template-columns:repeat(2,1fr)}}
@media (max-width:520px){.steps{grid-template-columns:1fr}}
.steps li{display:flex;flex-direction:column;gap:8px;counter-increment:s;border-top:2px solid var(--accent);padding-top:16px}
.steps li::before{content:counter(s);font-family:var(--f-display);font-weight:600;font-size:.85rem;color:var(--accent)}
.steps p{color:var(--muted);font-size:.95rem}

/* info strip */
.info{display:grid;grid-template-columns:repeat(3,1fr);gap:0;border:1px solid var(--line);border-radius:var(--r);background:var(--surface)}
.info > div{padding:22px;display:flex;flex-direction:column;gap:6px;min-width:0}
.info > div + div{border-left:1px solid var(--line)}
.info .v{font-family:var(--f-display);font-weight:500;font-size:1.1rem}
@media (max-width:760px){.info{grid-template-columns:1fr}.info > div + div{border-left:0;border-top:1px solid var(--line)}}

/* faq */
.faq{display:flex;flex-direction:column;max-width:780px}
.faq details{border-bottom:1px solid var(--line);padding-block:16px}
.faq summary{cursor:pointer;font-family:var(--f-display);font-weight:500;font-size:1.05rem;list-style:none;display:flex;justify-content:space-between;gap:16px}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";color:var(--accent);font-size:1.3rem;line-height:1}
.faq details[open] summary::after{content:"−"}
.faq details p{margin-top:10px;color:var(--muted);max-width:65ch}

/* cta + footer */
.cta{background:var(--brand);color:var(--on-brand)}
.cta .wrap{display:flex;justify-content:space-between;align-items:center;gap:24px;flex-wrap:wrap;padding-block:48px}
.cta h2{max-width:22ch}
footer{background:var(--brand-deep);color:var(--on-brand);font-size:.9rem}
footer .wrap{display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;padding-block:28px}
footer .num{font-family:var(--f-display);font-weight:500;user-select:all}
footer button{all:unset;cursor:pointer;font-size:.8rem;text-decoration:underline;margin-left:8px;opacity:.85}

/* ---------- plan view ---------- */
.planhero{background:var(--brand-deep);color:var(--on-brand)}
.planhero .wrap{padding-block:48px;display:flex;flex-direction:column;gap:12px}
.planhero .eyebrow{color:var(--sky)}
.planhero h1{font-size:clamp(1.9rem,4.4vw,3rem);font-weight:600}
.planhero p{max-width:62ch;opacity:.9}
.toc{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
.toc a{color:var(--on-brand);font-size:.85rem;text-decoration:none;border:1px solid rgba(255,255,255,.3);padding:5px 12px;border-radius:999px}
.toc a:hover{background:rgba(255,255,255,.1)}
.apps{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media (max-width:900px){.apps{grid-template-columns:1fr}}
.app{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:24px;display:flex;flex-direction:column;gap:10px;min-width:0}
.app .who{font-size:.8rem;font-weight:600;color:var(--accent);letter-spacing:.04em;text-transform:uppercase}
.app ul{margin:6px 0 0;padding-left:18px;color:var(--muted);font-size:.94rem;display:flex;flex-direction:column;gap:4px}
.pipe{display:flex;flex-wrap:wrap;gap:8px 6px;align-items:center;list-style:none;padding:0;margin:0}
.pipe li{display:flex;align-items:center;gap:6px}
.pipe .st{font-size:.85rem;font-weight:600;padding:6px 12px;border-radius:999px;background:var(--surface);border:1px solid var(--line);white-space:nowrap}
.pipe .st.t{border-color:var(--accent);color:var(--accent)}
.pipe .ar{color:var(--muted)}
.legend{display:flex;gap:16px;flex-wrap:wrap;font-size:.85rem;color:var(--muted);margin-top:14px}
.legend i{display:inline-block;width:12px;height:12px;border-radius:50%;border:1.5px solid var(--line);vertical-align:-1px;margin-right:6px}
.legend i.t{border-color:var(--accent)}
.tbl{overflow-x:auto;border:1px solid var(--line);border-radius:var(--r);background:var(--surface)}
table{border-collapse:collapse;width:100%;min-width:640px;font-size:.92rem}
th,td{text-align:left;padding:12px 16px;border-bottom:1px solid var(--line);vertical-align:top}
th{font-family:var(--f-display);font-weight:500;font-size:.8rem;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
tr:last-child td{border-bottom:0}
td code{font-family:ui-monospace,"SF Mono",Menlo,monospace;font-size:.84rem;color:var(--accent)}
.phases{display:grid;gap:0;border-left:2px solid var(--line);margin-left:8px}
.phase{position:relative;padding:0 0 28px 28px;display:grid;grid-template-columns:200px 1fr;gap:20px}
.phase::before{content:"";position:absolute;left:-8px;top:4px;width:14px;height:14px;border-radius:50%;background:var(--bg);border:2px solid var(--accent)}
.phase:first-child::before{background:var(--accent)}
.phase .when{display:flex;flex-direction:column;gap:2px}
.phase .when b{font-family:var(--f-display);font-weight:600}
.phase .when span{font-size:.85rem;color:var(--muted)}
.phase ul{margin:0;padding-left:18px;color:var(--muted);display:flex;flex-direction:column;gap:3px}
@media (max-width:640px){.phase{grid-template-columns:1fr;gap:8px}}
.stack{display:grid;grid-template-columns:repeat(2,1fr);gap:0;border:1px solid var(--line);border-radius:var(--r);background:var(--surface)}
.stack > div{padding:18px 20px;border-bottom:1px solid var(--line);display:flex;flex-direction:column;gap:4px;min-width:0}
.stack > div:nth-child(odd){border-right:1px solid var(--line)}
.stack > div:nth-last-child(-n+2){border-bottom:0}
.stack .k{font-size:.8rem;color:var(--muted);font-weight:600;letter-spacing:.04em;text-transform:uppercase}
.stack .v{font-family:var(--f-display);font-weight:500}
.stack p{font-size:.9rem;color:var(--muted)}
@media (max-width:640px){.stack{grid-template-columns:1fr}.stack > div:nth-child(odd){border-right:0}.stack > div:nth-last-child(2){border-bottom:1px solid var(--line)}}
.todo{list-style:none;padding:0;margin:0;display:grid;grid-template-columns:repeat(2,1fr);gap:10px 28px}
.todo li{display:flex;gap:10px;align-items:baseline}
.todo li::before{content:"";flex:none;width:14px;height:14px;border:1.5px solid var(--accent);border-radius:4px;transform:translateY(2px)}
@media (max-width:640px){.todo{grid-template-columns:1fr}}
.alt{background:var(--sky-soft)}
@media (prefers-reduced-motion:no-preference){.btn,.chip,.tag{transition:filter .15s,border-color .15s,background .15s}}
/* pre-payment confirmation (shown before sending the customer to SecurePay) */
.paydlg{border:0;padding:0;border-radius:20px;width:min(480px,calc(100vw - 24px));max-height:calc(100dvh - 24px);background:var(--surface);color:var(--fg);box-shadow:0 24px 70px rgba(6,19,46,.35);overflow:auto}
.paydlg::backdrop{background:rgba(6,19,46,.55);backdrop-filter:blur(3px)}
.paydlg .pd-head{background:var(--brand);color:var(--on-brand);padding:22px 24px 18px;position:relative}
.paydlg .pd-head .eyebrow{color:var(--sky);margin:0 0 4px}
.paydlg .pd-head h3{font-family:var(--f-display);font-size:1.35rem;margin:0;line-height:1.25}
.paydlg .pd-x{position:absolute;top:12px;right:12px;width:36px;height:36px;border-radius:50%;border:0;background:rgba(255,255,255,.14);color:#fff;font-size:1.1rem;cursor:pointer}
.paydlg .pd-x:hover{background:rgba(255,255,255,.26)}
.paydlg .pd-body{padding:20px 24px 22px;display:grid;gap:16px}
.pd-amt{display:flex;align-items:center;justify-content:space-between;gap:12px;background:var(--sky-soft);border:1.5px solid var(--accent);border-radius:var(--r);padding:14px 16px}
.pd-amt span{font-size:.9rem;color:var(--muted)}
.pd-amt b{font-family:var(--f-display);font-size:1.9rem;line-height:1;color:var(--accent)}
.pd-rows{margin:0;display:grid;grid-template-columns:auto 1fr;gap:8px 14px;font-size:.93rem}
.pd-rows dt{color:var(--muted)}
.pd-rows dd{margin:0;font-weight:600;text-align:right;overflow-wrap:anywhere}
.pd-steps{margin:0;padding:0;list-style:none;display:grid;gap:8px;counter-reset:s;font-size:.9rem}
.pd-steps li{display:flex;gap:10px;align-items:flex-start}
.pd-steps li::before{counter-increment:s;content:counter(s);flex:none;width:22px;height:22px;border-radius:50%;background:var(--brand);color:#fff;font-size:.75rem;font-weight:700;display:grid;place-items:center}
.pd-note{font-size:.82rem;color:var(--muted);margin:0;display:flex;gap:8px;align-items:flex-start}
.pd-note svg{flex:none;width:16px;height:16px;margin-top:2px}
.pd-actions{display:grid;gap:8px}
.pd-actions .btn{justify-content:center;width:100%;padding:14px 20px}
.pd-actions .btn[disabled]{opacity:.7;cursor:wait}
@media (max-width:520px){.paydlg{margin:auto auto 0;width:100vw;max-width:100vw;border-radius:20px 20px 0 0;max-height:92dvh}}

/* ---------- hero motion (only when <html class="anim">: motion allowed + JS on) ---------- */
.hero{position:relative;isolation:isolate}
.hero > .wrap{position:relative;z-index:1}
.hero::before{content:"";position:absolute;inset:0;z-index:0;pointer-events:none;
  background:radial-gradient(520px circle at var(--mx,72%) var(--my,38%),rgba(191,228,255,.20),transparent 62%),
             radial-gradient(900px 500px at 110% 120%,rgba(6,30,92,.55),transparent 60%)}
.bubbles{position:absolute;inset:0;z-index:0;pointer-events:none;overflow:hidden;transform:translate3d(0,var(--sy,0px),0)}
.bubbles .b{position:absolute;bottom:-60px;animation:ck-float var(--t,16s) linear var(--w,0s) infinite}
.bubbles .bi{display:block;width:var(--z,20px);height:var(--z,20px);border-radius:50%;
  background:radial-gradient(circle at 32% 30%,rgba(255,255,255,.75),rgba(191,228,255,.16) 45%,rgba(255,255,255,.04) 70%);
  border:1px solid rgba(255,255,255,.28);box-shadow:inset -2px -3px 6px rgba(255,255,255,.12);transition:transform .45s cubic-bezier(.2,.8,.2,1)}
@keyframes ck-float{0%{transform:translate3d(0,0,0);opacity:0}8%{opacity:.9}50%{transform:translate3d(var(--x,20px),-55vh,0)}92%{opacity:.8}100%{transform:translate3d(0,-115vh,0);opacity:0}}
.rugwrap{will-change:transform}
.rugfig{transition:transform .35s cubic-bezier(.2,.8,.2,1),filter .35s;transform:perspective(900px) rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));
  filter:drop-shadow(0 16px 22px rgba(3,14,45,.35))}
.rf-dirt,.rf-sheen{opacity:0}
.rf-spark path{opacity:0;transform-box:fill-box;transform-origin:center}
header.top{transition:box-shadow .3s}
header.top.scrolled{box-shadow:0 8px 28px rgba(3,14,45,.28)}

.anim .hero .rv{animation:ck-rise .8s cubic-bezier(.2,.8,.2,1) calc(var(--d,0) * 90ms + 80ms) both}
@keyframes ck-rise{from{opacity:0;transform:translateY(22px);filter:blur(6px)}to{opacity:1;transform:none;filter:none}}
.anim .hero .htxt{opacity:calc(1 - var(--hp,0) * 1.15);transform:translate3d(0,calc(var(--hp,0) * 46px),0)}
.anim .rugwrap{transform:translate3d(0,calc(var(--hp,0) * -28px),0) scale(calc(1 - var(--hp,0) * .1))}
/* 1. measuring lines draw in */
.anim .rf-dims path{stroke-dasharray:1;stroke-dashoffset:1;animation:ck-draw .7s ease-out .25s forwards}
.anim .rf-labels{animation:ck-fade .5s ease-out .75s both}
@keyframes ck-draw{to{stroke-dashoffset:0}}
@keyframes ck-fade{from{opacity:0}to{opacity:1}}
/* 2. the rug unrolls: the roll travels right while the rug appears behind it */
.anim .rf-rug{animation:ck-unroll 1.25s cubic-bezier(.65,0,.3,1) .35s both}
.anim .rf-roll{animation:ck-roll 1.25s cubic-bezier(.65,0,.3,1) .35s both}
@keyframes ck-unroll{from{clip-path:inset(0 100% 0 0)}to{clip-path:inset(0 0 0 0)}}
@keyframes ck-roll{from{transform:translateX(-286px)}to{transform:none}}
/* 3. a clean sweep washes the dirt away, then sparkles */
.anim .rf-dirt{opacity:1;animation:ck-wash .7s ease-in 1.75s forwards}
@keyframes ck-wash{to{opacity:0}}
.anim .rf-sheen{animation:ck-sweep 1s cubic-bezier(.4,0,.2,1) 1.6s both}
@keyframes ck-sweep{0%{opacity:0;transform:rotate(12deg) translateX(0)}15%{opacity:1}85%{opacity:1}100%{opacity:0;transform:rotate(12deg) translateX(420px)}}
.anim .rf-spark path{animation:ck-pop .6s cubic-bezier(.3,1.6,.5,1) calc(2.3s + var(--k) * .15s) both,ck-twinkle 3.2s ease-in-out calc(3.2s + var(--k) * .7s) infinite}
@keyframes ck-pop{from{opacity:0;transform:scale(0) rotate(-45deg)}to{opacity:1;transform:none}}
@keyframes ck-twinkle{0%,100%{opacity:1;transform:none}50%{opacity:.35;transform:scale(.6) rotate(20deg)}}
/* 4. the price tag drops in */
.anim .rf-tag{animation:ck-tag .8s cubic-bezier(.3,1.4,.5,1) 1.55s both;transform-box:fill-box;transform-origin:20% 0}
@keyframes ck-tag{from{opacity:0;transform:translateY(-26px) rotate(-14deg)}to{opacity:1;transform:none}}
/* sections rise in as they scroll into view */
.anim .rvs{opacity:0;transform:translate3d(0,26px,0);transition:opacity .7s ease,transform .8s cubic-bezier(.2,.8,.2,1);transition-delay:calc(var(--i,0) * 80ms)}
.anim .rvs.in{opacity:1;transform:none}
.hero .ctas .btn{transition:transform .3s cubic-bezier(.2,.8,.2,1),filter .15s}
</style>

</head>
<body>
@include('partials.gtm', ['part' => 'body'])
<header class="top"><div class="wrap">
  <a href="#site" aria-label="cucikarpet.co"><img class="logo" src="{{ asset('assets/cucikarpet-logo.png') }}" alt="cucikarpet.co" width="853" height="204"></a>
  <nav class="links" id="sitenav">
    <a href="#harga"><span class="ms">Harga</span><span class="en">Prices</span></a>
    <a href="#kira"><span class="ms">Kira harga</span><span class="en">Estimate</span></a>
    <a href="#cara"><span class="ms">Cara</span><span class="en">How it works</span></a>
    <a href="#soalan"><span class="ms">Soalan</span><span class="en">FAQ</span></a>
    <a href="{{ route('track.form') }}"><span class="ms">Semak order</span><span class="en">Track order</span></a>
  </nav>
  <div class="seg" role="group" aria-label="Bahasa / Language">
    <a href="{{ url('/') }}" hreflang="ms" lang="ms" aria-label="Bahasa Melayu" @if ($lang === 'ms') aria-current="page" @endif>BM</a>
    <a href="{{ url('/en') }}" hreflang="en" lang="en" aria-label="English" @if ($lang === 'en') aria-current="page" @endif>EN</a>
  </div>
</div></header>

<main id="view-site">
  <section class="hero" id="hero">
    <div class="bubbles" aria-hidden="true"></div>
    <div class="wrap">
    <div class="htxt">
      <h1 class="rv" style="--d:0"><span class="eyebrow"><span class="ms">Cuci karpet KL &amp; Selangor</span><span class="en">Carpet &amp; rug cleaning in KL &amp; Selangor</span></span> <span class="ms">Karpet kotor? Kami <em>ambil, cuci</em> &amp; hantar balik.</span><span class="en">Dirty rug? We <em>pick it up, clean it</em> and bring it back.</span></h1>
      <p class="sub rv" style="--d:2"><span class="ms">Harga ikut keluasan, dari RM2 sekaki persegi. Kira anggaran dalam beberapa saat, kemudian tempah &amp; pilih slot pickup terus di sini.</span><span class="en">Priced by area, from RM2 per square foot. Get an estimate in seconds, then book a pickup slot right here.</span></p>
      <div class="ctas rv" style="--d:3">
        <a class="btn btn-go" href="#tempah"><span class="ms">Tempah sekarang</span><span class="en">Book now</span></a>
        <a class="btn btn-light" href="#kira"><span class="ms">Kira harga</span><span class="en">Get an estimate</span></a>
      </div>
      <div class="facts rv" style="--d:4">
        <div><b class="tnum">RM2–5</b><span><span class="ms">sekaki persegi</span><span class="en">per sq ft</span></span></div>
        <div><b>4</b><span><span class="ms">jenis karpet</span><span class="en">carpet types</span></span></div>
        <div><b class="tnum">5–7</b><span><span class="ms">hari bekerja</span><span class="en">working days</span></span></div>
      </div>
    </div>
    <div class="rugwrap">
    <svg class="rugfig" viewBox="0 0 440 320" role="img" aria-label="{{ $lang === 'en' ? 'Rug 6 × 9 ft = 54 sq ft' : 'Karpet 6 × 9 kaki = 54 sqft' }}">
      <defs>
        <linearGradient id="rf-sheen-g" x1="0" x2="1" y1="0" y2="0">
          <stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".5" stop-color="#fff" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </linearGradient>
        <clipPath id="rf-rugclip"><rect x="44" y="54" width="290" height="208" rx="4"/></clipPath>
      </defs>
      <!-- dimension lines -->
      <g class="rf-dims" stroke="var(--sky)" stroke-width="1.5" fill="none">
        <path pathLength="1" d="M44 30 H330"/><path pathLength="1" d="M44 24 V36"/><path pathLength="1" d="M330 24 V36"/>
        <path pathLength="1" d="M18 54 V262"/><path pathLength="1" d="M12 54 H24"/><path pathLength="1" d="M12 262 H24"/>
      </g>
      <g class="rf-labels" fill="var(--sky)" font-family="Lexend, sans-serif" font-size="13" font-weight="500">
        <text x="187" y="22" text-anchor="middle">9 {{ $lang === 'en' ? 'ft' : 'kaki' }}</text>
        <text x="10" y="162" text-anchor="middle" transform="rotate(-90 10 162)">6 {{ $lang === 'en' ? 'ft' : 'kaki' }}</text>
      </g>
      <g class="rf-rug">
        <!-- fringe -->
        <g stroke="var(--rug)" stroke-width="2" stroke-linecap="round">
          <path d="M44 62 h-10 M44 78 h-10 M44 94 h-10 M44 110 h-10 M44 126 h-10 M44 142 h-10 M44 158 h-10 M44 174 h-10 M44 190 h-10 M44 206 h-10 M44 222 h-10 M44 238 h-10 M44 254 h-10"/>
        </g>
        <!-- rug body -->
        <rect x="44" y="54" width="290" height="208" rx="4" fill="var(--rug)"/>
        <rect x="58" y="68" width="262" height="180" rx="2" fill="none" stroke="var(--rug-line)" stroke-width="2"/>
        <rect x="68" y="78" width="242" height="160" rx="2" fill="none" stroke="var(--rug-line)" stroke-width="1" stroke-dasharray="4 5"/>
        <path d="M189 104 L245 158 L189 212 L133 158 Z" fill="var(--rug-line)"/>
        <path d="M189 126 L223 158 L189 190 L155 158 Z" fill="var(--rug)"/>
        <circle cx="189" cy="158" r="8" fill="var(--rug-line)"/>
        <!-- dirt, washed away by the entry animation -->
        <g class="rf-dirt" fill="#8A6A3C">
          <circle cx="96" cy="100" r="9" opacity=".28"/><circle cx="112" cy="112" r="4" opacity=".3"/>
          <circle cx="262" cy="92" r="7" opacity=".25"/><circle cx="292" cy="206" r="10" opacity=".22"/>
          <circle cx="140" cy="222" r="6" opacity=".3"/><circle cx="232" cy="176" r="5" opacity=".26"/>
          <ellipse cx="300" cy="130" rx="12" ry="6" opacity=".18"/><ellipse cx="88" cy="190" rx="9" ry="5" opacity=".22"/>
        </g>
      </g>
      <g clip-path="url(#rf-rugclip)"><rect class="rf-sheen" x="-56" y="40" width="100" height="240" fill="url(#rf-sheen-g)" transform="rotate(12 0 160)"/></g>
      <g class="rf-roll">
        <!-- roll -->
        <rect x="326" y="46" width="44" height="224" rx="22" fill="var(--sky)"/>
        <rect x="326" y="46" width="44" height="224" rx="22" fill="none" stroke="var(--rug-line)" stroke-width="1.5" opacity=".35"/>
        <ellipse cx="348" cy="258" rx="22" ry="10" fill="var(--rug)" stroke="var(--rug-line)" stroke-width="1.5"/>
        <path d="M348 258 m-14 0 a14 6 0 1 0 28 0 a10 4.5 0 1 0 -20 0 a6 3 0 1 0 12 0" fill="none" stroke="var(--rug-line)" stroke-width="1.2"/>
      </g>
      <g class="rf-spark" fill="#fff">
        <path style="--k:0" d="M112 84 l2.5 7.5 7.5 2.5 -7.5 2.5 -2.5 7.5 -2.5 -7.5 -7.5 -2.5 7.5 -2.5z"/>
        <path style="--k:1" d="M286 112 l2 6 6 2 -6 2 -2 6 -2 -6 -6 -2 6 -2z"/>
        <path style="--k:2" d="M236 222 l3 9 9 3 -9 3 -3 9 -3 -9 -9 -3 9 -3z"/>
      </g>
      <g class="rf-tag">
      <!-- care tag -->
        <path d="M370 120 C 392 120, 392 150, 384 168" stroke="var(--sky)" stroke-width="1.5" fill="none"/>
        <g transform="translate(356 168) rotate(6)">
          <rect width="78" height="96" rx="8" fill="var(--on-brand)"/>
          <circle cx="39" cy="12" r="4" fill="var(--brand)"/>
          <text x="39" y="40" text-anchor="middle" font-family="Lexend, sans-serif" font-size="20" font-weight="600" fill="var(--brand)">54</text>
          <text x="39" y="55" text-anchor="middle" font-family="Figtree, sans-serif" font-size="11" fill="var(--brand)">sqft</text>
          <line x1="12" y1="64" x2="66" y2="64" stroke="var(--brand)" stroke-dasharray="3 3" opacity=".5"/>
          <text x="39" y="82" text-anchor="middle" font-family="Lexend, sans-serif" font-size="12" font-weight="600" fill="var(--brand)">RM172.80</text>
        </g>
      </g>
    </svg>
    </div>
  </div></section>

  <section class="blk" id="harga"><div class="wrap">
    <div class="head">
      <div class="eyebrow"><span class="ms">Senarai harga</span><span class="en">Price list</span></div>
      <h2><span class="ms">Harga cuci karpet ikut keluasan</span><span class="en">Rug cleaning prices by size</span></h2>
      <p class="lede"><span class="ms">Lebar × panjang (kaki) × kadar jenis karpet. Contoh di bawah untuk karpet saiz biasa 5 × 7 kaki (35 sqft).</span><span class="en">Width × length (feet) × the rate for your carpet type. Examples below use a common 5 × 7 ft rug (35 sq ft).</span></p>
    </div>
    <div class="tags" id="tags">
    @foreach ($types as $tp)
      <div class="tag{{ $tp['hl'] ? ' hl' : '' }}">
        @if ($tp['hl'])<span class="badge"><span class="ms">Paling biasa</span><span class="en">Most common</span></span>@endif
        <h3 class="kind"><span class="ms">{{ $tp['ms'] }}</span><span class="en">{{ $tp['en'] }}</span></h3>
        <div class="desc"><span class="ms">{{ $tp['dms'] }}</span><span class="en">{{ $tp['den'] }}</span></div>
        <div class="rate tnum">RM{{ number_format($tp['rate'], 2) }} <small>/ sqft</small></div>
        <div class="eg tnum"><span class="ms">5 × 7 kaki = </span><span class="en">5 × 7 ft = </span><b>RM{{ number_format($tp['rate'] * 35, 2) }}</b></div>
      </div>
    @endforeach
    </div>
    <p class="note"><span class="ms">Ukuran akhir diambil oleh team kami semasa pickup. Tak pasti jenis karpet anda? Pilih yang paling hampir; team kami sahkan semasa pickup.</span><span class="en">Our team takes the final measurement at pickup. Not sure which type you have? Pick the closest; our team checks it at pickup.</span></p>
  </div></section>

  <section class="blk calcband" id="kira"><div class="wrap">
    <div class="head">
      <div class="eyebrow"><span class="ms">Kalkulator</span><span class="en">Calculator</span></div>
      <h2><span class="ms">Kira anggaran harga</span><span class="en">Work out your estimate</span></h2>
      <p class="lede"><span class="ms">Tambah setiap karpet, kemudian teruskan ke borang tempahan di bawah.</span><span class="en">Add each rug, then carry on to the booking form below.</span></p>
    </div>
    <div class="calc">
      <div class="panel">
        <div id="rows"></div>
        <div class="presets"><span class="ms">Saiz biasa:</span><span class="en">Common sizes:</span>
          <button type="button" class="chip" data-w="4" data-l="6">4 × 6</button>
          <button type="button" class="chip" data-w="5" data-l="7">5 × 7</button>
          <button type="button" class="chip" data-w="6" data-l="9">6 × 9</button>
          <button type="button" class="chip" data-w="8" data-l="10">8 × 10</button>
          <span class="ms">(isi karpet terakhir)</span><span class="en">(fills the last rug)</span>
        </div>
        <button type="button" class="btn btn-ghost addrow" id="addrow">+ <span class="ms">Tambah karpet</span><span class="en">Add another rug</span></button>
      </div>
      <aside class="panel sum" aria-live="polite">
        <div class="eyebrow"><span class="ms">Anggaran</span><span class="en">Estimate</span></div>
        <div class="total tnum" id="total">RM0.00</div>
        <div class="line"><span><span class="ms">Jumlah karpet</span><span class="en">Rugs</span></span><span id="tcount">0</span></div>
        <div class="line"><span><span class="ms">Jumlah keluasan</span><span class="en">Total area</span></span><span id="tarea">0 sqft</span></div>
        <div class="line"><span><span class="ms">Kos cucian</span><span class="en">Cleaning</span></span><span id="tsub">RM0.00</span></div>
        <div class="line"><span>Pickup &amp; <span class="ms">hantar</span><span class="en">delivery</span></span><span id="tfee">RM0.00</span></div>
        <p class="small"><span class="ms">Pickup &amp; hantar percuma untuk tempahan RM150 ke atas. Bawah RM150, caj RM15. Harga muktamad selepas karpet diukur semasa pickup.</span><span class="en">Free pickup &amp; delivery for orders of RM150 and above. Below RM150, a RM15 charge applies. Final price is confirmed after we measure at pickup.</span></p>
        <a class="btn btn-go" href="#tempah"><span class="ms">Teruskan tempahan →</span><span class="en">Continue to booking →</span></a>
      </aside>
    </div>
  </div></section>

  <section class="blk" id="tempah"><div class="wrap">
    <div class="head">
      <div class="eyebrow"><span class="ms">Tempah pickup</span><span class="en">Book a pickup</span></div>
      <h2><span class="ms">Tempah terus di sini</span><span class="en">Book right here</span></h2>
      <p class="lede"><span class="ms">Karpet dari kalkulator di atas dihantar bersama tempahan. Pilih tarikh &amp; slot, kemudian bayar deposit {{ (float) $depositPercent }}% daripada anggaran harga secara online (FPX) untuk kunci slot. Deposit ditolak daripada jumlah akhir.</span><span class="en">The rugs from the calculator above are sent with your booking. Choose a date and slot, then pay a {{ (float) $depositPercent }}% deposit of the estimate online (FPX) to lock it in. The deposit comes off your final bill.</span></p>
    </div>
    @if ($errors->any())
      <div class="errbox" role="alert"><b><span class="ms">Semak borang:</span><span class="en">Please check the form:</span></b>
        <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form class="panel" method="post" action="{{ route('booking.store') }}" id="bookform" novalidate>
      @csrf
      <input type="hidden" name="items_json" id="items_json">
      <div class="hp" aria-hidden="true"><label for="website">Website</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
      <p class="bookitems" id="bookitems"></p>
      <div class="book">
        <label class="f" for="b-name"><span><span class="ms">Nama</span><span class="en">Name</span></span><input type="text" id="b-name" name="name" required maxlength="120" value="{{ old('name') }}" autocomplete="name"></label>
        <label class="f" for="b-phone"><span><span class="ms">Telefon</span><span class="en">Phone</span></span><input type="tel" id="b-phone" name="phone" required maxlength="30" value="{{ old('phone') }}" autocomplete="tel" placeholder="012-345 6789"></label>
        <label class="f" for="b-email"><span><span class="ms">Emel (pengesahan &amp; resit)</span><span class="en">Email (confirmation &amp; receipt)</span></span><input type="email" id="b-email" name="email" required maxlength="150" value="{{ old('email') }}" autocomplete="email"></label>
        <label class="f" for="b-area"><span><span class="ms">Kawasan</span><span class="en">Area</span></span><select id="b-area" name="area">@foreach (config('cucikarpet.areas') as $a)<option value="{{ $a }}" @selected(old('area') === $a)>{{ $lang === 'en' ? strtr($a, ['Luar kawasan' => 'Outside this area']) : $a }}</option>@endforeach</select></label>
        <label class="f full" for="b-address"><span><span class="ms">Alamat pickup</span><span class="en">Pickup address</span></span><textarea id="b-address" name="address" required maxlength="500" autocomplete="street-address">{{ old('address') }}</textarea></label>
        <label class="f" for="b-date"><span><span class="ms">Tarikh pickup</span><span class="en">Pickup date</span></span><input type="date" id="b-date" name="pickup_date" required value="{{ old('pickup_date') }}" min="{{ today()->addDay()->toDateString() }}" max="{{ today()->addDays(59)->toDateString() }}"></label>
        <label class="f" for="b-slot"><span>Slot</span><select id="b-slot" name="pickup_slot" required data-url="{{ route('booking.slots') }}">@foreach (config('cucikarpet.slots') as $sl)<option value="{{ $sl }}" @selected(old('pickup_slot') === $sl)>{{ $lang === 'en' ? strtr($sl, ['Pagi' => 'Morning', 'Petang' => 'Afternoon', 'Malam' => 'Evening']) : $sl }}</option>@endforeach</select><small id="slotnote" style="color:var(--muted)"></small></label>
        <label class="f full" for="b-notes"><span><span class="ms">Nota (pilihan)</span><span class="en">Notes (optional)</span></span><textarea id="b-notes" name="notes" maxlength="500" placeholder="">{{ old('notes') }}</textarea></label>
      </div>
      <button type="submit" class="btn btn-go" style="justify-self:start;margin:1rem 0 .75rem"><span class="ms">Teruskan &amp; bayar deposit {{ (float) $depositPercent }}%</span><span class="en">Continue &amp; pay the {{ (float) $depositPercent }}% deposit</span></button>
      <p class="small" style="color:var(--muted);font-size:.85rem"><span class="ms">Harga muktamad selepas karpet diukur semasa pickup. Baki dibayar semasa hantar. Batal sekurang-kurangnya {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum pickup untuk dapatkan semula deposit.</span><span class="en">Final price is confirmed after measuring at pickup. Pay the balance on delivery. Cancel at least {{ config('cucikarpet.refund_cutoff_hours') }} hours before pickup to get the deposit back.</span></p>
    </form>

  <dialog class="paydlg" id="paydlg" aria-labelledby="pd-title">
    <div class="pd-head">
      <p class="eyebrow"><span class="ms">Langkah terakhir</span><span class="en">Last step</span></p>
      <h3 id="pd-title"><span class="ms">Semak &amp; bayar deposit</span><span class="en">Check &amp; pay the deposit</span></h3>
      <button type="button" class="pd-x" data-close aria-label="Tutup / Close">✕</button>
    </div>
    <div class="pd-body">
      <div class="pd-amt"><span><span class="ms">Bayar sekarang (FPX)</span><span class="en">Pay now (FPX)</span></span><b class="tnum" id="pd-deposit"></b></div>
      <dl class="pd-rows">
        <dt><span class="ms">Nama</span><span class="en">Name</span></dt><dd id="pd-name"></dd>
        <dt><span class="ms">Pickup</span><span class="en">Pickup</span></dt><dd id="pd-pickup"></dd>
        <dt><span class="ms">Alamat</span><span class="en">Address</span></dt><dd id="pd-address"></dd>
        <dt><span class="ms">Karpet</span><span class="en">Rugs</span></dt><dd id="pd-items" class="tnum"></dd>
        <dt><span class="ms">Baki semasa hantar</span><span class="en">Balance on delivery</span></dt><dd id="pd-balance" class="tnum"></dd>
      </dl>
      <ol class="pd-steps">
        <li><span><span class="ms">Anda dibawa ke <b>SecurePay</b> untuk bayar deposit {{ (float) $depositPercent }}% melalui FPX (online banking).</span><span class="en">You go to <b>SecurePay</b> to pay the {{ (float) $depositPercent }}% deposit by FPX (online banking).</span></span></li>
        <li><span><span class="ms">Selepas bayar, anda kembali ke cucikarpet.co secara automatik.</span><span class="en">After paying, you come back to cucikarpet.co automatically.</span></span></li>
        <li><span><span class="ms">Kami sahkan tempahan dan hantar emel ke <b data-pd-email></b>.</span><span class="en">We confirm the booking and email <b data-pd-email></b>.</span></span></li>
      </ol>
      <p class="pd-note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg><span><span class="ms">Bayaran diproses dengan selamat oleh SecurePay. Kami tidak menyimpan maklumat bank anda. Batal sekurang-kurangnya {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum pickup untuk dapatkan semula deposit.</span><span class="en">Payment is handled securely by SecurePay. We never see your bank details. Cancel at least {{ config('cucikarpet.refund_cutoff_hours') }} hours before pickup to get the deposit back.</span></span></p>
      <div class="pd-actions">
        <button type="button" class="btn btn-go" id="pd-pay"><span class="ms">Bayar deposit dengan FPX</span><span class="en">Pay the deposit with FPX</span></button>
        <button type="button" class="btn btn-ghost" data-close><span class="ms">Kembali &amp; ubah</span><span class="en">Go back &amp; edit</span></button>
      </div>
    </div>
  </dialog>
  </div></section>

  <section class="blk" id="cara"><div class="wrap">
    <div class="head">
      <div class="eyebrow"><span class="ms">Cara ia berfungsi</span><span class="en">How it works</span></div>
      <h2><span class="ms">Dari rumah anda dan kembali, bersih</span><span class="en">From your door and back, clean</span></h2>
    </div>
    <ol class="steps">
      <li><h3><span class="ms">Tempah online</span><span class="en">Book online</span></h3><p><span class="ms">Kira harga, pilih slot pickup dan bayar deposit {{ (float) $depositPercent }}%. Kami sahkan melalui emel.</span><span class="en">Work out the price, choose a pickup slot and pay a {{ (float) $depositPercent }}% deposit. We confirm by email.</span></p></li>
      <li><h3><span class="ms">Kami ambil</span><span class="en">We pick it up</span></h3><p><span class="ms">Team kami datang, ukur setiap karpet dan pasang tag supaya tidak tertukar.</span><span class="en">Our team comes over, measures each rug and tags it so nothing gets mixed up.</span></p></li>
      <li><h3><span class="ms">Cuci &amp; keringkan</span><span class="en">Wash &amp; dry</span></h3><p><span class="ms">Dicuci ikut jenis fabrik, kemudian dikeringkan sepenuhnya sebelum diperiksa.</span><span class="en">Washed to suit the fabric, then dried completely before a final check.</span></p></li>
      <li><h3><span class="ms">Hantar balik</span><span class="en">Delivered back</span></h3><p><span class="ms">Karpet digulung kemas dan dihantar ke pintu anda. Bayar baki semasa penghantaran.</span><span class="en">Rolled up neatly and delivered to your door. Pay the balance on delivery.</span></p></li>
    </ol>
  </div></section>

  <section class="blk" style="padding-top:0"><div class="wrap">
    <div class="info">
      <div><div class="eyebrow"><span class="ms">Kawasan servis</span><span class="en">Service area</span></div><div class="v"><span class="ms">Lembah Klang: Kuala Lumpur &amp; Selangor</span><span class="en">Klang Valley: Kuala Lumpur &amp; Selangor</span></div><p class="small" style="color:var(--muted);font-size:.9rem"><span class="ms">Cuci karpet di @foreach (config('areas') as $slug => $a)<a href="{{ route('area', $slug) }}">{{ $a['name'] }}</a>, @endforeach Puchong, Kajang, Cheras, Ampang dan Gombak.</span><span class="en">Including Petaling Jaya, Shah Alam, Subang Jaya, Puchong, Klang, Kajang, Cheras, Ampang and Gombak.</span></p><p class="small" style="color:var(--muted);font-size:.9rem"><span class="ms">Luar kawasan? Tanya kami dahulu.</span><span class="en">Outside the area? Ask us first.</span></p></div>
      <div><div class="eyebrow"><span class="ms">Tempoh siap</span><span class="en">Turnaround</span></div><div class="v"><span class="ms">5–7 hari bekerja</span><span class="en">5–7 working days</span></div><p style="color:var(--muted);font-size:.9rem"><span class="ms">Bergantung pada cuaca dan jenis karpet.</span><span class="en">Depends on weather and carpet type.</span></p></div>
      <div><div class="eyebrow">Pickup &amp; <span class="ms">hantar</span><span class="en">delivery</span></div><div class="v"><span class="ms">Percuma dari RM150</span><span class="en">Free from RM150</span></div><p style="color:var(--muted);font-size:.9rem"><span class="ms">Bawah RM150, caj RM15 untuk ambil &amp; hantar.</span><span class="en">Below RM150, RM15 covers pickup and delivery.</span></p></div>
    </div>
  </div></section>

  <section class="blk alt" id="soalan"><div class="wrap">
    <div class="head">
      <div class="eyebrow"><span class="ms">Soalan lazim</span><span class="en">FAQ</span></div>
      <h2><span class="ms">Soalan yang selalu ditanya</span><span class="en">Questions people ask</span></h2>
    </div>
    <div class="faq">
      <details open><summary><span class="ms">Bagaimana harga dikira?</span><span class="en">How is the price worked out?</span></summary><p><span class="ms">Lebar × panjang karpet dalam kaki, didarab dengan kadar jenis karpet. Contoh: karpet Standard 6 × 9 kaki = 54 sqft × RM3.20 = RM172.80. Pickup &amp; hantar percuma untuk tempahan RM150 ke atas; bawah RM150, caj RM15. Team kami ukur semula semasa pickup dan sahkan harga akhir.</span><span class="en">Rug width × length in feet, multiplied by the rate for its type. Example: a 6 × 9 ft Standard rug = 54 sq ft × RM3.20 = RM172.80. Pickup and delivery are free for orders of RM150 and above; below RM150 there is a RM15 charge. Our team re-measures at pickup and confirms the final price.</span></p></details>
      <details><summary><span class="ms">Saya tak pasti jenis karpet saya.</span><span class="en">I'm not sure what type my rug is.</span></summary><p><span class="ms">Pilih jenis yang paling hampir dalam kalkulator. Team kami semak karpet semasa pickup dan sahkan harga sebelum dicuci.</span><span class="en">Pick the closest type in the calculator. Our team checks the rug at pickup and confirms the price before cleaning.</span></p></details>
      <details><summary><span class="ms">Berapa lama karpet saya akan siap?</span><span class="en">How long until my rug is back?</span></summary><p><span class="ms">Biasanya 5–7 hari bekerja dari pickup. Karpet tebal seperti shaggy mungkin ambil masa lebih lama untuk kering.</span><span class="en">Usually 5–7 working days from pickup. Thick rugs such as shaggy can take longer to dry.</span></p></details>
      <details><summary><span class="ms">Cuci karpet dinding-ke-dinding?</span><span class="en">Do you clean wall-to-wall carpet?</span></summary><p><span class="ms">Servis kami untuk karpet gulung dan portable yang boleh dibawa ke tempat cucian kami.</span><span class="en">Our service is for rugs and portable carpets that can be taken to our cleaning facility.</span></p></details>
      <details><summary><span class="ms">Bagaimana cara bayar?</span><span class="en">How do I pay?</span></summary><p><span class="ms">Deposit {{ (float) $depositPercent }}% daripada anggaran harga dibayar online (FPX) semasa tempah untuk kunci slot pickup. Baki dibayar semasa karpet dihantar balik: tunai, DuitNow QR atau pindahan bank.</span><span class="en">A deposit of {{ (float) $depositPercent }}% of the estimate is paid online (FPX) when you book, to lock in the pickup slot. The balance is paid when your rug comes back: cash, DuitNow QR or bank transfer.</span></p></details>
      <details><summary><span class="ms">Boleh saya batal?</span><span class="en">Can I cancel?</span></summary><p><span class="ms">Boleh, melalui pautan dalam emel anda atau halaman <a href="{{ route('track.form') }}">Semak order</a>. Batal sekurang-kurangnya {{ config('cucikarpet.refund_cutoff_hours') }} jam sebelum slot pickup dan deposit dipulangkan melalui pindahan bank. Selepas itu, deposit tidak dipulangkan.</span><span class="en">Yes, from the link in your email or the <a href="{{ route('track.form') }}">Track order</a> page. Cancel at least {{ config('cucikarpet.refund_cutoff_hours') }} hours before the pickup slot and the deposit is refunded by bank transfer. After that, it is not refunded.</span></p></details>
    </div>
  </div></section>

  <section class="cta"><div class="wrap">
    <h2><span class="ms">Karpet anda patut bersih minggu ini.</span><span class="en">Your rug could be clean this week.</span></h2>
    <a class="btn btn-light" href="#tempah"><span class="ms">Tempah pickup</span><span class="en">Book a pickup</span></a>
  </div></section>

  <footer><div class="wrap">
    <img class="logo" src="{{ asset('assets/cucikarpet-logo.png') }}" alt="cucikarpet.co">
    <div class="support"><a href="{{ route('track.form') }}"><span class="ms">Semak tempahan</span><span class="en">Track a booking</span></a> · <span class="ms">Ada soalan?</span><span class="en">Questions?</span> <a href="{{ route('whatsapp') }}" target="_blank" rel="noopener">WhatsApp {{ config('cucikarpet.whatsapp_display') }}</a></div>
    <div style="opacity:.75">© 2026 cucikarpet.co</div>
  </div></footer>
</main>


<script>window.CK_CFG = {!! json_encode(["types" => $types, "freeFrom" => $freeFrom, "pickupFee" => $pickupFee, "depositPercent" => (float) $depositPercent], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};</script>
<script>
(function(){
  var CFG = window.CK_CFG || {}; var FREE_FROM = CFG.freeFrom || 150, PICKUP_FEE = CFG.pickupFee || 15;
  function feeFor(sub){ return sub>0 && sub<FREE_FROM ? PICKUP_FEE : 0; }
  var TYPES = CFG.types;
  var byId = {}; TYPES.forEach(function(t){ byId[t.id]=t; });
  var rows = [{type:"std", w:5, l:7, q:1}];
  var lang = document.documentElement.lang; // set by the server: / is Malay, /en is English
  try {
    localStorage.setItem("ck-lang", lang); // the tracking page opens in the same language
    // Rugs carried over from the other language (see the BM / EN links).
    var kept = JSON.parse(sessionStorage.getItem("ck-rows") || "null"); sessionStorage.removeItem("ck-rows");
    kept = (kept || []).filter(function(r){ return r && byId[r.type]; }); if (kept.length) rows = kept;
  } catch(e){}

  function rm(n){ return "RM" + n.toFixed(2); }
  function num(v){ var n = parseFloat(v); return isFinite(n) && n>0 ? n : 0; }
  function fmt(n){ return (Math.round(n*100)/100).toString(); }
  function t(ms,en){ return lang==="en"?en:ms; }

  // calculator rows
  var rowsEl = document.getElementById("rows");
  function renderRows(){
    rowsEl.innerHTML = rows.map(function(r,i){
      var opts = TYPES.map(function(tp){ return '<option value="'+tp.id+'"'+(tp.id===r.type?' selected':'')+'>'+t(tp.ms,tp.en)+' · RM'+tp.rate.toFixed(2)+'</option>'; }).join("");
      return '<div class="row" data-i="'+i+'">'+
        '<label class="f ftype" for="r'+i+'-type">'+t("Jenis karpet","Carpet type")+'<select id="r'+i+'-type" data-k="type">'+opts+'</select></label>'+
        '<label class="f" for="r'+i+'-w">'+t("Lebar (kaki)","Width (ft)")+'<input id="r'+i+'-w" data-k="w" type="number" inputmode="decimal" min="0" step="0.5" value="'+r.w+'"></label>'+
        '<span class="x">×</span>'+
        '<label class="f" for="r'+i+'-l">'+t("Panjang (kaki)","Length (ft)")+'<input id="r'+i+'-l" data-k="l" type="number" inputmode="decimal" min="0" step="0.5" value="'+r.l+'"></label>'+
        '<label class="f" for="r'+i+'-q">'+t("Kuantiti","Qty")+'<input id="r'+i+'-q" data-k="q" type="number" inputmode="numeric" min="1" step="1" value="'+r.q+'"></label>'+
        '<div class="out"><b id="r'+i+'-amt">RM0.00</b><span id="r'+i+'-sq">0 sqft</span></div>'+
        '<button type="button" class="rm" data-rm="'+i+'" aria-label="'+t("Buang karpet ini","Remove this rug")+'"'+(rows.length<2?' hidden':'')+'>✕</button>'+
      '</div>';
    }).join("");
    update();
  }
  function lineSq(r){ return num(r.w)*num(r.l)*Math.max(1,Math.floor(num(r.q))||1); }
  function update(){
    var total=0, area=0, count=0;
    rows.forEach(function(r,i){
      var sq=lineSq(r), amt=sq*byId[r.type].rate;
      total+=amt; area+=sq; count+=Math.max(1,Math.floor(num(r.q))||1);
      var a=document.getElementById("r"+i+"-amt"), b=document.getElementById("r"+i+"-sq");
      if(a) a.textContent=rm(amt); if(b) b.textContent=fmt(sq)+" sqft";
    });
    var fee=feeFor(total);
    document.getElementById("tsub").textContent=rm(total);
    document.getElementById("tfee").textContent= total>0 && !fee ? t("Percuma","Free") : rm(fee);
    document.getElementById("total").textContent=rm(total+fee);
    document.getElementById("tarea").textContent=fmt(area)+" sqft";
    document.getElementById("tcount").textContent=count;
  }
  rowsEl.addEventListener("input",function(e){
    var row=e.target.closest(".row"); if(!row) return;
    var i=+row.getAttribute("data-i"), k=e.target.getAttribute("data-k"); if(!k) return;
    rows[i][k]=e.target.value; update();
  });
  rowsEl.addEventListener("click",function(e){
    var b=e.target.closest("[data-rm]"); if(!b) return;
    rows.splice(+b.getAttribute("data-rm"),1); renderRows();
  });
  document.getElementById("addrow").addEventListener("click",function(){
    rows.push({type:"std",w:5,l:7,q:1}); renderRows();
    var last=document.getElementById("r"+(rows.length-1)+"-type"); if(last) last.focus();
  });
  document.querySelectorAll(".chip").forEach(function(c){
    c.addEventListener("click",function(){
      var r=rows[rows.length-1]; r.w=+c.getAttribute("data-w"); r.l=+c.getAttribute("data-l");
      var i=rows.length-1; document.getElementById("r"+i+"-w").value=r.w; document.getElementById("r"+i+"-l").value=r.l; update();
    });
  });


  // booking form: send the calculator rows with the booking
  var bookform = document.getElementById("bookform");
  function bookSummary(){
    var el=document.getElementById("bookitems"); if(!el) return;
    var n=rows.reduce(function(s,r){return s+(lineSq(r)>0?Math.max(1,Math.floor(num(r.q))||1):0);},0);
    var sub=rows.reduce(function(s,r){return s+lineSq(r)*byId[r.type].rate;},0);
    el.textContent = n ? t("Karpet dari kalkulator: "+n+" · anggaran "+rm(sub+feeFor(sub)),"Rugs from the calculator: "+n+" · estimate "+rm(sub+feeFor(sub))) : t("Tambah karpet dalam kalkulator di atas dahulu.","Add your rugs in the calculator above first.");
  }
  if (bookform) {
    // Submit → check the form → show the summary dialog → "Bayar" really submits (to SecurePay).
    var dlg = document.getElementById("paydlg"), payBtn = document.getElementById("pd-pay");
    function picked(id){ var o=document.getElementById(id).selectedOptions[0]; return o ? o.getAttribute("data-label") || o.textContent : ""; }
    function val(id){ var el=document.getElementById(id); return el ? el.value.trim() : ""; }
    function fillDialog(items){
      var n=items.reduce(function(s,i){return s+i.q;},0);
      var sub=rows.reduce(function(s,r){return s+lineSq(r)*byId[r.type].rate;},0), est=sub+feeFor(sub);
      var d=new Date(val("b-date")+"T00:00:00");
      var day=isNaN(d) ? val("b-date") : d.toLocaleDateString(lang==="en"?"en-MY":"ms-MY",{weekday:"long",day:"numeric",month:"long",year:"numeric"});
      document.getElementById("pd-name").textContent=val("b-name");
      document.getElementById("pd-pickup").textContent=day+", "+picked("b-slot");
      document.getElementById("pd-address").textContent=val("b-address")+(val("b-area")?", "+picked("b-area"):"");
      document.getElementById("pd-items").textContent=n+t(" karpet · anggaran "," rug"+(n>1?"s":"")+" · estimate ")+rm(est);
      // Preview only: the server works the deposit out again from the carpets it prices.
      var dep=Math.round(est*(CFG.depositPercent||0))/100;
      document.getElementById("pd-deposit").textContent=rm(dep);
      document.getElementById("pd-balance").textContent="± "+rm(Math.max(0,est-dep));
      document.querySelectorAll("[data-pd-email]").forEach(function(b){ b.textContent=val("b-email"); });
    }
    function closeDlg(){ if (dlg.open) dlg.close(); }
    bookform.addEventListener("submit", function(e){
      e.preventDefault();
      var items = rows.filter(function(r){return lineSq(r)>0;}).map(function(r){return {type: byId[r.type].code, w: num(r.w), l: num(r.l), q: Math.max(1,Math.floor(num(r.q))||1)};});
      if (!items.length) { document.getElementById("kira").scrollIntoView(); return; }
      if (!bookform.checkValidity()) { bookform.reportValidity(); return; }
      document.getElementById("items_json").value = JSON.stringify(items);
      if (!dlg || typeof dlg.showModal !== "function") { bookform.submit(); return; } // very old browsers: go straight on
      fillDialog(items);
      dlg.showModal();
      payBtn.focus();
    });
    payBtn.addEventListener("click", function(){
      payBtn.disabled = true;
      payBtn.textContent = t("Membawa anda ke SecurePay…","Taking you to SecurePay…");
      bookform.submit();
    });
    dlg.querySelectorAll("[data-close]").forEach(function(b){ b.addEventListener("click", closeDlg); });
    dlg.addEventListener("click", function(e){ if (e.target === dlg) closeDlg(); }); // click on the backdrop
    // Back button from SecurePay restores this page from cache: make the button usable again.
    window.addEventListener("pageshow", function(){ closeDlg(); if (payBtn.disabled) { payBtn.disabled=false; payBtn.innerHTML=payBtn.getAttribute("data-label"); } });
    payBtn.setAttribute("data-label", payBtn.innerHTML);
    document.getElementById("rows").addEventListener("input", bookSummary);
    document.getElementById("rows").addEventListener("click", function(){ setTimeout(bookSummary, 0); });
    document.getElementById("addrow").addEventListener("click", function(){ setTimeout(bookSummary, 0); });
    document.querySelectorAll(".chip").forEach(function(c){ c.addEventListener("click", function(){ setTimeout(bookSummary, 0); }); });
  }

  // pickup slots already full on the chosen date
  var dateEl = document.getElementById("b-date"), slotEl = document.getElementById("b-slot");
  function checkSlots(){
    if (!dateEl || !slotEl || !dateEl.value) return;
    fetch(slotEl.getAttribute("data-url")+"?tarikh="+encodeURIComponent(dateEl.value), {headers:{Accept:"application/json"}})
      .then(function(r){ return r.ok ? r.json() : {full:[]}; })
      .then(function(d){
        var full = d.full || [], firstFree = null;
        Array.prototype.forEach.call(slotEl.options, function(o){
          o.disabled = full.indexOf(o.value) > -1;
          if (!o.hasAttribute("data-label")) o.setAttribute("data-label", o.textContent);
          o.textContent = o.getAttribute("data-label") + (o.disabled ? t(" (penuh)"," (full)") : "");
          if (!o.disabled && firstFree === null) firstFree = o;
        });
        if (slotEl.selectedOptions[0] && slotEl.selectedOptions[0].disabled && firstFree) firstFree.selected = true;
        document.getElementById("slotnote").textContent = full.length === slotEl.options.length ? t("Tarikh ini penuh. Pilih tarikh lain.","This date is full. Pick another date.") : "";
      }).catch(function(){});
  }
  if (dateEl) { dateEl.addEventListener("change", checkSlots); checkSlots(); }

  // language
  document.querySelectorAll(".seg a").forEach(function(a){
    a.addEventListener("click",function(){ try{ sessionStorage.setItem("ck-rows",JSON.stringify(rows)); }catch(e){} });
  });

  // views: #plan shows the build plan; anything else shows the site
  var PLAN_IDS = ["plan","p-apps","p-flow","p-admin","p-team","p-data","p-stack","p-phase","p-todo"];
  function route(){ return;
    var h=(location.hash||"").slice(1);
    var plan = PLAN_IDS.indexOf(h)>-1;
    document.getElementById("view-site").hidden = plan;
    document.getElementById("view-plan").hidden = !plan;
    document.getElementById("sitenav").style.visibility = plan ? "hidden" : "";
    document.getElementById("tab-site").setAttribute("aria-current", plan?"false":"page");
    document.getElementById("tab-plan").setAttribute("aria-current", plan?"page":"false");
    if(h==="plan"||h==="site") window.scrollTo(0,0);
  }
  window.addEventListener("hashchange",route);
  renderRows(); bookSummary(); route();
})();
</script>

<script>
/* Hero motion: counters, pointer tilt / spotlight / bubbles / magnetic buttons, scroll parallax and reveals.
   Everything is skipped when the visitor asked for reduced motion (no "anim" class). */
(function(){
  var root=document.documentElement, hero=document.getElementById("hero"), header=document.querySelector("header.top");
  if(!hero) return;
  var motion=root.classList.contains("anim");
  var fine=window.matchMedia && matchMedia("(hover: hover) and (pointer: fine)").matches;

  // header shadow once the page moves (works with or without motion)
  function onHeader(){ header && header.classList.toggle("scrolled", window.scrollY>8); }
  window.addEventListener("scroll", onHeader, {passive:true}); onHeader();
  if(!motion) return;

  // counters in the facts row: every number counts up from 0
  // (skipped in a background tab, so the real figures never get stuck at 0)
  if(!document.hidden) hero.querySelectorAll(".facts b").forEach(function(b){
    var txt=b.textContent, nums=txt.match(/\d+/g); if(!nums) return;
    var t0=null, dur=1100, delay=650;
    function frame(ts){
      if(t0===null) t0=ts; var p=Math.min(1,Math.max(0,(ts-t0-delay)/dur)), e=1-Math.pow(1-p,3), i=0;
      b.textContent=txt.replace(/\d+/g,function(n){ return Math.round(+nums[i++]*e); });
      if(p<1) requestAnimationFrame(frame); else b.textContent=txt;
    }
    requestAnimationFrame(frame);
  });

  // soap bubbles (fewer on small screens)
  var layer=hero.querySelector(".bubbles"), n=window.innerWidth<700?7:14, bubbles=[];
  for(var k=0;k<n;k++){
    var b=document.createElement("span"), bi=document.createElement("span"), z=8+Math.random()*34;
    b.className="b"; bi.className="bi";
    b.style.cssText="left:"+(Math.random()*100)+"%;--z:"+z.toFixed(0)+"px;--t:"+(12+Math.random()*14).toFixed(1)+"s;--w:-"+(Math.random()*20).toFixed(1)+"s;--x:"+(Math.random()*60-30).toFixed(0)+"px";
    b.appendChild(bi); layer.appendChild(b); bubbles.push(bi);
  }

  // scroll: fade/lift the hero text, shrink the rug a touch, bubbles drift slower than the page
  var ticking=false;
  function onScroll(){
    if(ticking) return; ticking=true;
    requestAnimationFrame(function(){
      ticking=false;
      var h=hero.offsetHeight, y=window.scrollY; if(y>h+200) return;
      var p=Math.min(1,Math.max(0,y/h));
      hero.style.setProperty("--hp",p.toFixed(3));
      hero.style.setProperty("--sy",(y*0.35).toFixed(1)+"px");
    });
  }
  window.addEventListener("scroll", onScroll, {passive:true}); onScroll();

  // pointer (desktop): spotlight, rug tilt, bubbles move away, buttons pull towards the cursor
  if(fine){
    var rug=hero.querySelector(".rugfig"), btns=[].slice.call(hero.querySelectorAll(".ctas .btn")), mx=0, my=0, pending=false;
    function apply(){
      pending=false;
      var r=hero.getBoundingClientRect();
      hero.style.setProperty("--mx",(mx-r.left)+"px"); hero.style.setProperty("--my",(my-r.top)+"px");
      if(rug){
        var g=rug.getBoundingClientRect(), dx=(mx-(g.left+g.width/2))/(g.width/2), dy=(my-(g.top+g.height/2))/(g.height/2);
        dx=Math.max(-1,Math.min(1,dx)); dy=Math.max(-1,Math.min(1,dy));
        rug.style.setProperty("--ry",(dx*9).toFixed(2)+"deg"); rug.style.setProperty("--rx",(-dy*7).toFixed(2)+"deg");
      }
      bubbles.forEach(function(bi){
        var q=bi.getBoundingClientRect(), cx=q.left+q.width/2, cy=q.top+q.height/2, ddx=cx-mx, ddy=cy-my, d=Math.sqrt(ddx*ddx+ddy*ddy)||1;
        var push=d<140?(140-d)/140*38:0;
        bi.style.transform=push?"translate3d("+(ddx/d*push).toFixed(1)+"px,"+(ddy/d*push).toFixed(1)+"px,0)":"";
      });
      btns.forEach(function(btn){
        var q=btn.getBoundingClientRect(), cx=q.left+q.width/2, cy=q.top+q.height/2, ddx=mx-cx, ddy=my-cy;
        var near=Math.abs(ddx)<q.width/2+40 && Math.abs(ddy)<q.height/2+40;
        btn.style.transform=near?"translate3d("+(ddx*.22).toFixed(1)+"px,"+(ddy*.32).toFixed(1)+"px,0)":"";
      });
    }
    hero.addEventListener("mousemove",function(e){ mx=e.clientX; my=e.clientY; if(!pending){ pending=true; requestAnimationFrame(apply); } });
    hero.addEventListener("mouseleave",function(){
      if(rug){ rug.style.setProperty("--rx","0deg"); rug.style.setProperty("--ry","0deg"); }
      bubbles.forEach(function(bi){ bi.style.transform=""; }); btns.forEach(function(btn){ btn.style.transform=""; });
    });
  }

  // sections rise in when they scroll into view (the payment dialog is left alone)
  var items=[];
  document.querySelectorAll("section.blk > .wrap, section.cta > .wrap").forEach(function(w){
    [].forEach.call(w.children,function(el,i){ if(el.tagName==="DIALOG") return; el.classList.add("rvs"); el.style.setProperty("--i",Math.min(i,4)); items.push(el); });
  });
  var io=new IntersectionObserver(function(entries){
    entries.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add("in"); io.unobserve(en.target); } });
  },{rootMargin:"0px 0px -8% 0px",threshold:.08});
  items.forEach(function(el){ io.observe(el); });
})();
</script>

</body>
</html>
