@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Edit Notice</h4>

                                   
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        
                                       

                                        <form action="/updateNotice" method="POST">
                                        @csrf
                                            <input type="hidden"name="id" value="{{$data->id}}">

                                       
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="labelInput" class="form-label">Name</label>
                                                        <input type="value" class="form-control" id="labelInput" name="Name" value="{{$data->Name}}">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Description</label>
                                                        <input type="date" class="form-control" id="basiInput" name="Description" value="{{$data->Description}}">
                                                    </div>
                                                </div>
                                               
                                                <div class="col-xxl-12 col-md-6">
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