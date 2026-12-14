<aside class="left-sidebar">
    <style>
        @media (max-width: 767.98px) {
            .acc_support_btn{
                padding: 10px 60px !important;
            }
        }
    </style>
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            @if(Auth::user()->role->name == "admin")
            <div class="mt-5 mx-3 hide-menu">
                @php
                    $maintenance = \Illuminate\Support\Facades\DB::table('app_settings')->where('key', 'maintenance_mode')->value('value') === '1';
                @endphp
                <a href="{{ url('maintenance-mode') }}" class="btn btn-danger acc_support_btn">
                    @if($maintenance)
                        Bring Application Online
                    @else
                        Take Application Offline
                    @endif
                </a>
            </div>
            @endif
            <ul id="sidebarnav">
                @if(Auth::user()->role->name == "user")
                <li>
                    <div class="mx-3">
                        <button onclick="window.location.href='{{ url("list-item") }}'" class="btn btn-primary-outline btn-bg-white"><span class="hide-menu">Add Item</span>&nbsp;+</button>
                    </div>
                </li>
                @endif

                <li>
                    <a class="waves-effect waves-dark" href="{{ url('/') }}" aria-expanded="false">
                        <i class="icon-home"></i>
                        <span class="hide-menu">Home</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('shop') }}" aria-expanded="false">
                        <i class="icon-grid"></i>
                        <span class="hide-menu">Shop Now</span>
                    </a>
                </li>
                @if(Auth::user()->role->name == "admin")
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/withdrawals') }}" aria-expanded="false">
                        <i class="ti-control-eject"></i>
                        <span class="hide-menu">Withdrawals</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/brands') }}" aria-expanded="false">
                        <i class="icon-globe"></i>
                        <span class="hide-menu">Brands</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/categories') }}" aria-expanded="false">
                        <i class="icon-list"></i>
                        <span class="hide-menu">Categories</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/dealers') }}" aria-expanded="false">
                        <i class="icon-people"></i>
                        <span class="hide-menu">Dealers</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/vendors') }}" aria-expanded="false">
                        <i class="icon-people"></i>
                        <span class="hide-menu">Vendors</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/products') }}" aria-expanded="false">
                        <i class="icon-list"></i>
                        <span class="hide-menu">Products</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/disputes') }}" aria-expanded="false">
                        <i class="icon-list"></i>
                        <span class="hide-menu">Disputes</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/users') }}" aria-expanded="false">
                        <i class="icon-list"></i>
                        <span class="hide-menu">Users</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/legal-docs') }}" aria-expanded="false">
                        <i class="icon-list"></i>
                        <span class="hide-menu">Legal Docs</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('admin/faqs') }}" aria-expanded="false">
                        <i class="icon-list"></i>
                        <span class="hide-menu">FAQ Settings</span>
                    </a>
                </li>
                
                @else
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('wishlist') }}" aria-expanded="false">
                        <i class="icon-star"></i>
                        <span class="hide-menu">Wishlist</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('dashboard') }}" aria-expanded="false">
                        <i class="icon-speedometer"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('my-armoury') }}" aria-expanded="false">
                        <i class="icons-Shop"></i>
                        <span class="hide-menu">My Armoury</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('my-orders') }}" aria-expanded="false">
                        <i class="icon-basket"></i>
                        <span class="hide-menu">My Orders</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('my-purchases') }}" aria-expanded="false">
                        <i class="icon-basket-loaded"></i>
                        <span class="hide-menu">My Purchases</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('my-vault') }}" aria-expanded="false">
                        <i class="ti-widget"></i>
                        <span class="hide-menu">My Vault</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('my-promo-codes') }}" aria-expanded="false">
                        <i class="ti-ticket"></i>
                        <span class="hide-menu">Promo Codes</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('messages') }}" aria-expanded="false">
                        <i class="ti-email"></i>
                        <span class="hide-menu">Messages</span>
                    </a>
                </li>
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('profile') }}" aria-expanded="false">
                        <i class="ti-settings"></i>
                        <span class="hide-menu">Settings</span>
                    </a>
                </li>
                @endif
                <li>
                    <a class="waves-effect waves-dark" href="{{ url('auth/logout') }}" aria-expanded="false">
                        <i class="icon-logout"></i>
                        <span class="hide-menu">Log Out</span>
                    </a>
                </li>
            </ul>
            <div class="mt-5 mx-3 hide-menu">
                <a href="{{ url('support') }}" class="btn btn-primary-outline acc_support_btn">Support</a>
            </div>
            <div class="mt-3 text-center hide-menu ms-3 ms-md-0">
                <div class="mb-2 text-center">
                    <a class="text-white y-hover" href="{{ url('support') }}">FAQ</a>
                </div>
                <a class="text-white y-hover" href="{{ url('how-it-works') }}">How Armoury Broker<br />Works</a>
            </div>
            <div class="hide-menu">
                <div class="mt-3 mx-3 d-sm-flex d-flex justify-content-around">
                    <a href="https://www.facebook.com/profile.php?id=61577687066727" target="_blank" class="btn btn-sqr"><i class="fab fa-facebook-f"></i>&nbsp;</a>
                    <a href="https://www.instagram.com/armourybroker/" target="_blank" class="btn btn-sqr"><i class=" fab fa-instagram"></i></a>
                    <a href="https://www.whatsapp.com/channel/0029VbAeBVdGU3BG6pu2kS3C" target="_blank" class="btn btn-sqr"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </nav>
    </div>
</aside>