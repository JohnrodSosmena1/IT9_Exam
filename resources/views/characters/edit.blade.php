@extends('layouts.app')

@section('content')
    <div class="p-4 rounded-3" style="background-color: #ffffff; border: 1.5px solid #d4d8f5; box-shadow: 0 2px 12px rgba(108,99,255,0.08); max-width: 560px;">
        <h1 class="fs-3 mb-4 fw-semibold" style="color: #4e46e5;">Edit Character</h1>

        <form action="{{ route('characters.update', $character) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label fw-medium" style="color: #3b3688;">Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Spider-Man"
                    value="{{ old('name', $character->name ?? '') }}">
                @error('name')
                    <p class="fs-6 mt-1" style="color: #e05252;">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="power" class="form-label fw-medium" style="color: #3b3688;">Power</label>
                <input type="text" name="power" id="power" class="form-control" placeholder="e.g. Web-slinging"
                    value="{{ old('power', $character->power ?? '') }}">
                @error('power')
                    <p class="fs-6 mt-1" style="color: #e05252;">{{ $message }}</p>
                @enderror
            </div>
            <div class="mb-4">
                <label for="universe" class="form-label fw-medium" style="color: #3b3688;">Universe</label>
                <input type="text" name="universe" id="universe" class="form-control" placeholder="e.g. Marvel"
                    value="{{ old('universe', $character->universe ?? '') }}">
                @error('universe')
                    <p class="fs-6 mt-1" style="color: #e05252;">{{ $message }}</p>
                @enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-sm fw-semibold"
                    style="background-color: #6c63ff; color: #fff; border: none; border-radius: 8px; padding: 6px 18px;">
                    Save character
                </button>
                <a href="{{ route('characters.index') }}" class="btn btn-sm fw-semibold"
                    style="background-color: #fff; color: #e05252; border: 1.5px solid #e05252; border-radius: 8px; padding: 6px 18px;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection