@extends('layouts.admin')

@section('content')
<div class="row">

@php
$boxes = [
['title'=>'Total User','count'=>$totalUser,'color'=>'info','icon'=>'fas fa-users'],
['title'=>'Admin','count'=>$admin,'color'=>'danger','icon'=>'fas fa-user-shield'],
['title'=>'Guru','count'=>$guru,'color'=>'success','icon'=>'fas fa-chalkboard-teacher'],
['title'=>'BK','count'=>$bk,'color'=>'warning','icon'=>'fas fa-user-cog'],
['title'=>'Wali Kelas','count'=>$walikelas,'color'=>'primary','icon'=>'fas fa-users'],
['title'=>'Hubin','count'=>$hubin,'color'=>'secondary','icon'=>'fas fa-handshake'],
['title'=>'BKK','count'=>$bkk,'color'=>'dark','icon'=>'fas fa-briefcase'],
];
@endphp

@foreach($boxes as $box)
<div class="col-lg-3 col-6">
  <div class="small-box bg-{{ $box['color'] }}">
    <div class="inner">
      <h3>{{ $box['count'] }}</h3>
      <p>{{ $box['title'] }}</p>
    </div>
    <div class="icon">
      <i class="{{ $box['icon'] }}"></i>
    </div>
  </div>
</div>
@endforeach

</div>
@endsection
