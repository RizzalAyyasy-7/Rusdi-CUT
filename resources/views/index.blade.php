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

</script>
</body>
</html>
