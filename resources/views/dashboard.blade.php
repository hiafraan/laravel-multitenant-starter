@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <!-- Page Header -->
        <div class="mb-4">
            <h2 class="fw-bold">Dashboard</h2>
            <p>You're logged in!</p>
        </div>

        <!-- Tenant Notes -->
        <div class="row">
            <div class="col-12">
                <h4 class="mb-3">Tenant Notes</h4>
                @if ($notes->isEmpty())
                    <p class="text-muted">No notes available for this tenant.</p>
                @else
                    <div class="list-group">
                        @foreach ($notes as $note)
                            <div class="list-group-item mb-2">
                                <h5>{{ $note->title }}</h5>
                                <p>{!! nl2br($note->content) !!}</p>
                                <small class="text-muted">Created: {{ $note->created_at->format('d M Y, H:i') }}</small>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
