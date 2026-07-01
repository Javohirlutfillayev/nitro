@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
 <div class="col-md-8">
 <div class="card-header">Add+</div>
  <div class="card">  
  <form action="/savenews" method="POST" enctype="multipart/form-data">
        @csrf
                   <div class="mb-3">
                     <label for="" class="form-label">Nomi</label>
                     <input type="name" name="nomi"  class="form-control" id="" placeholder="Ismni Kiriting">
                   </div>
                   <div class="mb-3"> 
                       <label for="" class="form-label">Narxi</label>
                       <input type="email" name="narxi" class="form-control" id="" placeholder="Emailni Kiriting">
                   </div>
                   <div class="mb-3">
                      <label for="" class="form-label">Yili</label>
                      <input type="password" name="yili" class="form-control" id="" placeholder="Parolni Kiriting">
                   </div>
                   <div class="mb-3">
                   <label for="" class="form-label">Rasm Yuklash</label>
                      <input type="file" name="rasm" class="form-control" id="" placeholder="Rasm tanlash">
                  </div>
                 
                   <div class="mb-3">
                     <button  class="btn btn-dark">Saqlash</button>
                     
                </div>
         
              </form>
               </div>
       </div>
  </div>
</div>
@endsection
