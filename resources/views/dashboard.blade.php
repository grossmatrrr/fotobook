@extends('layouts.app')

@include('layouts.navbar')


@section('content')
    <div class="d-flex w-100 flex-xl-grow-1 flex-column px-5 pt-0 pb-5 gap-4">

        <div class="row m-5">

            <div>
                @include('layouts.jumbotron')
            </div>

        </div>

    </div>
@endsection
