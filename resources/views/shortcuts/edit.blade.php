@extends('layouts.app')
@section('title',$shortcut->title)
@section('description',$shortcut->body)
@section('content')
<div class="container">
    <div class="jumbotron jumbotron-fluid" style="text-align: center; border-radius: 1%;">
        <div class="container">
        <h1 class="display-4">تعديل احتصار</h1>
        <p class="lead text-info">تحديث الاختصار من اجل الاستمرار !</p>
        </div>
    </div>
    <div class="row my-5">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 mx-auto">
                    <div class="card rounded-1">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-edit"></i> تعديل</h5>
                        </div>
                        <div class="card-body">
                                <form class="form" action="/shortcuts/{{ $shortcut->id }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label> العنوان* </label>
                                        <input class="form-control @error('title') is-invalid @enderror" type="name" :value="{{ old('title') }}" value="{{ $shortcut->title }}" name="title">
                                            @error('title')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                    </div>
                                    <br>
                                    <div class="form-group">
                                        <label> الرابط* </label>
                                        <input class="form-control @error('url') is-invalid @enderror" type="name" :value="{{ old('url') }}" value="{{ $shortcut->url }}" name="url">
                                        @error('url')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                        @enderror
                                        <br>
                                    </div>
                                    <!--
                                    <div class="form-group">
                                        <label> الايقونه: </label>
                                        <input class="form-control" type="name" name="icon"><br>
                                    </div>
                                    -->


                                    <div class="form-group">
                                        <label for="icon"> الإقونة* </label>
                                        <select class="form-control" id="icon" name="icon">
                                            <option value="fas fa-align-left">&#xf036; fa-align-left</option>
                                            <option value="fas fa-align-right">&#xf038; fa-align-right</option>
                                            <option value="fab fa-amazon">&#xf270; fa-amazon</option>
                                            <option value="fas fa-ambulance">&#xf0f9; fa-ambulance</option>
                                            <option value="fas fa-anchor">&#xf13d; fa-anchor</option>
                                            <option value="fab fa-android">&#xf17b; fa-android</option>
                                            <option value="fab fa-angellist">&#xf209; fa-angellist</option>
                                            <option value="fas fa-angle-double-down">&#xf103; fa-angle-double-down</option>
                                            <option value="fas fa-angle-double-left">&#xf100; fa-angle-double-left</option>
                                            <option value="fas fa-angle-double-right">&#xf101; fa-angle-double-right</option>
                                            <option value="fas fa-angle-double-up">&#xf102; fa-angle-double-up</option>
                                            <option value="fas fa-angle-left">&#xf104; fa-angle-left</option>
                                            <option value="fas fa-angle-right">&#xf105; fa-angle-right</option>
                                            <option value="fas fa-angle-up">&#xf106; fa-angle-up</option>
                                            <option value="fab fa-apple">&#xf179; fa-apple</option>
                                            <option value="fas fa-archive">&#xf187; fa-archive</option>
                                            <option value="fas fa-area-chart">&#xf1fe; fa-area-chart</option>
                                            <option value="fas fa-arrow-circle-down">&#xf0ab; fa-arrow-circle-down</option>
                                            <option value="fas fa-arrow-circle-left">&#xf0a8; fa-arrow-circle-left</option>
                                            <option value="fas fa-arrow-circle-o-down">&#xf01a; fa-arrow-circle-o-down</option>
                                            <option value="fas fa-arrow-circle-o-left">&#xf190; fa-arrow-circle-o-left</option>
                                            <option value="fas fa-arrow-circle-o-right">&#xf18e; fa-arrow-circle-o-right</option>
                                            <option value="fas fa-arrow-circle-o-up">&#xf01b; fa-arrow-circle-o-up</option>
                                            <option value="fas fa-arrow-circle-right">&#xf0a9; fa-arrow-circle-right</option>
                                            <option value="fas fa-arrow-circle-up">&#xf0aa; fa-arrow-circle-up</option>
                                            <option value="fas fa-arrow-down">&#xf063; fa-arrow-down</option>
                                            <option value="fas fa-arrow-left">&#xf060; fa-arrow-left</option>
                                            <option value="fas fa-arrow-right">&#xf061; fa-arrow-right</option>
                                            <option value="fas fa-arrow-up">&#xf062; fa-arrow-up</option>
                                            <option value="fas fa-arrows">&#xf047; fa-arrows</option>
                                            <option value="fas fa-arrows-alt">&#xf0b2; fa-arrows-alt</option>
                                            <option value="fas fa-arrows-h">&#xf07e; fa-arrows-h</option>
                                            <option value="fas fa-arrows-v">&#xf07d; fa-arrows-v</option>
                                            <option value="fas fa-asterisk">&#xf069; fa-asterisk</option>
                                            <option value="fas fa-at">&#xf1fa; fa-at</option>
                                            <option value="fas fa-automobile">&#xf1b9; fa-automobile</option>
                                            <option value="fas fa-backward">&#xf04a; fa-backward</option>
                                            <option value="fas fa-balance-scale">&#xf24e; fa-balance-scale</option>
                                            <option value="fas fa-ban">&#xf05e; fa-ban</option>
                                            <option value="fas fa-bank">&#xf19c; fa-bank</option>
                                            <option value="fas fa-bar-chart">&#xf080; fa-bar-chart</option>
                                            <option value="fas fa-bar-chart-o">&#xf080; fa-bar-chart-o</option>
                                            <option value="fas fa-battery-full">&#xf240; fa-battery-full</option>
                                            <option value="fab fa-behance">&#xf1b4; fa-behance</option>
                                            <option value="fab fa-behance-square">&#xf1b5; fa-behance-square</option>
                                            <option value="fas fa-bell">&#xf0f3; fa-bell</option>
                                            <option value="fas fa-bell-o">&#xf0a2; fa-bell-o</option>
                                            <option value="fas fa-bell-slash">&#xf1f6; fa-bell-slash</option>
                                            <option value="fas fa-bell-slash-o">&#xf1f7; fa-bell-slash-o</option>
                                            <option value="fas fa-bicycle">&#xf206; fa-bicycle</option>
                                            <option value="fas fa-binoculars">&#xf1e5; fa-binoculars</option>
                                            <option value="fas fa-birthday-cake">&#xf1fd; fa-birthday-cake</option>
                                            <option value="fab fa-bitbucket">&#xf171; fa-bitbucket</option>
                                            <option value="fab fa-bitbucket-square">&#xf172; fa-bitbucket-square</option>
                                            <option value="fab fa-bitcoin">&#xf15a; fa-bitcoin</option>
                                        </select>
                                    </div>
                                    

                                    <!--
                                    <div class="form-group" style="margin-top: 20px;">
                                        <label> اللون : </label>
                                        <input type="color" name="color" value="#e66465" style="width: 90px;"><br>
                                    </div>
                                -->
                                <div class="form-group" style="margin-top: 20px;">
                                    <label> اللون* </label>
                                    <div class="select-colors" style="text-align: center">
                                        <input type="radio" id="f3666c" name="color" value="#F36F74, #F2585E" data-color="#f3666c"/>
                                        <label class="label-color" for="f3666c" /></label>
                                        <input type="radio" id="ff8367" name="color" value="#FF8E73, #FF7C5C"  data-color="#ff8367"/>
                                        <label class="label-color" for="ff8367" /></label>
                                        <input type="radio" id="f8a650" name="color" value="#F8AE5F, #F7A145"  data-color="#f8a650"/>
                                        <label class="label-color" for="f8a650" /></label>
                                        <input type="radio" id="edc501" name="color" value="#E8CA45, #E5C238"  data-color="#edc501"/>
                                        <label class="label-color" for="edc501" /></label>
                                        <input type="radio" id="green" name="color" value="#53CD6B, #37C553"  data-color="#46c961"/>
                                        <label class="label-color" for="green" /></label>
                                        <br>
                                        <input type="radio" id="greens" name="color" value="#57CFB4, #2AC7A8" data-color="#02cfb0"/>
                                        <label class="label-color" for="greens" /></label>
                                        <input type="radio" id="blue" name="color" value="#5ACCDE, #3FC4D9"  data-color="#01cade"/>
                                        <label class="label-color" for="blue" /></label>
                                        <input type="radio" id="blus" name="color" value="#24BAF7, #00AFF6"  data-color="#00b3f6"/>
                                        <label class="label-color" for="blus" /></label>
                                        <input type="radio" id="blues" name="color" value="#5874CA, #3D5EC2"  data-color="#496ac9"/>
                                        <label class="label-color" for="blues" /></label>
                                        <input type="radio" id="pinkr" name="color" value="#9164C7, #7F4BBE"  data-color="#8452c3"/>
                                        <label class="label-color" for="pinkr" /></label>
                                        <br>
                                        <input type="radio" id="pinks" name="color" value="#C085E6, #B671E2" data-color="#b97ae3"/>
                                        <label class="label-color" for="pinks" /></label>
                                        <input type="radio" id="pinkz" name="color" value="#F694D8, #F583D2"  data-color="#f58ed5"/>
                                        <label class="label-color" for="pinkz" /></label>
                                        <input type="radio" id="gry" name="color" value="#9099A3, #7E8994"  data-color="#86909c"/>
                                        <label class="label-color" for="gry" /></label>
                                        <input type="radio" id="grys" name="color" value="#9DA79D, #8D998E"  data-color="#939e96"/>
                                        <label class="label-color" for="grys" /></label>
                                        <input type="radio" id="gryz" name="color" value="#A49995, #968984"  data-color="#9d928c"/>
                                        <label class="label-color" for="gryz" /></label>
                                    </div>
                                </div>



                                    <div class="form-group">
                                        <label> الوصف* </label>
                                        <textarea class="form-control" name="body">{{ $shortcut->body }}</textarea>
                                    </div>
                                    <input class="btn btn-success btn-md float-right" type="submit" value="تحديث !">
                                </form>
                                <a class="btn btn-outline-dark" href="/">إلغاء</a>
                            {{--
                            <a href="/login">يجب عليك تسجيل الدخول لاضافة اختصار</a>
                            --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection