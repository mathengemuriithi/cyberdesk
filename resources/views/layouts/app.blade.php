{{-- # FILE: resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>CyberDesk</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style>
/* Own classes, so pages stay usable if the CDN is down. */
body{font-family:system-ui,sans-serif;background:#f3f4f6;margin:0;color:#111}
nav{background:#111827;padding:12px;display:flex;flex-wrap:wrap;gap:14px;align-items:center}
nav a,nav button{color:#fff;text-decoration:none;background:none;border:0;cursor:pointer}
main{max-width:1000px;margin:auto;padding:16px}
h1{font-size:1.4rem;font-weight:700;margin:8px 0 14px}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:16px}
.card{background:#fff;border-radius:8px;padding:14px;margin-bottom:12px;overflow-x:auto}
.in{display:block;width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:6px;padding:8px;margin:4px 0 10px;background:#fff}
.btn{display:inline-block;background:#2563eb;color:#fff;border:0;border-radius:6px;padding:8px 14px;cursor:pointer;text-decoration:none}
table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:7px;border-bottom:1px solid #e5e7eb}
</style></head><body>
@auth
<nav>
@foreach (['dashboard' => 'Dashboard', 'services.index' => 'Services', 'sales.index' => 'Sales', 'expenses.index' => 'Expenses', 'reconciliation.index' => 'Reconciliation', 'reports.index' => 'Reports'] as $route => $label)
<a href="{{ route($route) }}">{{ $label }}</a>
@endforeach
<form method="post" action="{{ route('logout') }}">@csrf<button>Logout</button></form>
</nav>
@endauth
<main>
@if (session('ok'))<div class="card" style="background:#dcfce7">{{ session('ok') }}</div>@endif
@if ($errors->any())<div class="card" style="background:#fee2e2">{{ $errors->first() }}</div>@endif
@yield('content')
</main></body></html>
