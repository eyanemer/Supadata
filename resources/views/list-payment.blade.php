@extends('theme')
@section('contenu')
<style> 

#statut{
 background-color: green;
    color: white;
}
</style>
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18" id="ListPayment">List payment</h4>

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
                                               
                                                <th >User</th>
                                                <th >Date</th>
                                                <td >Type</td>
                                                <th>Total</th>
                                                <th>Status</th>
                                              
                                                
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                            @foreach($data as $item)
                                            <tr>
                                           
                                                
                                                <td>{{$item->id_user}}</td>
                                                <td>{{$item->Date}}</td>
                                                <td>{{$item->type}}</td>
                                               
                                                @if($item->Montant=="99990")
                                                <td >99.99 TND</td>
                                                @elseif($item->Montant=="199900")

                                                <td>199.99 TND</td>
                                                @elseif($item->Montant=="299900")
                                                <td>299.99 TND</td>

                                                    @endif
                                                <td id="statut">{{$item->Status}}</td>
                                                
                                               
                                                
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
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        // Fonction pour changer la langue du menu en fonction de la langue sélectionnée
        function changeMenuLanguage(language) {
            if(language === 'en') {
                $('#ListTeam').text('List Team');
                $('#Name').text('Name');
                $('#Mail').text('Mail');
                $('#CompanyLogo').text('CompanyLogo');
                $('#CoverPhoto').text('CoverPhoto');
                $('#Departement').text('Departement');
                $('#URLCompany').text('URL Company');
                $('@Address').text('Address');
                $('Action').text('Action');

               
            } else if(language === 'fr') {
                $('#ListTeam').text('Liste Equipe');
                $('#Name').text('Nom');
                $('#Mail').text('Email');
                $('#CompanyLogo').text('Logo entreprise');
                $('#CoverPhoto').text('Photo de couverture');
                $('#Departement').text('Departement');
                $('#URLCompany').text('URL de entreprise');
                $('@Address').text('Adresse');
                $('#Action').text('Action');
               
               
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
               