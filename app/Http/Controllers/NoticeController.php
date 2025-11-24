<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;

class NoticeController extends Controller
{
    public function getNotice(){
        $notice = Notice::all();
        
        return view('list-notice',['data'=>$notice]);
      }
      public function deleteNotice($id){
        $notice = Notice::find($id);
        $notice->delete();
        return redirect('/list-notice')->with('error', 'Deleted successfully.');
      }
      public function updateNotice(Request $req){
        $notice =Notice::find($req->id);
        $notice->Name =$req->Name;
        $notice->Description =$req->Description;
        if( $notice->save()) {
          return redirect('/list-notice')->with('success', 'Updated successfully.');
      } else {
          return redirect('/list-notice')->with('error', 'Update failed.');
      }
  
      }


}
