@extends('layouts.app')

@push('styles')
<style>
    .fav-header {
        font-weight: 600;
        margin-bottom: 20px;
    }

    .movie-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: transform .2s ease, box-shadow .2s ease;
        background: #fff;
    }

    .movie-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .movie-poster {
        height: 360px;
        object-fit: cover;
        background: #f3f3f3;
    }

    .movie-body {
        padding: 14px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .movie-title {
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.3em;
        height: 2.6em;
        overflow: hidden;
    }

    .movie-meta {
        font-size: 0.85rem;
        margin-top: 6px;
        color: #6c757d;
    }

    .badge-genre {
        background: #eef2ff;
        color: #3730a3;
        font-weight: 500;
        margin-right: 4px;
    }

    .rating {
        font-size: 0.85rem;
        font-weight: 600;
        color: #f59e0b;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }
</style>
@endpush

@section('content')
<div class="container">

    <h3 class="fav-header">⭐ {{ trans('messages.my_favorite') }}</h3>

    @if(count($favourites) > 0)
        <div class="row">

            @foreach($favourites as $fav)
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">

                    <div class="card movie-card">

                        {{-- Poster --}}
                        <img
                            src="{{ $fav['poster'] }}"
                            class="movie-poster"
                            alt="{{ $fav['title'] }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}';"
                        >

                        {{-- Body --}}
                        <div class="movie-body">

                            {{-- Title --}}
                            <div class="movie-title">
                                {{ $fav['title'] }} ({{ $fav['year'] }})
                            </div>

                            @if($fav['omdb_detail'])

                                {{-- Director --}}
                                <div class="movie-meta">
                                    <strong>Director:</strong>
                                    {{ $fav['omdb_detail']['Director'] }}
                                </div>

                                {{-- Genre --}}
                                <div class="movie-meta mt-1">
                                    @foreach(explode(',', $fav['omdb_detail']['Genre']) as $genre)
                                        <span class="badge badge-genre">
                                            {{ trim($genre) }}
                                        </span>
                                    @endforeach
                                </div>

                                {{-- Rating --}}
                                <div class="rating mt-2">
                                    ⭐ {{ $fav['omdb_detail']['imdbRating'] }} / 10
                                </div>

                                {{-- Button --}}
                                <button
                                    data-id="{{ $fav['imdb_id'] }}"
                                    class="btn btn-outline-danger btn-sm w-100 mt-3 fav-btn"
                                >
                                    ❌ {{ trans('messages.delete_favourite') }}
                                </button>

                            @else

                                <div class="movie-meta mt-2">
                                    Detail OMDb tidak tersedia.
                                </div>

                            @endif

                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    @else

        {{-- Empty State --}}
        <div class="empty-state">
            <h5>{{ trans('messages.empty_state') }}</h5>
            <p>{{ trans('messages.add_state') }}</p>
        </div>

    @endif

</div>
@endsection

@push('scripts')
<script>
    $(document).on('click', '.fav-btn', function () {

        let btn = $(this);
        let imdb_id = btn.data('id');

        $.ajax({
            url: "{{ url('favourites') }}/" + imdb_id,
            method: 'DELETE',
            data: { _token: "{{ csrf_token() }}" },
            success: function (res) {
                console.log(res);
                if (res.success) {
                    location.reload();
                }
            }
        });

    });
</script>
@endpush