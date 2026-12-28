@auth
    <!-- Main sidebar -->
    <div class="sidebar sidebar-main sidebar-fixed" style="background-color: rgb(0, 143, 245);">
        <div class="sidebar-content">
            <!-- User menu -->
            <div class="sidebar-user">
                <div class="category-content">
                    <div class="media">
                        <a href="{{ url('/account/profiles') }}" class="media-left">
                            @if (empty(optional(Auth::user())->profile_image))
                                <img src="{{ asset('assets/images/placeholder.jpg') }}" class="img-circle img-sm" alt="">
                            @else
                                <img src="{{ asset('profile_images/'.optional(Auth::user())->profile_image) }}" class="img-circle">
                            @endif
                        </a>
                        <div class="media-body">
                            <span class="media-heading text-semibold">
                                <i class="icon-phone-wave"></i>
                                <a href="tel:{{ optional(Auth::user())->phone_number }}" class="text-white">{{ optional(Auth::user())->phone_number }}</a>
                            </span>
                            <div class="text-size-mini text-muted">
                                &nbsp;{{ optional(Auth::user())->email }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /user menu -->

            <!-- Main navigation -->
            <div class="sidebar-category sidebar-category-visible">
                <div class="category-content no-padding">
                    <ul class="navigation navigation-main navigation-accordion mb-20">
                        <li class="navigation-header"><span>Main</span> <i class="icon-menu" title="Main pages"></i></li>

                        @if (session('moduleNo') == false)
                            <li class="@if(request()->is('startApp')) active @endif">
                                <a href="{{ route('startApp') }}" style="border:1px solid white">
                                    <i class="icon-grid6" style="font-size:23px"></i> <span>Start System</span>
                                </a>
                            </li>
                        @endif

                        @if (session('moduleNo') == 1)
                            <li class="@if(request()->is('dashboard')) active @endif">
                                <a href="{{ route('dashboard') }}" style="border:1px solid white">
                                    <i class="icon-home4" style="font-size:23px"></i> <span>SAMS Dashboard</span>
                                </a>
                            </li>
                        @endif

                        @if (session('moduleNo') == 2)
                            <li class="@if(request()->is('ePermit/apply_permit/create') || request()->is('ePermit/permitDashboard')) active @endif">
                                <a href="{{ route('apply_permit.create') }}" style="border:1px solid white">
                                    <i class="icon-home4" style="font-size:23px"></i> <span>e-Permit</span>
                                </a>
                            </li>
                        @endif

                        @if (session('moduleNo') == 3)
                            <li class="@if(request()->is('eTAC/gate_Collections') || request()->is('eTAC/gate_Collections/*')) active @endif">
                                <a href="{{ route('gate_Collections.index') }}" style="border:1px solid white">
                                    <i class="icon-ticket" style="font-size:23px"></i> <span>eTAC</span>
                                </a>
                            </li>
                        @endif

                        @php
                            $sidebarUser = auth()->user();
                            $sidebarIsAdmin = $sidebarUser && (int) $sidebarUser->account_type === 1;
                        @endphp

                        @if($sidebarIsAdmin)
                            @if ((int) session('moduleNo') === 1)
                            @can('view-b2b-networking-menu')
                            <li class="navigation-item @if(menu_link_is_active('exhibitor.b2b.analytics') || menu_link_is_active('exhibitor.b2b.dashboard') || menu_link_is_active('exhibitor.b2b.matches') || menu_link_is_active('exhibitor.b2b.edit') || menu_link_is_active('exhibitor.b2b.meeting-inbox') || menu_link_is_active('exhibitor.b2b.subscription') || menu_link_is_active('exhibitor.b2b.notifications') || menu_link_is_active('exhibitor.b2b.pricing')) active @endif" data-menu-key="44444444-4444-4444-4444-444444444444">
                                <a href="#">
                                    <i class="icon-users"></i>
                                    <span>B2B Networking</span>
                                </a>
                                <ul>
                                    @can('view-analytics-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.analytics') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.analytics') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Analytics
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-dashboard-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.dashboard') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.dashboard') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Dashboard
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-find-partners-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.matches') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.matches') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Find Partners
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-my-b2b-profile-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.edit') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.edit') }}">
                                            <i class="icon-arrow-right15"></i>
                                            My B2B Profile
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-my-meetings-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.meeting-inbox') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.meeting-inbox') }}">
                                            <i class="icon-arrow-right15"></i>
                                            My Meetings
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-my-subscription-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.subscription') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.subscription') }}">
                                            <i class="icon-arrow-right15"></i>
                                            My Subscription
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-notifications-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.notifications') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.notifications') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Notifications
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-subscription-plans-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor.b2b.pricing') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor.b2b.pricing') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Subscription Plans
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-booking-menu')
                            <li class="navigation-item @if(menu_link_is_active('pending_bookings') || menu_link_is_active('book-services.index') || menu_link_is_active('booking.index') || menu_link_is_active('book-packages.index') || menu_link_is_active('booking_transfer.index')) active @endif" data-menu-key="3c01c465-850d-40bc-afec-29f1ec7eba37">
                                <a href="#">
                                    <i class="icon-cart-add"></i>
                                    <span>Booking</span>
                                </a>
                                <ul>
                                    @can('view-pending-booking-submenu')
                                    <li class="@if(menu_link_is_active('pending_bookings') ) active @endif">
                                        <a href="{{ menu_link_url('pending_bookings') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Pending Booking
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-service-booking-submenu')
                                    <li class="@if(menu_link_is_active('book-services.index') ) active @endif">
                                        <a href="{{ menu_link_url('book-services.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Service Booking
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-space-booking-submenu')
                                    <li class="@if(menu_link_is_active('booking.index') ) active @endif">
                                        <a href="{{ menu_link_url('booking.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Space Booking
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-sponsorship-packages-booking-submenu')
                                    <li class="@if(menu_link_is_active('book-packages.index') ) active @endif">
                                        <a href="{{ menu_link_url('book-packages.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Sponsorship Packages Booking
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-transfer-booking-submenu')
                                    <li class="@if(menu_link_is_active('booking_transfer.index') ) active @endif">
                                        <a href="{{ menu_link_url('booking_transfer.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Transfer Booking
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-catalogues-menu')
                            <li class="navigation-item @if(menu_link_is_active('discover_exhibitor.index') || menu_link_is_active('catalogue_settings.index')) active @endif" data-menu-key="965197be-a6c8-493b-ab40-fadf973900d8">
                                <a href="#">
                                    <i class="icon-book"></i>
                                    <span>Catalogues</span>
                                </a>
                                <ul>
                                    @can('view-catalogue-submenu')
                                    <li class="@if(menu_link_is_active('discover_exhibitor.index') ) active @endif">
                                        <a href="{{ menu_link_url('discover_exhibitor.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Catalogue
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-catalogue-settings-submenu')
                                    <li class="@if(menu_link_is_active('catalogue_settings.index') ) active @endif">
                                        <a href="{{ menu_link_url('catalogue_settings.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Catalogue Settings
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-communications-menu')
                            <li class="navigation-item @if(menu_link_is_active('advertisements.index') || menu_link_is_active('bulk_sms.index') || menu_link_is_active('customer_reg.index') || menu_link_is_active('customer_groups.index') || menu_link_is_active('messaging.index') || menu_link_is_active('text_advertisements.index')) active @endif" data-menu-key="261b8a83-b4da-48e7-9f4a-8810bd4267bd">
                                <a href="#">
                                    <i class="icon-megaphone"></i>
                                    <span>Communications</span>
                                </a>
                                <ul>
                                    @can('view-advertisements-submenu')
                                    <li class="@if(menu_link_is_active('advertisements.index') ) active @endif">
                                        <a href="{{ menu_link_url('advertisements.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Advertisements
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-bulk-sms-submenu')
                                    <li class="@if(menu_link_is_active('bulk_sms.index') ) active @endif">
                                        <a href="{{ menu_link_url('bulk_sms.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Bulk Sms
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-bulksms-customers-submenu')
                                    <li class="@if(menu_link_is_active('customer_reg.index') ) active @endif">
                                        <a href="{{ menu_link_url('customer_reg.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            BulkSms Customers
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-bulksms-groups-submenu')
                                    <li class="@if(menu_link_is_active('customer_groups.index') ) active @endif">
                                        <a href="{{ menu_link_url('customer_groups.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            BulkSms Groups
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-mailing-system-submenu')
                                    <li class="@if(menu_link_is_active('messaging.index') ) active @endif">
                                        <a href="{{ menu_link_url('messaging.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Mailing System
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-textadvertisements-submenu')
                                    <li class="@if(menu_link_is_active('text_advertisements.index') ) active @endif">
                                        <a href="{{ menu_link_url('text_advertisements.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            TextAdvertisements
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-company-menu')
                            <li class="navigation-item @if(menu_link_is_active('companies.index') || menu_link_is_active('sectors.index') || menu_link_is_active('contract.index')) active @endif" data-menu-key="8c947bcc-a035-484f-8060-adc9c8d7a49a">
                                <a href="#">
                                    <i class="icon-office"></i>
                                    <span>Companies</span>
                                </a>
                                <ul>
                                    @can('view-company-asset-submenu')
                                    <li class="">
                                        <a href="#">
                                            <i class="icon-gear"></i>
                                            Company Asset
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-company-submenu')
                                    <li class="@if(menu_link_is_active('companies.index') ) active @endif">
                                        <a href="{{ menu_link_url('companies.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Company Registration
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-company-sectors-submenu')
                                    <li class="@if(menu_link_is_active('sectors.index') ) active @endif">
                                        <a href="{{ menu_link_url('sectors.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Company Sectors
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-contracts-submenu')
                                    <li class="@if(menu_link_is_active('contract.index') ) active @endif">
                                        <a href="{{ menu_link_url('contract.index') }}">
                                            <i class="icon-file-text2"></i>
                                            Manage Contracts
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-event-programs-menu')
                            <li class="navigation-item @if(menu_link_is_active('event_programs.index')) active @endif" data-menu-key="0625a4b2-f42c-4a68-951c-38c780c9c744">
                                <a href="#">
                                    <i class="icon-gear"></i>
                                    <span>Event Programs</span>
                                </a>
                                <ul>
                                    @can('view-manage-programs-submenu')
                                    <li class="@if(menu_link_is_active('event_programs.index') ) active @endif">
                                        <a href="{{ menu_link_url('event_programs.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Programs
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-exhibition-badges-car-stickers-menu')
                            <li class="navigation-item @if(menu_link_is_active('badge_groups.index') || menu_link_is_active('stickers.index') || menu_link_is_active('exhibitors_list.index')) active @endif" data-menu-key="b96be369-20e0-4c90-a2c8-ede96943c35d">
                                <a href="#">
                                    <i class="icon-vcard"></i>
                                    <span>Exhibition Badges &amp; Car Stickers</span>
                                </a>
                                <ul>
                                    @can('view-badges-groups-submenu')
                                    <li class="@if(menu_link_is_active('badge_groups.index') ) active @endif">
                                        <a href="{{ menu_link_url('badge_groups.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Badges Groups
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-manage-car-stickers-submenu')
                                    <li class="@if(menu_link_is_active('stickers.index') ) active @endif">
                                        <a href="{{ menu_link_url('stickers.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Car Stickers
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-manage-exhibition-badges-submenu')
                                    <li class="@if(menu_link_is_active('exhibitors_list.index') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitors_list.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Exhibition Badges
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-exhibitions-permits-menu')
                            <li class="navigation-item @if(menu_link_is_active('iopermits.index')) active @endif" data-menu-key="6cd19e87-9eee-4bc9-854e-e0fbfe34d53d">
                                <a href="#">
                                    <i class="icon-newspaper"></i>
                                    <span>Exhibitions Permits</span>
                                </a>
                                <ul>
                                    @can('view-entranceexit-permits-submenu')
                                    <li class="@if(menu_link_is_active('iopermits.index') ) active @endif">
                                        <a href="{{ menu_link_url('iopermits.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            EntranceExit Permits
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-advice-note-menu')
                            <li class="navigation-item @if(menu_link_is_active('canceled_invoices.index') || menu_link_is_active('payments.index') || menu_link_is_active('discount_requests.index') || menu_link_is_active('adviceNotes.create') || menu_link_is_active('Off-Fair-Advice-Notes.index') || menu_link_is_active('invoice_with_balance.index')) active @endif" data-menu-key="8c1f2a64-7b3e-46ae-b2b6-0acc74119af1">
                                <a href="#">
                                    <i class="icon-file-empty"></i>
                                    <span>Invoices Management</span>
                                </a>
                                <ul>
                                    @can('view-canceled-invoices-submenu')
                                    <li class="@if(menu_link_is_active('canceled_invoices.index') ) active @endif">
                                        <a href="{{ menu_link_url('canceled_invoices.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Canceled Invoices
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-customer-payments-submenu')
                                    <li class="@if(menu_link_is_active('payments.index') ) active @endif">
                                        <a href="{{ menu_link_url('payments.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Customer Payments
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-discount-requests-submenu')
                                    <li class="@if(menu_link_is_active('discount_requests.index') ) active @endif">
                                        <a href="{{ menu_link_url('discount_requests.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Discount Requests
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-advice-note-submenu')
                                    <li class="@if(menu_link_is_active('adviceNotes.create') ) active @endif">
                                        <a href="{{ menu_link_url('adviceNotes.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Exhibition Invoice List
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-offfair-rental-invoice-list-submenu')
                                    <li class="@if(menu_link_is_active('Off-Fair-Advice-Notes.index') ) active @endif">
                                        <a href="{{ menu_link_url('Off-Fair-Advice-Notes.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            OffFair Rental Invoice List
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-withbalance-invoices-submenu')
                                    <li class="@if(menu_link_is_active('invoice_with_balance.index') ) active @endif">
                                        <a href="{{ menu_link_url('invoice_with_balance.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            WithBalance Invoices
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-judging-process-menu')
                            <li class="navigation-item @if(menu_link_is_active('exhibitor_judging.index')) active @endif" data-menu-key="1aa6d4eb-6b73-48e8-897e-fd133e653692">
                                <a href="#">
                                    <i class="icon-newspaper"></i>
                                    <span>Judging Process</span>
                                </a>
                                <ul>
                                    @can('view-confirm-judging-submenu')
                                    <li class="@if(menu_link_is_active('exhibitor_judging.index') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitor_judging.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Confirm Judging
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-logs-menu')
                            <li class="navigation-item @if(menu_link_is_active('api_logs.index') || menu_link_is_active('audits.index')) active @endif" data-menu-key="d20fa981-b0bd-4279-b2ab-59ddcb47ecc7">
                                <a href="#">
                                    <i class="icon-stack"></i>
                                    <span>Logs</span>
                                </a>
                                <ul>
                                    @can('view-api-request-logs-submenu')
                                    <li class="@if(menu_link_is_active('api_logs.index') ) active @endif">
                                        <a href="{{ menu_link_url('api_logs.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Api Request Logs
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-user-logs-submenu')
                                    <li class="@if(menu_link_is_active('audits.index') ) active @endif">
                                        <a href="{{ menu_link_url('audits.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            User Logs
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-my-profile-menu')
                            <li class="navigation-item @if(menu_link_is_active('profiles.index')) active @endif" data-menu-key="9ede49ba-a01e-4818-a3a5-54bc4569f0d9">
                                <a href="#">
                                    <i class="icon-user"></i>
                                    <span>My Profile</span>
                                </a>
                                <ul>
                                    @can('view-manage-profile-submenu')
                                    <li class="@if(menu_link_is_active('profiles.index') ) active @endif">
                                        <a href="{{ menu_link_url('profiles.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Profile
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-off-fair-menu')
                            <li class="navigation-item @if(menu_link_is_active('off_fair_booking_schedule.index') || menu_link_is_active('space_size_costs.index') || menu_link_is_active('off-fair-activities.index') || menu_link_is_active('off-fair-space-booking.index') || menu_link_is_active('Off-Fair-Spaces.index') || menu_link_is_active('Off-Fair-Utilities.index') || menu_link_is_active('space_categories.index')) active @endif" data-menu-key="1d582c06-dc99-4b7f-8d0e-ce204e688668">
                                <a href="#">
                                    <i class="icon-home9"></i>
                                    <span>Off Fair</span>
                                </a>
                                <ul>
                                    @can('view-booking-schedules-submenu')
                                    <li class="@if(menu_link_is_active('off_fair_booking_schedule.index') ) active @endif">
                                        <a href="{{ menu_link_url('off_fair_booking_schedule.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Booking Schedules
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-category-costs-submenu')
                                    <li class="@if(menu_link_is_active('space_size_costs.index') ) active @endif">
                                        <a href="{{ menu_link_url('space_size_costs.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Category Costs
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-off-fair-activities-submenu')
                                    <li class="@if(menu_link_is_active('off-fair-activities.index') ) active @endif">
                                        <a href="{{ menu_link_url('off-fair-activities.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Off Fair Activities
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-off-fair-booking-submenu')
                                    <li class="@if(menu_link_is_active('off-fair-space-booking.index') ) active @endif">
                                        <a href="{{ menu_link_url('off-fair-space-booking.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Off Fair Booking
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-off-fair-spaces-submenu')
                                    <li class="@if(menu_link_is_active('Off-Fair-Spaces.index') ) active @endif">
                                        <a href="{{ menu_link_url('Off-Fair-Spaces.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Off Fair Spaces
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-off-fair-utilities-submenu')
                                    <li class="@if(menu_link_is_active('Off-Fair-Utilities.index') ) active @endif">
                                        <a href="{{ menu_link_url('Off-Fair-Utilities.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Off Fair Utilities
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-off-space-category-submenu')
                                    <li class="@if(menu_link_is_active('space_categories.index') ) active @endif">
                                        <a href="{{ menu_link_url('space_categories.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Off Space Category
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-printings-menu')
                            <li class="navigation-item @if(menu_link_is_active('print_back_page') || menu_link_is_active('prepare_badges.create') || menu_link_is_active('print_stickers.index')) active @endif" data-menu-key="50546bba-fbe1-4260-bd25-b39cceacd4ef">
                                <a href="#">
                                    <i class="icon-printer2"></i>
                                    <span>Printings</span>
                                </a>
                                <ul>
                                    @can('view-badges-backpage-submenu')
                                    <li class="@if(menu_link_is_active('print_back_page') ) active @endif">
                                        <a href="{{ menu_link_url('print_back_page') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Badges BackPage
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-print-badges-submenu')
                                    <li class="@if(menu_link_is_active('prepare_badges.create') ) active @endif">
                                        <a href="{{ menu_link_url('prepare_badges.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Print Badges
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-print-stickers-submenu')
                                    <li class="@if(menu_link_is_active('print_stickers.index') ) active @endif">
                                        <a href="{{ menu_link_url('print_stickers.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Print Stickers
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-reports-menu')
                            <li class="navigation-item @if(menu_link_is_active('collectionReport') || menu_link_is_active('exhibitors.index') || menu_link_is_active('invoice-reports.index') || menu_link_is_active('space-booking-report.index') || menu_link_is_active('sponsorship_report') || menu_link_is_active('tnblc_report') || menu_link_is_active('ground_visitors.index')) active @endif" data-menu-key="f2798e45-d2d3-4afa-8b08-6a2c1f319c7f">
                                <a href="#">
                                    <i class="icon-stats-dots"></i>
                                    <span>Reports</span>
                                </a>
                                <ul>
                                    @can('view-collections-reports-submenu')
                                    <li class="@if(menu_link_is_active('collectionReport') ) active @endif">
                                        <a href="{{ menu_link_url('collectionReport') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Collections Reports
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-exhibitors-reports-submenu')
                                    <li class="@if(menu_link_is_active('exhibitors.index') ) active @endif">
                                        <a href="{{ menu_link_url('exhibitors.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Exhibitors Reports
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-invoice-reports-submenu')
                                    <li class="@if(menu_link_is_active('invoice-reports.index') ) active @endif">
                                        <a href="{{ menu_link_url('invoice-reports.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Invoice Reports
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-space-booking-reports-submenu')
                                    <li class="@if(menu_link_is_active('space-booking-report.index') ) active @endif">
                                        <a href="{{ menu_link_url('space-booking-report.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Space Booking Reports
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-sponsorship-report-submenu')
                                    <li class="@if(menu_link_is_active('sponsorship_report') ) active @endif">
                                        <a href="{{ menu_link_url('sponsorship_report') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Sponsorship Report
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-tnb-competition-report-submenu')
                                    <li class="@if(menu_link_is_active('tnblc_report') ) active @endif">
                                        <a href="{{ menu_link_url('tnblc_report') }}">
                                            <i class="icon-arrow-right15"></i>
                                            TNB Competition Report
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-visitor-counter-submenu')
                                    <li class="@if(menu_link_is_active('ground_visitors.index') ) active @endif">
                                        <a href="{{ menu_link_url('ground_visitors.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Visitor Counter
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-sac-reports-menu')
                            <li class="navigation-item @if(menu_link_is_active('reports.applicants-by-group') || menu_link_is_active('reports.main-sub-exhibitors') || menu_link_is_active('reports.participating-countries') || menu_link_is_active('reports.regions-councils') || menu_link_is_active('reports.registered-spaces') || menu_link_is_active('reports.year-on-year')) active @endif" data-menu-key="11111111-1111-1111-1111-111111111111">
                                <a href="#">
                                    <i class="icon-stack2"></i>
                                    <span>SAC Reports</span>
                                </a>
                                <ul>
                                    @can('view-applicants-by-group-submenu')
                                    <li class="@if(menu_link_is_active('reports.applicants-by-group') ) active @endif">
                                        <a href="{{ menu_link_url('reports.applicants-by-group') }}">
                                            <i class="icon-arrow-left15"></i>
                                            Applicants by Group
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-main-sub-exhibitors-submenu')
                                    <li class="@if(menu_link_is_active('reports.main-sub-exhibitors') ) active @endif">
                                        <a href="{{ menu_link_url('reports.main-sub-exhibitors') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Main &amp; Sub-Exhibitors
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-participating-countries-submenu')
                                    <li class="@if(menu_link_is_active('reports.participating-countries') ) active @endif">
                                        <a href="{{ menu_link_url('reports.participating-countries') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Participating Countries
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-regions-councils-submenu')
                                    <li class="@if(menu_link_is_active('reports.regions-councils') ) active @endif">
                                        <a href="{{ menu_link_url('reports.regions-councils') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Regions &amp; Councils
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-registered-spaces-submenu')
                                    <li class="@if(menu_link_is_active('reports.registered-spaces') ) active @endif">
                                        <a href="{{ menu_link_url('reports.registered-spaces') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Registered Spaces
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-year-on-year-submenu')
                                    <li class="@if(menu_link_is_active('reports.year-on-year') ) active @endif">
                                        <a href="{{ menu_link_url('reports.year-on-year') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Year-on-Year
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-service-cost-management-menu')
                            <li class="navigation-item @if(menu_link_is_active('additional_services.index')) active @endif" data-menu-key="68045b5b-e6dd-44dd-b1c6-428dcbee8bb4">
                                <a href="#">
                                    <i class="icon-gear"></i>
                                    <span>Service Cost Management</span>
                                </a>
                                <ul>
                                    @can('view-initiate-or-review-or-verify-services-cost-submenu')
                                    <li class="@if(menu_link_is_active('additional_services.index') ) active @endif">
                                        <a href="{{ menu_link_url('additional_services.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Initiate or Review or Verify Services Cost
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-space-settings-menu')
                            <li class="navigation-item @if(menu_link_is_active('spaceCategories.create') || menu_link_is_active('boothCategories.index') || menu_link_is_active('pavilions.index') || menu_link_is_active('spaceCategories.index') || menu_link_is_active('streets.index')) active @endif" data-menu-key="eb847449-097a-460a-a1bc-360f50cd9ad2">
                                <a href="#">
                                    <i class="icon-gear"></i>
                                    <span>Space Settings</span>
                                </a>
                                <ul>
                                    @can('view-add-space-category-submenu')
                                    <li class="@if(menu_link_is_active('spaceCategories.create') ) active @endif">
                                        <a href="{{ menu_link_url('spaceCategories.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Add Space Category
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-boothcategories-list-submenu')
                                    <li class="@if(menu_link_is_active('boothCategories.index') ) active @endif">
                                        <a href="{{ menu_link_url('boothCategories.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            boothCategories List
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-manage-space-submenu')
                                    <li class="@if(menu_link_is_active('pavilions.index') ) active @endif">
                                        <a href="{{ menu_link_url('pavilions.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Space
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-space-category-list-submenu')
                                    <li class="@if(menu_link_is_active('spaceCategories.index') ) active @endif">
                                        <a href="{{ menu_link_url('spaceCategories.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Space Category List
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-street-management-submenu')
                                    <li class="@if(menu_link_is_active('streets.index') ) active @endif">
                                        <a href="{{ menu_link_url('streets.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Street Management
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-sponsorship-setting-menu')
                            <li class="navigation-item @if(menu_link_is_active('sponsorships.create') || menu_link_is_active('sponsorships.index') || menu_link_is_active('package_groups.index') || menu_link_is_active('sponsorship_benefits.index') || menu_link_is_active('recoginized_sponsors.index')) active @endif" data-menu-key="817ad04f-9554-4361-ae00-33660eaadbda">
                                <a href="#">
                                    <i class="icon-gear"></i>
                                    <span>Sponsorship Setting</span>
                                </a>
                                <ul>
                                    @can('view-create-package-submenu')
                                    <li class="@if(menu_link_is_active('sponsorships.create') ) active @endif">
                                        <a href="{{ menu_link_url('sponsorships.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Create Package
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-ditf-packages-submenu')
                                    <li class="@if(menu_link_is_active('sponsorships.index') ) active @endif">
                                        <a href="{{ menu_link_url('sponsorships.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            DITF Packages
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-package-groups-submenu')
                                    <li class="@if(menu_link_is_active('package_groups.index') ) active @endif">
                                        <a href="{{ menu_link_url('package_groups.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Package Groups
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-sponsor-benefits-submenu')
                                    <li class="@if(menu_link_is_active('sponsorship_benefits.index') ) active @endif">
                                        <a href="{{ menu_link_url('sponsorship_benefits.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Sponsor Benefits
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-sponsor-recogination-submenu')
                                    <li class="@if(menu_link_is_active('recoginized_sponsors.index') ) active @endif">
                                        <a href="{{ menu_link_url('recoginized_sponsors.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Sponsor Recogination
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-system-settings-menu')
                            <li class="navigation-item @if(menu_link_is_active('intergration_mapping.index') || menu_link_is_active('api_requests.index') || menu_link_is_active('bank_accounts.index') || menu_link_is_active('countries.index') || menu_link_is_active('default_settings.index') || menu_link_is_active('Exhibition-Events.index') || menu_link_is_active('event_programs.index') || menu_link_is_active('income_list.index') || menu_link_is_active('products.index') || menu_link_is_active('additional_services.index')) active @endif" data-menu-key="e7e8d64b-d4d1-4823-8653-e430a67a84fe">
                                <a href="#">
                                    <i class="icon-gear"></i>
                                    <span>System Settings</span>
                                </a>
                                <ul>
                                    @can('view-api-mapping-submenu')
                                    <li class="@if(menu_link_is_active('intergration_mapping.index') ) active @endif">
                                        <a href="{{ menu_link_url('intergration_mapping.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            API Mapping
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-api-requests-submenu')
                                    <li class="@if(menu_link_is_active('api_requests.index') ) active @endif">
                                        <a href="{{ menu_link_url('api_requests.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Api Requests
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-bank-accounts-submenu')
                                    <li class="@if(menu_link_is_active('bank_accounts.index') ) active @endif">
                                        <a href="{{ menu_link_url('bank_accounts.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Bank Accounts
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-country-setting-submenu')
                                    <li class="@if(menu_link_is_active('countries.index') ) active @endif">
                                        <a href="{{ menu_link_url('countries.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Country Setting
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-default-settings-submenu')
                                    <li class="@if(menu_link_is_active('default_settings.index') ) active @endif">
                                        <a href="{{ menu_link_url('default_settings.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Default Settings
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-event-management-submenu')
                                    <li class="@if(menu_link_is_active('Exhibition-Events.index') ) active @endif">
                                        <a href="{{ menu_link_url('Exhibition-Events.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Event Management
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-event-programs-submenu')
                                    <li class="@if(menu_link_is_active('event_programs.index') ) active @endif">
                                        <a href="{{ menu_link_url('event_programs.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Event Programs
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-income-setting-submenu')
                                    <li class="@if(menu_link_is_active('income_list.index') ) active @endif">
                                        <a href="{{ menu_link_url('income_list.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Income Setting
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-prdouct-list-submenu')
                                    <li class="@if(menu_link_is_active('products.index') ) active @endif">
                                        <a href="{{ menu_link_url('products.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Prdouct list
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-services-submenu')
                                    <li class="@if(menu_link_is_active('additional_services.index') ) active @endif">
                                        <a href="{{ menu_link_url('additional_services.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Services
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-users-management-menu')
                            <li class="navigation-item @if(menu_link_is_active('users.create') || menu_link_is_active('permissions.index') || menu_link_is_active('roles.index') || menu_link_is_active('users.index')) active @endif" data-menu-key="6d28cd01-9bfa-4109-8d23-2db519315921">
                                <a href="#">
                                    <i class="icon-users4"></i>
                                    <span>Users Management</span>
                                </a>
                                <ul>
                                    @can('view-register-user-submenu')
                                    <li class="@if(menu_link_is_active('users.create') ) active @endif">
                                        <a href="{{ menu_link_url('users.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Register User
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-role-permissions-submenu')
                                    <li class="@if(menu_link_is_active('permissions.index') ) active @endif">
                                        <a href="{{ menu_link_url('permissions.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Role Permissions
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-user-roles-submenu')
                                    <li class="@if(menu_link_is_active('roles.index') ) active @endif">
                                        <a href="{{ menu_link_url('roles.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            User Roles
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-users-list-submenu')
                                    <li class="@if(menu_link_is_active('users.index') ) active @endif">
                                        <a href="{{ menu_link_url('users.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Users List
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-virtual-exhibition-management-menu')
                            <li class="navigation-item @if(menu_link_is_active('virtual_pavilions.index')) active @endif" data-menu-key="aefcf710-231b-43b3-a16b-90f24aeb820a">
                                <a href="#">
                                    <i class="icon-earth"></i>
                                    <span>Virtual Exhibition Management</span>
                                </a>
                                <ul>
                                    @can('view-virtual-pavilions-submenu')
                                    <li class="@if(menu_link_is_active('virtual_pavilions.index') ) active @endif">
                                        <a href="{{ menu_link_url('virtual_pavilions.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Virtual Pavilions
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan
                            @endif

                            @if ((int) session('moduleNo') === 2)
                            @can('view-application-review-menu')
                            <li class="navigation-item @if(menu_link_is_active('review_applications.index')) active @endif" data-menu-key="8c5ccf8b-7347-49fd-8749-1861dfa259c1">
                                <a href="#">
                                    <i class="icon-file-eye"></i>
                                    <span>Application Review</span>
                                </a>
                                <ul>
                                    @can('view-application-list-submenu')
                                    <li class="@if(menu_link_is_active('review_applications.index') ) active @endif">
                                        <a href="{{ menu_link_url('review_applications.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Application List
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-epermit-settings-menu')
                            <li class="navigation-item @if(menu_link_is_active('event_types.index')) active @endif" data-menu-key="aaec14a8-397a-4d30-ab36-71560afd1bde">
                                <a href="#">
                                    <i class="icon-gear"></i>
                                    <span>ePermit Settings</span>
                                </a>
                                <ul>
                                    @can('view-promotion-eventtype-list-submenu')
                                    <li class="@if(menu_link_is_active('event_types.index') ) active @endif">
                                        <a href="{{ menu_link_url('event_types.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Promotion EventType List
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-permit-applications-menu')
                            <li class="navigation-item @if(menu_link_is_active('apply_permit.create') || menu_link_is_active('app_invoices.index') || menu_link_is_active('apply_permit.index')) active @endif" data-menu-key="36a72fc8-0013-44cc-8bd8-912cd24751de">
                                <a href="#">
                                    <i class="icon-newspaper"></i>
                                    <span>Permit Applications</span>
                                </a>
                                <ul>
                                    @can('view-apply-permit-submenu')
                                    <li class="@if(menu_link_is_active('apply_permit.create') ) active @endif">
                                        <a href="{{ menu_link_url('apply_permit.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Apply Permit
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-invoice-list-submenu')
                                    <li class="@if(menu_link_is_active('app_invoices.index') ) active @endif">
                                        <a href="{{ menu_link_url('app_invoices.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Invoice List
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-my-application-submenu')
                                    <li class="@if(menu_link_is_active('apply_permit.index') ) active @endif">
                                        <a href="{{ menu_link_url('apply_permit.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            My Application
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-permit-reports-menu')
                            <li class="navigation-item @if(menu_link_is_active('permit_reports')) active @endif" data-menu-key="99ca7020-d512-4601-ac37-cd8748e5eae2">
                                <a href="#">
                                    <i class="icon-stats-dots"></i>
                                    <span>Permit Reports</span>
                                </a>
                                <ul>
                                    @can('view-permit-reports-submenu')
                                    <li class="@if(menu_link_is_active('permit_reports') ) active @endif">
                                        <a href="{{ menu_link_url('permit_reports') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Permit Reports
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan

                            @can('view-trade-promotion-menu')
                            <li class="navigation-item @if(menu_link_is_active('event_participants.index') || menu_link_is_active('expo_dashboard') || menu_link_is_active('promotion_events.index')) active @endif" data-menu-key="8cc7e1ed-f20f-42b6-bea9-eef26eacb5ab">
                                <a href="#">
                                    <i class="icon-collaboration"></i>
                                    <span>Trade Promotion</span>
                                </a>
                                <ul>
                                    @can('view-event-participants-submenu')
                                    <li class="@if(menu_link_is_active('event_participants.index') ) active @endif">
                                        <a href="{{ menu_link_url('event_participants.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Event Participants
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-expo-2025-submenu')
                                    <li class="@if(menu_link_is_active('expo_dashboard') ) active @endif">
                                        <a href="{{ menu_link_url('expo_dashboard') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Expo 2025
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-promotion-events-submenu')
                                    <li class="@if(menu_link_is_active('promotion_events.index') ) active @endif">
                                        <a href="{{ menu_link_url('promotion_events.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Promotion Events
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan
                            @endif

                            @if ((int) session('moduleNo') === 3)
                            @can('view-etac-menu')
                            <li class="navigation-item @if(menu_link_is_active('agents.index') || menu_link_is_active('selling_locations.index') || menu_link_is_active('pos.index') || menu_link_is_active('gate_Collections.index') || menu_link_is_active('ticket_bookings.index') || menu_link_is_active('reconciliations.index') || menu_link_is_active('vip_packages_benefits.index') || menu_link_is_active('vip_ticket_packages.index') || menu_link_is_active('ticket_bookings.create')) active @endif" data-menu-key="a90ad5fa-6515-46b9-9fd8-53c183165606">
                                <a href="#">
                                    <i class="icon-ticket"></i>
                                    <span>eTAC</span>
                                </a>
                                <ul>
                                    @can('view-manage-agents-submenu')
                                    <li class="@if(menu_link_is_active('agents.index') ) active @endif">
                                        <a href="{{ menu_link_url('agents.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Agents
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-manage-location-submenu')
                                    <li class="@if(menu_link_is_active('selling_locations.index') ) active @endif">
                                        <a href="{{ menu_link_url('selling_locations.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Location
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-manage-pos-submenu')
                                    <li class="@if(menu_link_is_active('pos.index') ) active @endif">
                                        <a href="{{ menu_link_url('pos.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage POS
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-manage-transactions-submenu')
                                    <li class="@if(menu_link_is_active('gate_Collections.index') ) active @endif">
                                        <a href="{{ menu_link_url('gate_Collections.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Manage Transactions
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-online-tickets-submenu')
                                    <li class="@if(menu_link_is_active('ticket_bookings.index') ) active @endif">
                                        <a href="{{ menu_link_url('ticket_bookings.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Online Tickets
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-oticket-reconciliation-submenu')
                                    <li class="@if(menu_link_is_active('reconciliations.index') ) active @endif">
                                        <a href="{{ menu_link_url('reconciliations.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            OTicket Reconciliation
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-service-benefits-submenu')
                                    <li class="@if(menu_link_is_active('vip_packages_benefits.index') ) active @endif">
                                        <a href="{{ menu_link_url('vip_packages_benefits.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Service Benefits
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-service-list-submenu')
                                    <li class="@if(menu_link_is_active('vip_ticket_packages.index') ) active @endif">
                                        <a href="{{ menu_link_url('vip_ticket_packages.index') }}">
                                            <i class="icon-arrow-right15"></i>
                                            Service List
                                        </a>
                                    </li>
                                    @endcan
                                    @can('view-unconfirmed-requests-submenu')
                                    <li class="@if(menu_link_is_active('ticket_bookings.create') ) active @endif">
                                        <a href="{{ menu_link_url('ticket_bookings.create') }}">
                                            <i class="icon-arrow-right15"></i>
                                            UnConfirmed Requests
                                        </a>
                                    </li>
                                    @endcan
                                </ul>
                            </li>
                            @endcan
                            @endif

                        @else
                            {{-- MY ACCOUNT --}}
                            <li class="navigation-header"><span>My Account</span></li>
                            <li class="@if(request()->is('dashboard')) active @endif">
                                <a href="{{ route('dashboard') }}"><i class="icon-home4"></i> <span>My Dashboard</span></a>
                            </li>
                            <li class="@if(request()->is('profiles/*')) active @endif">
                                <a href="{{ url('/account/profiles') }}"><i class="icon-user"></i> <span>My Profile</span></a>
                            </li>
                            @if(Auth::check() && (int) Auth::user()->account_type === 2)
                            <li class="@if(request()->is('customerReg/mycompanies') || request()->is('customerReg/company_profile/*')) active @endif">
                                <a href="{{ url('/customerReg/mycompanies') }}"><i class="icon-office"></i> <span>My Company</span></a>
                            </li>
                            @endif

                            {{-- SPACE BOOKING --}}
                            <li class="navigation-header"><span>Space Booking</span></li>
                            @if(Auth::check() && (int) Auth::user()->account_type === 2)
                            <li class="@if(request()->is('spaceManagement/booths') || request()->is('spaceManagement/booths/*')) active @endif">
                                <a href="{{ url('/exhibition_space_booking') }}"><i class="icon-cart-add"></i> <span>Browse & Book Booth</span></a>
                            </li>
                            @endif
                            <li class="@if(request()->is('my-bookings')) active @endif">
                                <a href="{{ url('/my-bookings') }}"><i class="icon-list"></i> <span>My Bookings</span></a>
                            </li>
                            <li class="@if(request()->is('my-pavilions')) active @endif">
                                <a href="{{ url('/my-pavilions') }}"><i class="icon-office"></i> <span>My Pavilions</span></a>
                            </li>

                            {{-- SERVICES --}}
                            <li class="navigation-header"><span>Services</span></li>
                            <li class="@if(request()->is('spaceAllocation/book-services') || request()->is('spaceAllocation/book-services/*')) active @endif">
                                <a href="{{ url('/spaceAllocation/book-services') }}"><i class="icon-cogs"></i> <span>Order Services</span></a>
                            </li>
                            <li class="@if(request()->is('my-services')) active @endif">
                                <a href="{{ url('/my-services') }}"><i class="icon-file-text2"></i> <span>My Orders</span></a>
                            </li>

                            {{-- PAYMENTS --}}
                            <li class="navigation-header"><span>Payments</span></li>
                            <li class="@if(request()->is('my-invoices')) active @endif">
                                <a href="{{ url('/my-invoices') }}"><i class="icon-file-text2"></i> <span>My Invoices</span></a>
                            </li>
                            <li class="@if(request()->is('accountingManagement/invoice_with_balance')) active @endif">
                                <a href="{{ url('/accountingManagement/invoice_with_balance') }}"><i class="icon-warning2"></i> <span>Outstanding Balance</span></a>
                            </li>
                            <li class="@if(request()->is('accountingManagement/payments')) active @endif">
                                <a href="{{ url('/accountingManagement/payments') }}"><i class="icon-coin-dollar"></i> <span>Payment History</span></a>
                            </li>

                            {{-- EXHIBITOR INFO --}}
                            <li class="navigation-header"><span>Exhibitor Info</span></li>
                            <li class="@if(request()->is('exhibited_products') || request()->is('exhibited_products/*')) active @endif">
                                <a href="{{ url('/exhibited_products') }}"><i class="icon-box"></i> <span>My Products</span></a>
                            </li>
                            <li class="@if(request()->is('my-contract') || request()->is('contract-signing')) active @endif">
                                <a href="{{ url('/my-contract') }}"><i class="icon-file-text2"></i> <span>My Contracts</span></a>
                            </li>
                            <li class="@if(request()->is('my-badges')) active @endif">
                                <a href="{{ url('/my-badges') }}"><i class="icon-vcard"></i> <span>My Badges</span></a>
                            </li>
                            <li class="@if(request()->is('my-stickers')) active @endif">
                                <a href="{{ url('/my-stickers') }}"><i class="icon-sticker"></i> <span>My Stickers</span></a>
                            </li>

                            {{-- B2B NETWORKING --}}
                            <li class="navigation-header"><span>B2B Networking</span></li>
                            <li class="@if(request()->is('exhibitor/b2b') && !request()->is('exhibitor/b2b/*')) active @endif">
                                <a href="{{ url('/exhibitor/b2b') }}"><i class="icon-users2"></i> <span>B2B Dashboard</span></a>
                            </li>
                            <li class="@if(request()->is('exhibitor/b2b/matches')) active @endif">
                                <a href="{{ url('/exhibitor/b2b/matches') }}"><i class="icon-git-compare"></i> <span>My Matches</span></a>
                            </li>
                            <li class="@if(request()->is('exhibitor/b2b/meetings') || request()->is('exhibitor/b2b/meetings/*')) active @endif">
                                <a href="{{ url('/exhibitor/b2b/meetings') }}"><i class="icon-calendar"></i> <span>My Meetings</span></a>
                            </li>
                            <li class="@if(request()->is('exhibitor/b2b/notifications')) active @endif">
                                <a href="{{ url('/exhibitor/b2b/notifications') }}"><i class="icon-bell2"></i> <span>Notifications</span></a>
                            </li>

                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endauth
