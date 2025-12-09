@extends('layouts.app')
@section('title',$shortcut->title)
@section('description',$shortcut->body)
@section('content')
<div class="container">
    <div class="jumbotron jumbotron-fluid" style="text-align: center; border-radius: 1%;">
        <div class="container">
        <h1 class="display-4">تعديل سياق</h1>
        <p class="lead text-info">تحديث السياق من اجل الاستمرار !</p>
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
                                    <!-- Hidden icon field - keep existing value -->
                                    <input type="hidden" name="icon" value="{{ $shortcut->icon }}">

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
                            <a href="/login">يجب عليك تسجيل الدخول لاضافة سياق</a>
                            --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection