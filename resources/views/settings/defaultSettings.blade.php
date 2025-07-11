<x-app-layout>
    <!-- dashboard -->
    <title>{{ env('APP_NAME') }} | Settings</title>
    <div class="page-header">
        <div class="page-header-content">
           @include('layouts.heading-elements')
        </div>
    <div class="breadcrumb-line breadcrumb-line-component">
        <ul class="breadcrumb">
            <li><a href=""><i class=" icon-gear position-left"></i> DEFAULT SETTINGS</a></li>
            <li class="active">View All system Settings</li>
        </ul>

        <ul class="breadcrumb-elements">
            @include('layouts.help')
        </ul>
    </div>
    </div>
<!-- /page header -->

<!-- Content area -->
<div class="content">

    <div class="panel panel-white">
        <div class=" panel-body">

            <div class=" col-md-12 form-group table-header">
                <h3 class=" text-center">SYSTEM DEFAULT SETTINGS</h3>
            </div>


            <div class=" col-md-12 form-group text-bold">
                <ul class="nav navbar-nav">
                    <li class="active"><a href="#Default" data-toggle="tab"><i class=" icon-gear position-left"></i> System Defaults Settings</a></li>
                    <li ><a href="#Invoice" data-toggle="tab"><i class=" icon-vcard position-left"></i> Invoice Settings</a></li>
                    <li ><a href="#Notification" data-toggle="tab"><i class=" icon-notification2 position-left"></i> Notifications Settings</a></li>
                    <li ><a href="#Theme" data-toggle="tab"><i class=" icon-screen3 position-left"></i> Theme Settings</a></li>
                    <li ><a href="#Printings" data-toggle="tab"><i class=" icon-printer2 position-left"></i> Printing Setting</a></li>
                </ul>
            </div>

        </div>
    </div>



    @foreach ($settings as $item)

    @endforeach

            <form action="{{ route('default_settings.update',['default_setting']) }}" method="POST">
                @csrf
                @method('PATCH')
            <!-- User profile -->
            <input type="hidden" name="default_setting_id" value="{{ $item->default_setting_id ?? 0 }}">
					<div class="row">
						<div class="col-lg-12">
							<div class="tabbable">
								<div class="tab-content">

                                  {{-- system settings --}}
                                  @include('settings.SettingPages.system')
                                  {{-- End system settings --}}

                                  {{-- Invoice settings --}}
                                  @include('settings.SettingPages.InvoiceDefaults')
                                  {{-- End Invoice settings --}}

                                  {{-- Notification Settings --}}
                                  @include('settings.SettingPages.NotificationSettings')
                                  {{-- End Notification Settings --}}

                                  {{-- System Theme Settings --}}
                                  @include('settings.SettingPages.ThemeSettings')
                                  {{-- End System Theme Settings --}}

                                  {{-- Badges Settings --}}
                                  @include('settings.SettingPages.PrintingsSettings')
                                  {{-- End Badges Settings --}}
								</div>
							</div>
						</div>
					</div>
					<!-- /user profile -->


            <div class=" col-md-12 form-group">
                <div class="text-right">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </div>
        </form>
        </div>
</x-app-layout>
