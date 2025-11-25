<link rel="stylesheet" href={{ asset('HomePageAssets/css/vendor.css') }}>
<link rel="stylesheet" type="text/css" href="{{ asset('HomePageAssets/style.css') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,900;1,900&family=Source+Sans+Pro:wght@400;600;700;900&display=swap"
    rel="stylesheet">
    <x-header></x-header>
<section id="featured-products" class="product-store">
    <div class="container-md">
        <div class="display-header d-flex align-items-center justify-content-between">
            <h2 class="section-title text-uppercase">All Products</h2>
        </div>
        <div class="product-content padding-small">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5">
                @foreach ($products as $product)
                    <div class="col mb-4">
                        <div class="product-card position-relative">
                            <div class="card-img">
                                <img src={{ asset('uploads/product/' . $product->product_image) }} alt="product-item"
                                    class="product-image img-fluid">
                                <div class="cart-concern position-absolute d-flex justify-content-center">
                                    <div class="cart-button d-flex gap-2 justify-content-center align-items-center">
                                        <button type="button" class="btn btn-light" data-bs-toggle="modal"
                                            data-bs-target="#modallong">
                                            <svg class="shopping-carriage">
                                                <use xlink:href="#shopping-carriage"></use>
                                            </svg>
                                        </button>
                                        <button type="button" data-name="{{ $product->product_name }}"
                                            data-price="{{ $product->product_price}}"
                                            data-category="{{ $product->product_category}}"
                                            data-desc="{{ $product->product_desc }}"
                                            data-image="{{ asset('uploads/product/' . $product->product_image) }}"
                                            data-id="{{ $product->Product_id }}"
                                            data-imageproduct="{{ $product->product_image }}"
                                            class="btn btn-light viewProduct" data-bs-target="#modaltoggle"
                                            data-bs-toggle="modal">
                                            <svg class="quick-view">
                                                <use xlink:href="#quick-view"></use>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <!-- cart-concern -->
                            </div>
                            <div class="card-detail d-flex justify-content-between align-items-center mt-3">
                                <h3 class="card-title fs-6 fw-normal m-0">
                                    <a href="index.html">{{ $product->product_name }}</a>
                                </h3>
                                <span class="card-price fw-bold">Rs. {{ $product->product_price }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>