@extends('layouts.app')
@section('title','جميع الاختصارات')
@section('description','الاختصارات بالعربي - موقع لعرض اختصارات الايفون المبرمجة من قبل المحترفين في الوطن العربي')
@section('content')

    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            @forelse ($shortcuts as $short)
                <div class="col mb-5">
                    <div class="card h-100" style="border-radius: 10px; background: linear-gradient({{ $short->color }});">
                        <div class="card-body ">
                            <div class="float-left">
                                <h1 class="card-title text-white"><i class="{{ $short->icon }}"></i><a href="#modal-center" class="uk-button uk-button-default btt text-white" uk-toggle=""></a></h1>
                            </div>
                            <div class="float-right" style="z-index:3; position:relative;">
                                <h3 class="card-title text-white">
                                    <a class="text-white" data-toggle="dropdown" style="position: relative;" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-share-alt"></i>
                                    </a>
                                    <div class="dropdown-menu">
                                        <a class="m-2" href="http://twitter.com/share?url=https://www.shortcuts-ar.com/shortcuts/{{ $short->id }}&text={{ $short->title }}&hashtags=الاختصارات_بالعربي" target="_blank">
                                            <img src="http://www.simplesharebuttons.com/images/somacro/twitter.png" height="30px" alt="Twitter" />
                                        </a>
                                        <a class="m-1" href="http://www.linkedin.com/shareArticle?mini=true&amp;url=https://www.shortcuts-ar.com/shortcuts/{{ $short->id }}" target="_blank">
                                            <img src="https://simplesharebuttons.com/images/somacro/linkedin.png" height="30px" alt="LinkedIn" />
                                        </a>
                                        <a class="m-1" href="https://wa.me/?text={{ $short->title }}%20%20https://www.shortcuts-ar.com/shortcuts/{{ $short->id }}" target="_blank">
                                            <img src="https://cdn2.iconfinder.com/data/icons/social-messaging-ui-color-shapes-2-free/128/social-whatsapp-circle-512.png" height="30px" alt="LinkedIn" />
                                        </a>
                                    </div>
                                </h3>
                            </div>
                        </div>
                        
                        <div class="card-footer pt-0 border-top-0 bg-transparent"><!--p-4-->
<<<<<<< HEAD
                            <h5 class="fw-bolder text-white text-truncate"> {{ $short->title }} </h5>
                            <a href="/shortcuts/{{ $short->id }}" class="stretched-link"></a>
                            <!--
                            <p class="card-text text-white text-truncate" style="font-size: small;">
                                <span class="badge badge-light"><svg class="bi bi-person-fill" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"></path>
                                </svg> {{ $short->user->name }} </span>
                            </p>-->
=======
                            <a href="/shortcuts/{{ $short->id }}"><h5 class="fw-bolder text-white text-truncate"> {{ $short->title }} </h5></a>
>>>>>>> 394c6273e2c33f2e7edcae1a79beb754fb480be0
                        </div>
                    </div>
                </div>
            @empty
                <div class="col mb-5">
                    <div class="card h-100 bg-warning" style="border-radius: 10px; background-color: ">
                        <div class="card-body">
                            <div class="float-left">
                                <h1 class="card-title text-info"><i class="fas fa-italic"></i></h1>
                            </div>
                            <div class="float-right">
                            </div>
                        </div>
                        <div class="card-footer pt-0 border-top-0 bg-transparent">
                            <h4 class="card-title"> لا توجد اختصارات</a></h4>
                        </div>
                    </div>
                </div>
            @endforelse
            @auth
                    <div class="col mb-5">
                        <a href="/shortcuts/create" class="stretched-link"></a>
                        <div class="card h-100 bg-light" style="border-radius: 10px; background-color: ">
                            <div class="card-body">
                                <div class="float-left">
                                    <h1 class="card-title text-info"><i class="far fa-plus-square"></i></h1>
                                </div>
                                <div class="float-right">
                                </div>
                            </div>
                            <div class="card-footer pt-0 border-top-0 bg-transparent">
                                <h4 class="card-title"><a href="/shortcuts/create" class="uk-button uk-button-default btt text-info" uk-toggle="">اضافة اختصار</a></h4>
                            </div>
                        </div>
                    </div>
            @endauth

        </div>
        <div style="align-items: center">
            <span>{{$shortcuts->links("pagination::bootstrap-4")}}</span>
        </div>
        <br><br><br>
    </div>
</section>
@include('includes._footer')
@endsection

