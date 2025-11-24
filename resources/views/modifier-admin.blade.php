@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Update admin</h4>

                                   
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                       
                                       

                                        <form action="/updateAdmin" method="POST">
                                            @csrf
                                            <input type="hidden"name="id" value="{{$data->id}}">
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Name</label>
                                                        <input type="value" class="form-control" id="basiInput" name="Name" value="{{$data->Name}}" >
                                                    </div>
                                                </div>
                                              
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="labelInput" class="form-label">Login</label>
                                                        <input type="value" class="form-control" id="labelInput" name="Login" value="{{$data->Login}}">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="iconInput" class="form-label">Mail</label>
                                                        <div class="form-icon">
                                                            <input type="email" class="form-control form-control-icon" id="iconInput"  name="email" placeholder="example@gmail.com" value="{{$data->email}}">
                                                            <i class="ri-mail-unread-line"></i>
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                <div>
                                                <label for="passwordInput" class="form-label">Password</label>
                                               <input type="password" class="form-control" id="passwordInput" name="password"  value="{{$data->password}}">
                                                </div>
                                            </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <button type="submit" class="btn btn-primary">Edit</button>
                                                    </div>
                                                </datalist>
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