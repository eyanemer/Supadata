@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Edit Payment</h4>

                                   
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        
                                       

                                        <form action="/updatePayment" method="POST">
                                        @csrf
                                            <input type="hidden"name="id" value="{{$data->id}}">

                                       
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="labelInput" class="form-label">Montant</label>
                                                        <input type="value" class="form-control" id="labelInput" name="Montant">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Date</label>
                                                        <input type="date" class="form-control" id="basiInput" name="Date">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Means of payment</label>
                                                        <input type="value" class="form-control" id="basiInput" name="MeansOfPayment">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="Status" class="form-label">Status</label>
                                                        <input type="text" class="form-control" id="status" name="Status">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-6">
                                                    <div>
                                                        <label for="basiInput" class="form-label">Reference</label>
                                                        <input type="value" class="form-control" id="basiInput" name="Reference">
                                                    </div>
                                                </div>
                                                <div class="col-xxl-12 col-md-6">
                                                    <button type="submit" class="btn btn-primary">modifier</button>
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