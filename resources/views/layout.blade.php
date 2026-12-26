<!doctype html>
<html lang="english">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dukaan</title>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#eaf1ef;--card:#fff;--ink:#10302e;--teal:#0f766e;--tag:#f6b73c;--red:#b42318}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 'Bricolage Grotesque',sans-serif}
header{background:var(--ink);color:#fff;padding:18px 5%;display:flex;justify-content:space-between;align-items:center;gap:12px}
header a.logo{color:#fff;text-decoration:none;font-size:28px;font-weight:800}
main{max-width:1050px;margin:auto;padding:32px 20px}
.btn{display:inline-block;border:0;border-radius:8px;padding:10px 18px;background:var(--teal);color:#fff;font-family:inherit;font-size:15px;font-weight:600;text-decoration:none;cursor:pointer}
.btn.gold{background:var(--tag);color:var(--ink)}
.btn.red{background:none;color:var(--red)}
input,textarea{width:100%;padding:11px;border:1px solid #9bb5b0;border-radius:8px;font:inherit;background:#fff}
.search{display:flex;gap:8px;margin-bottom:28px}
.grid{display:grid;gap:22px;grid-template-columns:repeat(auto-fill,minmax(260px,1fr))}
.item{background:var(--card);border-radius:14px;overflow:hidden;display:flex;flex-direction:column}
.pic{height:180px;width:100%;object-fit:cover;background:#cfe0dc;display:grid;place-items:center;font-size:64px;font-weight:800;color:var(--teal)}
.body{padding:16px;flex:1}
.body h2{margin:0;font-size:20px}
.price{align-self:flex-start;margin-top:-22px;background:var(--tag);font-size:22px;font-weight:800;padding:6px 18px 6px 28px;clip-path:polygon(14px 0,100% 0,100% 100%,14px 100%,0 50%);margin-left:14px;position:relative}
.actions{display:flex;justify-content:space-between;align-items:center;padding:0 16px 16px}
.out{color:var(--red);font-weight:600}
.note{background:#fff;border-left:5px solid var(--teal);padding:12px 16px;margin-bottom:20px}
.form{background:#fff;padding:28px;border-radius:14px;max-width:560px;margin:auto}
label{display:block;font-weight:600;margin:14px 0 5px}
.pages{display:flex;justify-content:space-between;margin-top:28px}
:focus-visible{outline:3px solid var(--tag);outline-offset:2px}
</style>
</head>
<body>
<header>
  <a class="logo" href="{{ route('products.index') }}">Dukaan</a>
  <a class="btn gold" href="{{ route('products.create') }}">Ku dar alaab</a>
</header>
<main>
  @if (session('ok')) <div class="note">{{ session('ok') }}</div> @endif
  @yield('content')
</main>
</body>
</html>