@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Add admin</h4>

                                   
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        @if(session('success'))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                       
                                       

                                    <form action="/ajouter-admin" method="POST">
    @csrf
    <input type="hidden" name="role" value="admins">
    <div class="col-xxl-6 col-md-6">
        <div>
            <label for="basiInput" class="form-label">Name</label>
            <input type="text" class="form-control" id="basiInput" name="Name">
        </div>
    </div>

    <div class="col-xxl-6 col-md-6">
        <div>
            <label for="labelInput" class="form-label">Login</label>
            <input type="text" class="form-control" id="labelInput" name="Login">
        </div>
    </div>

    <div class="col-xxl-6 col-md-6">
        <div>
            <label for="iconInput" class="form-label">Mail</label>
            <div class="form-icon">
                <input type="email" class="form-control form-control-icon" id="iconInput" name="email" placeholder="example@gmail.com">
                <i class="ri-mail-unread-line"></i>
            </div>
        </div>
    </div>

    <div class="col-xxl-6 col-md-6">
        <div>
            <label for="passwordInput" class="form-label">Password</label>
            <input type="password" class="form-control" id="passwordInput" name="password">
        </div>
    </div>

    <div class="col-xxl-6 col-md-6">
        <button type="submit" class="btn btn-primary">Add</button>
    </div>
</form>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->


                @endsection