@extends('app')

@section('content')
<div class="container py-5" style="max-width: 600px;">
    <h1 class="mb-4">Promo kodlar CSV importi</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('promo-codes.import') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="promotion_id" class="form-label">Promo aksiya</label>
            <select name="promotion_id" id="promotion_id" class="form-select" required>
                @foreach(\App\Models\Promotion::where('is_active', true)->get() as $promotion)
                    <option value="{{ $promotion->id }}">{{ $promotion->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="usage_limit" class="form-label">Usage limit</label>
            <input type="number" name="usage_limit" id="usage_limit" class="form-control" min="1" value="{{ old('usage_limit') }}" required>
        </div>

        <div class="mb-3">
            <label for="min_order_sum" class="form-label">Minimal buyurtma summasi (ixtiyoriy)</label>
            <input type="number" step="0.01" name="min_order_sum" id="min_order_sum" class="form-control" value="{{ old('min_order_sum') }}">
        </div>

        <div class="mb-3">
            <label for="csv_file" class="form-label">CSV faylni tanlang (code ustuni bo‘lishi kerak)</label>
            <input type="file" name="csv_file" id="csv_file" class="form-control" accept=".csv" required>
        </div>

        <button type="submit" class="btn btn-primary">Import qilish</button>
    </form>
</div>
@endsection
