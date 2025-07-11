<x-guest-layout>
    <title>{{ env('APP_NAME') }} | ResertPassword</title>
    <div class="row">
        <div class="col-lg-8 col-lg-offset-3">
            <div class="panel registration-form">
                <div class="panel-body">
                    <div class="text-center">
                        <div class=" border-success text-success"><img src="{{ asset('images/nembo.png') }}" ></div>
                        <h5 class="content-group-lg">USER RESERT PASSWORD PANEL <small class="display-block">Demo resert password</small></h5>
                    </div>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">
            <!-- Email Address -->
            <div>
                    <div class=" form-group has-feedback has-feedback-left">
                        <label>Email Address</label>
                        <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus readonly >
                        <div class="form-control-feedback">
                            <i class="icon-envelope text-mutedt text-info"></i>
                        </div>
                    </div>
            </div>
            <div class=" row">
                <div class="form-group has-feedback has-feedback-left col-md-6">
                    <label>New Password <i class="text-danger">*</i></label>
                    <input class="form-control" type="password" name="password" value="{{ old('password') }}" autofocus placeholder="New password">
                    <div class="form-control-feedback">
                        <i class="icon-key text-mutedt text-info"></i>
                    </div>
                    <span class="text-danger">@error('password'){{ $message }}@enderror</span>
                </div>
                <div class="form-group has-feedback has-feedback-left col-md-6">
                    <label>Confirm Password<i class="text-danger">*</i></label>
                    <input type="password" class="form-control" name="password_confirmation" placeholder=" Confirm Password" value="{{ old('passwword') }}">
                    <div class="form-control-feedback">
                        <i class="icon-key text-muted text-info"></i>
                    </div>
                    <span class="text-danger">@error('password_confirmation'){{ $message }}@enderror</span>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" name="submit" class="btn bg-success-800 btn-block">Reset Password <i class="icon-circle-right2 position-right"></i></button>
            </div>
        </form>
                </div>
            </div>
        </div>
    </div>

</x-guest-layout>
