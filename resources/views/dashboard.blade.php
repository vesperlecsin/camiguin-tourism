<x-app-layout>
    <x-slot name="header">
        <h2 style="font-family:'Cormorant Garamond',serif; font-size:24px; color:#1a0e05;">
            Welcome to CamiguinPH
        </h2>
    </x-slot>

    <div style="background:#120c04; min-height:100vh; padding:32px 40px;">

        {{-- User Avatar & Greeting --}}
        <div style="background:#1c1008; border-radius:16px; padding:24px; margin-bottom:28px; display:flex; align-items:center; justify-content:space-between;">
            <div style="display:flex; align-items:center; gap:16px;">
                @php
                    $avatars = [
                        1 => 'adventurer.png',
                        2 => 'relaxer.png',
                        0 => 'diver.png',
                    ];
                    $avatar = $avatars[Auth::user()->id % 3];
                @endphp
                <img
                    src="{{ asset('images/avatars/' . $avatar) }}"
                    alt="{{ Auth::user()->name }}"
                    style="width:64px; height:64px; border-radius:50%; border:3px solid #7de89a; object-fit:cover;"
                />
                <div>
                    <p style="color:rgba(255,255,255,.5); font-size:12px; margin:0 0 4px; letter-spacing:1px; text-transform:uppercase;">Welcome back</p>
                    <h2 style="font-family:'Cormorant Garamond',serif; font-size:28px; color:#fff; margin:0;">{{ Auth::user()->name }}</h2>
                    <p style="color:#7de89a; font-size:12px; margin:4px 0 0;">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <div style="background:rgba(125,232,154,.1); border:1px solid rgba(125,232,154,.3); border-radius:50px; padding:8px 20px;">
                <span style="color:#7de89a; font-size:12px; letter-spacing:.5px;">Explorer</span>
            </div>
        </div>

        {{-- Stats Row --}}
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:28px;">
            <div style="background:#1c1008; border-radius:12px; padding:20px; text-align:center;">
                <p style="color:#7de89a; font-size:28px; font-weight:500; margin:0;">6</p>
                <p style="color:rgba(255,255,255,.4); font-size:12px; margin:4px 0 0;">Destinations</p>
            </div>
            <div style="background:#1c1008; border-radius:12px; padding:20px; text-align:center;">
                <p style="color:#7de89a; font-size:28px; font-weight:500; margin:0;">4</p>
                <p style="color:rgba(255,255,255,.4); font-size:12px; margin:4px 0 0;">Day Itinerary</p>
            </div>
            <div style="background:#1c1008; border-radius:12px; padding:20px; text-align:center;">
                <p style="color:#7de89a; font-size:28px; font-weight:500; margin:0;">3</p>
                <p style="color:rgba(255,255,255,.4); font-size:12px; margin:4px 0 0;">Hot Springs</p>
            </div>
        </div>

        {{-- Recommended Destinations --}}
        <p style="color:#7de89a; font-size:11px; letter-spacing:3px; text-transform:uppercase; margin-bottom:16px;">Recommended For You</p>

        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:28px;">
            @foreach([
                ['Hibok-Hibok Volcano', 'Active Volcano Trek', '1,500', 'hibok-hibok.jpg', '★★★★★'],
                ['Ardent Hot Springs',  'Natural Hot Pool',    '150',   'ardent-hot-springs.jpg', '★★★★★'],
                ['Sunken Cemetery',     'Underwater Heritage', '200',   'sunken-cemetery.jpg', '★★★★☆'],
                ['White Island',        'White Sand Sandbar',  '300',   'white-island.jpg', '★★★★★'],
                ['Katibawasan Falls',   'Majestic Waterfall',  '100',   'katibawasan-falls.jpg', '★★★★☆'],
                ['Tuasan Falls',        'Hidden Natural Waterfall', '100',   'tuasan-falls.jpg', '★★★★☆'],
            ] as [$name, $type, $price, $img, $stars])
            <div style="background:#1c1008; border-radius:12px; overflow:hidden;">
                <div style="height:160px; overflow:hidden;">
                    <img
                        src="{{ asset('images/destinations/' . $img) }}"
                        alt="{{ $name }}"
                        style="width:100%; height:100%; object-fit:cover; transition:transform .5s;"
                        onmouseover="this.style.transform='scale(1.05)'"
                        onmouseout="this.style.transform='scale(1)'"
                    />
                </div>
                <div style="padding:14px;">
                    <h3 style="font-family:'Cormorant Garamond',serif; font-size:16px; color:#fff; margin:0 0 4px;">{{ $name }}</h3>
                    <p style="color:rgba(255,255,255,.4); font-size:11px; margin:0 0 8px;">{{ $type }}</p>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:#e8a827; font-size:11px;">{{ $stars }}</span>
                        <span style="color:#7de89a; font-size:12px; font-weight:500;">₱{{ $price }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Itinerary --}}
        <p style="color:#7de89a; font-size:11px; letter-spacing:3px; text-transform:uppercase; margin-bottom:16px;">Suggested 4-Day Itinerary</p>

        <div style="background:#1c1008; border-radius:16px; padding:24px; border:1px solid rgba(125,232,154,.1);">
            <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:12px;">
                @foreach([
                    ['Day 1', '🌋', 'Hibok-Hibok Volcano Trek'],
                    ['Day 2', '♨',  'Ardent & Sto. Niño Cold Spring'],
                    ['Day 3', '⛵', 'White Island & Sunken Cemetery'],
                    ['Day 4', '🌊', 'Katibawasan & Tuasan Falls'],
                ] as [$day, $icon, $activity])
                <div style="background:#120c04; border-radius:10px; padding:16px; text-align:center;">
                    <span style="font-size:24px; display:block; margin-bottom:8px;">{{ $icon }}</span>
                    <p style="color:#7de89a; font-size:9px; letter-spacing:2px; text-transform:uppercase; margin:0 0 6px;">{{ $day }}</p>
                    <p style="color:rgba(255,255,255,.8); font-size:11px; line-height:1.4; margin:0;">{{ $activity }}</p>
                </div>
                @endforeach
            </div>
        </div>

    </div>

</x-app-layout>