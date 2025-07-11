<div id="resertPassword" class="modal fade" aria-modal="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class=" modal-header text-center">
                <b style="font-size:1.2vmax" >SAMS RESERT PASSWORD PANEL</b><br>
                <p class=" text-muted">Submit your registered email, we will send you instractions to your email</p>
            </div>

            <div class="modal-body">
                <form  action="{{ route('auth.resertPassword') }}" method="POST">
                    @csrf
                    <div class="form-group has-feedback">
                        <label>Enter your registered email<i class=" text-danger">*</i></label>
                        <input type="text" name='email' class="form-control" placeholder="example@gmail.com" value="{{old('email')}}">
                        <div class="form-control-feedback">
                            <i class="icon-mail5 text-muted"></i>
                        </div>
                        <span class=" text-danger"> @error('email'){{ $message }}@enderror</span>
                    </div>
                   <div class=" form-group">
                    <button type="submit" class="btn bg-primary btn-block">Resert Password<i class="icon-arrow-right14 position-right"></i></button>
                   </div>
                </form>


            </div>
            <div class=" modal-footer">
                <p class=" text-left text-small text-muted">Email must be registered company email, during space booking, If failed to resert password Call <b>255 733 002 014</b> for support.</p>
                <div class=" form-group text-right">
                    <button class=" btn btn-default border-warning text-warning" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
