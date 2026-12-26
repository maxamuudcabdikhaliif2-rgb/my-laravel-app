@extends('layout')

@section('content')
<form class="form" method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
  @csrf
  @if ($product->exists) @method('PUT') @endif

  <h1>{{ $product->exists ? 'Wax ka beddel alaabta' : 'Alaab cusub' }}</h1>

  @if ($errors->any())
    <div class="note out">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
  @endif

  <label for="name">Magaca</label>
  <input id="name" name="name" value="{{ old('name', $product->name) }}" required>

  <label for="description">Faahfaahin</label>
  <textarea id="description" name="description" rows="3">{{ old('description', $product->description) }}</textarea>

  <label for="price">Qiimaha ($)</label>
  <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required>

  <label for="stock">Tirada kaydka</label>
  <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>

  <label for="image">Sawirka (ugu badnaan 2MB)</label>
  <input id="image" type="file" name="image" accept="image/*">

  <p><button class="btn">Kaydi alaabta</button> <a href="{{ route('products.index') }}">Ka noqo</a></p>
</form>
@endsection