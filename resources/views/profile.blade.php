@extends('theme')

@section('contenu')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Update profile</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <form action="{{ route('profile.editPic') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
        <img src="{{ asset(Auth::user()->photo ? 'storage/' . Auth::user()->photo : "/assets/images/users/user-dummy-img.jpg") }}" alt="user image" class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" style="height:120px;width:120px; border: 5px solid #FFFFFF;">
        <input type="file" name="photo" id="profilePicInput" onchange="this.form.submit()" style="display: none;">
        <label for="profilePicInput" class="btn btn-sm btn-primary mt-2">Edit</label>
    </div>
</form>
                    <form action="{{ route('profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @if($user) <!-- Vérifie si l'utilisateur est défini et non null -->
                            <input type="hidden" name="id" value="{{ $user->id }}">
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required autofocus>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">E-Mail Address</label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" autocomete="new-password"value="{{ $user->password }}" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label for="password-confirm" class="form-label">Confirm Password</label>
                                        <input type="password" class="form-control" id="password-confirm" name="password_confirmation" autocomplete="new-password">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">Edit</button>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div> <!-- end col -->
    </div>
    <!-- end row -->
</div> <!-- container-fluid -->
@endsection
