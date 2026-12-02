<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#0a0e27">
<title>SIBK - Sistem Informasi Bimbingan Konseling | SMK Nurul Qarnain</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/vendor/sweetalert2/sweetalert2.min.css') }}">
<style>
*{margin:0;padding:0;box-sizing:border-box}

:root{
  --primary:#0d5c63;
  --primary-2:#14a0ab;
  --accent:#ffb703;
  --accent-2:#fb8500;
  --pink:#ff006e;
  --purple:#8338ec;
  --blue:#3a86ff;
  --green:#06d6a0;
  --dark:#070a1c;
  --dark-2:#0a0e27;
  --dark-3:#131836;
  --dark-4:#1c2247;
  --gray:#6b7280;
  --text:#e8ecf5;
  --text-dim:#a0a8bd;
  --text-dim-2:#7a8399;
  --line:rgba(255,255,255,.08);
  --line-2:rgba(255,255,255,.12);
  --glass:rgba(255,255,255,.04);
  --glass-2:rgba(255,255,255,.06);
  --grad-primary:linear-gradient(135deg,#0d5c63 0%,#14a0ab 100%);
  --grad-accent:linear-gradient(135deg,#ffb703 0%,#fb8500 100%);
  --grad-mesh:radial-gradient(at 20% 20%,#14a0ab 0%,transparent 50%),radial-gradient(at 80% 20%,#8338ec 0%,transparent 50%),radial-gradient(at 80% 80%,#ff006e 0%,transparent 50%),radial-gradient(at 20% 80%,#ffb703 0%,transparent 50%);
}

html{scroll-behavior:smooth;scroll-padding-top:80px}
body{
  font-family:'Inter',-apple-system,BlinkMacSystemFont,sans-serif;
  color:var(--text);
  background:var(--dark);
  overflow-x:hidden;
  line-height:1.6;
  -webkit-font-smoothing:antialiased;
}
h1,h2,h3,h4{font-family:'Space Grotesk',sans-serif;letter-spacing:-.02em;line-height:1.15}

/* ============ NAVBAR ============ */
.navbar{
  position:fixed;top:0;left:0;width:100%;z-index:1000;
  padding:16px 0;transition:all .4s cubic-bezier(.4,0,.2,1);
}
.navbar.scrolled{
  background:rgba(7,10,28,.85);
  backdrop-filter:blur(24px) saturate(180%);
  -webkit-backdrop-filter:blur(24px) saturate(180%);
  padding:10px 0;
  border-bottom:1px solid var(--line);
}
.nav-wrap{max-width:1280px;margin:0 auto;padding:0 24px;display:flex;justify-content:space-between;align-items:center;gap:20px}
.brand{display:flex;align-items:center;gap:12px;text-decoration:none;color:var(--text);font-weight:700;font-size:1.05rem;transition:transform .3s}
.brand:hover{transform:translateY(-2px)}

/* BRAND ICON - LOGO IMAGE */
.brand-icon{
  width:48px;height:48px;border-radius:14px;
  background:var(--grad-primary);
  display:grid;place-items:center;
  box-shadow:0 8px 24px rgba(20,160,171,.4);
  position:relative;overflow:hidden;
  padding:5px;
  flex-shrink:0;
}
.brand-icon img{
  width:100%;
  height:100%;
  object-fit:contain;
  position:relative;
  z-index:1;
}
.brand-icon::after{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,transparent 40%,rgba(255,255,255,.4) 50%,transparent 60%);
  transform:translateX(-100%);
  animation:shine 3s infinite;
  pointer-events:none;
  z-index:2;
}
@keyframes shine{100%{transform:translateX(100%)}}
.brand-text small{display:block;font-size:.68rem;font-weight:500;color:var(--text-dim);letter-spacing:.5px;text-transform:uppercase}

.nav-links{display:flex;gap:4px;list-style:none;align-items:center}
.nav-links a{
  color:var(--text-dim);text-decoration:none;
  font-weight:500;font-size:.88rem;padding:10px 16px;
  border-radius:10px;transition:all .3s;
}
.nav-links a:hover{color:var(--text);background:var(--glass-2)}
.nav-cta{
  background:var(--grad-accent)!important;color:var(--dark)!important;
  font-weight:700!important;padding:11px 22px!important;
  box-shadow:0 8px 24px rgba(255,183,3,.35);
}
.nav-cta:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(255,183,3,.5)!important}

.burger{display:none;flex-direction:column;gap:5px;background:none;border:none;cursor:pointer;padding:8px;z-index:1001}
.burger span{width:24px;height:2.5px;background:var(--text);border-radius:3px;transition:all .3s}
.burger.active span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.burger.active span:nth-child(2){opacity:0}
.burger.active span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}

/* ============ HERO ============ */
.hero{
  position:relative;min-height:100vh;
  display:grid;place-items:center;
  overflow:hidden;isolation:isolate;
  background:var(--dark-2);
}
.hero-bg{
  position:absolute;inset:0;z-index:-2;
  background:linear-gradient(135deg,#05081a 0%,#0a0e27 40%,#0d2a3a 100%);
}
.hero-bg::before{
  content:'';position:absolute;inset:0;
  background:var(--grad-mesh);opacity:.3;
  animation:meshMove 20s ease-in-out infinite;
}
@keyframes meshMove{
  0%,100%{transform:translate(0,0) rotate(0)}
  50%{transform:translate(-40px,-30px) rotate(5deg)}
}
.hero-grid{
  position:absolute;inset:0;z-index:-1;opacity:.12;
  background-image:
    linear-gradient(rgba(20,160,171,.6) 1px,transparent 1px),
    linear-gradient(90deg,rgba(20,160,171,.6) 1px,transparent 1px);
  background-size:80px 80px;
  mask-image:radial-gradient(ellipse at center,#000 20%,transparent 75%);
  -webkit-mask-image:radial-gradient(ellipse at center,#000 20%,transparent 75%);
}

.blob{position:absolute;border-radius:50%;filter:blur(100px);opacity:.4;pointer-events:none;z-index:-1}
.blob.b1{width:500px;height:500px;background:#14a0ab;top:-150px;left:-100px;animation:float1 15s ease-in-out infinite}
.blob.b2{width:450px;height:450px;background:#8338ec;bottom:-150px;right:-100px;animation:float2 18s ease-in-out infinite}
.blob.b3{width:350px;height:350px;background:#ff006e;top:40%;right:20%;animation:float1 20s ease-in-out infinite}
@keyframes float1{0%,100%{transform:translate(0,0)}50%{transform:translate(60px,-40px)}}
@keyframes float2{0%,100%{transform:translate(0,0)}50%{transform:translate(-50px,50px)}}

.hero-content{
  position:relative;z-index:5;text-align:center;
  padding:120px 24px 80px;max-width:960px;margin:0 auto;width:100%;
}
.hero-pill{
  display:inline-flex;align-items:center;gap:10px;
  padding:8px 18px;border-radius:100px;
  background:var(--glass-2);border:1px solid var(--line-2);
  backdrop-filter:blur(12px);
  color:var(--text);font-size:.78rem;font-weight:600;letter-spacing:.3px;
  margin-bottom:28px;
  animation:fadeUp .8s .2s both;
}
.hero-pill .dot-live{
  width:8px;height:8px;border-radius:50%;background:var(--green);
  box-shadow:0 0 12px var(--green);
  animation:pulse 2s infinite;
}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}

.hero h1{
  font-size:clamp(2.2rem,6vw,4.5rem);font-weight:700;
  color:var(--text);margin-bottom:22px;
  animation:fadeUp .8s .4s both;
}
.hero h1 .grad{
  background:linear-gradient(135deg,#ffb703 0%,#ff006e 50%,#8338ec 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  background-clip:text;
}
.hero p{
  font-size:clamp(1rem,1.8vw,1.18rem);
  color:var(--text-dim);max-width:620px;margin:0 auto 36px;
  line-height:1.7;font-weight:400;
  animation:fadeUp .8s .6s both;
}
.hero-cta{
  display:flex;gap:14px;justify-content:center;flex-wrap:wrap;
  animation:fadeUp .8s .8s both;
}
@keyframes fadeUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}

.btn{
  display:inline-flex;align-items:center;gap:10px;
  padding:15px 30px;border-radius:14px;
  font-weight:600;font-size:.95rem;text-decoration:none;
  transition:all .3s cubic-bezier(.4,0,.2,1);
  cursor:pointer;border:none;font-family:inherit;
  white-space:nowrap;
}
.btn-accent{
  background:var(--grad-accent);color:var(--dark);
  box-shadow:0 10px 30px rgba(255,183,3,.4);
}
.btn-accent:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(255,183,3,.55)}
.btn-glass{
  background:var(--glass-2);color:var(--text);
  border:1px solid var(--line-2);
  backdrop-filter:blur(12px);
}
.btn-glass:hover{background:rgba(255,255,255,.1);transform:translateY(-3px);border-color:rgba(255,255,255,.25)}

/* Hero Stats */
.hero-stats{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:16px;margin-top:70px;max-width:720px;margin-left:auto;margin-right:auto;
  animation:fadeUp .8s 1s both;
}
.hero-stat{
  padding:20px 12px;border-radius:16px;
  background:var(--glass-2);border:1px solid var(--line-2);
  backdrop-filter:blur(12px);text-align:center;
  transition:all .3s;
}
.hero-stat:hover{background:rgba(255,255,255,.09);transform:translateY(-4px);border-color:rgba(255,183,3,.3)}
.hero-stat .num{
  font-family:'Space Grotesk',sans-serif;
  font-size:clamp(1.5rem,3vw,2rem);font-weight:700;
  background:linear-gradient(135deg,#ffb703,#14a0ab);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  background-clip:text;
}
.hero-stat .lbl{font-size:.78rem;color:var(--text-dim);margin-top:4px;font-weight:500}

.scroll-down{
  position:absolute;bottom:30px;left:50%;transform:translateX(-50%);
  display:flex;flex-direction:column;align-items:center;gap:8px;
  color:var(--text-dim-2);font-size:.7rem;letter-spacing:2px;
  text-transform:uppercase;font-weight:600;z-index:5;
  animation:fadeUp .8s 1.2s both;
}
.scroll-down .mouse{
  width:24px;height:38px;border:2px solid var(--text-dim-2);
  border-radius:12px;position:relative;
}
.scroll-down .mouse::before{
  content:'';position:absolute;top:7px;left:50%;transform:translateX(-50%);
  width:3px;height:7px;background:var(--accent);border-radius:2px;
  animation:scrollAnim 2s infinite;
}
@keyframes scrollAnim{0%{opacity:1;top:7px}100%{opacity:0;top:20px}}

/* ============ SECTION BASE ============ */
section{position:relative;padding:100px 24px}
.container{max-width:1200px;margin:0 auto;width:100%}

.section-head{text-align:center;margin-bottom:60px}
.tag{
  display:inline-flex;align-items:center;gap:8px;
  padding:7px 16px;border-radius:100px;
  background:linear-gradient(135deg,rgba(20,160,171,.15),rgba(131,56,236,.15));
  color:var(--primary-2);
  font-size:.75rem;font-weight:700;letter-spacing:1.2px;
  text-transform:uppercase;margin-bottom:18px;
  border:1px solid rgba(20,160,171,.25);
}
.tag i{color:var(--accent)}
.section-head h2{
  font-size:clamp(1.8rem,4vw,3rem);font-weight:700;
  color:var(--text);margin-bottom:14px;
}
.section-head h2 .grad-text{
  background:var(--grad-accent);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  background-clip:text;
}
.section-head p{
  color:var(--text-dim);font-size:1.05rem;
  max-width:580px;margin:0 auto;line-height:1.7;
}

/* ============ FITUR (BENTO) ============ */
.features{background:var(--dark-2)}
.bento{
  display:grid;
  grid-template-columns:repeat(6,1fr);
  grid-auto-rows:minmax(180px,auto);
  gap:18px;
}
.bento-card{
  background:var(--dark-3);
  border:1px solid var(--line);
  border-radius:22px;padding:32px 28px;
  transition:all .4s cubic-bezier(.4,0,.2,1);
  position:relative;overflow:hidden;
  display:flex;flex-direction:column;
}
.bento-card::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,transparent 0%,rgba(20,160,171,.06) 100%);
  opacity:0;transition:opacity .4s;
}
.bento-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 50px rgba(0,0,0,.4);
  border-color:rgba(20,160,171,.3);
}
.bento-card:hover::before{opacity:1}

.bento-1{
  grid-column:span 3;grid-row:span 2;
  background:linear-gradient(135deg,#0d5c63 0%,#14a0ab 100%);
  color:var(--dark);border:none;
  box-shadow:0 20px 60px rgba(20,160,171,.3);
}
.bento-1 .b-icon{background:rgba(7,10,28,.2);color:var(--dark)}
.bento-1 h3{color:var(--dark);font-size:1.5rem}
.bento-1 p{color:rgba(7,10,28,.85)}
.bento-1::after{
  content:'';position:absolute;top:-100px;right:-100px;
  width:300px;height:300px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,183,3,.4) 0%,transparent 70%);
  pointer-events:none;
}
.bento-2{grid-column:span 3}
.bento-3{grid-column:span 3}
.bento-4{grid-column:span 2}
.bento-5{grid-column:span 2}
.bento-6{grid-column:span 2}

.b-icon{
  width:56px;height:56px;border-radius:16px;
  display:grid;place-items:center;
  font-size:1.35rem;margin-bottom:20px;
  background:linear-gradient(135deg,rgba(20,160,171,.2),rgba(131,56,236,.2));
  color:var(--primary-2);transition:transform .4s;
  flex-shrink:0;
  border:1px solid rgba(20,160,171,.2);
}
.bento-card:hover .b-icon{transform:scale(1.1) rotate(-6deg)}
.bento-2 .b-icon{background:linear-gradient(135deg,#ff006e,#8338ec);color:#fff;box-shadow:0 8px 24px rgba(255,0,110,.4);border:none}
.bento-3 .b-icon{background:var(--grad-accent);color:var(--dark);box-shadow:0 8px 24px rgba(255,183,3,.4);border:none}
.bento-4 .b-icon{background:linear-gradient(135deg,#8338ec,#3a86ff);color:#fff;box-shadow:0 8px 24px rgba(131,56,236,.4);border:none}
.bento-5 .b-icon{background:linear-gradient(135deg,#06d6a0,#14a0ab);color:var(--dark);box-shadow:0 8px 24px rgba(6,214,160,.4);border:none}
.bento-6 .b-icon{background:linear-gradient(135deg,#3a86ff,#14a0ab);color:#fff;box-shadow:0 8px 24px rgba(58,134,255,.4);border:none}

.bento-card h3{font-size:1.15rem;font-weight:700;margin-bottom:10px;color:var(--text);position:relative;z-index:1}
.bento-card p{color:var(--text-dim);font-size:.92rem;line-height:1.65;position:relative;z-index:1;flex:1}
.bento-1 p{color:rgba(7,10,28,.8)}

/* ============ LAYANAN ============ */
.services{background:var(--dark);overflow:hidden}
.services::before{
  content:'';position:absolute;top:-200px;right:-200px;
  width:600px;height:600px;border-radius:50%;
  background:radial-gradient(circle,rgba(20,160,171,.15) 0%,transparent 70%);
  pointer-events:none;
}
.services::after{
  content:'';position:absolute;bottom:-200px;left:-200px;
  width:500px;height:500px;border-radius:50%;
  background:radial-gradient(circle,rgba(255,183,3,.1) 0%,transparent 70%);
  pointer-events:none;
}

.services-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:22px;position:relative;z-index:1;
}
.svc{
  background:var(--dark-3);
  border:1px solid var(--line);
  border-radius:24px;padding:32px 28px;
  transition:all .4s cubic-bezier(.4,0,.2,1);
  position:relative;overflow:hidden;
}
.svc::before{
  content:'';position:absolute;top:0;left:0;right:0;height:3px;
  background:var(--grad-primary);
  transform:scaleX(0);transform-origin:left;
  transition:transform .4s;
}
.svc:hover{
  background:var(--dark-4);
  transform:translateY(-8px);
  border-color:rgba(20,160,171,.3);
  box-shadow:0 24px 60px rgba(0,0,0,.5);
}
.svc:hover::before{transform:scaleX(1)}
.svc:nth-child(2)::before{background:linear-gradient(90deg,#ff006e,#8338ec)}
.svc:nth-child(3)::before{background:linear-gradient(90deg,#ffb703,#fb8500)}
.svc:nth-child(4)::before{background:linear-gradient(90deg,#06d6a0,#14a0ab)}

.svc-icon{
  width:58px;height:58px;border-radius:16px;
  display:grid;place-items:center;font-size:1.4rem;
  margin-bottom:22px;
  background:var(--grad-primary);color:var(--dark);
  box-shadow:0 8px 24px rgba(20,160,171,.35);
  transition:transform .4s;
}
.svc-icon i{color:var(--dark)}
.svc:hover .svc-icon{transform:scale(1.1) rotate(8deg)}
.svc:nth-child(2) .svc-icon{background:linear-gradient(135deg,#ff006e,#8338ec);box-shadow:0 8px 24px rgba(255,0,110,.35)}
.svc:nth-child(2) .svc-icon i{color:#fff}
.svc:nth-child(3) .svc-icon{background:var(--grad-accent);box-shadow:0 8px 24px rgba(255,183,3,.35)}
.svc:nth-child(3) .svc-icon i{color:var(--dark)}
.svc:nth-child(4) .svc-icon{background:linear-gradient(135deg,#06d6a0,#14a0ab);box-shadow:0 8px 24px rgba(6,214,160,.35)}
.svc:nth-child(4) .svc-icon i{color:var(--dark)}

.svc h3{font-size:1.25rem;font-weight:700;margin-bottom:8px;color:var(--text)}
.svc>p{color:var(--text-dim-2);font-size:.88rem;margin-bottom:20px}
.svc ul{list-style:none}
.svc ul li{
  display:flex;align-items:flex-start;gap:10px;
  padding:9px 0;color:var(--text-dim);
  font-size:.88rem;line-height:1.55;
  border-bottom:1px solid var(--line);
}
.svc ul li:last-child{border-bottom:none}
.svc ul li i{color:var(--green);margin-top:4px;font-size:.8rem;flex-shrink:0}
.svc:nth-child(2) ul li i{color:var(--pink)}
.svc:nth-child(3) ul li i{color:var(--accent)}
.svc:nth-child(4) ul li i{color:var(--green)}

/* ============ STATS & CTA ============ */
.stats-cta{background:var(--dark-2)}
.stats-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:18px;margin-bottom:70px;
}
.stat{
  background:var(--dark-3);border:1px solid var(--line);
  border-radius:20px;padding:32px 22px;text-align:center;
  transition:all .4s cubic-bezier(.4,0,.2,1);
  position:relative;overflow:hidden;
}
.stat::before{
  content:'';position:absolute;top:0;left:50%;transform:translateX(-50%);
  width:60%;height:4px;border-radius:0 0 8px 8px;
  background:var(--grad-primary);opacity:0;transition:opacity .4s;
}
.stat:hover{
  transform:translateY(-8px);
  box-shadow:0 20px 50px rgba(0,0,0,.4);
  border-color:rgba(20,160,171,.3);
}
.stat:hover::before{opacity:1}
.stat:nth-child(2)::before{background:linear-gradient(90deg,#ff006e,#8338ec)}
.stat:nth-child(3)::before{background:var(--grad-accent)}
.stat:nth-child(4)::before{background:linear-gradient(90deg,#06d6a0,#14a0ab)}

.stat-icon{
  width:52px;height:52px;border-radius:14px;
  display:grid;place-items:center;margin:0 auto 16px;
  font-size:1.3rem;
  background:linear-gradient(135deg,rgba(20,160,171,.15),rgba(13,92,99,.15));
  color:var(--primary-2);
  border:1px solid rgba(20,160,171,.2);
}
.stat:nth-child(2) .stat-icon{background:linear-gradient(135deg,rgba(255,0,110,.15),rgba(131,56,236,.15));color:var(--pink);border-color:rgba(255,0,110,.2)}
.stat:nth-child(3) .stat-icon{background:linear-gradient(135deg,rgba(255,183,3,.15),rgba(251,133,0,.15));color:var(--accent);border-color:rgba(255,183,3,.2)}
.stat:nth-child(4) .stat-icon{background:linear-gradient(135deg,rgba(6,214,160,.15),rgba(20,160,171,.15));color:var(--green);border-color:rgba(6,214,160,.2)}

.stat-num{
  font-family:'Space Grotesk',sans-serif;
  font-size:clamp(1.9rem,3.5vw,2.5rem);font-weight:700;
  color:var(--text);line-height:1;margin-bottom:8px;
}
.stat-lbl{color:var(--text-dim);font-size:.88rem;font-weight:500}

/* CTA BOX */
.cta{
  background:var(--dark);
  border:1px solid var(--line-2);
  border-radius:32px;
  padding:70px 40px;text-align:center;color:var(--text);
  position:relative;overflow:hidden;
  box-shadow:0 40px 80px rgba(0,0,0,.4);
}
.cta::before{
  content:'';position:absolute;inset:0;
  background:var(--grad-mesh);opacity:.25;
}
.cta::after{
  content:'';position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(255,255,255,.4) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.4) 1px,transparent 1px);
  background-size:50px 50px;opacity:.06;
  mask-image:radial-gradient(ellipse at center,#000 30%,transparent 70%);
  -webkit-mask-image:radial-gradient(ellipse at center,#000 30%,transparent 70%);
}
.cta>*{position:relative;z-index:1}
.cta h2{
  font-size:clamp(1.6rem,3.5vw,2.4rem);font-weight:700;
  margin-bottom:14px;color:var(--text);
}
.cta h2 .grad{background:linear-gradient(135deg,#ffb703,#ff006e);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
.cta p{color:var(--text-dim);max-width:520px;margin:0 auto 32px;font-size:1rem;line-height:1.7}
.cta-btns{display:flex;gap:14px;justify-content:center;flex-wrap:wrap}
.btn-accent-lg{
  background:var(--grad-accent);color:var(--dark);
  padding:16px 34px;box-shadow:0 10px 30px rgba(255,183,3,.4);
}
.btn-accent-lg:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(255,183,3,.55)}
.btn-outline-w{background:var(--glass-2);color:var(--text);border:1.5px solid var(--line-2);padding:16px 34px}
.btn-outline-w:hover{background:rgba(255,255,255,.1);border-color:rgba(255,183,3,.5);transform:translateY(-3px);color:var(--accent)}

/* ============ FOOTER ============ */
.footer{background:var(--dark);color:var(--text);padding:70px 24px 30px;border-top:1px solid var(--line)}
.footer-grid{
  max-width:1200px;margin:0 auto;
  display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr;
  gap:50px;margin-bottom:50px;
}
.footer-brand .brand{margin-bottom:18px}
.footer-brand p{color:var(--text-dim);font-size:.9rem;line-height:1.7;max-width:320px}
.socials{display:flex;gap:10px;margin-top:22px}
.socials a{
  width:42px;height:42px;border-radius:12px;
  background:var(--dark-3);
  display:grid;place-items:center;color:var(--text-dim);
  text-decoration:none;transition:all .3s;font-size:.9rem;
  border:1px solid var(--line);
}
.socials a:hover{background:var(--grad-primary);transform:translateY(-3px);border-color:transparent;color:var(--dark)}
.socials a:hover i{color:var(--dark)}

.footer-col h4{font-size:.95rem;font-weight:700;margin-bottom:22px;color:var(--text)}
.footer-col ul{list-style:none}
.footer-col ul li{margin-bottom:12px}
.footer-col ul li a{
  color:var(--text-dim);text-decoration:none;
  font-size:.88rem;transition:all .3s;
  display:inline-flex;align-items:center;gap:8px;
}
.footer-col ul li a:hover{color:var(--accent);transform:translateX(4px)}
.footer-col ul li a i{font-size:.75rem;opacity:.6}

.footer-bottom{
  max-width:1200px;margin:0 auto;padding-top:28px;
  border-top:1px solid var(--line);
  display:flex;justify-content:space-between;align-items:center;
  flex-wrap:wrap;gap:16px;
  color:var(--text-dim-2);font-size:.82rem;
}
.footer-bottom .heart{color:var(--pink)}

/* ============ ANIMASI REVEAL ============ */
.reveal{opacity:0;transform:translateY(40px);transition:all .9s cubic-bezier(.16,1,.3,1)}
.reveal.in{opacity:1;transform:translateY(0)}
.reveal.d1{transition-delay:.1s}
.reveal.d2{transition-delay:.2s}
.reveal.d3{transition-delay:.3s}
.reveal.d4{transition-delay:.4s}

/* ============ RESPONSIVE ============ */
@media(max-width:1024px){
  .bento{grid-template-columns:repeat(4,1fr)}
  .bento-1{grid-column:span 4;grid-row:span 1}
  .bento-2,.bento-3{grid-column:span 2}
  .bento-4,.bento-5,.bento-6{grid-column:span 4}
  .footer-grid{grid-template-columns:1fr 1fr;gap:36px}
}

@media(max-width:768px){
  section{padding:70px 20px}
  .nav-links{
    position:fixed;top:0;right:-100%;width:80%;max-width:340px;height:100vh;
    background:rgba(7,10,28,.98);
    backdrop-filter:blur(24px);
    flex-direction:column;justify-content:flex-start;align-items:stretch;
    padding:100px 28px 30px;gap:6px;
    transition:right .4s cubic-bezier(.4,0,.2,1);
    box-shadow:-20px 0 60px rgba(0,0,0,.6);
    border-left:1px solid var(--line);
  }
  .nav-links.open{right:0}
  .nav-links a{padding:14px 18px;font-size:1rem;border-radius:12px;color:var(--text)!important}
  .nav-links a:hover{background:var(--glass-2)!important}
  .nav-cta{margin-top:14px;text-align:center;justify-content:center;display:flex!important}
  .burger{display:flex}

  .hero-stats{grid-template-columns:1fr 1fr;gap:12px;margin-top:50px}
  .hero-stat:last-child{grid-column:span 2}
  .hero-content{padding:100px 20px 100px}

  .bento{grid-template-columns:1fr;gap:16px}
  .bento-1,.bento-2,.bento-3,.bento-4,.bento-5,.bento-6{grid-column:span 1}

  .services-grid{grid-template-columns:1fr}
  .stats-grid{grid-template-columns:1fr 1fr}
  .stat:last-child{grid-column:span 2}

  .cta{padding:50px 24px;border-radius:24px}
  .cta-btns{flex-direction:column;align-items:stretch}
  .cta-btns .btn{justify-content:center}

  .footer-grid{grid-template-columns:1fr;gap:36px}
  .footer-bottom{flex-direction:column;text-align:center}

  .scroll-down{display:none}
}

@media(max-width:480px){
  .hero h1{font-size:2rem}
  .hero-pill{font-size:.7rem;padding:7px 14px}
  .hero-stats{grid-template-columns:1fr}
  .hero-stat:last-child{grid-column:span 1}
  .stats-grid{grid-template-columns:1fr}
  .stat:last-child{grid-column:span 1}
  .brand-text small{display:none}
  .brand{font-size:1rem}
  .brand-icon{width:42px;height:42px;border-radius:12px}
}
</style>
</head>
<body>

<!-- ============ NAVBAR ============ -->
<nav class="navbar" id="navbar">
  <div class="nav-wrap">
    <a href="#hero" class="brand">
      <div class="brand-icon">
        <img src="{{ asset('logosmk.png') }}" alt="Logo SMK Nurul Qarnain">
      </div>
      <div class="brand-text">
        SIBK
        <small>SMK Nurul Qarnain</small>
      </div>
    </a>

    <ul class="nav-links" id="navLinks">
      <li><a href="#hero">Beranda</a></li>
      <li><a href="#fitur">Fitur</a></li>
      <li><a href="#layanan">Layanan</a></li>
      <li><a href="#statistik">Statistik</a></li>
      <li><a href="{{ url('login') }}" class="nav-cta">Masuk Sistem</a></li>
    </ul>

    <button class="burger" id="burger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ============ HERO ============ -->
<section class="hero" id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>

  <div class="hero-content">
    <div class="hero-pill">
      <span class="dot-live"></span>
      Sistem Informasi Bimbingan Konseling Digital
    </div>
    <h1>
      Selamat Datang di <span class="grad">SIBK</span><br>
      SMK Nurul Qarnain
    </h1>
    <p>Platform digital terintegrasi untuk layanan bimbingan dan konseling siswa yang lebih modern, cepat, aman, dan efisien.</p>
    <div class="hero-cta">
      <a href="#fitur" class="btn btn-accent">
        <i class="fas fa-compass"></i> Jelajahi Fitur
      </a>
      <a href="#statistik" class="btn btn-glass">
        <i class="fas fa-sign-in-alt"></i> Masuk Sistem
      </a>
    </div>

    <div class="hero-stats">
      <div class="hero-stat">
        <div class="num" data-count="850">0</div>
        <div class="lbl">Siswa Aktif</div>
      </div>
      <div class="hero-stat">
        <div class="num" data-count="24">0</div>
        <div class="lbl">Guru BK</div>
      </div>
      <div class="hero-stat">
        <div class="num" data-count="1240">0</div>
        <div class="lbl">Sesi Konseling</div>
      </div>
    </div>
  </div>

  <div class="scroll-down">
    <span>Scroll</span>
    <div class="mouse"></div>
  </div>
</section>

<!-- ============ FITUR ============ -->
<section class="features" id="fitur">
  <div class="container">
    <div class="section-head reveal">
      <div class="tag"><i class="fas fa-sparkles"></i> Fitur Unggulan</div>
      <h2>Semua yang Kamu Butuhkan<br>dalam <span class="grad-text">Satu Platform</span></h2>
      <p>Fitur lengkap yang dirancang untuk mempermudah proses bimbingan konseling antara siswa, guru BK, dan orang tua.</p>
    </div>

    <div class="bento">
      <div class="bento-card bento-1 reveal">
        <div class="b-icon"><i class="fas fa-calendar-check"></i></div>
        <h3>Jadwal Konseling Online</h3>
        <p>Ajukan dan atur jadwal konseling dengan guru BK secara online tanpa harus antre di ruang BK. Sistem akan mengingatkan Anda secara otomatis.</p>
      </div>
      <div class="bento-card bento-2 reveal d1">
        <div class="b-icon"><i class="fas fa-comments"></i></div>
        <h3>Chat Konsultasi Privat</h3>
        <p>Konsultasi langsung dengan guru BK melalui fitur chat yang aman dan terenkripsi.</p>
      </div>
      <div class="bento-card bento-3 reveal d2">
        <div class="b-icon"><i class="fas fa-file-alt"></i></div>
        <h3>Laporan Digital</h3>
        <p>Dapatkan laporan hasil konseling dalam format digital yang mudah diakses.</p>
      </div>
      <div class="bento-card bento-4 reveal">
        <div class="b-icon"><i class="fas fa-user-shield"></i></div>
        <h3>Data Terlindungi</h3>
        <p>Keamanan data siswa terjamin dengan enkripsi modern.</p>
      </div>
      <div class="bento-card bento-5 reveal d1">
        <div class="b-icon"><i class="fas fa-bell"></i></div>
        <h3>Notifikasi Real-Time</h3>
        <p>Dapatkan notifikasi jadwal dan pengumuman langsung.</p>
      </div>
      <div class="bento-card bento-6 reveal d2">
        <div class="b-icon"><i class="fas fa-mobile-alt"></i></div>
        <h3>Akses Multi-Device</h3>
        <p>Akses dari laptop, tablet, atau smartphone kapan saja.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ LAYANAN ============ -->
<section class="services" id="layanan">
  <div class="container">
    <div class="section-head reveal">
      <div class="tag"><i class="fas fa-hands-helping"></i> Layanan Kami</div>
      <h2>Layanan Bimbingan Konseling</h2>
      <p>Berbagai layanan yang tersedia untuk mendukung kesehatan mental dan perkembangan siswa SMK Nurul Qarnain.</p>
    </div>

    <div class="services-grid">
      <div class="svc reveal">
        <div class="svc-icon"><i class="fas fa-user-graduate"></i></div>
        <h3>Konseling Pribadi</h3>
        <p>Pendampingan satu-on-satu</p>
        <ul>
          <li><i class="fas fa-check-circle"></i> Sesi privat dengan guru BK</li>
          <li><i class="fas fa-check-circle"></i> Kerahasiaan terjamin 100%</li>
          <li><i class="fas fa-check-circle"></i> Jadwal fleksibel</li>
          <li><i class="fas fa-check-circle"></i> Laporan hasil konseling</li>
        </ul>
      </div>

      <div class="svc reveal d1">
        <div class="svc-icon"><i class="fas fa-users"></i></div>
        <h3>Konseling Kelompok</h3>
        <p>Sesi bersama teman sebaya</p>
        <ul>
          <li><i class="fas fa-check-circle"></i> Diskusi kelompok terarah</li>
          <li><i class="fas fa-check-circle"></i> Berbagi pengalaman positif</li>
          <li><i class="fas fa-check-circle"></i> Fasilitator guru BK</li>
          <li><i class="fas fa-check-circle"></i> Kegiatan mingguan</li>
        </ul>
      </div>

      <div class="svc reveal d2">
        <div class="svc-icon"><i class="fas fa-chart-line"></i></div>
        <h3>Konsultasi Karier</h3>
        <p>Bimbingan masa depan</p>
        <ul>
          <li><i class="fas fa-check-circle"></i> Tes minat & bakat</li>
          <li><i class="fas fa-check-circle"></i> Konsultasi jurusan</li>
          <li><i class="fas fa-check-circle"></i> Info beasiswa & karier</li>
          <li><i class="fas fa-check-circle"></i> Seminar persiapan kerja</li>
        </ul>
      </div>

      <div class="svc reveal d3">
        <div class="svc-icon"><i class="fas fa-book-medical"></i></div>
        <h3>Kesehatan Mental</h3>
        <p>Support psikologis siswa</p>
        <ul>
          <li><i class="fas fa-check-circle"></i> Screening kesehatan mental</li>
          <li><i class="fas fa-check-circle"></i> Sesi relaksasi & meditasi</li>
          <li><i class="fas fa-check-circle"></i> Referral ke psikolog</li>
          <li><i class="fas fa-check-circle"></i> Program anti-bullying</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ STATISTIK & CTA ============ -->
<section class="stats-cta" id="statistik">
  <div class="container">
    <div class="section-head reveal">
      <div class="tag"><i class="fas fa-chart-bar"></i> Statistik Sistem</div>
      <h2>Pencapaian <span class="grad-text">SIBK</span> Kami</h2>
      <p>Data dan pencapaian yang menunjukkan dampak positif sistem informasi bimbingan konseling bagi siswa.</p>
    </div>

    <div class="stats-grid">
      <div class="stat reveal">
        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-num" data-count="850">0</div>
        <div class="stat-lbl">Siswa Aktif</div>
      </div>
      <div class="stat reveal d1">
        <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
        <div class="stat-num" data-count="24">0</div>
        <div class="stat-lbl">Guru BK</div>
      </div>
      <div class="stat reveal d2">
        <div class="stat-icon"><i class="fas fa-comments"></i></div>
        <div class="stat-num" data-count="1240">0</div>
        <div class="stat-lbl">Sesi Konseling</div>
      </div>
      <div class="stat reveal d3">
        <div class="stat-icon"><i class="fas fa-star"></i></div>
        <div class="stat-num" data-count="98" data-suffix="%">0</div>
        <div class="stat-lbl">Tingkat Kepuasan</div>
      </div>
    </div>

    <div class="cta reveal">
      <h2>Siap Memulai <span class="grad">Perjalananmu</span>?</h2>
      <p>Bergabunglah dengan ratusan siswa SMK Nurul Qarnain yang telah merasakan manfaat layanan bimbingan konseling digital.</p>
      <div class="cta-btns">
        <a href="#" class="btn btn-accent-lg">
          <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
        </a>
        <a href="#" class="btn btn-outline-w">
          <i class="fas fa-user-plus"></i> Daftar Sekarang
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="#hero" class="brand">
        <div class="brand-icon">
          <img src="{{ asset('logosmk.png') }}" alt="Logo SMK Nurul Qarnain">
        </div>
        <div class="brand-text">
          SIBK
          <small>SMK Nurul Qarnain</small>
        </div>
      </a>
      <p>Sistem Informasi Bimbingan Konseling modern untuk mendukung kesehatan mental dan perkembangan siswa SMK Nurul Qarnain.</p>
      <div class="socials">
        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Navigasi</h4>
      <ul>
        <li><a href="#hero"><i class="fas fa-chevron-right"></i> Beranda</a></li>
        <li><a href="#fitur"><i class="fas fa-chevron-right"></i> Fitur</a></li>
        <li><a href="#layanan"><i class="fas fa-chevron-right"></i> Layanan</a></li>
        <li><a href="#statistik"><i class="fas fa-chevron-right"></i> Statistik</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Layanan</h4>
      <ul>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Konseling Pribadi</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Konseling Kelompok</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Konsultasi Karier</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Kesehatan Mental</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Kontak</h4>
      <ul>
        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Jl. Raya Nurul Qarnain</a></li>
        <li><a href="tel:+6281234567890"><i class="fas fa-phone"></i> +62 812-3456-7890</a></li>
        <li><a href="mailto:info@smknurulqarnain.sch.id"><i class="fas fa-envelope"></i> info@smknurulqarnain.sch.id</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 SMK Nurul Qarnain. Dibuat dengan <span class="heart">❤</span> untuk pendidikan Indonesia.</p>
    <p>SIBK v2.0</p>
  </div>
</footer>

<script>
// ============ NAVBAR SCROLL ============
const navbar=document.getElementById('navbar');
window.addEventListener('scroll',()=>{
  navbar.classList.toggle('scrolled',window.scrollY>50);
},{passive:true});

// ============ BURGER MENU ============
const burger=document.getElementById('burger');
const navLinks=document.getElementById('navLinks');
burger.addEventListener('click',()=>{
  burger.classList.toggle('active');
  navLinks.classList.toggle('open');
});
document.querySelectorAll('.nav-links a').forEach(a=>{
  a.addEventListener('click',()=>{
    burger.classList.remove('active');
    navLinks.classList.remove('open');
  });
});

// ============ REVEAL ON SCROLL ============
const revealEls=document.querySelectorAll('.reveal');
const revealObs=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      e.target.classList.add('in');
      revealObs.unobserve(e.target);
    }
  });
},{threshold:.12,rootMargin:'0px 0px -50px 0px'});
revealEls.forEach(el=>revealObs.observe(el));

// ============ COUNTER ANIMATION ============
const counters=document.querySelectorAll('[data-count]');
const counterObs=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      const el=e.target;
      const target=+el.dataset.count;
      const suffix=el.dataset.suffix||(target>=100?'+':'');
      const duration=2000;
      const step=target/(duration/16);
      let cur=0;
      const tick=()=>{
        cur+=step;
        if(cur<target){
          el.textContent=Math.ceil(cur)+suffix;
          requestAnimationFrame(tick);
        }else{
          el.textContent=target+suffix;
        }
      };
      tick();
      counterObs.unobserve(el);
    }
  });
},{threshold:.5});
counters.forEach(c=>counterObs.observe(c));

// ============ SMOOTH SCROLL ============
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',function(e){
    const id=this.getAttribute('href');
    if(id==='#'||id.length<2)return;
    const t=document.querySelector(id);
    if(t){
      e.preventDefault();
      t.scrollIntoView({behavior:'smooth',block:'start'});
    }
  });
});

// ============ PARALLAX HERO ============
if(window.matchMedia('(min-width:1024px)').matches){
  const blobs=document.querySelectorAll('.blob');
  window.addEventListener('mousemove',(e)=>{
    const x=(e.clientX/window.innerWidth-.5)*30;
    const y=(e.clientY/window.innerHeight-.5)*30;
    blobs.forEach((b,i)=>{
      const speed=(i+1)*.5;
      b.style.transform=`translate(${x*speed}px,${y*speed}px)`;
    });
  },{passive:true});
}
</script>
@include('layouts.sweetalert2')
</body>
</html>
