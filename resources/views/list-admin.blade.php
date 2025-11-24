@extends('theme')
@section('contenu')

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18" id="ListAdmin">List Admin</h4>
            <div class="page-title-right"></div>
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

                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th id="Name">Name</th>
                            <th id="Login">Login</th>
                            <th id="email">Mail</th>
                            <th id="Action">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr>
                            <td>{{$item->Name}}</td>
                            <td>{{$item->Login}}</td>
                            <td>{{$item->email}}</td>
                            <td>
                                <a href="/modifier-admin/{{$item->id}}">
                                    <i class="bi bi-pencil-square"></i>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                    </svg>
                                </a>
                                <a href="/supprimer-admin/{{$item->id}}" onclick="return confirmDelete()">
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
    </div>
    <!-- end col -->
</div>
<!-- end row -->

</div>
<!-- container-fluid -->
</div>
<script>
    function confirmDelete() {
        return confirm("Are you sure you want to remove this admin?");
    }
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Fonction pour changer la langue du menu en fonction de la langue sélectionnée
        function changeMenuLanguage(language) {
            if (language === 'en') {
                $('#ListAdmin').text('List Admin');
                $('#Name').text('Name');
                $('#Login').text('Login');
                $('#Mail').text('Mail');
                $('#Action').text('Action');
            } else if (language === 'fr') {
                $('#ListAdmin').text('Liste Admin');
                $('#Name').text('Nom');
                $('#Login').text('Connexion');
                $('#Mail').text('Email');
                $('#Action').text('Action');
            }
            // Ajoutez d'autres traductions pour d'autres éléments si nécessaire
        }

        // Vérifier si la langue est déjà définie dans le stockage local
        var selectedLanguage = localStorage.getItem('selectedLanguage');
        if (selectedLanguage) {
            changeMenuLanguage(selectedLanguage);
        }

        // Écouter les événements de sélection de langue
        $('.language').click(function() {
            var selectedLanguage = $(this).data('lang');
            changeMenuLanguage(selectedLanguage);
            // Stocker la langue sélectionnée dans le stockage local
            localStorage.setItem('selectedLanguage', selectedLanguage);
        });
    });
</script>

@endsection
