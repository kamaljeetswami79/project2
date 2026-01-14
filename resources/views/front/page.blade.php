@extends('front.layouts.app')
@section('content')
<section class="about-hero position-relative"
style='background: url("{{ asset('front/images/contact-bg.png') }}")
center/cover no-repeat;'>
<div class="contact-hero-content">
<span class="hero-line"></span>
<h2 style="text-align: center; margin:60px 0;">{{ $data->title }}</h2>
</div>
</section>
<div class="container">
<div class="row">
<div class="col">
{!! $data->content !!}
</div>
</div>
</div>
@endsection