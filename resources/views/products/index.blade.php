@extends('layout')

@section('content')
<form class="search" method="GET">
  <input name="q" value="{{ $q }}" placeholder="Raadi magaca alaabta">
  <button class="btn">Raadi</button>
</form>

<div class="grid">
@forelse ($products as $p)
  <article class="item">
    @if ($p->image)
      <img class="pic" src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}">
    @else
      <div class="pic">{{ mb_strtoupper(mb_substr($p->name, 0, 1)) }}</div>
    @endif
    <div class="price">${{ number_format($p->price, 2) }}</div>
    <div class="body">
      <h2>{{ $p->name }}</h2>
      <p>{{ $p->description }}</p>
      @if ($p->stock > 0)
        <span>Kaydka: {{ $p->stock }}</span>
      @else
        <span class="out">Way dhammaatay</span>
      @endif
    </div>
    <div class="actions">
      <a class="btn" href="{{ route('products.edit', $p) }}">Wax ka beddel</a>
      <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Ma tirtirtaa alaabtan?')">
        @csrf @method('DELETE')
        <button class="btn red">Tirtir</button>
      </form>
    </div>
  </article>
@empty
  <p>Alaab lama helin. Riix “Ku dar alaab” si aad mid u geliso.</p>
@endforelse
</div>

<nav class="pages">
  <span>@if ($products->previousPageUrl()) <a class="btn" href="{{ $products->previousPageUrl() }}">Hore</a> @endif</span>
  <span>@if ($products->nextPageUrl()) <a class="btn" href="{{ $products->nextPageUrl() }}">Xiga</a> @endif</span>
</nav>
@endsection