@extends('theme')

@section('contenu')

<!-- Page Title -->
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0 font-size-18">Dashboard</h4>

                                    

                                </div>
                            </div>
</div>


<div class="row">
<div class="col-xl-4">
    <div class="card overflow-hidden">
        <div class="bg-primary bg-soft">
            <div class="row">
                <div class="col-7">
                    <div class="text-primary p-3">
                        <h5 class="text-primary">Welcome Back !</h5>
                        <p>Supadata Dashboard</p>
                    </div>
                </div>
                <div class="col-5 align-self-end">
                    <img src="assets/images/profile-img.png" alt="" class="img-fluid">
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="row">
                <div class="col-sm-4">
                    <div class="aavatar-md  profile-user-wid mb-4">
                        <!-- Afficher la photo de profil de l'utilisateur -->
                        <img src="{{ asset(Auth::user()->photo ? 'storage/' . Auth::user()->photo : "/assets/images/users/user-dummy-img.jpg") }}" alt="user image" class="rounded-circle header-profile-user" style="height:120px;width:120px; margin-bottom:2px;border: 25px solid #FFFFFF; margin-top: -20px;">
                    </div>
                    <!-- Afficher le nom de l'utilisateur -->
                    <h5 class="font-size-13 text-truncate">{{ Auth::user()->name }}</h5>
                    <!-- Afficher l'email de l'utilisateur -->
                    <h5 class="font-size-13 text-truncate">{{ Auth::user()->email }}</h5>
                    <!-- Ici, vous pouvez afficher d'autres informations de l'utilisateur, telles que le rôle, etc. -->
                    <p class="font-size-13 text-truncate">Developer</p>
                </div>

                <div class="col-sm-8">
                    <div class="pt-4">
                        <div class="row">
                            <div class="col-6">
                                <h5 class="font-size-15">*</h5>
                                <p class="text-muted mb-0">Projects</p>
                            </div>
                            <div class="col-6">
                                <h5 class="font-size-15">*</h5>
                                <p class="text-muted mb-0">Revenue</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

                            
                            <div class="col-xl-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="card mini-stats-wid">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted fw-medium">Admin</p>
                                                        <h4 class="mb-0">{{ $totalAdmins }}</h4>
                                                    </div>
                                                    

                                                    <div class="flex-shrink-0 align-self-center">
                                                        <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                            <span class="avatar-title">
                                                                <i class="fas fa-user-cog admin-icon font-size-24"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card mini-stats-wid">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted fw-medium">Company</p>
                                                        <h4 class="mb-0">{{$totalCompanies}}</h4>
                                                    </div>
                                                    

                                                    <div class="flex-shrink-0 align-self-center">
                                                        <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                            <span class="avatar-title">
                                                                <i class="fas fa-user-circle employee-icon font-size-24"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="card mini-stats-wid">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted fw-medium">Ambassador</p>
                                                        <h4 class="mb-0">{{ $totalAmbassadors }}</h4>
                                                    </div>

                                                    <div class="flex-shrink-0 align-self-center ">
                                                        <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                            <span class="avatar-title rounded-circle bg-primary">
                                                                <i class="fas fa-user-tie ambassador-icon font-size-24"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                            </div>
                                        </div>
                                        <div class="card mini-stats-wid">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted fw-medium">Team</p>
                                                        <h4 class="mb-0">{{ $totalTeams}}</h4>
                                                    </div>

                                                    <div class="flex-shrink-0 align-self-center ">
                                                        <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                            <span class="avatar-title rounded-circle bg-primary">
                                                                <i class="fas fa-building font-size-24"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-4">
                                        <div class="card mini-stats-wid">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted fw-medium">Employee</p>
                                                        <h4 class="mb-0">{{ $totalEmployees }}</h4>
                                                    </div>

                                                    <div class="flex-shrink-0 align-self-center">
                                                        <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                            <span class="avatar-title rounded-circle bg-primary">
                                                                <i class="fas fa-user-circle employee-icon font-size-24"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card mini-stats-wid">
                                            <div class="card-body">
                                                <div class="d-flex">
                                                    <div class="flex-grow-1">
                                                        <p class="text-muted fw-medium">Contact</p>
                                                        <h4 class="mb-0">{{$totalContacts}}</h4>
                                                    </div>

                                                    <div class="flex-shrink-0 align-self-center">
                                                        <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                                            <span class="avatar-title rounded-circle bg-primary">
                                                                <i class="far fa-envelope contact font-size-24"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- end row -->

                                
                            </div>
             </div>
</div>

<!-- End Cards Section -->

<!-- Charts Section -->
<div class="row mt-4">
    <!-- Chart for Ambassadors added by day of the week -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Ambassadors added by day of the week</h4>
                <canvas id="ambassador-day" width="550" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart for Employees added by month -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Employees added by month</h4>
                <canvas id="employee-month" width="550" height="300"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart for Statistics Doughnut -->
    <div class="col-lg-6 mt-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Statistics</h4>
                <canvas id="statistics-doughnut" width="400" height="300"></canvas>
            </div>
        </div>
    </div>
    
</div>
<!-- End Charts Section -->

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Chart for Ambassadors added by day of the week
        var ctxAmbassador = document.getElementById('ambassador-day').getContext('2d');
        var daysOfWeek = {!! json_encode($daysOfWeek) !!};
        var ambassadorsAddedByDayOfWeek = {!! json_encode(array_values($ambassadorsAddedByDayOfWeek)) !!};

        var myAmbassadorChart = new Chart(ctxAmbassador, {
            type: 'bar',
            data: {
                labels: daysOfWeek,
                datasets: [{
                    label: 'Ambassadors added by day of the week',
                    data: ambassadorsAddedByDayOfWeek,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }],
                    xAxes: [{
                        ticks: {
                            callback: function (value, index, values) {
                                if (index % 2 === 0) {
                                    return value; // Return every other value
                                }
                                return ''; // Hide other values
                            }
                        }
                    }]
                }
            }
        });

        // Chart for Employees added by month
        var ctxEmployee = document.getElementById('employee-month').getContext('2d');
        var months ={!!json_encode($months)!!};
        var employeesAddedByMonth = {!! json_encode(array_values($employeesAddedByMonth)) !!};

        var myEmployeeChart = new Chart(ctxEmployee, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Employees added by month',
                    data: employeesAddedByMonth,
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }]
                }
            }
        });

        // Chart for Statistics Doughnut
        var ctxStatistics = document.getElementById('statistics-doughnut').getContext('2d');
        var statisticsData = {
            labels: ['Admins', 'Teams', 'Ambassadors', 'Employees'],
            datasets: [{
                label: 'Statistics',
                data: [{!! $totalAdmins !!}, {!! $totalTeams !!}, {!! $totalAmbassadors !!}, {!! $totalEmployees !!}],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(75, 192, 192, 0.6)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)'
                ],
                borderWidth: 1
            }]
        };

        var myStatisticsChart = new Chart(ctxStatistics, {
            type: 'doughnut',
            data: statisticsData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: ''
                    }
                }
            }
        });
    });
</script>

@endsection
