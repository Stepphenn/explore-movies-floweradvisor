@extends('layouts.app')

@push('styles')
<style>

    /* ===== Poster ===== */
    .movie-poster {
        width: 100%;
        border-radius: 14px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        transition: .25s;
    }

    .movie-poster:hover {
        transform: scale(1.02);
    }


    /* ===== Detail Card ===== */
    .movie-detail {
        background: #ffffff;
        padding: 26px;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        height: 100%;
    }


    /* ===== Title ===== */
    .movie-title {
        font-weight: 700;
        margin-bottom: 6px;
    }

    .movie-year {
        font-size: 1.1rem;
        color: #6c757d;
        font-weight: 500;
    }


    /* ===== Meta Top ===== */
    .movie-submeta {
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 16px;
    }


    /* ===== Favourite Button ===== */
    .fav-btn {
        border-radius: 10px;
        padding: 8px 14px;
        font-weight: 600;
        margin-bottom: 18px;
    }


    /* ===== Meta List ===== */
    .movie-meta {
        background: #f8f9fa;
        padding: 16px;
        border-radius: 10px;
        margin-bottom: 18px;
    }

    .movie-meta p {
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .movie-meta strong {
        color: #212529;
    }


    /* ===== Plot ===== */
    .movie-plot {
        line-height: 1.7;
        font-size: 0.95rem;
        color: #444;
    }


    /* ===== Back Button ===== */
    .btn-back {
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 500;
    }

</style>
@endpush



@section('content')
<div class="container">

    <div class="row mb-4">

        <!-- ===== Poster ===== -->
        <div class="col-md-4 mb-3">
            <img
                src="{{ $movie['Poster'] !== 'N/A' ? $movie['Poster'] : asset('images/no-image.png') }}"
                class="movie-poster"
                alt="{{ $movie['Title'] }}"
                onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}';"
            >
        </div>



        <!-- ===== Detail ===== -->
        <div class="col-md-8">

            <div class="movie-detail">

                <!-- Title -->
                <h2 class="movie-title">
                    {{ $movie['Title'] }}
                    <span class="movie-year">
                        ({{ $movie['Year'] }})
                    </span>
                </h2>


                <!-- Rated & Runtime -->
                <div class="movie-submeta">
                    <strong>Rated:</strong> {{ $movie['Rated'] }}
                    &nbsp;|&nbsp;
                    <strong>Runtime:</strong> {{ $movie['Runtime'] }}
                </div>


                <!-- Favourite Button -->
                <button class="btn fav-btn"></button>


                <!-- Meta Info -->
                <div class="movie-meta">

                    <p><strong>Genre:</strong> {{ $movie['Genre'] }}</p>

                    <p><strong>Director:</strong> {{ $movie['Director'] }}</p>

                    <p><strong>Writer:</strong> {{ $movie['Writer'] }}</p>

                    <p><strong>Actors:</strong> {{ $movie['Actors'] }}</p>

                    <p><strong>Released:</strong> {{ $movie['Released'] }}</p>

                    <p><strong>Awards:</strong> {{ $movie['Awards'] }}</p>

                    <p>
                        <strong>IMDB Rating:</strong>
                        ⭐ {{ $movie['imdbRating'] }} / 10
                    </p>

                </div>


                <!-- Plot -->
                <h5 class="mb-2">Plot</h5>

                <p class="movie-plot">
                    {{ $movie['Plot'] }}
                </p>


                <!-- Back Button -->
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-back mt-3"
                    onclick="goBackToSearch()"
                >
                    ↩ {{ trans('messages.back_to_search') }}
                </button>

            </div>

        </div>

    </div>

</div>
@endsection




@push('scripts')
<script>

    let favList = [];
    $('.btn-favourite').hide();


    function goBackToSearch() {

        let lastTitle = localStorage.getItem('lastTitle') || '';
        let lastYear  = localStorage.getItem('lastYear')  || '';
        let lastType  = localStorage.getItem('lastType')  || '';
        let lastPage  = localStorage.getItem('lastPage')  || 1;

        let params = new URLSearchParams();

        if (lastTitle) params.append('q', lastTitle);
        if (lastYear)  params.append('y', lastYear);
        if (lastType)  params.append('type', lastType);

        params.append('page', lastPage);

        window.location.href =
            "{{ route('movies.index') }}" + '?' + params.toString();
    }



    function loadFavourites(callback) {

        $.get("{{ route('favourites.list') }}", function(res) {

            favList = res.success ? res.ids : [];

            if (callback) callback();
        });
    }



    $(document).on('click', '.fav-btn', function() {

        let btn     = $(this);
        let imdb_id= btn.data('id');
        let title  = btn.data('title');
        let year   = btn.data('year');
        let poster = btn.data('poster');


        if (btn.hasClass('btn-outline-primary')) {

            $.post("{{ route('favourites.store') }}",
            {
                _token : "{{ csrf_token() }}",
                imdb_id: imdb_id,
                title  : title,
                year   : year,
                poster : poster
            },
            function(res) {

                if (res.success) {

                    btn.removeClass('btn-outline-primary')
                       .addClass('btn-outline-danger')
                       .text('❌ Hapus dari Favorit');

                    favList.push(imdb_id);
                }
            });

        } else {

            $.ajax({
                url   : "{{ url('favourites') }}/" + imdb_id,
                method: 'DELETE',
                data  : { _token: "{{ csrf_token() }}" },

                success: function(res) {

                    if (res.success) {

                        btn.removeClass('btn-outline-danger')
                           .addClass('btn-outline-primary')
                           .text('⭐ Tambah ke Favorit');

                        favList = favList.filter(id => id !== imdb_id);
                    }
                }
            });
        }
    });



    $(document).ready(function() {

        loadFavourites(function() {

            let imdbID = "{{ $movie['imdbID'] }}";
            let title  = "{{ $movie['Title'] }}";
            let year   = "{{ $movie['Year'] }}";
            let poster = "{{ $movie['Poster'] }}";


            let isFav   = favList.includes(imdbID);
            let btnClass= isFav ? 'btn-outline-danger' : 'btn-outline-primary';
            let btnText = isFav
                ? '❌ {{ trans("messages.delete_favourite") }}'
                : '⭐ {{ trans("messages.add_favourite") }}';


            $('.fav-btn')
                .addClass(btnClass)
                .text(btnText)
                .attr('data-id', imdbID)
                .attr('data-title', title)
                .attr('data-year', year)
                .attr('data-poster', poster)
                .show();
        });
    });

</script>
@endpush