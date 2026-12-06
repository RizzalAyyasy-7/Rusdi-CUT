<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>RUSDI. Barbershop — UI Design</title>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,300..900&display=swap" rel="stylesheet" />
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: { ink: '#111111', paper: '#E6E5E3', snow: '#FFFFFF', flame: '#FF4A1C', mute: '#7A7774' },
        fontFamily: { sans: ['Archivo', 'sans-serif'] },
      },
    },
  }
</script>
<style>
  html { background: #E6E5E3; }
  body { font-family: 'Archivo', sans-serif; color: #111; -webkit-font-smoothing: antialiased; }
  .display { font-weight: 900; font-stretch: 115%; letter-spacing: -0.035em; line-height: .88; text-transform: uppercase; }
  .eyebrow { font-size: 12px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; }
  .wordmark { font-weight: 900; font-stretch: 125%; letter-spacing: -0.06em; line-height: .78; text-transform: uppercase; }
  .duo { filter: grayscale(1) contrast(1.15); mix-blend-mode: multiply; }
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { scrollbar-width: none; }
  .field { width: 100%; background: #fff; border: 1px solid rgba(17,17,17,.15); border-radius: 12px; padding: 12px 14px; font-size: 15px; outline: none; transition: border-color .15s, box-shadow .15s; }
  .field:focus { border-color: #FF4A1C; box-shadow: 0 0 0 3px rgba(255,74,28,.18); }
  @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
  .rise > * { animation: rise .6s cubic-bezier(.2,.7,.2,1) both; }
  .rise > *:nth-child(2) { animation-delay: .06s } .rise > *:nth-child(3) { animation-delay: .12s }
  .rise > *:nth-child(4) { animation-delay: .18s } .rise > *:nth-child(5) { animation-delay: .24s }
  @media (prefers-reduced-motion: reduce) { .rise > * { animation: none; } }
</style>
</head>
<body class="bg-paper">
<div id="app"></div>
<div id="overlay"></div>

<script>
/* ---------------- DATA ---------------- */
const DAYS = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
const SERVICES = [
  { id:'s1', name:'Signature Cut', desc:'Konsultasi, potong, cuci & styling', dur:45, price:85000, status:'Aktif' },
  { id:'s2', name:'Fade & Taper', desc:'Skin fade presisi dengan detail', dur:40, price:75000, status:'Aktif' },
  { id:'s3', name:'Beard Sculpt', desc:'Bentuk & rapikan jenggot + hot towel', dur:30, price:50000, status:'Aktif' },
  { id:'s4', name:'Cut + Beard', desc:'Paket potong rambut & jenggot', dur:70, price:120000, status:'Aktif' },
  { id:'s5', name:'Hair Color', desc:'Pewarnaan semi-permanen', dur:90, price:180000, status:'Aktif' },
  { id:'s6', name:'Kids Cut', desc:'Untuk usia di bawah 12 tahun', dur:30, price:55000, status:'Aktif' },
];
const activeServices = () => DB.services.filter(s => s.status==='Aktif');
const DB = {
  services: SERVICES,
  barbers: [
    { id:'b1', name:'Dimas Arya', spec:'Fade Specialist', exp:7, phone:'0812-1100-2201', status:'Aktif', img:'barber-1' },
    { id:'b2', name:'Raka Pratama', spec:'Classic & Pompadour', exp:5, phone:'0813-2200-3302', status:'Aktif', img:'barber-2' },
    { id:'b3', name:'Bima Santoso', spec:'Beard & Razor Shave', exp:9, phone:'0857-3300-4403', status:'Aktif', img:'barber-3' },
  ],
  products: [
    { id:'p1', name:'Matte Clay', cat:'Styling', price:95000, stock:24, img:'prod-1', desc:'Hold kuat, hasil matte natural.' },
    { id:'p2', name:'Sea Salt Spray', cat:'Styling', price:75000, stock:12, img:'prod-2', desc:'Tekstur & volume ringan.' },
    { id:'p3', name:'Cedar Beard Oil', cat:'Perawatan Jenggot', price:85000, stock:4, img:'prod-3', desc:'Melembutkan & wangi cedarwood.' },
    { id:'p4', name:'Daily Shampoo', cat:'Perawatan Rambut', price:65000, stock:30, img:'prod-4', desc:'Bersih tanpa bikin kering.' },
  ],
  categories: ['Styling','Perawatan Rambut','Perawatan Jenggot'],
  schedules: [],
  reservations: [
    { code:'RZR-2381', customer:'Rizky Maulana', serviceId:'s4', barberId:'b1', date:'2026-05-02', time:'14:00', status:'Selesai', items:{ p1:1 } },
    { code:'RZR-2399', customer:'Rizky Maulana', serviceId:'s2', barberId:'b2', date:'2026-05-16', time:'16:00', status:'Dikonfirmasi', items:{} },
    { code:'RZR-2370', customer:'Rizky Maulana', serviceId:'s1', barberId:'b3', date:'2026-04-18', time:'10:00', status:'Dibatalkan', items:{} },
    { code:'RZR-2402', customer:'Andi Wijaya', serviceId:'s1', barberId:'b3', date:'2026-05-12', time:'11:00', status:'Menunggu', items:{} },
    { code:'RZR-2403', customer:'Fajar Nugroho', serviceId:'s3', barberId:'b3', date:'2026-05-12', time:'13:00', status:'Dikonfirmasi', items:{ p3:1 } },
    { code:'RZR-2404', customer:'Kevin Hartono', serviceId:'s5', barberId:'b1', date:'2026-05-12', time:'15:00', status:'Menunggu', items:{} },
    { code:'RZR-2405', customer:'Yoga Saputra', serviceId:'s6', barberId:'b2', date:'2026-05-12', time:'17:00', status:'Selesai', items:{ p2:1 } },
    { code:'RZR-2406', customer:'Hendra Lim', serviceId:'s2', barberId:'b1', date:'2026-05-12', time:'18:00', status:'Menunggu', items:{ p1:1, p4:1 } },
  ],
};
let sid = 1;
DB.barbers.forEach(b => DAYS.forEach((d, i) => {
  const off = (b.id==='b1' && i===1) || (b.id==='b2' && i===3) || (b.id==='b3' && i===0);
  DB.schedules.push({ id:'j'+(sid++), barberId:b.id, day:d, start: i>=5 ? '09:00':'10:00', end: i>=5 ? '21:00':'20:00', status: off ? 'Libur':'Masuk' });
}));

const STATUSES = ['Menunggu','Dikonfirmasi','Selesai','Dibatalkan'];
const TIMES = ['10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00'];
const S = {
  screen:'home', loginRole:'user', toast:null, modal:null, menu:false,
  histTab:'Semua', catTab:'Semua', logTab:'Semua', prodTab:'Semua', q:'',
  bk:null, lastCode:null,
};
const newBooking = () => ({ step:1, service:null, barber:null, date:null, time:null, items:{}, note:'' });
S.bk = newBooking();

/* ---------------- HELPERS ---------------- */
const $ = s => document.querySelector(s);
const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const img = n => `./img/${n}.png`;
const ic = (n, c='w-4 h-4') => `<i data-lucide="${n}" class="${c}" aria-hidden="true"></i>`;
const svc = id => DB.services.find(s => s.id===id) || { name:'Layanan dihapus', desc:'', dur:0, price:0 };
const brb = id => DB.barbers.find(b => b.id===id) || { name:'—', img:null };
const prd = id => DB.products.find(p => p.id===id);
const fmtDate = (d, o={ weekday:'short', day:'numeric', month:'short', year:'numeric' }) => new Date(d+'T00:00').toLocaleDateString('id-ID', o);
const iso = d => d.toISOString().slice(0,10);
const itemsTotal = items => Object.entries(items).reduce((t,[id,q]) => t + (prd(id)?.price||0)*q, 0);
const resTotal = r => (svc(r.serviceId)?.price||0) + itemsTotal(r.items);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function go(screen) {
  S.screen = screen; S.menu = false; S.modal = null;
  render(); window.scrollTo({ top:0 });
}
function toast(msg) {
  S.toast = msg; render();
  clearTimeout(toast.t); toast.t = setTimeout(() => { S.toast = null; render(); }, 2400);
}

const logo = (dark=false) => `<button onclick="go('home')" class="display text-2xl ${dark?'text-snow':'text-ink'}" aria-label="Rusdi beranda">Rusdi<span class="text-flame">.</span></button>`;
const pill = (label, on, variant='ink', iconName='arrow-up-right') => {
  const v = variant==='ink' ? 'bg-ink text-snow hover:bg-flame' : variant==='flame' ? 'bg-flame text-snow hover:bg-ink' : 'bg-snow text-ink hover:bg-ink hover:text-snow';
  const d = variant==='flame' ? 'bg-ink' : 'bg-flame';
  return `<button type="button" onclick="${on}" class="group inline-flex items-center gap-3 rounded-full ${v} pl-5 pr-1.5 py-1.5 text-sm font-bold uppercase tracking-wide transition-colors"><span>${label}</span><span class="grid place-items-center w-8 h-8 rounded-full ${d} text-snow transition-transform group-hover:rotate-45">${ic(iconName)}</span></button>`;
};
const ghost = (label, on, iconName) => `<button type="button" onclick="${on}" class="inline-flex items-center gap-2 rounded-full border border-ink/20 px-5 py-2.5 text-sm font-bold uppercase tracking-wide hover:border-ink transition-colors">${iconName?ic(iconName):''}${label}</button>`;
const heading = (a, b, size='text-4xl md:text-6xl') => `<h2 class="display ${size} text-balance">${a}<br><span class="text-flame">&rarr;</span> ${b}</h2>`;
const badge = st => {
  const m = {
    'Menunggu':'border border-flame text-flame',
    'Dikonfirmasi':'bg-ink text-snow',
    'Selesai':'bg-flame text-snow',
    'Dibatalkan':'bg-ink/10 text-mute line-through',
  };
  return `<span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide ${m[st]}">${st}</span>`;
};
const avatar = (b, size='w-10 h-10') => b.img
  ? `<img src="${img(b.img)}" alt="" class="${size} rounded-full object-cover bg-ink/10" />`
  : `<span class="${size} rounded-full bg-flame text-snow grid place-items-center font-black text-sm">${esc(b.name).split(' ').map(w=>w[0]).join('').slice(0,2)}</span>`;

/* ---------------- PUBLIC: HOME ---------------- */
function viewHome() {
  return `
  <header class="max-w-7xl mx-auto px-4 md:px-8 py-5 flex items-center justify-between">
    ${logo()}
    <nav class="hidden md:flex items-center gap-8 text-sm font-semibold uppercase tracking-wide" aria-label="Utama">
      <a href="#layanan" class="hover:text-flame">Layanan</a><a href="#barber" class="hover:text-flame">Barber</a>
      <button onclick="go('login')" class="uppercase hover:text-flame">Produk</button><a href="#lokasi" class="hover:text-flame">Lokasi</a>
    </nav>
    ${pill('Masuk', "go('login')")}
  </header>

  <main>
    <section class="max-w-7xl mx-auto px-4 md:px-8 rise">
      <div class="flex items-end justify-between gap-4 pt-4 pb-6">
        <p class="eyebrow max-w-[14rem]">Barbershop &amp; Grooming Studio — Jakarta Selatan</p>
        <p class="eyebrow text-right hidden sm:block">Est. 2019<br>Open 10.00 — 21.00</p>
      </div>
      <div class="relative">
        <div class="relative overflow-hidden rounded-3xl bg-[#d9d8d6] aspect-[4/5] sm:aspect-[16/8]">
          <img src="${img('hero')}" alt="Pelanggan RUSDI dengan potongan skin fade" class="absolute inset-0 w-full h-full object-cover object-top" />
          <div class="absolute top-4 right-4 md:top-6 md:right-6 bg-snow rounded-2xl p-4 max-w-[13rem] hidden sm:block">
            <p class="eyebrow text-flame">Slot hari ini</p>
            <p class="display text-3xl mt-1">06 Tersisa</p>
            <p class="text-sm text-mute mt-1 leading-relaxed">Reservasi online, tanpa antre.</p>
          </div>
        </div>
        <h1 class="wordmark text-flame text-[27vw] md:text-[23vw] xl:text-[19rem] -mt-[13vw] md:-mt-[11vw] xl:-mt-36 relative z-10 select-none">rusdi</h1>
      </div>
      <div class="grid md:grid-cols-3 gap-6 md:gap-10 py-10 items-end">
        <p class="display text-2xl md:text-3xl md:col-span-2 text-balance">Potongan presisi, karakter tegas. <span class="text-flame">Rambut yang bicara</span> sebelum kamu.</p>
        <div class="flex flex-wrap gap-3 md:justify-end">
          ${pill('Reservasi', "go('login')", 'flame')}
          ${ghost('Katalog', "go('login')")}
        </div>
      </div>
    </section>

    <section id="barber" class="max-w-7xl mx-auto px-4 md:px-8 py-16 border-t border-ink/15">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        ${heading('Dibuat untuk', 'Tampilan tajam.')}
        <p class="max-w-xs leading-relaxed text-mute">Tiga capster, tiga karakter. Pilih yang paling cocok dengan gayamu saat reservasi.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        ${DB.barbers.map((b,i) => `
          <article class="group relative overflow-hidden rounded-2xl bg-ink aspect-[3/4] ${i===1?'sm:translate-y-8':''}">
            <img src="${img(b.img)}" alt="Barber ${esc(b.name)}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" />
            <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-ink/90 to-transparent text-snow">
              <span class="inline-block rounded-full bg-flame px-3 py-1 text-xs font-bold uppercase tracking-wide">${esc(b.spec)}</span>
              <h3 class="display text-3xl mt-3">${esc(b.name)}</h3>
              <p class="text-sm opacity-80 mt-1">${b.exp} tahun pengalaman</p>
            </div>
          </article>`).join('')}
      </div>
    </section>

    <section id="layanan" class="max-w-7xl mx-auto px-4 md:px-8 py-16 md:py-24">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
        ${heading('Apa yang', 'Kami kerjakan.')}
        ${pill('Lihat jadwal', "go('login')")}
      </div>
      <ul class="border-t border-ink">
        ${activeServices().map(s => `
          <li class="group grid grid-cols-12 items-center gap-4 border-b border-ink/15 py-5 hover:bg-snow transition-colors px-2 rounded-lg">
            <h3 class="col-span-12 sm:col-span-5 display text-2xl md:text-3xl group-hover:text-flame transition-colors">${s.name}</h3>
            <p class="col-span-7 sm:col-span-4 text-mute leading-relaxed">${s.desc}</p>
            <p class="col-span-2 sm:col-span-1 eyebrow">${s.dur}m</p>
            <p class="col-span-3 sm:col-span-2 text-right font-bold">${rp(s.price)}</p>
          </li>`).join('')}
      </ul>
    </section>

    <section class="max-w-7xl mx-auto px-4 md:px-8 pb-16">
      <div class="relative overflow-hidden rounded-3xl bg-ink text-snow grid md:grid-cols-2">
        <div class="p-8 md:p-12 flex flex-col justify-between gap-10">
          <p class="eyebrow text-flame">Reservasi online</p>
          <h2 class="display text-5xl md:text-7xl text-balance">Siap tampil<br><span class="text-flame">lebih tajam</span><br>hari ini?</h2>
          <div>${pill('Buat reservasi', "go('login')", 'flame')}</div>
        </div>
        <div class="relative min-h-64 bg-flame">
          <img src="${img('shop')}" alt="Interior barbershop RUSDI" class="absolute inset-0 w-full h-full object-cover duo" />
        </div>
      </div>
    </section>
  </main>
  ${footer()}`;
}
function footer() {
  return `
  <footer id="lokasi" class="bg-ink text-snow overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 md:px-8 pt-14 grid sm:grid-cols-2 md:grid-cols-4 gap-8 text-sm">
      <div>${logo(true)}<p class="mt-3 text-snow/60 leading-relaxed">Barbershop independen untuk potongan berkarakter.</p></div>
      <div><p class="eyebrow text-flame mb-3">Alamat</p><p class="leading-relaxed text-snow/80">Jl. Kemang Raya No. 21<br>Jakarta Selatan</p></div>
      <div><p class="eyebrow text-flame mb-3">Jam buka</p><p class="leading-relaxed text-snow/80">Sen–Jum 10.00–20.00<br>Sab–Min 09.00–21.00</p></div>
      <div><p class="eyebrow text-flame mb-3">Kontak</p><p class="leading-relaxed text-snow/80">@rusdi.barber<br>0812-0000-2121</p></div>
    </div>
    <p class="wordmark text-[27vw] xl:text-[22rem] text-snow/10 mt-10 -mb-[4vw] text-center select-none" aria-hidden="true">rusdi</p>
  </footer>`;
}

/* ---------------- LOGIN ---------------- */
function viewLogin() {
  const r = S.loginRole;
  return `
  <main class="min-h-screen grid lg:grid-cols-2">
    <section class="relative bg-flame overflow-hidden min-h-72 lg:min-h-screen text-snow">
      <img src="${img('shop')}" alt="" class="absolute inset-0 w-full h-full object-cover duo" />
      <div class="relative h-full flex flex-col justify-between p-6 md:p-10">
        <div class="flex justify-between items-center">${logo(true)}<button onclick="go('home')" class="eyebrow inline-flex items-center gap-2 hover:underline">${ic('arrow-left')}Beranda</button></div>
        <h1 class="wordmark text-[22vw] lg:text-[10rem] xl:text-[12rem]">Masuk<span class="text-ink">.</span></h1>
      </div>
    </section>
    <section class="flex items-center justify-center p-6 md:p-12">
      <form class="w-full max-w-md rise" onsubmit="event.preventDefault(); go(S.loginRole==='admin' ? 'a-dash' : 'u-dash')">
        <p class="eyebrow text-flame">Selamat datang kembali</p>
        <h2 class="display text-4xl md:text-5xl mt-2">Login ke<br><span class="text-flame">&rarr;</span> akunmu.</h2>
        <div role="tablist" aria-label="Pilih peran" class="mt-8 grid grid-cols-2 rounded-full bg-snow p-1">
          ${['user','admin'].map(k => `<button type="button" role="tab" aria-selected="${r===k}" onclick="S.loginRole='${k}'; render()" class="rounded-full py-2.5 text-sm font-bold uppercase tracking-wide transition-colors ${r===k?'bg-ink text-snow':'text-mute hover:text-ink'}">${k==='user'?'Pelanggan':'Admin'}</button>`).join('')}
        </div>
        <div class="mt-6 flex flex-col gap-4">
          <label class="flex flex-col gap-2"><span class="eyebrow">Email</span><input class="field" type="email" required value="${r==='admin'?'admin@rusdi.id':'rizky@mail.com'}" /></label>
          <label class="flex flex-col gap-2"><span class="eyebrow">Password</span><input class="field" type="password" required value="password" /></label>
          <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2"><input type="checkbox" class="accent-[#FF4A1C] w-4 h-4" checked /> Ingat saya</label>
            <button type="button" onclick="toast('Link reset dikirim ke email')" class="font-semibold hover:text-flame">Lupa password?</button>
          </div>
        </div>
        <button type="submit" class="group mt-8 w-full inline-flex items-center justify-between rounded-full bg-ink text-snow pl-6 pr-1.5 py-1.5 font-bold uppercase tracking-wide hover:bg-flame transition-colors">
          Masuk sebagai ${r==='admin'?'Admin':'Pelanggan'}<span class="grid place-items-center w-10 h-10 rounded-full bg-flame group-hover:bg-ink transition-colors">${ic('arrow-right')}</span>
        </button>
        ${r==='user' ? `<p class="mt-6 text-sm text-center text-mute">Belum punya akun? <button type="button" onclick="toast('Halaman daftar segera hadir')" class="font-bold text-ink hover:text-flame">Daftar sekarang</button></p>` : `<p class="mt-6 text-sm text-center text-mute">Akses admin hanya untuk staf RUSDI.</p>`}
      </form>
    </section>
  </main>`;
}

/* ---------------- USER SHELL ---------------- */
const USER_NAV = [['u-dash','Dashboard','layout-grid'],['u-book','Reservasi','calendar-plus'],['u-history','Riwayat','history'],['u-catalog','Produk','shopping-bag']];
function userShell(content) {
  const active = S.screen==='u-confirm' ? 'u-book' : S.screen;
  return `
  <div class="min-h-screen flex flex-col">
    <header class="sticky top-0 z-30 bg-paper/90 backdrop-blur border-b border-ink/10">
      <div class="max-w-6xl mx-auto px-4 md:px-8 h-16 flex items-center justify-between gap-4">
        ${logo()}
        <nav class="hidden md:flex items-center gap-1" aria-label="Menu pelanggan">
          ${USER_NAV.map(([k,l]) => `<button onclick="go('${k}')" class="rounded-full px-4 py-2 text-sm font-bold uppercase tracking-wide transition-colors ${active===k?'bg-ink text-snow':'hover:bg-snow'}" ${active===k?'aria-current="page"':''}>${l}</button>`).join('')}
        </nav>
        <div class="flex items-center gap-3">
          <span class="hidden sm:block text-right leading-tight"><span class="block text-sm font-bold">Rizky M.</span><span class="block text-xs text-mute">Member</span></span>
          <span class="w-9 h-9 rounded-full bg-flame text-snow grid place-items-center font-black text-sm">RM</span>
          <button onclick="go('login')" class="w-9 h-9 grid place-items-center rounded-full hover:bg-snow" aria-label="Keluar">${ic('log-out')}</button>
        </div>
      </div>
      <nav class="md:hidden flex gap-1 overflow-x-auto no-scrollbar px-4 pb-3" aria-label="Menu pelanggan">
        ${USER_NAV.map(([k,l,i]) => `<button onclick="go('${k}')" class="shrink-0 inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-bold uppercase ${active===k?'bg-ink text-snow':'bg-snow'}">${ic(i)}${l}</button>`).join('')}
      </nav>
    </header>
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 md:px-8 py-8 md:py-12">${content}</main>
  </div>`;
}

/* ---------------- USER: DASHBOARD ---------------- */
const myRes = () => DB.reservations.filter(r => r.customer==='Rizky Maulana');
function viewUserDash() {
  const upcoming = myRes().filter(r => ['Menunggu','Dikonfirmasi'].includes(r.status)).sort((a,b)=>a.date.localeCompare(b.date))[0];
  const done = myRes().filter(r => r.status==='Selesai').length;
  return userShell(`
  <div class="rise flex flex-col gap-8">
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      <div><p class="eyebrow text-mute">Dashboard pelanggan</p><h1 class="display text-5xl md:text-7xl mt-2">Halo,<br><span class="text-flame">Rizky.</span></h1></div>
      ${pill('Reservasi baru', "S.bk=newBooking(); go('u-book')", 'flame')}
    </section>

    <section class="grid md:grid-cols-3 gap-4">
      <article class="md:col-span-2 rounded-3xl bg-ink text-snow p-6 md:p-8 flex flex-col gap-8">
        <div class="flex justify-between items-start gap-4">
          <p class="eyebrow text-flame">Reservasi berikutnya</p>
          ${upcoming ? badge(upcoming.status).replace('bg-ink','bg-snow text-ink') : ''}
        </div>
        ${upcoming ? `
          <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
              <p class="display text-4xl md:text-6xl">${fmtDate(upcoming.date,{day:'numeric',month:'short'})}<span class="text-flame"> / </span>${upcoming.time}</p>
              <p class="mt-3 text-snow/70 leading-relaxed">${svc(upcoming.serviceId).name} bersama ${brb(upcoming.barberId).name}</p>
            </div>
            <div class="flex items-center gap-3">${avatar(brb(upcoming.barberId),'w-14 h-14')}<span class="eyebrow">${upcoming.code}</span></div>
          </div>` : `<p class="display text-3xl">Belum ada jadwal.</p>`}
      </article>
      <article class="rounded-3xl bg-flame text-snow p-6 md:p-8 flex flex-col justify-between gap-6">
        <p class="eyebrow">Kunjungan selesai</p>
        <p class="display text-7xl">${String(done).padStart(2,'0')}</p>
        <p class="text-sm leading-relaxed">${Math.max(0,5-done)} kunjungan lagi untuk gratis Beard Sculpt.</p>
      </article>
    </section>

    <section class="grid sm:grid-cols-3 gap-4">
      ${[['calendar-plus','Buat reservasi','Pilih layanan, barber & jam','u-book'],['history','Riwayat','Lihat semua kunjunganmu','u-history'],['shopping-bag','Produk','Pomade, oil & hair care','u-catalog']].map(([i,t,d,k]) => `
        <button onclick="${k==='u-book'?'S.bk=newBooking();':''}go('${k}')" class="group text-left rounded-2xl bg-snow p-5 flex items-center justify-between gap-4 hover:bg-ink hover:text-snow transition-colors">
          <span class="flex items-center gap-4"><span class="w-11 h-11 rounded-full bg-paper text-ink grid place-items-center group-hover:bg-flame group-hover:text-snow">${ic(i,'w-5 h-5')}</span><span><span class="block font-bold uppercase">${t}</span><span class="block text-sm opacity-70">${d}</span></span></span>
          ${ic('arrow-up-right','w-5 h-5 transition-transform group-hover:rotate-45')}
        </button>`).join('')}
    </section>

    <section>
      <div class="flex items-end justify-between mb-5">${heading('Rekomendasi','Untuk rambutmu.','text-3xl md:text-4xl')}<button onclick="go('u-catalog')" class="eyebrow hover:text-flame">Lihat semua</button></div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4">${DB.products.map(productCard).join('')}</div>
    </section>
  </div>`);
}
function productCard(p) {
  return `
  <article class="group rounded-2xl bg-snow overflow-hidden flex flex-col">
    <div class="relative aspect-square bg-paper overflow-hidden">
      ${p.img ? `<img src="${img(p.img)}" alt="${esc(p.name)}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />` : `<div class="w-full h-full grid place-items-center text-mute">${ic('package','w-10 h-10')}</div>`}
      <span class="absolute top-3 left-3 rounded-full bg-snow px-3 py-1 text-xs font-bold uppercase">${esc(p.cat)}</span>
    </div>
    <div class="p-4 flex flex-col gap-3 flex-1">
      <div class="flex-1"><h3 class="font-black uppercase leading-tight">${esc(p.name)}</h3><p class="text-sm text-mute mt-1 leading-relaxed">${esc(p.desc)}</p></div>
      <div class="flex items-center justify-between gap-2">
        <p class="font-bold">${rp(p.price)}</p>
        <button onclick="addToBooking('${p.id}')" class="w-9 h-9 rounded-full bg-ink text-snow grid place-items-center hover:bg-flame transition-colors" aria-label="Tambah ${esc(p.name)} ke reservasi">${ic('plus')}</button>
      </div>
    </div>
  </article>`;
}
function addToBooking(id) {
  S.bk.items[id] = (S.bk.items[id]||0) + 1;
  toast(`${prd(id).name} ditambahkan ke reservasi berikutnya`);
}

/* ---------------- USER: BOOKING ---------------- */
const STEPS = ['Layanan','Barber','Jadwal','Produk','Ringkasan'];
function nextDays() { const out=[]; const t=new Date(); for(let i=0;i<7;i++){ const d=new Date(t); d.setDate(t.getDate()+i); out.push(iso(d)); } return out; }
function isBooked(barber, date, time) { const h=[...(barber+date+time)].reduce((a,c)=>a+c.charCodeAt(0),0); return h%4===0; }
function setBk(k,v){ S.bk[k]=v; if(k==='barber'||k==='date') S.bk.time=null; render(); }
function bkStep(n){ S.bk.step=n; render(); window.scrollTo({top:0}); }
function bkBack(){ S.bk.step=Math.max(1,S.bk.step-1); render(); }
function qty(id,d){ const q=(S.bk.items[id]||0)+d; if(q<=0) delete S.bk.items[id]; else S.bk.items[id]=Math.min(q,prd(id).stock); render(); }

function viewBooking() {
  const b = S.bk;
  const can = { 1:!!b.service, 2:!!b.barber, 3:!!(b.date&&b.time), 4:true, 5:true }[b.step];
  let body = '';
  if (b.step===1) body = `
    <div class="grid sm:grid-cols-2 gap-3">${activeServices().map(s => `
      <button onclick="setBk('service','${s.id}')" aria-pressed="${b.service===s.id}" class="text-left rounded-2xl p-5 border-2 transition-colors ${b.service===s.id?'border-flame bg-snow':'border-transparent bg-snow hover:border-ink/20'}">
        <div class="flex justify-between items-start gap-3"><h3 class="display text-2xl">${s.name}</h3><span class="w-6 h-6 shrink-0 rounded-full border-2 grid place-items-center ${b.service===s.id?'border-flame bg-flame text-snow':'border-ink/20'}">${b.service===s.id?ic('check','w-3.5 h-3.5'):''}</span></div>
        <p class="text-sm text-mute mt-2 leading-relaxed">${s.desc}</p>
        <div class="mt-4 flex justify-between text-sm"><span class="eyebrow">${s.dur} menit</span><span class="font-bold">${rp(s.price)}</span></div>
      </button>`).join('')}</div>`;
  if (b.step===2) body = `
    <div class="grid sm:grid-cols-3 gap-3">${DB.barbers.filter(x=>x.status==='Aktif').map(x => `
      <button onclick="setBk('barber','${x.id}')" aria-pressed="${b.barber===x.id}" class="group text-left rounded-2xl overflow-hidden bg-snow border-2 transition-colors ${b.barber===x.id?'border-flame':'border-transparent hover:border-ink/20'}">
        <div class="aspect-[4/5] bg-ink overflow-hidden">${x.img?`<img src="${img(x.img)}" alt="" class="w-full h-full object-cover ${b.barber===x.id?'':'grayscale group-hover:grayscale-0'} transition" />`:''}</div>
        <div class="p-4"><h3 class="display text-xl">${esc(x.name)}</h3><p class="text-sm text-mute">${esc(x.spec)} · ${x.exp} th</p></div>
      </button>`).join('')}</div>`;
  if (b.step===3) {
    const sched = d => DB.schedules.find(s => s.barberId===b.barber && s.day===DAYS[(new Date(d+'T00:00').getDay()+6)%7]);
    body = `
    <p class="eyebrow mb-3">Pilih tanggal</p>
    <div class="flex gap-2 overflow-x-auto no-scrollbar pb-2">${nextDays().map(d => { const off = sched(d)?.status==='Libur'; return `
      <button ${off?'disabled':''} onclick="setBk('date','${d}')" class="shrink-0 w-20 rounded-2xl py-3 text-center transition-colors ${b.date===d?'bg-ink text-snow':off?'bg-snow/50 text-mute cursor-not-allowed':'bg-snow hover:bg-ink/5'}">
        <span class="block eyebrow ${b.date===d?'text-flame':''}">${fmtDate(d,{weekday:'short'})}</span>
        <span class="block display text-3xl mt-1">${fmtDate(d,{day:'2-digit'})}</span>
        <span class="block text-xs mt-1">${off?'Libur':fmtDate(d,{month:'short'})}</span>
      </button>`; }).join('')}</div>
    <p class="eyebrow mt-8 mb-3">Pilih jam ${b.date?'':'<span class="text-mute normal-case tracking-normal font-normal">— pilih tanggal dulu</span>'}</p>
    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">${TIMES.map(t => { const off = !b.date || isBooked(b.barber,b.date,t); return `
      <button ${off?'disabled':''} onclick="setBk('time','${t}')" class="rounded-xl py-3 font-bold transition-colors ${b.time===t?'bg-flame text-snow':off?'bg-snow/50 text-mute/60 line-through cursor-not-allowed':'bg-snow hover:bg-ink hover:text-snow'}">${t}</button>`; }).join('')}</div>
    <p class="mt-4 text-sm text-mute flex items-center gap-2">${ic('info')} Jam yang dicoret sudah dipesan pelanggan lain.</p>`;
  }
  if (b.step===4) body = `
    <div class="flex items-start gap-3 rounded-2xl bg-snow/60 p-4 mb-4">
      <span class="w-9 h-9 shrink-0 rounded-full bg-flame text-snow grid place-items-center">${ic('shopping-bag')}</span>
      <p class="text-sm leading-relaxed text-mute"><span class="font-bold text-ink">Opsional.</span> Mau sekalian bawa pulang hair product? Tambahkan di bawah, kami siapkan saat kamu datang. Tidak memilih pun tetap bisa lanjut.</p>
    </div>
    <div class="flex flex-col gap-3">${DB.products.filter(p=>p.stock>0).map(p => { const q=b.items[p.id]||0; return `
      <div class="rounded-2xl bg-snow p-3 flex items-center gap-4 border-2 ${q?'border-flame':'border-transparent'}">
        <img src="${img(p.img||'prod-1')}" alt="" class="w-16 h-16 rounded-xl object-cover bg-paper" />
        <div class="flex-1 min-w-0"><h3 class="font-black uppercase truncate">${esc(p.name)}</h3><p class="text-sm text-mute">${rp(p.price)} · stok ${p.stock}</p></div>
        <div class="flex items-center gap-1 rounded-full bg-paper p-1">
          <button onclick="qty('${p.id}',-1)" class="w-8 h-8 rounded-full grid place-items-center hover:bg-snow" aria-label="Kurangi">${ic('minus')}</button>
          <span class="w-6 text-center font-bold" aria-live="polite">${q}</span>
          <button onclick="qty('${p.id}',1)" class="w-8 h-8 rounded-full grid place-items-center bg-ink text-snow hover:bg-flame" aria-label="Tambah">${ic('plus')}</button>
        </div>
      </div>`; }).join('')}</div>`;
  if (b.step===5) body = `
    <div class="rounded-3xl bg-snow p-6 flex flex-col gap-5">
      ${[['Layanan',svc(b.service).name+' · '+svc(b.service).dur+' menit'],['Barber',brb(b.barber).name],['Jadwal',fmtDate(b.date,{weekday:'long',day:'numeric',month:'long'})+', '+b.time],['Produk',Object.keys(b.items).length?Object.entries(b.items).map(([id,q])=>prd(id).name+' ×'+q).join(', '):'Tidak menambah produk']].map(([k,v],i)=>`
        <div class="flex justify-between gap-4 ${i?'border-t border-ink/10 pt-5':''}"><span class="eyebrow text-mute">${k}</span><span class="font-bold text-right">${esc(v)}</span></div>`).join('')}
      <button onclick="bkStep(1)" class="self-start text-sm font-bold text-flame hover:underline">Ubah pilihan</button>
    </div>
    <label class="flex flex-col gap-2 mt-4"><span class="eyebrow">Catatan untuk barber (opsional)</span><textarea id="bk-note" class="field min-h-24" placeholder="Contoh: tipis di samping, atas jangan terlalu pendek" oninput="S.bk.note=this.value">${esc(b.note)}</textarea></label>`;

  const total = (b.service?svc(b.service).price:0) + itemsTotal(b.items);
  return userShell(`
  <div class="grid lg:grid-cols-3 gap-8">
    <section class="lg:col-span-2">
      <p class="eyebrow text-mute">Langkah ${b.step} dari 5</p>
      <h1 class="display text-4xl md:text-6xl mt-2">${['Pilih','Pilih','Atur','Tambah','Cek'][b.step-1]}<br><span class="text-flame">&rarr;</span> ${['Layanan.','Barbermu.','Jadwal.','Produk?','Ringkasan.'][b.step-1]}</h1>
      <ol class="mt-6 mb-8 grid grid-cols-5 gap-1.5" aria-label="Progres reservasi">
        ${STEPS.map((s,i)=>`<li class="flex flex-col gap-2"><span class="h-1.5 rounded-full ${i<b.step?'bg-flame':'bg-ink/10'}"></span><span class="text-xs font-bold uppercase hidden sm:block ${i+1===b.step?'':'text-mute'}">${s}${i===3?' <span class="font-normal normal-case">(opsional)</span>':''}</span></li>`).join('')}
      </ol>
      <div class="rise">${body}</div>
      <div class="mt-8 flex items-center justify-between gap-4">
        ${b.step>1 ? ghost('Kembali','bkBack()','arrow-left') : '<span></span>'}
        ${b.step<5 ? (`<button ${can?'':'disabled'} onclick="bkStep(${b.step+1})" class="group inline-flex items-center gap-3 rounded-full pl-5 pr-1.5 py-1.5 text-sm font-bold uppercase tracking-wide transition-colors ${can?'bg-ink text-snow hover:bg-flame':'bg-ink/20 text-mute cursor-not-allowed'}">${b.step===4 && !Object.keys(b.items).length ? 'Lanjut tanpa produk' : 'Lanjut'}<span class="grid place-items-center w-8 h-8 rounded-full ${can?'bg-flame':'bg-ink/10'}">${ic('arrow-right')}</span></button>`)
          : pill('Konfirmasi reservasi','confirmBooking()','flame','check')}
      </div>
    </section>
    <aside class="lg:sticky lg:top-24 self-start rounded-3xl bg-ink text-snow p-6 flex flex-col gap-5">
      <p class="eyebrow text-flame">Ringkasan</p>
      <dl class="flex flex-col gap-4 text-sm">
        <div><dt class="text-snow/50">Layanan</dt><dd class="font-bold text-base">${b.service?svc(b.service).name:'—'}</dd></div>
        <div class="flex items-center gap-3">${b.barber?avatar(brb(b.barber)):'<span class="w-10 h-10 rounded-full bg-snow/10"></span>'}<div><dt class="text-snow/50">Barber</dt><dd class="font-bold text-base">${b.barber?esc(brb(b.barber).name):'—'}</dd></div></div>
        <div><dt class="text-snow/50">Jadwal</dt><dd class="font-bold text-base">${b.date?fmtDate(b.date,{day:'numeric',month:'short'}):'—'}${b.time?' · '+b.time:''}</dd></div>
        ${Object.keys(b.items).length?`<div><dt class="text-snow/50">Produk</dt>${Object.entries(b.items).map(([id,q])=>`<dd class="flex justify-between"><span>${esc(prd(id).name)} ×${q}</span><span>${rp(prd(id).price*q)}</span></dd>`).join('')}</div>`:''}
      </dl>
      <div class="border-t border-snow/15 pt-5 flex items-end justify-between"><span class="eyebrow text-snow/60">Total</span><span class="display text-3xl">${rp(total)}</span></div>
      <p class="text-xs text-snow/50 leading-relaxed">Pembayaran dilakukan di kasir setelah layanan.</p>
    </aside>
  </div>`);
}
function confirmBooking() {
  const b = S.bk; const code = 'RZR-' + (2400 + DB.reservations.length + 7);
  DB.reservations.unshift({ code, customer:'Rizky Maulana', serviceId:b.service, barberId:b.barber, date:b.date, time:b.time, status:'Menunggu', items:{...b.items}, note:b.note });
  S.lastCode = code; S.bk = newBooking(); go('u-confirm');
}

/* ---------------- USER: CONFIRM ---------------- */
function viewConfirm() {
  const r = DB.reservations.find(x => x.code===S.lastCode) || myRes()[0];
  return userShell(`
  <div class="max-w-3xl mx-auto rise flex flex-col gap-8">
    <div class="flex items-center gap-3"><span class="w-12 h-12 rounded-full bg-flame text-snow grid place-items-center">${ic('check','w-6 h-6')}</span><p class="eyebrow">Reservasi terkirim</p></div>
    <h1 class="display text-5xl md:text-7xl">Kursimu<br><span class="text-flame">&rarr; sudah siap.</span></h1>
    <article class="rounded-3xl bg-snow overflow-hidden">
      <div class="bg-ink text-snow p-6 md:p-8 flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div><p class="eyebrow text-flame">Kode reservasi</p><p class="display text-4xl md:text-5xl mt-2">${r.code}</p></div>
        <div class="sm:text-right"><p class="display text-3xl">${fmtDate(r.date,{day:'numeric',month:'short'})} · ${r.time}</p><p class="text-snow/60 text-sm mt-1">${fmtDate(r.date,{weekday:'long'})}</p></div>
      </div>
      <div class="relative h-0 border-t-2 border-dashed border-paper"><span class="absolute -left-3 -top-3 w-6 h-6 rounded-full bg-paper"></span><span class="absolute -right-3 -top-3 w-6 h-6 rounded-full bg-paper"></span></div>
      <dl class="p-6 md:p-8 grid sm:grid-cols-2 gap-6">
        <div><dt class="eyebrow text-mute">Layanan</dt><dd class="font-bold text-lg mt-1">${svc(r.serviceId).name}</dd></div>
        <div class="flex items-center gap-3">${avatar(brb(r.barberId),'w-12 h-12')}<div><dt class="eyebrow text-mute">Barber</dt><dd class="font-bold text-lg">${esc(brb(r.barberId).name)}</dd></div></div>
        <div><dt class="eyebrow text-mute">Produk</dt><dd class="font-bold mt-1">${Object.keys(r.items).length?Object.entries(r.items).map(([id,q])=>esc(prd(id).name)+' ×'+q).join(', '):'—'}</dd></div>
        <div><dt class="eyebrow text-mute">Status</dt><dd class="mt-1">${badge(r.status)}</dd></div>
        <div class="sm:col-span-2 border-t border-ink/10 pt-6 flex justify-between items-end"><dt class="eyebrow text-mute">Total dibayar di tempat</dt><dd class="display text-3xl">${rp(resTotal(r))}</dd></div>
      </dl>
    </article>
    <p class="text-mute leading-relaxed">Admin akan mengonfirmasi reservasimu. Datang 10 menit lebih awal ya — keterlambatan lebih dari 15 menit bisa membuat slot dialihkan.</p>
    <div class="flex flex-wrap gap-3">${pill('Lihat riwayat',"go('u-history')")}${ghost('Ke dashboard',"go('u-dash')")}</div>
  </div>`);
}

/* ---------------- USER: HISTORY ---------------- */
function viewHistory() {
  const tabs = ['Semua', ...STATUSES];
  const list = myRes().filter(r => S.histTab==='Semua' || r.status===S.histTab).sort((a,b)=>b.date.localeCompare(a.date));
  return userShell(`
  <div class="rise flex flex-col gap-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">${heading('Riwayat','Reservasi.','text-4xl md:text-6xl')}${pill('Reservasi baru',"S.bk=newBooking(); go('u-book')",'flame')}</div>
    <div class="flex gap-2 overflow-x-auto no-scrollbar" role="tablist">${tabs.map(t=>`<button role="tab" aria-selected="${S.histTab===t}" onclick="S.histTab='${t}'; render()" class="shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase ${S.histTab===t?'bg-ink text-snow':'bg-snow hover:bg-ink/5'}">${t}</button>`).join('')}</div>
    <ul class="flex flex-col gap-3">
      ${list.length ? list.map(r => `
      <li class="rounded-2xl bg-snow p-4 md:p-5 grid grid-cols-[auto_1fr] md:grid-cols-[auto_1fr_auto_auto] items-center gap-4 md:gap-6">
        <div class="w-16 md:w-20 text-center rounded-xl ${r.status==='Dibatalkan'?'bg-paper text-mute':'bg-ink text-snow'} py-2">
          <span class="block display text-3xl">${fmtDate(r.date,{day:'2-digit'})}</span><span class="block eyebrow ${r.status==='Dibatalkan'?'':'text-flame'}">${fmtDate(r.date,{month:'short'})}</span>
        </div>
        <div class="min-w-0">
          <p class="eyebrow text-mute">${r.code} · ${r.time}</p>
          <h3 class="display text-xl md:text-2xl mt-1 ${r.status==='Dibatalkan'?'text-mute':''}">${svc(r.serviceId).name}</h3>
          <p class="text-sm text-mute mt-1">bersama ${esc(brb(r.barberId).name)}${Object.keys(r.items).length?' · +'+Object.values(r.items).reduce((a,b)=>a+b,0)+' produk':''}</p>
        </div>
        <div class="col-span-2 md:col-span-1 flex md:flex-col items-center md:items-end justify-between gap-2">${badge(r.status)}<span class="font-bold">${rp(resTotal(r))}</span></div>
        <div class="col-span-2 md:col-span-1 flex gap-2 justify-end">
          ${r.status==='Menunggu'?`<button onclick="cancelRes('${r.code}')" class="rounded-full border border-ink/20 px-4 py-2 text-sm font-bold uppercase hover:border-flame hover:text-flame">Batalkan</button>`:''}
          ${r.status==='Selesai'?`<button onclick="rebook('${r.code}')" class="rounded-full bg-ink text-snow px-4 py-2 text-sm font-bold uppercase hover:bg-flame">Pesan lagi</button>`:''}
        </div>
      </li>`).join('') : `<li class="rounded-2xl bg-snow p-10 text-center text-mute">Tidak ada reservasi dengan status ini.</li>`}
    </ul>
  </div>`);
}
function cancelRes(code){ DB.reservations.find(r=>r.code===code).status='Dibatalkan'; toast(`Reservasi ${code} dibatalkan`); }
function rebook(code){ const r=DB.reservations.find(x=>x.code===code); S.bk={...newBooking(), service:r.serviceId, barber:r.barberId, step:3}; go('u-book'); }

/* ---------------- USER: CATALOG ---------------- */
function viewCatalog() {
  const cats = ['Semua', ...new Set(DB.products.map(p=>p.cat))];
  const list = DB.products.filter(p => S.catTab==='Semua' || p.cat===S.catTab);
  const n = Object.values(S.bk.items).reduce((a,b)=>a+b,0);
  return userShell(`
  <div class="rise flex flex-col gap-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
      ${heading('Katalog','Produk.','text-4xl md:text-6xl')}
      <p class="max-w-xs text-mute leading-relaxed">Produk yang dipakai barber kami setiap hari. Tambahkan ke reservasi, ambil saat datang.</p>
    </div>
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="flex gap-2 overflow-x-auto no-scrollbar">${cats.map(c=>`<button onclick="S.catTab='${c}'; render()" class="shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase ${S.catTab===c?'bg-ink text-snow':'bg-snow hover:bg-ink/5'}">${c}</button>`).join('')}</div>
      ${n?`<button onclick="go('u-book')" class="inline-flex items-center gap-2 rounded-full bg-flame text-snow px-4 py-2 text-sm font-bold uppercase">${ic('shopping-bag')}${n} item di reservasi</button>`:''}
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">${list.map(productCard).join('')}</div>
  </div>`);
}

/* ---------------- ADMIN SHELL ---------------- */
const ADMIN_NAV = [['a-dash','Dashboard','layout-grid'],['a-layanan','Kelola Layanan','sparkles'],['a-barber','Data Barber','scissors'],['a-jadwal','Jadwal Barber','calendar-days'],['a-log','Log Reservasi','clipboard-list'],['a-produk','Kelola Produk','package']];
function adminShell(title, sub, action, content) {
  return `
  <div class="min-h-screen md:flex">
    <aside class="hidden md:flex w-64 shrink-0 bg-ink text-snow flex-col p-5 sticky top-0 h-screen">
      ${logo(true)}<p class="eyebrow text-flame mt-1">Admin panel</p>
      <nav class="mt-10 flex flex-col gap-1" aria-label="Menu admin">
        ${ADMIN_NAV.map(([k,l,i])=>`<button onclick="go('${k}')" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wide transition-colors ${S.screen===k?'bg-flame text-snow':'text-snow/70 hover:bg-snow/10 hover:text-snow'}" ${S.screen===k?'aria-current="page"':''}>${ic(i)}${l}</button>`).join('')}
      </nav>
      <div class="mt-auto flex items-center gap-3 border-t border-snow/10 pt-5">
        <span class="w-9 h-9 rounded-full bg-flame grid place-items-center font-black text-sm">AD</span>
        <span class="flex-1 leading-tight"><span class="block text-sm font-bold">Admin RUSDI</span><span class="block text-xs text-snow/50">admin@rusdi.id</span></span>
        <button onclick="go('login')" class="w-8 h-8 grid place-items-center rounded-full hover:bg-snow/10" aria-label="Keluar">${ic('log-out')}</button>
      </div>
    </aside>
    <div class="md:hidden sticky top-0 z-30 bg-ink text-snow">
      <div class="flex items-center justify-between px-4 h-14">${logo(true)}<button onclick="go('login')" aria-label="Keluar">${ic('log-out','w-5 h-5')}</button></div>
      <nav class="flex gap-1 overflow-x-auto no-scrollbar px-4 pb-3" aria-label="Menu admin">${ADMIN_NAV.map(([k,l,i])=>`<button onclick="go('${k}')" class="shrink-0 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold uppercase ${S.screen===k?'bg-flame':'bg-snow/10'}">${ic(i,'w-3.5 h-3.5')}${l}</button>`).join('')}</nav>
    </div>
    <main class="flex-1 min-w-0 p-4 md:p-8 lg:p-10">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div><p class="eyebrow text-mute">${sub}</p><h1 class="display text-4xl md:text-5xl mt-2">${title}</h1></div>
        ${action||''}
      </div>
      <div class="rise">${content}</div>
    </main>
  </div>`;
}

/* ---------------- ADMIN: DASHBOARD ---------------- */
function viewAdminDash() {
  const today = DB.reservations.filter(r => r.date==='2026-05-12');
  const revenue = today.filter(r=>r.status!=='Dibatalkan').reduce((t,r)=>t+resTotal(r),0);
  const pending = DB.reservations.filter(r=>r.status==='Menunggu').length;
  const low = DB.products.filter(p=>p.stock<5);
  const week = [8,12,9,14,11,19,22];
  return adminShell('Halo, <span class="text-flame">Admin.</span>', 'Selasa, 12 Mei 2026', pill('Log reservasi',"go('a-log')",'flame'), `
  <div class="flex flex-col gap-6">
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      ${[['Reservasi hari ini',String(today.length).padStart(2,'0'),'calendar-check','bg-ink text-snow'],['Perlu konfirmasi',String(pending).padStart(2,'0'),'clock','bg-flame text-snow'],['Estimasi omzet',rp(revenue),'wallet','bg-snow'],['Barber aktif',String(DB.barbers.filter(b=>b.status==='Aktif').length).padStart(2,'0'),'scissors','bg-snow']].map(([l,v,i,c])=>`
        <article class="rounded-2xl ${c} p-5 flex flex-col gap-6"><div class="flex justify-between items-start"><p class="eyebrow opacity-80">${l}</p>${ic(i,'w-5 h-5 opacity-80')}</div><p class="display ${v.length>6?'text-2xl md:text-3xl':'text-5xl'}">${v}</p></article>`).join('')}
    </section>
    <section class="grid lg:grid-cols-3 gap-4">
      <article class="lg:col-span-2 rounded-2xl bg-snow p-5 md:p-6">
        <div class="flex justify-between items-center mb-4"><h2 class="display text-2xl">Antrean hari ini</h2><button onclick="go('a-log')" class="eyebrow hover:text-flame">Semua &rarr;</button></div>
        <ul class="flex flex-col">${today.sort((a,b)=>a.time.localeCompare(b.time)).map(r=>`
          <li class="flex items-center gap-4 py-3 border-t border-ink/10">
            <span class="display text-xl w-16">${r.time}</span>
            ${avatar(brb(r.barberId),'w-9 h-9')}
            <span class="flex-1 min-w-0"><span class="block font-bold truncate">${esc(r.customer)}</span><span class="block text-sm text-mute truncate">${svc(r.serviceId).name} · ${esc(brb(r.barberId).name)}</span></span>
            ${badge(r.status)}
          </li>`).join('')}</ul>
      </article>
      <div class="flex flex-col gap-4">
        <article class="rounded-2xl bg-ink text-snow p-5 md:p-6">
          <h2 class="display text-2xl">Reservasi 7 hari</h2>
          <div class="mt-6 flex items-end gap-2 h-36" role="img" aria-label="Grafik reservasi tujuh hari terakhir">
            ${week.map((v,i)=>`<div class="flex-1 flex flex-col items-center gap-2 h-full justify-end"><span class="text-xs">${v}</span><div class="w-full rounded-md ${i===6?'bg-flame':'bg-snow/20'}" style="height:${v/22*100}%"></div><span class="text-xs text-snow/50">${DAYS[i].slice(0,3)}</span></div>`).join('')}
          </div>
        </article>
        <article class="rounded-2xl bg-snow p-5 md:p-6">
          <div class="flex items-center gap-2 text-flame">${ic('alert-triangle')}<h2 class="eyebrow">Stok menipis</h2></div>
          ${low.length?low.map(p=>`<div class="flex justify-between items-center mt-3"><span class="font-bold">${esc(p.name)}</span><span class="text-sm font-bold text-flame">${p.stock} tersisa</span></div>`).join(''):'<p class="mt-3 text-sm text-mute">Semua stok aman.</p>'}
          <button onclick="go('a-produk')" class="mt-4 text-sm font-bold hover:text-flame">Kelola produk &rarr;</button>
        </article>
      </div>
    </section>
  </div>`);
}

/* ---------------- ADMIN: BARBERS ---------------- */
function viewAdminBarber() {
  return adminShell('Data <span class="text-flame">Barber.</span>', 'Manajemen capster', pill('Tambah barber',"openForm('barber')",'flame','plus'), `
  <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
    ${DB.barbers.map(b=>`
    <article class="rounded-2xl bg-snow overflow-hidden flex flex-col">
      <div class="relative aspect-[16/10] bg-ink overflow-hidden">
        ${b.img?`<img src="${img(b.img)}" alt="${esc(b.name)}" class="w-full h-full object-cover object-top ${b.status==='Cuti'?'grayscale opacity-60':''}" />`:`<div class="w-full h-full grid place-items-center bg-flame text-snow display text-6xl">${esc(b.name).split(' ').map(w=>w[0]).join('').slice(0,2)}</div>`}
        <span class="absolute top-3 left-3 rounded-full px-3 py-1 text-xs font-bold uppercase ${b.status==='Aktif'?'bg-flame text-snow':'bg-snow text-ink'}">${b.status}</span>
      </div>
      <div class="p-5 flex flex-col gap-4 flex-1">
        <div><h3 class="display text-2xl">${esc(b.name)}</h3><p class="text-sm text-mute">${esc(b.spec)}</p></div>
        <dl class="grid grid-cols-2 gap-3 text-sm"><div><dt class="eyebrow text-mute">Pengalaman</dt><dd class="font-bold">${esc(b.exp)} tahun</dd></div><div><dt class="eyebrow text-mute">No. HP</dt><dd class="font-bold">${esc(b.phone)}</dd></div></dl>
        <div class="mt-auto flex gap-2">
          <button onclick="openForm('barber','${b.id}')" class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-ink text-snow py-2.5 text-sm font-bold uppercase hover:bg-flame">${ic('pencil')}Edit</button>
          <button onclick="askDelete('barber','${b.id}')" class="w-11 h-11 rounded-full border border-ink/20 grid place-items-center hover:border-flame hover:text-flame" aria-label="Hapus ${esc(b.name)}">${ic('trash-2')}</button>
        </div>
      </div>
    </article>`).join('')}
  </div>`);
}

/* ---------------- ADMIN: SCHEDULES ---------------- */
function viewAdminJadwal() {
  return adminShell('Jadwal <span class="text-flame">Barber.</span>', 'Shift mingguan', pill('Tambah jadwal',"openForm('schedule')",'flame','plus'), `
  <p class="text-sm text-mute mb-4 flex items-center gap-2">${ic('mouse-pointer-click')} Klik sel untuk mengubah atau menambah shift.</p>
  <div class="rounded-2xl bg-snow overflow-x-auto">
    <table class="w-full min-w-[820px] text-sm">
      <thead><tr class="border-b border-ink/10"><th scope="col" class="text-left p-4 eyebrow">Barber</th>${DAYS.map(d=>`<th scope="col" class="p-4 eyebrow text-center">${d}</th>`).join('')}</tr></thead>
      <tbody>${DB.barbers.map(b=>`
        <tr class="border-b border-ink/10 last:border-0">
          <th scope="row" class="p-4 text-left"><span class="flex items-center gap-3">${avatar(b,'w-9 h-9')}<span><span class="block font-bold">${esc(b.name)}</span><span class="block text-xs text-mute font-normal">${esc(b.spec)}</span></span></span></th>
          ${DAYS.map(d=>{ const s=DB.schedules.find(x=>x.barberId===b.id&&x.day===d); return `<td class="p-1.5">${s
            ? `<button onclick="openForm('schedule','${s.id}')" class="w-full rounded-xl py-3 px-2 text-center transition-colors ${s.status==='Libur'?'bg-flame/10 text-flame hover:bg-flame hover:text-snow':'bg-ink text-snow hover:bg-flame'}"><span class="block font-black uppercase text-xs">${s.status==='Libur'?'Libur':'Masuk'}</span>${s.status==='Libur'?'':`<span class="block text-xs mt-0.5 opacity-80">${s.start}–${s.end}</span>`}</button>`
            : `<button onclick="openForm('schedule',null,{barberId:'${b.id}',day:'${d}'})" class="w-full rounded-xl py-3 border-2 border-dashed border-ink/15 text-mute hover:border-flame hover:text-flame" aria-label="Tambah jadwal ${esc(b.name)} ${d}">${ic('plus','w-4 h-4 mx-auto')}</button>`}</td>`; }).join('')}
        </tr>`).join('')}</tbody>
    </table>
  </div>
  <div class="mt-4 flex flex-wrap gap-4 text-sm"><span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded bg-ink"></span>Masuk</span><span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded bg-flame/20"></span>Libur</span><span class="inline-flex items-center gap-2"><span class="w-3 h-3 rounded border-2 border-dashed border-ink/20"></span>Belum diatur</span></div>`);
}

/* ---------------- ADMIN: RESERVATION LOG ---------------- */
function viewAdminLog() {
  const tabs = ['Semua', ...STATUSES];
  const q = S.q.toLowerCase();
  const list = DB.reservations.filter(r => (S.logTab==='Semua'||r.status===S.logTab) && (!q || (r.code+r.customer+brb(r.barberId).name).toLowerCase().includes(q))).sort((a,b)=>(b.date+b.time).localeCompare(a.date+a.time));
  return adminShell('Log <span class="text-flame">Reservasi.</span>', 'Update status pelanggan', '', `
  <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-4">
    <div class="flex gap-2 overflow-x-auto no-scrollbar">${tabs.map(t=>`<button onclick="S.logTab='${t}'; render()" class="shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase ${S.logTab===t?'bg-ink text-snow':'bg-snow hover:bg-ink/5'}">${t} <span class="opacity-60">${t==='Semua'?DB.reservations.length:DB.reservations.filter(r=>r.status===t).length}</span></button>`).join('')}</div>
    <label class="relative lg:w-72"><span class="sr-only">Cari reservasi</span><span class="absolute left-4 top-1/2 -translate-y-1/2 text-mute">${ic('search')}</span><input id="log-q" class="field pl-11 rounded-full" placeholder="Cari kode, pelanggan, barber" value="${esc(S.q)}" oninput="S.q=this.value; render()" /></label>
  </div>
  <div class="rounded-2xl bg-snow overflow-x-auto">
    <table class="w-full min-w-[880px] text-sm">
      <thead><tr class="border-b border-ink/10 text-left">${['Kode','Pelanggan','Layanan & Produk','Barber','Jadwal','Total','Status'].map(h=>`<th scope="col" class="p-4 eyebrow">${h}</th>`).join('')}</tr></thead>
      <tbody>${list.length?list.map(r=>`
        <tr class="border-b border-ink/10 last:border-0 hover:bg-paper/50">
          <td class="p-4 font-black">${r.code}</td>
          <td class="p-4 font-bold">${esc(r.customer)}</td>
          <td class="p-4"><span class="block">${svc(r.serviceId).name}</span>${Object.keys(r.items).length?`<span class="block text-xs text-mute">+ ${Object.entries(r.items).map(([id,q])=>esc(prd(id)?.name)+' ×'+q).join(', ')}</span>`:''}</td>
          <td class="p-4"><span class="flex items-center gap-2">${avatar(brb(r.barberId),'w-7 h-7')}${esc(brb(r.barberId).name)}</span></td>
          <td class="p-4 whitespace-nowrap">${fmtDate(r.date,{day:'numeric',month:'short'})} · ${r.time}</td>
          <td class="p-4 font-bold whitespace-nowrap">${rp(resTotal(r))}</td>
          <td class="p-4"><label class="sr-only" for="st-${r.code}">Status ${r.code}</label>
            <select id="st-${r.code}" onchange="setStatus('${r.code}', this.value)" class="rounded-full px-3 py-2 text-xs font-bold uppercase border-2 outline-none cursor-pointer focus:ring-2 focus:ring-flame/30 ${{Menunggu:'border-flame text-flame bg-snow',Dikonfirmasi:'border-ink bg-ink text-snow',Selesai:'border-flame bg-flame text-snow',Dibatalkan:'border-ink/10 bg-paper text-mute'}[r.status]}">
              ${STATUSES.map(s=>`<option ${s===r.status?'selected':''}>${s}</option>`).join('')}
            </select></td>
        </tr>`).join(''):`<tr><td colspan="7" class="p-10 text-center text-mute">Tidak ada reservasi yang cocok.</td></tr>`}</tbody>
    </table>
  </div>`);
}
function setStatus(code, st){ DB.reservations.find(r=>r.code===code).status=st; toast(`${code} → ${st}`); }

/* ---------------- ADMIN: SERVICES ---------------- */
function toggleService(id){ const s = DB.services.find(x=>x.id===id); s.status = s.status==='Aktif'?'Nonaktif':'Aktif'; toast(`${s.name} ${s.status==='Aktif'?'ditampilkan':'disembunyikan'}`); }
function viewAdminLayanan() {
  const list = DB.services;
  const active = activeServices().length;
  return adminShell('Kelola <span class="text-flame">Layanan.</span>', 'Menu & harga', pill('Tambah layanan',"openForm('service')",'flame','plus'), `
  <p class="text-sm text-mute"><strong class="text-ink">${active}</strong> dari ${DB.services.length} layanan tampil di form reservasi</p>
  <ul class="mt-6 grid md:grid-cols-2 xl:grid-cols-3 gap-4">${list.map(s=>{ const on = s.status==='Aktif'; return `
    <li class="rounded-2xl ${on?'bg-snow':'bg-snow/50'} p-6 flex flex-col gap-5">
      <div class="flex items-start justify-between gap-3">
        <span class="rounded-full bg-paper px-3 py-1 text-xs font-bold uppercase">ID ${esc(s.id.toUpperCase())}</span>
        <button role="switch" aria-checked="${on}" onclick="toggleService('${s.id}')" class="flex items-center gap-2 text-xs font-bold uppercase ${on?'text-ink':'text-mute'}" aria-label="Tampilkan ${esc(s.name)} di reservasi">
          ${on?'Aktif':'Nonaktif'}<span class="w-10 h-6 rounded-full p-1 flex ${on?'bg-flame justify-end':'bg-ink/20 justify-start'}"><span class="w-4 h-4 rounded-full bg-snow"></span></span>
        </button>
      </div>
      <div class="${on?'':'opacity-50'}">
        <h3 class="display text-3xl text-balance">${esc(s.name)}</h3>
        <p class="mt-2 text-sm text-mute leading-relaxed">${esc(s.desc)}</p>
      </div>
      <dl class="grid grid-cols-2 gap-3 border-t border-ink/10 pt-4 ${on?'':'opacity-50'}">
        <div><dt class="eyebrow text-mute">Harga</dt><dd class="mt-1 display text-2xl">${rp(s.price)}</dd></div>
        <div><dt class="eyebrow text-mute">Durasi</dt><dd class="mt-1 display text-2xl">${esc(s.dur)} mnt</dd></div>
      </dl>
      <div class="mt-auto flex gap-2">
        <button onclick="openForm('service','${s.id}')" class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-ink text-snow px-4 py-2.5 text-xs font-bold uppercase hover:bg-flame">${ic('pencil')}Edit</button>
        <button onclick="askDelete('service','${s.id}')" class="w-10 h-10 rounded-full border border-ink/20 grid place-items-center hover:border-flame hover:text-flame" aria-label="Hapus ${esc(s.name)}">${ic('trash-2')}</button>
      </div>
    </li>`;}).join('')}
  </ul>`);
}

/* ---------------- ADMIN: PRODUCTS ---------------- */
function viewAdminProduk() {
  if (S.prodTab!=='Semua' && !DB.categories.includes(S.prodTab)) S.prodTab = 'Semua';
  const tabs = ['Semua', ...DB.categories];
  const count = t => t==='Semua' ? DB.products.length : DB.products.filter(p=>p.cat===t).length;
  const list = DB.products.filter(p => S.prodTab==='Semua' || p.cat===S.prodTab);
  return adminShell('Kelola <span class="text-flame">Produk.</span>', 'Inventori hair product', pill('Tambah produk',`openForm('product',null,{cat:S.prodTab==='Semua'?DB.categories[0]:S.prodTab})`,'flame','plus'), `
  <div class="flex gap-2 overflow-x-auto no-scrollbar mb-4" role="tablist" aria-label="Filter kategori produk">
    ${tabs.map(t=>`<button role="tab" aria-selected="${S.prodTab===t}" onclick="S.prodTab=this.dataset.cat; render()" data-cat="${esc(t)}" class="shrink-0 rounded-full px-4 py-2 text-sm font-bold uppercase ${S.prodTab===t?'bg-ink text-snow':'bg-snow hover:bg-ink/5'}">${esc(t)} <span class="opacity-60">${count(t)}</span></button>`).join('')}
    <button onclick="openCategory()" class="shrink-0 inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-bold uppercase border-2 border-dashed border-ink/25 text-mute hover:border-flame hover:text-flame">${ic('plus')}Kategori</button>
  </div>
  <div class="rounded-2xl bg-snow overflow-x-auto">
    <table class="w-full min-w-[720px] text-sm">
      <thead><tr class="border-b border-ink/10 text-left">${['Produk','Kategori','Harga','Stok',''].map(h=>`<th scope="col" class="p-4 eyebrow">${h}</th>`).join('')}</tr></thead>
      <tbody>${list.length?'':`<tr><td colspan="5" class="p-10 text-center text-mute">Belum ada produk di kategori ini.</td></tr>`}${list.map(p=>`
        <tr class="border-b border-ink/10 last:border-0">
          <td class="p-4"><span class="flex items-center gap-4">${p.img?`<img src="${img(p.img)}" alt="" class="w-14 h-14 rounded-xl object-cover bg-paper" />`:`<span class="w-14 h-14 rounded-xl bg-paper grid place-items-center text-mute">${ic('package','w-5 h-5')}</span>`}<span><span class="block font-black uppercase">${esc(p.name)}</span><span class="block text-xs text-mute max-w-56 truncate">${esc(p.desc)}</span></span></span></td>
          <td class="p-4"><span class="rounded-full bg-paper px-3 py-1 text-xs font-bold uppercase">${esc(p.cat)}</span></td>
          <td class="p-4 font-bold">${rp(p.price)}</td>
          <td class="p-4"><span class="flex items-center gap-3"><span class="font-bold ${p.stock<5?'text-flame':''}">${esc(p.stock)}</span><span class="h-1.5 w-20 rounded-full bg-paper overflow-hidden"><span class="block h-full ${p.stock<5?'bg-flame':'bg-ink'}" style="width:${Math.min(100,p.stock/30*100)}%"></span></span>${p.stock<5?'<span class="text-xs font-bold text-flame uppercase">Menipis</span>':''}</span></td>
          <td class="p-4"><span class="flex gap-2 justify-end">
            <button onclick="openForm('product','${p.id}')" class="w-9 h-9 rounded-full bg-ink text-snow grid place-items-center hover:bg-flame" aria-label="Edit ${esc(p.name)}">${ic('pencil')}</button>
            <button onclick="askDelete('product','${p.id}')" class="w-9 h-9 rounded-full border border-ink/20 grid place-items-center hover:border-flame hover:text-flame" aria-label="Hapus ${esc(p.name)}">${ic('trash-2')}</button>
          </span></td>
        </tr>`).join('')}</tbody>
    </table>
  </div>`);
}

/* ---------------- MODALS / CRUD ---------------- */
const FORMS = {
  service: { col:'services', label:'Layanan', prefix:'s', fields:[['name','Nama layanan','text'],['price','Harga (Rp)','number'],['dur','Durasi (menit)','number'],['status','Status aktif','select',['Aktif','Nonaktif']],['desc','Deskripsi','textarea']] },
  barber:  { col:'barbers', label:'Barber', prefix:'b', fields:[['name','Nama lengkap','text'],['spec','Spesialisasi','text'],['exp','Pengalaman (tahun)','number'],['phone','No. HP','text'],['status','Status','select',['Aktif','Cuti']]] },
  product: { col:'products', label:'Produk', prefix:'p', fields:[['name','Nama produk','text'],['cat','Kategori','category'],['price','Harga (Rp)','number'],['stock','Stok','number'],['desc','Deskripsi','textarea']] },
  schedule:{ col:'schedules', label:'Jadwal', prefix:'j', fields:[['barberId','Barber','barber'],['day','Hari','select',DAYS],['status','Status','select',['Masuk','Libur']],['start','Jam mulai','time'],['end','Jam selesai','time']] },
};
function openForm(type, id=null, prefill={}) { S.modal = { type, id, prefill }; render(); setTimeout(()=>$('#modal-form [name]')?.focus(), 30); }
function openCategory() { S.modal = { type:'category' }; render(); setTimeout(()=>$('#cat-name')?.focus(), 30); }
function addCategory(e) {
  e.preventDefault();
  const name = new FormData(e.target).get('name').trim().replace(/\s+/g,' ');
  if (!name) return;
  if (DB.categories.some(c=>c.toLowerCase()===name.toLowerCase())) { S.modal.error = `Kategori "${name}" sudah ada`; return render(); }
  DB.categories.push(name); S.prodTab = name; S.modal = { type:'category' }; toast(`Kategori ${name} ditambahkan`);
  setTimeout(()=>$('#cat-name')?.focus(), 30);
}
function removeCategory(i) {
  const c = DB.categories[i];
  if (DB.products.some(p=>p.cat===c)) { S.modal.error = `"${c}" masih dipakai produk`; return render(); }
  DB.categories.splice(i,1); S.modal = { type:'category' }; toast(`Kategori ${c} dihapus`);
}
function askDelete(type, id) { S.modal = { type:'delete', target:type, id }; render(); }
function closeModal() { S.modal = null; render(); }
function saveForm(e) {
  e.preventDefault();
  const { type, id } = S.modal; const F = FORMS[type];
  const data = Object.fromEntries(new FormData(e.target));
  ['exp','price','stock','dur'].forEach(k => { if (k in data) data[k] = Number(data[k]); });
  const col = DB[F.col];
  if (type==='schedule' && !id) {
    const dup = col.find(s => s.barberId===data.barberId && s.day===data.day);
    if (dup) { Object.assign(dup, data); S.modal=null; return toast('Jadwal diperbarui'); }
  }
  if (id) Object.assign(col.find(x=>x.id===id), data);
  else col.push({ id: F.prefix + Date.now(), img:null, ...data });
  S.modal = null; toast(`${F.label} ${id?'diperbarui':'ditambahkan'}`);
}
function doDelete() {
  const { target, id } = S.modal; const F = FORMS[target];
  DB[F.col] = DB[F.col].filter(x => x.id!==id);
  if (target==='barber') DB.schedules = DB.schedules.filter(s => s.barberId!==id);
  S.modal = null; toast(`${F.label} dihapus`);
}
function viewModal() {
  const m = S.modal; if (!m) return '';
  const wrap = inner => `<div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-6"><div class="absolute inset-0 bg-ink/60 backdrop-blur-sm" onclick="closeModal()"></div><div role="dialog" aria-modal="true" aria-labelledby="modal-title" class="relative w-full sm:max-w-lg bg-paper rounded-t-3xl sm:rounded-3xl p-6 md:p-8 max-h-[90vh] overflow-y-auto rise">${inner}</div></div>`;
  if (m.type==='delete') {
    const F = FORMS[m.target]; const item = DB[F.col].find(x=>x.id===m.id);
    const nm = m.target==='schedule' ? `${brb(item.barberId).name} — ${item.day}` : item.name;
    return wrap(`<span class="w-12 h-12 rounded-full bg-flame text-snow grid place-items-center">${ic('trash-2','w-5 h-5')}</span><h2 id="modal-title" class="display text-3xl mt-5">Hapus ${F.label.toLowerCase()}?</h2><p class="mt-2 text-mute leading-relaxed"><strong class="text-ink">${esc(nm)}</strong> akan dihapus permanen${m.target==='barber'?' beserta jadwalnya':''}.</p><div class="mt-8 flex gap-3 justify-end">${ghost('Batal','closeModal()')}<button onclick="doDelete()" class="rounded-full bg-flame text-snow px-6 py-2.5 text-sm font-bold uppercase hover:bg-ink">Hapus</button></div>`);
  }
  if (m.type==='category') {
    return wrap(`
    <div class="flex justify-between items-start"><div><p class="eyebrow text-flame">Produk</p><h2 id="modal-title" class="display text-3xl mt-1">Kategori.</h2></div><button onclick="closeModal()" class="w-9 h-9 rounded-full hover:bg-snow grid place-items-center" aria-label="Tutup">${ic('x')}</button></div>
    <form onsubmit="addCategory(event)" class="mt-6 flex flex-col gap-2">
      <label for="cat-name" class="eyebrow">Kategori baru</label>
      <div class="flex gap-2"><input id="cat-name" name="name" class="field flex-1" placeholder="mis. Aksesoris" maxlength="30" required aria-describedby="cat-err" /><button type="submit" class="shrink-0 inline-flex items-center gap-2 rounded-full bg-ink text-snow px-5 text-sm font-bold uppercase hover:bg-flame">${ic('plus')}Tambah</button></div>
      <p id="cat-err" class="text-sm text-flame font-bold min-h-5" role="alert">${m.error?esc(m.error):''}</p>
    </form>
    <p class="eyebrow mt-2">Kategori tersedia</p>
    <ul class="mt-3 flex flex-col gap-2">${DB.categories.map((c,i)=>{ const n = DB.products.filter(p=>p.cat===c).length; return `
      <li class="flex items-center justify-between gap-3 rounded-xl bg-snow px-4 py-3">
        <span class="font-bold uppercase text-sm">${esc(c)} <span class="text-mute font-normal normal-case">· ${n} produk</span></span>
        <button onclick="removeCategory(${i})" ${n?'disabled':''} class="w-8 h-8 rounded-full grid place-items-center ${n?'text-ink/20 cursor-not-allowed':'hover:bg-flame hover:text-snow'}" aria-label="Hapus kategori ${esc(c)}" title="${n?'Masih dipakai produk':'Hapus'}">${ic('trash-2')}</button>
      </li>`;}).join('')}</ul>
    <div class="mt-6 flex justify-end">${ghost('Selesai','closeModal()')}</div>`);
  }
  const F = FORMS[m.type]; const item = m.id ? DB[F.col].find(x=>x.id===m.id) : { ...(m.type==='schedule'?{start:'10:00',end:'20:00',status:'Masuk'}:{}), ...m.prefill };
  const field = ([k,l,t,opts]) => {
    const v = esc(item[k] ?? '');
    let input;
    if (t==='select') input = `<select name="${k}" class="field">${opts.map(o=>`<option ${o==item[k]?'selected':''}>${o}</option>`).join('')}</select>`;
    else if (t==='category') input = `<select name="${k}" class="field">${DB.categories.map(c=>`<option ${c===item[k]?'selected':''}>${esc(c)}</option>`).join('')}</select>`;
    else if (t==='barber') input = `<select name="${k}" class="field">${DB.barbers.map(b=>`<option value="${b.id}" ${b.id===item[k]?'selected':''}>${esc(b.name)}</option>`).join('')}</select>`;
    else if (t==='textarea') input = `<textarea name="${k}" class="field min-h-20">${v}</textarea>`;
    else input = `<input name="${k}" type="${t}" class="field" value="${v}" ${t!=='textarea'?'required':''} ${t==='number'?'min="0"':''} />`;
    return `<label class="flex flex-col gap-2 ${['start','end','exp','phone','price','stock','day','status','dur','cat'].includes(k)?'':'sm:col-span-2'}"><span class="eyebrow">${l}</span>${input}</label>`;
  };
  return wrap(`
    <div class="flex justify-between items-start"><div><p class="eyebrow text-flame">${m.id?'Edit':'Tambah'} data</p><h2 id="modal-title" class="display text-3xl mt-1">${m.id?'Ubah':'Tambah'} ${F.label}.</h2></div><button onclick="closeModal()" class="w-9 h-9 rounded-full hover:bg-snow grid place-items-center" aria-label="Tutup">${ic('x')}</button></div>
    <form id="modal-form" onsubmit="saveForm(event)" class="mt-6 grid sm:grid-cols-2 gap-4">
      ${F.fields.map(field).join('')}
      <div class="sm:col-span-2 mt-4 flex items-center justify-between gap-3">
        ${m.id?`<button type="button" onclick="askDelete('${m.type}','${m.id}')" class="text-sm font-bold text-flame hover:underline">Hapus</button>`:'<span></span>'}
        <div class="flex gap-3">${ghost('Batal','closeModal()')}<button type="submit" class="rounded-full bg-ink text-snow px-6 py-2.5 text-sm font-bold uppercase hover:bg-flame">Simpan</button></div>
      </div>
    </form>`);
}

/* ---------------- SCREEN SWITCHER (design review) ---------------- */
const ALL = [['Umum',[['home','Landing page'],['login','Login (User/Admin)']]],['Pelanggan',[['u-dash','Dashboard'],['u-book','Form reservasi'],['u-confirm','Konfirmasi reservasi'],['u-history','Riwayat reservasi'],['u-catalog','Katalog produk']]],['Admin',[['a-dash','Dashboard'],['a-layanan','Kelola layanan (CRUD)'],['a-barber','Data barber (CRUD)'],['a-jadwal','Jadwal barber (CRUD)'],['a-log','Log reservasi'],['a-produk','Kelola produk (CRUD)']]]];
function viewSwitcher() {
  return `<div class="fixed bottom-4 right-4 z-40 flex flex-col items-end gap-2">
    ${S.menu?`<nav class="w-64 rounded-2xl bg-ink text-snow p-3 shadow-2xl max-h-[70vh] overflow-y-auto" aria-label="Semua layar">${ALL.map(([g,items])=>`<p class="eyebrow text-flame px-2 pt-2 pb-1">${g}</p>${items.map(([k,l])=>`<button onclick="${k==='u-book'?'S.bk=newBooking();':''}go('${k}')" class="w-full text-left rounded-lg px-2 py-1.5 text-sm ${S.screen===k?'bg-flame':'hover:bg-snow/10'}">${l}</button>`).join('')}`).join('')}</nav>`:''}
    <button onclick="S.menu=!S.menu; render()" aria-expanded="${S.menu}" class="inline-flex items-center gap-2 rounded-full bg-flame text-snow px-4 py-3 text-sm font-bold uppercase shadow-lg hover:bg-ink">${ic(S.menu?'x':'layers')}Semua layar</button>
  </div>`;
}

/* ---------------- RENDER ---------------- */
const VIEWS = { 'home':viewHome, 'login':viewLogin, 'u-dash':viewUserDash, 'u-book':viewBooking, 'u-confirm':viewConfirm, 'u-history':viewHistory, 'u-catalog':viewCatalog, 'a-dash':viewAdminDash, 'a-layanan':viewAdminLayanan, 'a-barber':viewAdminBarber, 'a-jadwal':viewAdminJadwal, 'a-log':viewAdminLog, 'a-produk':viewAdminProduk };
function render() {
  const a = document.activeElement; const fid = a?.id; const pos = a?.selectionStart;
  if (S.screen==='u-confirm' && !S.lastCode) S.lastCode = myRes()[0]?.code;
  $('#app').innerHTML = VIEWS[S.screen]();
  $('#overlay').innerHTML = viewModal() + viewSwitcher() + (S.toast ? `<div role="status" class="fixed bottom-20 left-1/2 -translate-x-1/2 z-[60] rounded-full bg-ink text-snow px-5 py-3 text-sm font-bold shadow-xl flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-flame"></span>${esc(S.toast)}</div>` : '');
  lucide.createIcons();
  if (fid) { const el = document.getElementById(fid); if (el && el !== document.body) { el.focus(); if (pos!=null && el.setSelectionRange) el.setSelectionRange(pos,pos); } }
}
document.addEventListener('keydown', e => { if (e.key==='Escape' && S.modal) closeModal(); });
render();
</script>
</body>
</html>
