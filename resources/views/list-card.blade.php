@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">List Card</h4>

                                    <div class="page-title-right">
                                     
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                     
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
        
                                        <h4 class="card-title">List Card</h4>
                                       <br>
        
                                        <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                            <thead>
                                            <tr>
                                            <th>Profile Picture</th>
                                                <th>Company Logo</th>
                                                <th>Cover Photo</th>
                                                <th>Job Title</th>
                                                <th>Department</th>
                                                <th>Company Name</th>
                                                <th>Phone</th>
                                                <th> URL Company</th>
                                                <th> Adress</th>
                                                <th> Action</th>
                                                
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                            @foreach($data as $item)
                                            <tr>
                                            
                                                <td>
                                                    <img src=" {{$item->ProfilePicture}}">
                                                </td>
                                                <td>
                                                    <img src="{{$item->CompanyLogo}}">
                                                </td>
                                                <td>
                                                    <img src="{{$item->CoverPhoto}}">
                                                </td>
                                                <td>{{$item->jobTitle}}</td>
                                                <td>{{$item->Departement}}</td>
                                                <td>{{$item->companyName}}</td>
                                                <td>{{$item->Phone}}</td>
                                                <td>{{$item->urlCompany}}</td>
                                                <td>{{$item->Adress}}</td>
                                                <td> <a href="/modifier-Card" class="btn btn-primary"> Modifier</a>
                                                    <a href="/supprimer-card "class="btn btn-danger">supprimer</a>   </td>
                                            </tr>
                                           @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                @endsection      