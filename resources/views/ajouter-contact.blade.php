@extends('theme')
@section('contenu')


                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Add Contact</h4>

                                    

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        

                                            <form action="/ajouter-contact" method="POST">
                                            @csrf
                                            
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="nom" class="form-label">Name</label>
                                                        <input type="text" class="form-control" id="name" name="Name">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                             
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="email" class="form-label">Mail</label>
                                                        <input type="email" class="form-control" id="email" placeholder="email" name="Mail">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Phone</label>
                                                        <input type="value" class="form-control" id="basiInput" name="Phone">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="sujet" class="form-label">Subject</label>
                                                        <input type="text" class="form-control" id="sujet"  name="Subject">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="message" class="form-label">Message</label>
                                                        <input type="text" class="form-control" id="message" name="Message">
                                                    </div>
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

              