<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
class PaymentController extends Controller
{
    public function getPayment(){
        $payment = Payment::all();
        
        return view('list-payment',['data'=>$payment]);
      }
     /*  public function updatePayment(Request $req){
        $payment =new Payment;
        $payment->Montant =$req->Montant;
        $payment->Date =$req->Date;
        $payment->MeansOfPayment =$req->MeansOfPayment;
        $payment->Status =$req->Status;
        $payment->Reference =$req->Reference;
        $payment->save();
        return redirect('/list-Payment');
      }
      public function deletePayment($id){
        $Payment = Payment::find($id);
        $Payment->delete();
        return redirect('/list-payment')->with('error', 'Deleted successfully.');
      }
      public function getPaymentId($id){
        $Payment = Payment::find($id);
        return view('modifier-company',['data'=>$Payment]);
  
      } */
}
