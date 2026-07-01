@extends('layouts.app')
@section('content')
<div class="container">
<div class="row ">
             <div class="col-12 grid-margin">
               <div class="card">
                 <div class="card-body">
                   <a href="/addnews" class="btn btn-dark btn-md">Add+</a>

                   <table class="table table-bordered text-center mt-4">
                    <tr>
                    <th>№</th>
                    <th>Nomi</th>
                    <th>Narxi</th>
                    <th>Yili</th>
                    <th>Rasm</th>
                    </tr>
                    @foreach($news as $new)
                    <tr>
                    <td>{{$new->id}}</td>
                    <td>{{$new->nomi}}</td>
                    <td>{{$new->narxi}}</td>
                    <td>{{$new->yili}}</td>
                    
                    <td>
      <img src="/image/{{$new->rasm}}" style=" height:35px; width:40px;" alt="">
                </td>
                <td>
               </td>
               </tr>
 @endforeach
              </table>

                 
                </div>
              </div>
             </div>
           </div>
           </div>
</div>
@endsection