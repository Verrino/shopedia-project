@extends('layout.master')
@section('title', 'Detail Produk')
@section('content')

<form action="">
@csrf
<div class="container text-center">
    <div class="row align-items-center">
      <div class="col">
        <img src="https://s.alicdn.com/@sc04/kf/Hf15bded456e0480da8aefcb6f85c5a6a5.jpg_720x720q50.jpg" width="450pt" height="450pt" style="margin: 200px 0px 150px 100px">
      </div>
      <div class="col" style="padding-top: 100px">
        <h1 style=" padding-left: 100px;text-align: start">namaProduk</h1>
            <p style="text-align: justify ; padding: 10px 100px 10px 100px">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed ultricies at ligula ac venenatis. Proin elementum placerat sapien, sed finibus enim hendrerit suscipit. Fusce venenatis augue eu aliquet sodales. Donec sapien tortor, eleifend nec vulputate sed, posuere at libero. Integer laoreet eget libero sit amet placerat. Donec a porttitor turpis, sed mattis odio. Ut vestibulum est ut nisi tristique ultrices. Nunc eu aliquam purus. Duis fringilla vehicula nunc ut fermentum. Mauris euismod sem at quam consequat, id facilisis eros feugiat. Nunc sed consectetur nunc. Pellentesque eu convallis lacus. Fusce faucibus imperdiet nunc pellentesque consectetur. Nunc quis pellentesque eros. Duis maximus quis elit eu posuere.</p>
            <button type="submit" class="btn btn-success">Add To Cart</button>
        </div>
    </div>
  </div>
</form>


@endsection()
