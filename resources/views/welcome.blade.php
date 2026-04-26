<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Camiguin Island Tourism Recommendation System</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    html { scroll-behavior: smooth; }

    /* NAV GLASS */
    .nav { transition: 0.3s ease; }
    .nav.scrolled {
      background: rgba(18, 12, 4, 0.75);
      backdrop-filter: blur(12px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }

    /* HERO FADE */
    @keyframes fadeUp {
      to { opacity: 1; transform: translateY(0); }
    }

    /* BUTTONS */
    .btn { transition: 0.3s ease; }
    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 30px rgba(125,232,154,0.25);
    }

    /* CARDS */
    .card { transition: 0.4s ease; }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    }

    .card img { transition: 0.5s ease; }
    .card:hover img { transform: scale(1.08); }

    /* 🌊 BUBBLES */
    .bubble {
      position: absolute;
      bottom: -50px;
      background: rgba(125,232,154,0.15);
      border-radius: 50%;
      animation: rise linear infinite;
      box-shadow: 0 0 10px rgba(125,232,154,0.2);
    }

    @keyframes rise {
      0% { transform: translateY(0) scale(0.6); opacity: 0; }
      20% { opacity: 1; }
      100% { transform: translateY(-110vh) scale(1); opacity: 0; }
    }
  </style>
</head>

<body style="margin:0; background:#1a0e05; font-family:'Outfit',sans-serif;">

  {{-- NAVIGATION --}}
  <nav id="navbar" class="nav"
    style="position:fixed; top:0; left:0; right:0; display:flex; justify-content:space-between; align-items:center; padding:24px 48px; z-index:100;">

    {{-- LOGO --}}
    <div style="display:flex; align-items:flex-end; gap:10px; font-family:'Playfair Display',serif;">

      <div style="font-size:32px; font-weight:900; color:#fff; position:relative;">
        Camiguin
        <div style="position:absolute; left:0; bottom:-6px; width:100%; height:3px; background:linear-gradient(90deg,#7de89a,transparent); border-radius:10px;"></div>
      </div>

      <span style="
        font-size:18px;
        font-weight:900;
        color:#7de89a;
        padding:2px 10px;
        border:1px solid rgba(125,232,154,.6);
        border-radius:6px;
        background:rgba(125,232,154,.08);
        box-shadow:0 0 12px rgba(125,232,154,.15);
        font-family:'Outfit',sans-serif;
      ">
        PH
      </span>

    </div>

    {{-- LINKS --}}
    <div style="display:flex; gap:28px; align-items:center;">
      @auth
        <a href="{{ url('/dashboard') }}" style="color:rgba(255,255,255,.75); text-decoration:none; font-size:12px;">Dashboard</a>
      @else
        <a href="{{ route('login') }}" style="color:rgba(255,255,255,.75); text-decoration:none; font-size:12px;">Login</a>

        <a href="{{ route('register') }}" class="btn"
           style="background:#7de89a; color:#0c0802; padding:10px 18px; border-radius:30px; text-decoration:none; font-size:12px; font-weight:600;">
          Register
        </a>
      @endauth
    </div>
  </nav>

  {{-- HERO (STEADY BACKGROUND) --}}
  <section id="hero"
    style="position:relative; height:100vh; display:flex; flex-direction:column; justify-content:flex-end; padding:0 48px 80px; overflow:hidden;">

    {{-- STATIC IMAGE (NO ANIMATION) --}}
    <img
      src="{{ asset('images/hero-camiguin.jpg') }}"
      style="position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">

    {{-- OVERLAY --}}
    <div style="position:absolute; inset:0; background:linear-gradient(to top,#1a0e05 0%,rgba(0,0,0,.55) 60%,transparent);"></div>

    {{-- 🌊 BUBBLES --}}
    <div id="bubbles" style="position:absolute; inset:0; overflow:hidden; z-index:0; pointer-events:none;"></div>

    {{-- HERO TEXT --}}
    <div
      style="position:relative; z-index:1; max-width:720px; opacity:0; transform:translateY(30px); animation:fadeUp 1s ease forwards; animation-delay:.3s;">

      <p style="color:#7de89a; letter-spacing:4px; text-transform:uppercase; font-size:12px;">
        Discover Camiguin Island
      </p>

      <h1 style="font-family:'Playfair Display',serif; font-size:88px; color:#fff; line-height:1.05;">
        Born of <span style="color:#7de89a;">Fire</span><br>
        & <span style="color:#7de89a;">Sea</span>
      </h1>

      <p style="color:rgba(255,255,255,.75); font-size:16px; max-width:520px;">
        Experience a personalized tourism journey through volcanic landscapes, waterfalls, and island escapes.
      </p>

      <div style="display:flex; gap:14px; margin-top:20px;">
        <a href="{{ route('register') }}" class="btn"
           style="background:#7de89a; color:#0c0802; padding:14px 34px; border-radius:50px; text-decoration:none; font-weight:700;">
          Start Exploring
        </a>

        <a href="{{ route('login') }}" class="btn"
           style="background:rgba(255,255,255,.08); color:#fff; padding:14px 34px; border-radius:50px; text-decoration:none; border:1px solid rgba(255,255,255,.2);">
          Sign In
        </a>
      </div>

    </div>
  </section>

  {{-- DESTINATIONS --}}
  <section style="background:#120c04; padding:70px 48px;">

    <h2 style="font-family:'Playfair Display',serif; font-size:40px; color:#fff; font-weight:800;">
      Top Destinations
    </h2>

    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:22px; margin-top:30px;">

      @foreach([
        ['Hibok-Hibok Volcano','Active Volcano Trek','1,500','hibok-hibok.jpg'],
        ['Ardent Hot Springs','Natural Hot Pool','150','ardent-hot-springs.jpg'],
        ['Sunken Cemetery','Underwater Heritage','200','sunken-cemetery.jpg'],
        ['White Island','White Sand Sandbar','300','white-island.jpg'],
        ['Katibawasan Falls','Majestic Waterfall','100','katibawasan-falls.jpg'],
        ['Tuasan Falls','Hidden Natural Pool','100','tuasan-falls.jpg'],
      ] as [$name,$type,$price,$img])

      <div class="card" style="background:#1c1008; border-radius:14px; overflow:hidden;">

        <div style="height:180px; overflow:hidden;">
          <img src="{{ asset('images/destinations/'.$img) }}"
               style="width:100%; height:100%; object-fit:cover;">
        </div>

        <div style="padding:16px;">
          <h3 style="font-family:'Playfair Display',serif; color:#fff;">
            {{ $name }}
          </h3>

          <p style="color:rgba(255,255,255,.4); font-size:12px;">
            {{ $type }}
          </p>

          <span style="color:#7de89a; font-weight:600;">
            ₱{{ $price }}
          </span>
        </div>

      </div>

      @endforeach

    </div>
  </section>

  {{-- FOOTER --}}
  <footer style="background:#0c0802; padding:28px; text-align:center;">
    <p style="color:rgba(255,255,255,.3); font-size:12px;">© 2026 CamiguinPH Tourism System - Vesper Moog</p>
  </footer>

  {{-- SCRIPTS --}}
  <script>
    // NAV SCROLL EFFECT
    const nav = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 50);
    });

    // 🌊 BUBBLES ONLY (NO HERO IMAGE EFFECTS)
    const bubbleContainer = document.getElementById('bubbles');

    function createBubble() {
      const bubble = document.createElement('div');
      bubble.classList.add('bubble');

      const size = Math.random() * 18 + 6;
      bubble.style.width = size + 'px';
      bubble.style.height = size + 'px';
      bubble.style.left = Math.random() * 100 + '%';
      bubble.style.animationDuration = (6 + Math.random() * 6) + 's';

      bubbleContainer.appendChild(bubble);

      setTimeout(() => bubble.remove(), 12000);
    }

    setInterval(createBubble, 400);
  </script>

</body>
</html>