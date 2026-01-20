@extends('layout.master')
@section('content')
<div class="card-body">

    <center>
        <div class="congratulation">
            <div class="text-center m-t-0 m-b-15">
                <a href="login.php" class="logo logo-admin"><img src="assets/images/chyf_logo.png" alt=""
                        height="60"></a>
            </div>
            <div class="icon">
                <img src="assets/images/thumb.png">
            </div>
            <h2>Congratulations!</h2>
            <p>You have successfully submitted the exam.</p>
            <small>You score<h3><?php print $checkedAns['test'];?></h3></small>
            <button class=" btn btn-danger"> <a href="logout.php" class="">Log out</a></button>
        </div>
    </center>


</div>
@endsection