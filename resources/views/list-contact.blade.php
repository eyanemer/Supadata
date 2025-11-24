@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">List contact</h4>

                                    <div class="page-title-right">
                                       
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        @if(session('deleted_success'))
<div class="alert alert-danger" role="alert">
    {{ session('deleted_success') }}
</div>
@endif

                     
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                    @if(session('success'))
                                     <div class="alert alert-success" role="alert">
                                             {{ session('success') }}
                                     </div>
                                    @endif

                                   @if(session('error'))
                                     <div class="alert alert-danger" role="alert">
                                      {{ session('error') }}
                                     </div>
                                  @endif
        
                                        
                                       <br>
                           
                                      
                                        <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                            <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Subject</th>
                                                <th>Message</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                            @foreach($data as $item)
                                            <tr>
                                            
                                                <td>{{$item->Name}}</td>
                                                <td>{{$item->Mail}}</td>
                                                <td>{{$item->Phone}}</td>
                                                <td>{{$item->Subject}}</td>
                                                <td>{{$item->Message}}</td>
                                               
                                             
                                                <td>
                                                @if($item->show1==1)
                                                <a href="/show-contact/{{$item->id}}" class="fas fa-eye-slash" style="color: blue; margin-left: 20px; margin-right: 20px; margin-bottom: 20px; font-size: 20px;"></a>
                                                @else
                                                <a href="/show-contact/{{$item->id}}" class="fas fa-eye" style="color: blue; margin-left: 20px; margin-right: 20px; margin-bottom: 20px; font-size: 20px;"></a>
                                                @endif
                                                 
                                                       
                                                    <a href="/supprimer-contact/{{$item->id}}"><i class="bi bi-trash3"></i>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" color="red" class="bi bi-trash3" viewBox="0 0 16 16">
                                                    <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
                                                    </svg>
                                                  </td>
                                            </tr>
                                            @endforeach
                                            <script>
    function confirmDelete() {
        return confirm("Are you sure you want to remove this admin?");
    }
</script>

                                            <script>
function showContactDetails(contactId) {
    // Redirigez l'utilisateur vers la page show-contact avec l'ID du contact en tant que paramètre
    window.location.href = '/show-contact/' + contactId;
}
</script>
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