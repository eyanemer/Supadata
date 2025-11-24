@extends('theme')
@section('contenu')

@csrf
<input type="hidden" name="id" value="{{$data->id}}"> 
                                    
<div class="">

                <div class="">
                    <div class="container">

                        <H5>Show Message</H5>

                       
                            <div class="col-md-2"> </div>
                            <div class="col-md-8" style>
                              
                                <div class="email-rightbar mb-4">

                                    <div class="card">
                                        <div class="btn-toolbar p-3" role="toolbar">
                                            
                                            
                                        <div class="card-body">
                                            <div class="d-flex mb-4">
                                                <div class="flex-shrink-0 me-3">
                                                    <img class="rounded-circle avatar-sm" src="\assets\images\users\user-profile-icon-free-vector.jpg" >
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="font-size-14 mt-1">{{$data->Name}}</h5>
                                                    <small class="text-muted">{{$data->Mail}}</small>
                                                    <br>
                                            

                                                </div>
                                            </div>

                                            <h4 class="font-size-16">{{$data->Subject}}</h4>

                                            <p>{{$data->Message}}</p>
                                            

                                            

                                           
                                        </div>
                                            
                                        </div>

                                        

                                    </div>
                                </div>
                                <!-- card -->

                            </div>
                            <!-- end Col-9 -->
                            <div class="col-md-2"> </div>

                        

                    </div>
                    <!-- End row -->
                </div>
                <!-- container-fluid -->
            </div>
      

@endsection