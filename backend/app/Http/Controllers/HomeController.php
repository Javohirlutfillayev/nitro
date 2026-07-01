<?php

namespace App\Http\Controllers;
use App\User;
use App\News;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = User::all();
        return view('home',[
            'use' => $user
        ]);
    } 
    public function table(){   
        return view('/table');  
    }
    public function sahaar(){
        return view('/sahaar');
    }
    public function delete($id){
        User::where('id',$id)->delete();
        return back();
    }
    public function edit($id){
        $edit = User::where('id', $id)->first();
        return view('edit',[
            'edit'=>$edit
        ]);
    }
    public function saveedit(Request $request , $id){
        $edit = User::where('id' , $id)->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
        ]);
        return redirect('home');
    }
    public function adduser(){
        $news = News::all();
        return view('/adduser',[
            'use' => $user
        ]);
       }
       public function yangiliklar(){
        $news = News::all();
        return view('/yangiliklar',[
            'news' => $news
        ]);
       }
       public function addnews(){
        return view('/addnews');
       }
    public function savenews(Request $request){
        $news = new news();
        $news -> nomi = $_POST['nomi'];
        $news -> narxi= $_POST['narxi'];
        $news -> yili= $_POST['yili'];
        $rasm = time().'.'.request()->rasm->getClientOriginalExtension();
         request()->rasm->move(public_path('rasm'),$rasm);
         $news-> rasm = $rasm;
         $news -> save();
        
        
        $news -> save();
        return redirect('yangiliklar');
    }
    
   
}
