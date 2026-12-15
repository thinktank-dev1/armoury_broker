<div>
    <div class="section py-5" wire:ignore.self>
        <div class="container">
            <div class="row align-items-center mb-4">
                <div class="col-md-12 d-flex">
                    @if(url()->current() != URL::previous())
                    <a class="text-dark-blue" href="{{ URL::previous() }}" wire:ignore>
                        <i class="fas fa-chevron-left"></i> &nbsp;&nbsp;Back
                    </a>
                    @endif
                    <div class="ms-auto d-flex gap-3">
                        <livewire:landing.partials.report-block :vendor_id="$product->vendor->id" />
                        @if(!Auth::guest())
                        <a href="#" wire:click.prevent="addToWishList({{ $product->id }})">
                            @if(Auth::user()->whilist_item($product->id))
                            <i class="fas fa-star"></i>
                            @else
                            <i class="far fa-star"></i>
                            @endif
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-4 mb-4 mb-md-0">
                    @if($product->images->count() > 0)
                    <div class="product-image">
                        <div class="product_img_box">
                            <img id="product_img" src="{{ asset('storage/'.$product->images->first()->image_url) }}" alt="product_img1">
                            <a href="#" class="product_img_zoom" title="Zoom">
                                <span class="linearicons-zoom-in"></span>
                            </a>
                        </div>
                        <div id="pr_item_gallery" class="product_gallery_item slick_slider slick-initialized slick-slider" data-slides-to-show="4" data-slides-to-scroll="1" data-infinite="false">
                            <div class="slick-list draggable">
                                <div class="slick-track" style="opacity: 1; width: 556px; transform: translate3d(0px, 0px, 0px);">
                                    @foreach($product->images AS $image)
                                    <div class="item slick-slide slick-active" data-slick-index="{{ $loop->index }}" aria-hidden="false" style="width: 129px;" tabindex="0">
                                        <a href="#" class="product_gallery_item" data-image="{{ asset('storage/'.$image->image_url) }}" data-zoom-image="{{ asset('storage/'.$image->image_url) }}" tabindex="0">
                                            <img src="{{ asset('storage/'.$image->image_url) }}" alt="product_small_img_{{ $loop->index }}">
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                <div class="col-lg-8 col-md-8">
                    <div class="pr_detail">
                        <div class="product_description">
                            <h4 class="product_title text-dark-blue">{{ ucwords($product->item_name) }}</h4>
                            <div class="product_price d-flex mb-2">
                                @if($offer_price)
                                <div class="">
                                    <span class="price"><s>R {{ number_format($product->item_price, 2) }}</s></span><br />
                                    <span class="price">R {{ number_format($offer_price->amount,2) }}</span> (Accepted Offer)
                                </div>    
                                @else
                                <span class="price">R {{ number_format($product->item_price, 2) }}</span>
                                @endif
                                @if($tag)
                                <span class="ms-auto">
                                    <span class="pr_flash2 @if($tag == 'Sold') bg-warning @elseif($tag == 'Wanted') bg-dark text-white @endif">{{ $tag }}</span>
                                </span>
                                @endif
                            </div>
                            @if($tag != "Sold")
                            <div class="cart-product-quantity">
                                <div class="qty">
                                    <input type="button" value="-" class="sub" wire:click.prevent="changeQyty('red')">
                                    <input type="text" name="quantity" id="quantity" title="Qty" class="qty_val" size="4" max="{{ $qty }}" wire:model.live="quantity">
                                    <input type="button" value="+" class="add" wire:click.prevent="changeQyty('inc')">
                                </div>
                            </div>
                            @endif
                            <div class="pr_desc">
                                <p class="text-dark-blue">Available Quantity: @if($tag == "Sold") Sold @else {{ $vailable_qty }} @endif</p>
                                <p class="text-dark-blue">{{ $product->item_description }}</p>
                                
                            </div>
                            <div class="d-flex gap-5 mt-3">
                                <div class="text-dark-blue">
                                    <i class="fas fa-star"></i> {{ $product->wishlists->count() }}
                                </div>
                                <div class="text-dark-blue">
                                    <i class="icon-location-pin"></i> {{ $product->vendor->city }}
                                </div>
                            </div>
                            @if($product->listing_type == "sale")
                                @if($availability)
                                <div class="row mt-3">
                                    <div class="@if($product->allow_offers) col-md-6 @else col-md-12 @endif d-grid mb-2">
                                        <a href="#" class="btn btn-secondary" wire:click.prevent="addToCart" wire:loading.remove>Buy</a>
                                    </div>
                                    @if($product->allow_offers)
                                    <div class="col-md-6 d-grid mb-2">
                                        <a href="#" class="btn btn-primary-outline" wire:click.prevent="showOfferModal">Make An Offer</a>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            @else
                                <div class="row mt-3">
                                    <div class="col-md-12 d-grid">
                                        <a href="#" class="bnt btn-primary" wire:click.prevent="contactBuyer">Contact Buyer</a>
                                    </div>
                                </div>
                            @endif
                            <div class="m-0 p-0">
                                <a href="{{ url('shop?category='.$product->category->slug) }}">
                                    <span class="badge badge-outine-dark-blue mt-1">{{ $product->category->category_name }}</span>
                                </a>
                                @if($product->subCategory)
                                <a href="{{ url('shop?sub-category='.$product->subCategory->slug) }}">
                                    <span class="badge badge-outine-dark-blue mt-1">{{ $product->subCategory->sub_category_name }}</span>
                                </a>
                                @endif
                                @if($product->sub_sub)
                                <a href="{{ url('shop?sub-sub-category='.$product->sub_sub->slug) }}">
                                    <span class="badge badge-outine-dark-blue mt-1">{{ $product->sub_sub->sub_category_name }}</span>
                                </a>
                                @endif
                            </div>
                            <div class="m-0 p-0">
                                @if($product->condition)
                                <span class="badge badge-outine-dark-blue mt-1">{{ $product->condition }}</span>
                                @endif
                                @if($product->brand)
                                <a href="{{ url('shop?brand='.$product->brand->slug) }}">
                                    <span class="badge badge-outine-dark-blue mt-1">Brand: {{ $product->brand->brand_name }}</span>
                                </a>
                                @endif
                            </div>
                            <div class="mt-4 bg-grey text-dark-blue px-3 py-2">
                                <small><b>Platform</b> and <b>Delivery</b> fees are applied to all purchases. <a href="#" data-bs-toggle="modal" data-bs-target="#learn-modal"><b>Learn More</b></a></small>
                            </div>
                            <div class="row mt-4 px-3">
                                @if($product->vendor->avatar)
                                <div class="col-4 col-md-2">
                                    <img class="img-circle-sm img-fluid" src="{{ asset('storage/'.$product->vendor->avatar) }}">
                                </div>
                                @else
                                <div class="col-4 col-md-2">
                                    <img class="img-circle-sm img-fluid" src="{{ asset('img/no-image.webp') }}">
                                </div>
                                @endif
                                <div class="col-8 col-md-10 mt-2">
                                    <div class="">
                                        <b class="text-dark-blue">{{ $product->vendor->name }}</b>
                                    </div>
                                    <div class="d-flex gap-5">
                                        <div class="text-dark-blue">
                                            <b>{{ $product->vendor->likes->count() }}</b> Likes
                                        </div>
                                        <div class="text-dark-blue">
                                            <b>{{ $product->vendor->sold() }}</b> Items Sold
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <livewire:landing.partials.share-block :vendor_id="$product->vendor->id" :product_id="$product->id" type="product-detail" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-md-12 mt-4 mb-2">
                    <h2 class="page-title">You may also like:</h2>
                </div>
                <div class="row product_list">
                    @foreach($may_likes AS $lk)
                        <livewire:landing.shop.partials.product-list-item wire:key="{{ $lk->id.now() }}" :id="$lk->id" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="offer-modal" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <h5 class="modal-title text-white">MAKE AN OFFER</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($errors->any())
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        </div>
                    </div>
                    @endif
                    <p>Offers are limited to 20% below the listed price</p>
                    <form wire:submit.prevent="saveOffer">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Your Offer <span class="text-muted">(R{{ number_format($min_offer,2) }} - R{{ number_format($product->item_price,2) }})</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="offer-addon">R</span>
                                        <input type="number" class="form-control" placeholder="Your offer" aria-label="Your offer" aria-describedby="offer-addon" wire:model.defer="offer_amount">
                                    </div>
                                </div>
                                <small>The seller has 48 hours to accept, decline or counter.</small>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click.prevent="saveOffer">Send offer</button>
                    <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="learn-modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <h5 class="modal-title text-white">FEES</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <b>PLATFORM FEES</b><br />
                    <p>Armoury Broker charges a platform fee to the buyer for facilitating transactions through our secure marketplace. This fee is calculated as the greater of R25 or 6.5% of the transaction value (including item price and any applicable courier charges) and is payable by the buyer at the time of purchase unless the seller has chosen to split or absorb this fee.</p>
                    <b>DELIVERY FEES</b><br />
                    <p>Delivery Fees are Included in the total purchase price based on the selection(s) made by the seller during item listing and the buyer at the purchasing stage.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" tabindex="-1" id="login-alert-modal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-blue">
                    <h5 class="modal-title text-white">LOGIN / REGISTER</h5>
                    <button type="button" class="btn-close text-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-3">
                        <p>Please login or register to proceed.</p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 d-grid">
                            <a href="#" class="btn btn-secondary" wire:click.prevent="redirectToLogin('login')">Login</a>
                        </div>
                        <div class="col-md-6 d-grid">
                            <a href="#" class="btn btn-secondary" wire:click.prevent="redirectToLogin('register')">Register</a>
                        </div>
                    </div>
                </div>
                {{--
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary-outline" data-bs-dismiss="modal">Close</button>
                </div>
                --}}
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('show-login-alert', () => {
                $('#login-alert-modal').modal('show');
            });
            @this.on('close-modal', () => {
                $('.modal').modal('hide');
            });
            @this.on('offer-above-price', () => {
                $.notify("Offer amount is above price. Please use the buy button!", "error");
            });
            @this.on('added-to-cart', () => {
                $.notify("Product added to cart successfully!", "success");
            });
            @this.on('show-offer-modal', () => {
                $('#offer-modal').modal('show');
            });
            @this.on('offer-saved', () => {
                $('.modal').modal('hide');
                $.notify("Offer has been sent to vendor!", "success");
            });
            @this.on('quantity-error', () => {
                $.notify("Please enter quantity equal or below available quantity!", "success");
            });
            $('.minus').on('click', function(){
                setQtyVal();
            });
            $('.plus').on('click', function(){
                setQtyVal();
            });
            function setQtyVal(){
                var qty = parseInt($('#quantity').val());
                console.log(qty)
                @this.set('quantity', qty);
            }
        });
    </script>
    @endpush
</div>
