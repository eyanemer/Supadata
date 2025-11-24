<?php

namespace App\Http\Controllers;

use App\Models\Ambassador;
use App\Models\Admin;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Team;
use App\Models\User;


use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAmbassadors = User::where('role','ambassadors')->count();
        $totalAdmins = User::where('role','admins')->count();
        $totalTeams = User::where('role','teams')->count();
        $totalCompanies = User::where('role','companies')->count();
        $totalContacts = Contact::count();
        $totalEmployees = User::where('role','employee')->count();

        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $ambassadorsAddedByDayOfWeek = $this->getAmbassadorsAddedByDayOfWeek();
        
        $months = $this->getMonths();
        $employeesAddedByMonth = $this->getEmployeesAddedByMonth();
        return view('dashboard', compact('totalAdmins', 'totalAmbassadors', 'totalContacts', 'totalTeams', 'totalEmployees', 'totalCompanies', 'daysOfWeek', 'ambassadorsAddedByDayOfWeek', 'months', 'employeesAddedByMonth'));
    }
        private function getAmbassadorsAddedByDayOfWeek()
    {
        $ambassadorsAddedByDayOfWeek = [];

        $startDate = Carbon::now()->startOfWeek();
        $endDate = Carbon::now()->endOfWeek();

        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $dayOfWeek = $date->format('l');
            $count = Ambassador::whereDate('created_at', $date)->count();
            $ambassadorsAddedByDayOfWeek[$dayOfWeek] = $count;
        }

        return $ambassadorsAddedByDayOfWeek;
    }

    // Méthode pour obtenir les noms des mois de l'année
    private function getMonths()
    {
        return [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
    }

    // Méthode pour obtenir le nombre d'employés ajoutés par mois
    private function getEmployeesAddedByMonth()
    {
        $employeesAddedByMonth = [];

        $startDate = Carbon::now()->startOfYear();
        $endDate = Carbon::now()->endOfYear();

        for ($date = $startDate; $date->lte($endDate); $date->addMonth()) {
            $month = $date->format('F');
            $count = Employee::whereYear('created_at', $date->year)
                             ->whereMonth('created_at', $date->month)
                             ->count();
            $employeesAddedByMonth[$month] = $count;
        }

        return $employeesAddedByMonth;
    }
        
       
        

}

