<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>
  (function () {
    try {
      var m = localStorage.getItem('kol-theme');
      if (m !== 'dark' && m !== 'light') {
        m = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      }
      document.documentElement.setAttribute('data-theme', m);
      document.documentElement.style.colorScheme = m;
    } catch (e) {
      document.documentElement.setAttribute('data-theme', 'light');
    }
  })();
</script>
<title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
<meta name="description" content="Panel manajemen co-living: properti, kamar, penyewa, booking, tagihan, dan laporan.">
<link rel="icon" type="image/png" href="{{ asset('assets/images/logo-light.png') }}" data-theme-icon-light="{{ asset('assets/images/logo-light.png') }}" data-theme-icon-dark="{{ asset('assets/images/logo-dark.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/ui.css') }}">
@stack('styles')
