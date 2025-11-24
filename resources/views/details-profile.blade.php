@extends('theme')

@section('contenu')

@csrf

<div class="">
    <div class="">
        <div class="container">
            <h5>Profile</h5>
            <div class="col-md-8" style>
                <div class="email-rightbar mb-4">
                    <div class="card">
                        <div class="btn-toolbar p-3" role="toolbar">
                            <div class="card-body">
                                <div class="d-flex mb-4">
                                    <div class="flex-shrink-0 me-3">
                                        <img class="rounded-circle avatar-sm" src="\assets\images\users\user-profile-icon-free-vector.jpg" value="{{ $user->photo }}">
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="font-size-14 mt-1">{{ $user->name }}</h5>
                                        <small class="text-muted">{{ $user->email }}</small>
                                        <br>
                                    </div>
                                </div>
                                <h4 class="font-size-16">{{ $user->password }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
