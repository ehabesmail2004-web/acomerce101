@extends('admin.layout.layout')
@section('content')

<section class="content-header">
    <h1>
        Settings
        <small>Account Settings</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Settings</li>
    </ol>
</section>

<section class="content">

    <div class="row">
        <div class="col-md-6">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-lock"></i> تغيير بيانات الدخول</h3>
                </div>

                @if(session('success'))
                    <div class="alert alert-success" style="margin: 15px;">
                        <i class="fa fa-check"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    <div class="box-body">

                        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                            <label>البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', auth()->user()->email) }}">
                            @error('email')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('current_password') ? 'has-error' : '' }}">
                            <label>كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control" placeholder="••••••••">
                            @error('current_password')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('new_password') ? 'has-error' : '' }}">
                            <label>كلمة المرور الجديدة <small class="text-muted">(اتركها فارغة إذا لا تريد تغييرها)</small></label>
                            <input type="password" name="new_password" class="form-control" placeholder="••••••••">
                            @error('new_password')
                                <span class="help-block text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>تأكيد كلمة المرور الجديدة</label>
                            <input type="password" name="new_password_confirmation" class="form-control" placeholder="••••••••">
                        </div>

                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> حفظ التغييرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>
@endsection