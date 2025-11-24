@extends('theme')
@section('contenu')

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18" id="ListEmployee">List Employee</h4>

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
                                               
                                                <th id="JobTitle">Job Title</th>
                                                <th id="Department">Department</th>
                                                <th id="CompanyName">Company Name</th>
                                                <th id="Phone">Phone</th>
                                                <th id="URLCompany"> URL Company</th>
                                                <th id="Address"> Address</th>
                                                 <th> Action</th>
                                                
                                            </tr>
                                            </thead>
                                            @if( $count > 0)
                                               <p>{{ $count }} result(s)</p>
                                            @else
                                              <p>{{ $msg }}</p>
                                            @endif

        
        
                                            <tbody>
                                            @foreach($data as $item)
                                            <tr>
                                                <td>{{$item->JobTitle}}</td>
                                                <td>{{$item->Departement}}</td>

                                                <td>{{$item->CompanyName}}</td>
                                                <td>{{$item->Phone}}</td>                                                
                                                <td>{{$item->urlCompany}}</td>
                                                <td>{{$item->Address}}</td>
                                               
                                                <td>
                                                 <a href="/modifier-employee/{{$item->id}}">
                                                 <i class="bi bi-pencil-square"></i>
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                 <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                 <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                                 </svg>
                                                </a>
    
    <a href="/supprimer-employee/{{$item->id}}">
        <i class="bi bi-trash3"></i>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" color="red" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
            <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
        </svg>
    </a>
    
</td>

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
                <script>
    function confirmDelete() {
        return confirm("Are you sure you want to remove this admin?");
    }
</script>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        // Fonction pour changer la langue du menu en fonction de la langue sélectionnée
        function changeMenuLanguage(language) {
            if(language === 'en') {
                $('#ListEmployee').text('List Employee');
                $('#ProfilePicture').text('Profile Picture');
                $('#CompanyLogo').text('Company Logo');
                $('#CoverPhoto').text('Cover Photo');
                $('#JobTitle').text('Job Title');
                $('#Department').text('Department');
                $('#CompanyName').text('Company Name');
                $('#Phone').text('Phone');
                $('#URLCompany').text('URL Company');
                $('#Address').text('Address');
                
               
            } else if(language === 'fr') {
                $('#ListEmployee').text('Liste Employés');
                $('#ProfilePicture').text('Photo de profil');
                $('#CompanyLogo').text('Logo entreprise');
                $('#CoverPhoto').text('Photo de couverture');
                $('#JobTitle').text('Titre d emploi');
                $('#Department').text('Département');
                $('#CompanyName').text('Nom de  entreprise');
                $('#Phone').text('Numéro du téléphone');
                $('#URLCompany').text('URL entreprise');
                $('#Address').text('Adresse');
                
               
               
            }
            // Ajoutez d'autres traductions pour d'autres éléments si nécessaire
        }

        // Vérifier si la langue est déjà définie dans le stockage local
        var selectedLanguage = localStorage.getItem('selectedLanguage');
        if(selectedLanguage) {
            changeMenuLanguage(selectedLanguage);
        }

        // Écouter les événements de sélection de langue
        $('.language').click(function(){
            var selectedLanguage = $(this).data('lang');
            changeMenuLanguage(selectedLanguage);
            // Stocker la langue sélectionnée dans le stockage local
            localStorage.setItem('selectedLanguage', selectedLanguage);
        });
    });
</script>

                @endsection
              