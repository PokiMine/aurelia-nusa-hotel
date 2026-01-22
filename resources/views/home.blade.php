@extends('layouts.app')

@section('title','Aurelia Nusa Hotel')

@section('content')

<!-- ================= HERO VIDEO ================= -->
<section style="position:relative;height:100vh;overflow:hidden;">

    <video autoplay muted loop playsinline
        style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;">
        <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
    </video>

    <div style="position:absolute;inset:0;background:rgba(0,0,0,.45);"></div>

    <div style="
        position:absolute;
        top:50%;
        left:50%;
        transform:translate(-50%,-50%);
        text-align:center;
        color:#fff;
        max-width:800px;
        padding:20px;
    ">
        <h1 style="font-weight:300;letter-spacing:3px;font-size:48px;">
            Timeless European–Asian Luxury
        </h1>

        <p style="margin-top:20px;letter-spacing:1px;">
            Inspired by royal Swiss hospitality
        </p>

        <a href="/rooms" style="
            display:inline-block;
            margin-top:40px;
            padding:14px 40px;
            border:1px solid #bfa76f;
            color:#bfa76f;
            text-decoration:none;
        ">
            Explore Rooms
        </a>
    </div>
</section>

<!-- ================= ABOUT ================= -->
<section style="
    position:relative;
    min-height:100vh;
    background:url('{{ asset('images/about-bg.jpg') }}') center/cover no-repeat fixed;
    display:flex;
    align-items:center;
    justify-content:center;
">

    <div style="position:absolute;inset:0;background:rgba(0,0,0,.6);"></div>

    <div style="
        position:relative;
        z-index:2;
        max-width:900px;
        text-align:center;
        color:#fff;
        padding:60px 30px;
    ">
        <h2 style="font-weight:300;letter-spacing:2px;font-size:36px;">
            About Aurelia Nusa
        </h2>

        <p style="margin-top:30px;line-height:1.9;font-size:17px;">
            Aurelia Nusa Hotel is a sanctuary of refined elegance,
            blending European heritage with Asian serenity.
        </p>
    </div>
</section>

<!-- ================= EXPERIENCE ================= -->
<section style="
    position:relative;
    min-height:100vh;
    background:url('{{ asset('images/experience-bg.jpg') }}') center/cover no-repeat fixed;
    display:flex;
    align-items:center;
    justify-content:center;
">

    <div style="position:absolute;inset:0;background:rgba(0,0,0,.65);"></div>

    <div style="
        position:relative;
        z-index:2;
        max-width:1200px;
        text-align:center;
        color:#fff;
        padding:80px 40px;
    ">
        <h2 style="font-weight:300;letter-spacing:2px;">
            The Aurelia Experience
        </h2>

        <div style="
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:60px;
            margin-top:80px;
        ">
            <div>
                <h3>Michelin Dining</h3>
                <p>World-class culinary excellence</p>
            </div>

            <div>
                <h3>Private Spa</h3>
                <p>Exclusive wellness sanctuary</p>
            </div>

            <div>
                <h3>Royal Service</h3>
                <p>Personalized 24-hour concierge</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section style="
    position:relative;
    min-height:80vh;
    background:url('{{ asset('images/cta-bg.jpg') }}') center/cover no-repeat fixed;
    display:flex;
    align-items:center;
    justify-content:center;
">

    <div style="position:absolute;inset:0;background:rgba(0,0,0,.55);"></div>

    <div style="
        position:relative;
        z-index:2;
        text-align:center;
        color:#fff;
        padding:60px;
    ">
        <h2 style="font-weight:300;">
            Begin Your Royal Stay
        </h2>

        <a href="/rooms" style="
            display:inline-block;
            margin-top:40px;
            padding:16px 50px;
            background:#bfa76f;
            color:#000;
            text-decoration:none;
            letter-spacing:1px;
        ">
            Reserve Your Suite
        </a>
    </div>
</section>

@endsection
