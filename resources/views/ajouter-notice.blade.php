@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Ajouter notice</h4>

                                   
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

                                        <h4 class="card-title">Add notice</h4>
                                       

                                        <form action="/ajouter-notice" method="POST">
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Name</label>
                                                        <input type="value" class="form-control" id="basiInput" name="Name">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="labelInput" class="form-label">Description</label>
                                                        <input type="value" class="form-control" id="labelInput" name="Description">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                               
                                                <div class="col-xxl-6 col-md-6">
                                                    <button type="submit" class="btn btn-primary">Add</button>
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