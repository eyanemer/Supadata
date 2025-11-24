@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Edit Team</h4>

                                   
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        
                                       

                                        <form action="/updateTeam" method="POST">
                                            @csrf
                                            <input type="hidden"name="id" value="{{$data->id}}">
                                            <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">CompanyName</label>
                                                        <input type="value" class="form-control" id="basiInput" name="CompanyName" value="{{$data->CompanyName}}" >
                                                    </div>
                                                </div>
                                              
                                               
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="iconInput" class="form-label">Mail</label>
                                                        <div class="form-icon">
                                                            <input type="email" class="form-control form-control-icon" id="iconInput" value="{{$data->email}}" name="Mail" placeholder="example@gmail.com" >
                                                            <i class="ri-mail-unread-line"></i>
                                                        </div>
                                                    </div>


                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                
                                                      <label for="companyLogo" class="form-label">Company Logo</label>
                                                      <input type="file" class="form-control" id="companyLogo" name="CompanyLogo" value="{{$data->CompanyLogo}}">
                                                     </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                
                                                      <label for="coverPhoto" class="form-label">Cover Photo</label>
                                                      <input type="file" class="form-control" id="coverphoto" name="CoverPhoto" value="{{$data->CoverPhoto}}">
                                                     </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="labelInput" class="form-label">Departement</label>
                                                        <input type="text" class="form-control" id="labelInput" name="Departement" value="{{$data->Departement}}" >
                                                    </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                   <div>
                                                 <label for="companyURL" class="form-label">URL company</label>
                                                 <input type="text" class="form-control" id="companyURL" name="URLCompany" placeholder="https://www.example.com" value="{{$data->URLCompany}}">
                                                     </div>
                                                </div>
                                                <div class="col-xxl-6 col-md-6">
                                                    <div>
                                                        <label for="labelInput" class="form-label">Address</label>
                                                        <input type="text" class="form-control" id="labelInput" name="Address" value="{{$data->Address}}">
                                                    </div>
                                                </div>

                                                
                                                <div class="col-xxl-6 col-md-6">
                                                <div>
                                                <label for="passwordInput" class="form-label">Password</label>
                                               <input type="password" class="form-control" id="passwordInput" name="password" value="{{$data->password}}">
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