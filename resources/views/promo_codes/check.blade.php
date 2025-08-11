@extends('app')

@section('content')
<div class="container py-5" style="max-width: 600px;">
    <h1 class="mb-4">Promo-kodni tekshirish</h1>

    @if(session('message'))
        <div class="alert alert-{{ session('valid') ? 'success' : 'danger' }}">
            {{ session('message') }}
        </div>
    @endif

    <form action="{{ route('promo-codes.validate.form') }}" method="POST" class="mb-3">
        @csrf
        <div class="mb-3">
            <label for="code" class="form-label">Promo-kod</label>
            <input type="text" id="code" name="code" class="form-control" value="{{ old('code') }}" required>
        </div>

        <div class="mb-3">
            <label for="customer_id" class="form-label">Mijoz ID</label>
            <input type="number" id="customer_id" name="customer_id" class="form-control" value="{{ old('customer_id') }}" required>
        </div>

        <div class="mb-3">
            <label for="order_total" class="form-label">Buyurtma summasi</label>
            <input type="number" step="0.01" id="order_total" name="order_total" class="form-control" value="{{ old('order_total') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Tekshirish</button>
    </form>
</div>
@endsection
