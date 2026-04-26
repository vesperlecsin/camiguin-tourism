@php
  $avatars = [
    1 => 'adventurer.png',
    2 => 'relaxer.png',
    0 => 'diver.png',
  ];
  $avatar = $avatars[$user->id % 3];
@endphp

<div style="display:flex; align-items:center; gap:12px;">
  <img
    src="{{ asset('images/avatars/' . $avatar) }}"
    alt="{{ $user->name }}"
    style="width:40px; height:40px; border-radius:50%; border:2px solid #7de89a; object-fit:cover;"
  />
  <div>
    <p style="color:#fff; font-size:13px; font-weight:500; margin:0;">{{ $user->name }}</p>
    <p style="color:rgba(255,255,255,.4); font-size:11px; margin:0;">Explorer</p>
  </div>
</div>