<div class="row ">
 <div class="col-12 grid-margin">
 <div class="card">
 <div class="card-body">
<a href="/adduser" class="btn btn-dark btn-md">Add+</a>

<table class="table table-bordered text-center mt-4">
                   <tr>
                              <th scope="col">Id</th>
                              <th scope="col" >Name</th>
                              <th scope="col" >Email</th>
                              <th scope="col" >Action</th>
                   </tr>
                    @foreach($news as $news)
                    <tr>
                            <td>{{$ikki->id}}</td>
                            <td>{{$ikki->name}}</td>
                            <td>{{$ikki->email}}</td>
                    <td>
                <img src="/image/{{$bir->rasm}}" style=" height:35px; width:40px;" alt="">
                </td>
                <td>
                <a href="/delete{{$bir->id}}"><i class='bx bx-trash' style="color:white; font-size:24px;"></i></a>
                <a href="/edit{{$bir->id}}"><i class='bx bx-edit' style="color:white; font-size:24px;"></i></a>
 
 
            </td>
 </tr>
 @endforeach
 </table>   


 </div>
 </div>
 </div>
 </div>