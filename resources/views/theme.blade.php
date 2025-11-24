<!doctype html>
<html lang="en">

    

<head>
        
        <meta charset="utf-8" />
        <title>Dashboard | Supadata</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="\assets\images\logo_supadat-removebg-preview.png" >
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <!-- Bootstrap Css -->
        <link href="/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <style>
            #datatable-buttons_paginate{
                float: right !important;
            }

            .navbar-brand-box {
            background: #ffffff !important;
            }
        </style>
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    </head>

    <body data-sidebar="dark" data-layout-mode="light">

    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            <header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex">
                        <!-- LOGO -->
                        <div class="navbar-brand-box">
                            <a href="index.html" class="logo logo-dark">
                                <span class="logo-sm">
                                    <img src="/assets/images/logo.svg" alt="" height="22">
                                </span>
                                <span class="logo-lg">
                                    <img src="/assets/images/logo-dark.png" alt="" height="17">
                                </span>
                            </a>

                            <a href="list-admin" class="logo logo-light">
                                <span class="logo-sm">
                                    <img src="\assets\images\logo_supadat-removebg-preview.png" alt="" height="50">
                                </span>
                                <span class="logo-lg">
                                    <img src="\assets\images\logo_supadat-removebg-preview.png" alt="" height="50">
                                </span>
                            </a>
                        </div>

                        <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>

                        <!-- App Search-->
                        <form class="app-search d-none d-lg-block" action="/searchEmployee" method="GET">
                            <div class="position-relative">
                                <input type="text"  name="q"  class="form-control" placeholder="Search...">
                                <span class="bx bx-search-alt"></span>
                            </div>
                        </form>

                        
                    </div>

                    <div class="d-flex">

                        <div class="dropdown d-inline-block d-lg-none ms-2">
                            <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-magnify"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-search-dropdown">
        
                                <form class="p-3">
                                    <div class="form-group m-0">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="dropdown d-inline-block">
                        <div class="dropdown d-inline-block">
    <button id="header-lang-btn" type="button" class="btn header-item waves-effect"
        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <img id="header-lang-img" src="/assets/images/flags/us.jpg" alt="Header Language" height="16">
    </button>

    <div class="dropdown-menu dropdown-menu-end">
        <!-- item-->
        <a href="javascript:void(0);" class="dropdown-item notify-item language" data-lang="en">
            <img src="/assets/images/flags/us.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">English</span>
        </a>
        <!-- item-->
        <a href="javascript:void(0);" class="dropdown-item notify-item language" data-lang="fr">
            <img src="/assets/images/flags/fr.jpg" alt="user-image" class="me-1" height="12"> <span class="align-middle">Français</span>
        </a>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var headerLangImg = document.getElementById('header-lang-img');
        var selectedLang = localStorage.getItem('selectedLang');

        if (selectedLang) {
            // Modifier l'attribut src de l'image dans le bouton en fonction de la langue sélectionnée
            if (selectedLang === 'en') {
                headerLangImg.src = '/assets/images/flags/us.jpg';
            } else if (selectedLang === 'fr') {
                headerLangImg.src = '/assets/images/flags/fr.jpg';
            }
        }

        // Sélection de tous les éléments de classe language
        var languageItems = document.querySelectorAll('.dropdown-item.language');

        // Boucle à travers chaque élément
        languageItems.forEach(function(item) {
            // Écoute de l'événement de clic sur chaque élément
            item.addEventListener('click', function() {
                // Obtention de la valeur de l'attribut data-lang
                var lang = this.getAttribute('data-lang');

                // Modification de l'attribut src de l'image dans le bouton en fonction de la langue sélectionnée
                if (lang === 'en') {
                    headerLangImg.src = '/assets/images/flags/us.jpg';
                } else if (lang === 'fr') {
                    headerLangImg.src = '/assets/images/flags/fr.jpg';
                }

                // Stockage de la langue sélectionnée dans le stockage local
                localStorage.setItem('selectedLang', lang);
            });
        });
    });
</script>



                        <div class="dropdown d-none d-lg-inline-block ms-1">
                            <button type="button" class="btn header-item noti-icon waves-effect"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-customize"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                                <div class="px-lg-2">
                                    <div class="row g-0">
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="/assets/images/brands/github.png" alt="Github">
                                                <span>GitHub</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="/assets/images/brands/bitbucket.png" alt="bitbucket">
                                                <span>Bitbucket</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="/assets/images/brands/dribbble.png" alt="dribbble">
                                                <span>Dribbble</span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="row g-0">
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="/assets/images/brands/dropbox.png" alt="dropbox">
                                                <span>Dropbox</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="/assets/images/brands/mail_chimp.png" alt="mail_chimp">
                                                <span>Mail Chimp</span>
                                            </a>
                                        </div>
                                        <div class="col">
                                            <a class="dropdown-icon-item" href="#">
                                                <img src="/assets/images/brands/slack.png" alt="slack">
                                                <span>Slack</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown d-none d-lg-inline-block ms-1">
                            <button type="button" class="btn header-item noti-icon waves-effect" data-bs-toggle="fullscreen">
                                <i class="bx bx-fullscreen"></i>
                            </button>
                        </div>

                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-bell bx-tada"></i>
                                <!-- Assurez-vous que jQuery est inclus -->
<!-- Assurez-vous que jQuery est inclus -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<span class="badge bg-danger rounded-pill" id="notificationBadge">@include('countMessage')</span>

<script>
    $(document).ready(function() {
        function updateNotification() {
            $.ajax({
                url: '/refreshNotif',
                type: 'GET',
                success: function(data) {
                    $('#notificationBadge').text(data);
                },
                error: function(xhr, status, error) {
                    console.error('Erreur lors de la récupération des notifications:', error);
                }
            });
        }

        // Mettre à jour la notification toutes les 1 secondes
        setInterval(updateNotification, 1000);
    });
</script>

                              

                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                                aria-labelledby="page-header-notifications-dropdown">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="m-0" key="t-notifications"> Notifications </h6>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#!" class="small" key="t-view-all"> View All</a>
                                        </div>
                                    </div>
                                </div>

                                <div data-simplebar style="max-height: 230px;">
                                 
                                </div>
                                <div class="p-2 border-top d-grid">
                                    <a class="btn btn-sm btn-link font-size-14 text-center" href="/list-contact">
                                        <i class="mdi mdi-arrow-right-circle me-1"></i> <span key="t-view-more">View More..</span> 
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown d-inline-block">
                          <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        @if (Auth::check() && Auth::user()->photo)
    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="user image" class="rounded-circle header-profile-user" style="max-height: 120px; max-width: 120px; margin-bottom: 2px; border: 1px solid #000;">
@else
    <img src="/assets/images/users/user-dummy-img.jpg" alt="default user image" class="rounded-circle header-profile-user" style="max-height: 120px; max-width: 120px; margin-bottom: 2px; border: 1px solid #000;">
@endif


        @auth
            <span class="d-none d-xl-inline-block ms-1" key="name">{{ Auth::user()->name }}</span>
            <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
        @endauth
    </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <!-- item-->
                                <a id="profileLink" class="dropdown-item" href="#">
                                <i class="bx bx-user font-size-16 align-middle me-1"></i>
                                <span key="t-profile">Profile</span>
                                </a>

                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                    const profileLink = document.getElementById("profileLink");
                                    const targetDiv = document.querySelector(".col-xl-4");

                                    profileLink.addEventListener("click", function(event) {
                                        event.preventDefault(); // Empêche le comportement par défaut du lien
                                        
                                        // Ajoute une classe à la div cible
                                        targetDiv.classList.add("focused");

                                        // Retirez la classe "focused" après un délai de 2 secondes
                                        setTimeout(function() {
                                            targetDiv.classList.remove("focused");
                                        }, 1000); 
                                    });
                                });
                                </script>


                                            <style>
                                                .col-xl-4 {
                                                    transition: transform 0.5s ease;
                                                }

                                                .col-xl-4.focused {
                                                    transform: scale(1.1);
                                                }
                                    </style>
</a>
                                
                                <a class="dropdown-item d-block" href="{{ route('profile') }}"><span class="badge bg-success float-end">11</span><i class="bx bx-wrench font-size-16 align-middle me-1"></i> <span key="t-settings">Parametre</span></a>
                                
                                <div class="dropdown-divider"></div>
                              

                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> 
                                    <span key="t-logout">Deconnecter</span>
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                            </div>
                        </div>

                        <div class="dropdown d-inline-block">
                            <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                                <i class="bx bx-cog bx-spin"></i>
                            </button>
                        </div>

                    </div>
                </div>
            </header>
                                    
                                    
                                
            </header>
            
            <!-- ========== Left Sidebar Start ========== -->
            <div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                    
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title" key="t-menu">Menu</li>
                            
                            <li>
    <a href="/dashboard" class="has-arrow waves-effect">
    <i class="fas fa-home admin-icon"></i>
        <span>Dashboard</span>
    </a>
</li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-user-cog admin-icon"></i>
                                    <span  id="administrator" key="t-dashboards">Administrator</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/ajouter-admin" id="add-admin" key="t-default">Add admin</a></li>
                                    <li><a href="/list-admin" id="list-admin" key="t-saas">List admin</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-building"></i>
                                    <span id ="company" key="t-dashboards">Company</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/ajouter-company" id="add-company" key="t-default">Add company</a></li>
                                    <li><a href="/list-company"  id="list-company"key="t-saas">List company</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-user-tie ambassador-icon"></i>
                                    <span key="t-dashboards" id="ambassador">Ambassador</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/ajouter-ambassador" id="add-ambassador"key="t-default">Add ambassodor</a></li>
                                    <li><a href="/list-ambassador" id="list-ambassador" key="t-saas">List ambassador</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-users"></i>
                                    <span key="t-dashboards" id="team">Team</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/ajouter-team" id="add-team" key="t-default">Add Team</a></li>
                                    <li><a href="/list-team" id="list-team" key="t-saas">List team</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-user-circle employee-icon"></i>
                                    <span key="t-dashboards" id="employee">Employee</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    
                                    <li><a href="/list-employee" id="list-employee" key="t-saas">List employee</a></li>
                                </ul>
                                </li>

                            

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="far fa-comments"></i>
                                    <span key="t-dashboards" id="notice">Notice</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/list-notice" id="list-notice" key="t-saas">List notice</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="far fa-envelope contact-icon"></i>
                                    <span key="t-dashboards" id="contact">Contact</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/list-contact" id="list-contact" key="t-saas">List contact</a></li>
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="far fa-credit-card payment-icon"></i>
                                    <span key="t-dashboards" id="payment">Payment</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="/list-payment"  id="list-payment" key="t-saas">List payment</a></li>
                                </ul>
                            </li>

                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
                
            </div>
            <!-- Left Sidebar End -->

            <div class="main-content">

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                
            </div>
        </div>
        @yield('contenu')

        </div>
                </div>


                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <script>document.write(new Date().getFullYear())</script> © Supadata.
                            </div>
                            <div class="col-sm-6">
                                <div class="text-sm-end d-none d-sm-block">
                                    Design & Develop by Designet Web Agency
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <!-- Right Sidebar -->
        <div class="right-bar">
            <div data-simplebar class="h-100">
                <div class="rightbar-title d-flex align-items-center px-3 py-4">
            
                    <h5 class="m-0 me-2">Settings</h5>

                    <a href="javascript:void(0);" class="right-bar-toggle ms-auto">
                        <i class="mdi mdi-close noti-icon"></i>
                    </a>
                </div>

                <!-- Settings -->
                <hr class="mt-0" />
                <h6 class="text-center mb-0">Choose Layouts</h6>

                <div class="p-4">
                    <div class="mb-2">
                        <img src="/assets/images/layouts/layout-1.jpg" class="img-thumbnail" alt="layout images">
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
                        <label class="form-check-label" for="light-mode-switch">Light Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="/assets/images/layouts/layout-2.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch">
                        <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
                    </div>
    
                    <div class="mb-2">
                        <img src="/assets/images/layouts/layout-3.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch">
                        <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
                    </div>

                    <div class="mb-2">
                        <img src="/assets/images/layouts/layout-4.jpg" class="img-thumbnail" alt="layout images">
                    </div>
                    <div class="form-check form-switch mb-5">
                        <input class="form-check-input theme-choice" type="checkbox" id="dark-rtl-mode-switch">
                        <label class="form-check-label" for="dark-rtl-mode-switch">Dark RTL Mode</label>
                    </div>

            
                </div>

            </div> <!-- end slimscroll-menu-->
        </div>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- JAVASCRIPT -->
        <script src="/assets/libs/jquery/jquery.min.js"></script>
        <script src="/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="/assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="/assets/libs/simplebar/simplebar.min.js"></script>
        <script src="/assets/libs/node-waves/waves.min.js"></script>


        <!-- Required datatable js -->
        <script src="/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        <!-- Buttons examples -->
        <script src="/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
        <script src="/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
        <script src="/assets/libs/jszip/jszip.min.js"></script>
        <script src="/assets/libs/pdfmake/build/pdfmake.min.js"></script>
        <script src="/assets/libs/pdfmake/build/vfs_fonts.js"></script>
        <script src="/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
        <script src="/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
        <script src="/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>

<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>

<!-- Include DataTables and Bootstrap JavaScript -->
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js" defer></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js" defer></script>
                <!-- Responsive examples -->
                <script src="/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

        <!-- Datatable init js -->
        <script src="/assets/js/pages/datatables.init.js"></script>    

        <script src="/assets/js/app.js"></script>

        <!-- apexcharts -->
        <script src="assets/libs/apexcharts/apexcharts.min.js"></script>

        <!-- dashboard init -->
        <script src="assets/js/pages/dashboard.init.js"></script>

        <!-- App js -->
        <script src="assets/js/app.js"></script>
        

    </body>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        // Fonction pour changer la langue du menu en fonction de la langue sélectionnée
        function changeMenuLanguage(language) {
            if(language === 'en') {
                $('#list-admin').text('List Admin');
                $('#list-ambassador').text('List Ambassador');
                $('#list-company').text('List Company');
                $('#list-team').text('List Team');
                $('#list-employee').text('List Employee');
                $('#list-notice').text('List Notice');
                $('#list-contact').text('List Contact');
                $('#list-payment').text('List Payment');
                $('#add-admin').text('Add Admin');
                $('#add-ambassador').text('Add Ambassador');
                $('#add-employee').text('Add employee');
                $('#add-company').text('Add Company');
                $('#add-team').text('Add Team');
                $('#administrator').text('Administrator');
                $('#company').text('Company');
                $('#team').text('Team');
                $('#ambassador').text('Ambassador');
                $('#contact').text('Contact');
                $('#notice').text('Notice');
                $('#payment').text('Payment');
                $('#employee').text('Employee');
            } else if(language === 'fr') {
                $('#list-admin').text('Liste Administrateur');
                $('#list-ambassador').text('Liste Ambassadeur');
                $('#list-company').text('Liste Entreprise');
                $('#list-team').text('Liste Équipe');
                $('#list-employee').text('Liste Employé');
                $('#list-notice').text('Liste Avis');
                $('#list-contact').text('Liste Contact');
                $('#list-payment').text('Liste Paiement');
                $('#add-admin').text('Ajouter Administrateur');
                $('#add-ambassador').text('Ajouter Ambassadeur');
                $('#add-company').text('Ajouter Entreprise');
                $('#add-team').text('Ajouter Équipe');
                $('#add-employee').text('Ajouter Employé');
                $('#company').text('Entreprise');
                $('#administrator').text('Administrateur');
                $('#ambassador').text('Ambassadeur');
                $('#team').text('Equipe');
                $('#contact').text('Contact');
                $('#employee').text('Employé');
                $('#notice').text('Avis');
                $('#payment').text('Paiement');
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

</html>