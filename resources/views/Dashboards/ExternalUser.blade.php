<div class="panel">
    <div class=" panel-body">
        @include('layouts.EventControl')
        <div class="category-content">
            <div class="row row-condensed">
                <p style="font-size: 2vmin" class=" text-success text-bold">Available services.</p>
                {{-- ********** BOOK SPACE *************  --}}
                @can('Book Space')
                    <div class="col-md-3 form-group zoom">
                        <a href="{{ route('booking.index') }}">
                            <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                                <i class=" icon-cart-add"></i>
                                <span class=" text-uppercase">Book Space</span>
                                <hr>
                                Get your space of Interest Here
                            </button>
                        </a>
                    </div>
                @endcan
                {{-- /END BOOKING COMPANIES --}}

                {{-- ADVICE NOTES --}}
                <div class="col-md-3 form-group zoom">
                    <a href="{{ route('adviceNotes.create') }}">
                        <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                            <i class=" icon-cash"></i>
                            <span class=" text-uppercase">My Invoices</span>
                            <hr>
                            Check your Invoices Here
                        </button>
                    </a>
                </div>
                {{-- /END ACTIONS --}}

                {{-- ADVICE NOTES --}}
                @can('Manage Payments')
                    <div class="col-md-3 form-group zoom">
                        <a href="{{ route('payments.index') }}">
                            <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                                <i class="icon-cash3"></i>
                                <span class=" text-uppercase">My Payments</span>
                                <hr>
                                Get your payment receipts here
                            </button>
                        </a>
                    </div>
                    {{-- /END ACTIONS --}}
                @endcan


                {{-- ********** My profiles *************  --}}
                {{-- <div class="col-md-3 form-group zoom">
                    <a href="{{ route('profiles.index') }}">
                        <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                            <i class=" icon-profile"></i>
                            <span class=" text-uppercase">My Profile</span>
                            <hr>
                            Update and Manage your profile Here
                        </button>
                    </a>
                </div> --}}
                {{-- ACTIONS --}}
                @can('Book Service')
                    <div class="col-md-3 form-group zoom">
                        <a href="{{ route('book-services.index') }}">
                            <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                                <i class=" icon-cart-add"></i>
                                <span class=" text-uppercase">SERVICE BOOKING</span>
                                <hr>
                                Book your extra services here
                            </button>
                        </a>
                    </div>
                @endcan
                {{-- /END ACTIONS --}}

                {{-- ********** Exhibition Products *************  --}}
                {{-- <div class="col-md-3 form-group zoom">
                    <a href="{{ route('virtual_pavilions.index') }}">
                        <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                            <i class=" icon-earth"></i>
                            <span class=" text-uppercase">VIRTUAL PAVILIONS</span>
                            <hr>
                            Manage your virtual pavilion Here
                        </button>
                    </a>
                </div> --}}
                {{-- /Exhibition Products --}}


                {{-- ACTIONS --}}
                @can('Manage Badges Menu')
                    <div class="col-md-3 form-group zoom">
                        <a href="{{ route('exhibitors_list.index') }}">
                            <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                                <i class=" icon-profile"></i>
                                <span class=" text-uppercase">EXHIBITION BADGES</span>
                                <hr>
                                Obtain your badge Here
                            </button>
                        </a>
                    </div>
                @endcan
                {{-- /END ACTIONS --}}

                {{-- ACTIONS --}}
                @can('Confirm Judging')
                    <div class="col-md-3 form-group zoom">
                        <a href="{{ route('exhibitor_judging.index') }}">
                            <button type="button" class="btn btn-block btn-float btn-float-lg  text-bold border-primary">
                                <i class=" icon-profile"></i>
                                <span class=" text-uppercase">JUDGING PROCESS</span>
                                <hr>
                                Confirm participation in Judging Here.
                            </button>
                        </a>
                    </div>
                @endcan
                {{-- /END ACTIONS --}}

            </div>
        </div>

    </div>
</div>
{{-- external users --}}

{{-- ********************* JUDGING  *****************  --}}

