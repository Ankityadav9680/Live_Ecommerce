@extends('layouts.app')
@section('content')

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Shop Detail</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Pages</a></li>
        <li class="breadcrumb-item active text-white">Shop Detail</li>
    </ol>
</div>
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-8 col-xl-9">
                
                @foreach ($cart_prods as $cart)
                <div class="row g-4 mb-5">
                    <div class="col-lg-6">
                        <div class="border rounded">
                            <a href="#">
                                {{-- Database se image lane ke liye --}}
                                <img src="{{ asset('uploads/products/' . $cart->product->image) }}" class="img-fluid rounded" alt="{{ $cart->product_name }}">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <form action="">
                            <h4 class="fw-bold mb-3">{{ $cart->product->title }}</h4>
                            <p class="mb-3">Category: {{ $cart->product->title }}</p>
                            <h5 class="fw-bold mb-3"> $ {{ $cart->product->discount_price }}</h5>
                            <div class="d-flex mb-4">
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <p class="mb-4">{{ $cart->short_desc }}</p>
                            <p class="mb-4">Susp endisse ultricies nisi vel quam suscipit. Sabertooth peacock flounder; chain pickerel hatchetfish, pencilfish snailfish</p>

                            <div class="input-group quantity mb-5" style="width: 100px;">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-minus rounded-circle bg-light border">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </div>
                                <input type="text" class="form-control form-control-sm text-center border-0" value="{{ $cart->quantity ?? 1 }}">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-plus rounded-circle bg-light border">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <a href="#" class="btn border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart</a>
                        </form>
                    </div>
                    
                    <div class="col-lg-12">
                        <nav>
                            <div class="nav nav-tabs mb-3">
                                <button class="nav-link active border-white border-bottom-0" type="button" role="tab"
                                    id="nav-about-tab" data-bs-toggle="tab" data-bs-target="#nav-about"
                                    aria-controls="nav-about" aria-selected="true">Description</button>
                                <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                    id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                    aria-controls="nav-mission" aria-selected="false">Reviews</button>
                            </div>
                        </nav>
                        
                        <div class="tab-content mb-5">
                            <div class="tab-pane active" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
                                <p>{{ $cart->description }}</p>
                                <div class="px-2">
                                    <div class="row g-4">
                                        <div class="col-6">
                                            <div class="row text-center align-items-center justify-content-center py-2">
                                                <div class="col-6">
                                                    <p class="mb-0">Country of Origin</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="mb-0">Agro Farm</p>
                                                </div>
                                            </div>
                                            <div class="row bg-light text-center align-items-center justify-content-center py-2">
                                                <div class="col-6">
                                                    <p class="mb-0">Quality</p>
                                                </div>
                                                <div class="col-6">
                                                    <p class="mb-0">Organic</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                <div class="d-flex">
                                    <img src="{{ asset('img/avatar.jpg') }}" class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;" alt="">
                                    <div class="">
                                        <p class="mb-2" style="font-size: 14px;">April 12, 2024</p>
                                        <div class="d-flex justify-content-between">
                                            <h5>Jason Smith</h5>
                                            <div class="d-flex mb-3">
                                                <i class="fa fa-star text-secondary"></i>
                                                <i class="fa fa-star text-secondary"></i>
                                                <i class="fa fa-star text-secondary"></i>
                                                <i class="fa fa-star text-secondary"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                        </div>
                                        <p>Good product quality and fast delivery!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <h4 class="mb-5 fw-bold">Leave a Reply</h4>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="border-bottom rounded">
                            <input type="text" class="form-control border-0 me-4" placeholder="Your Name *">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="border-bottom rounded">
                            <input type="email" class="form-control border-0" placeholder="Your Email *">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="border-bottom rounded my-4">
                            <textarea name="" id="" class="form-control border-0" cols="30" rows="8" placeholder="Your Review *" spellcheck="false"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="d-flex justify-content-between py-3 mb-5">
                            <div class="d-flex align-items-center">
                                <p class="mb-0 me-3">Please rate:</p>
                                <div class="d-flex align-items-center" style="font-size: 12px;">
                                    <i class="fa fa-star text-muted"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                            <a href="#" class="btn border border-secondary text-primary rounded-pill px-4 py-3"> Post Comment</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-xl-3">
                <div class="row g-4 fruite">
                    <div class="col-lg-12">
                        <div class="input-group w-100 mx-auto d-flex mb-4">
                            <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                        </div>
                        <div class="mb-4">
                            <h4>Categories</h4>
                            <ul class="list-unstyled fruite-categorie">
                                <li>
                                    <div class="d-flex justify-content-between fruite-name">
                                        <a href="#"><i class="fas fa-apple-alt me-2"></i>Electronics</a>
                                        <span>(3)</span>
                                    </div>
                                    <div class="d-flex justify-content-between fruite-name">
                                        <a href="#"><i class="fas fa-apple-alt me-2"></i>Clothing</a>
                                        <span>(3)</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    @foreach ($cart_prods as $cart)

<div class="col-lg-12">
    <h4 class="mb-4">Featured products</h4>

    <div class="d-flex align-items-center justify-content-start mb-3">
        <div class="rounded" style="width: 100px; height: 100px;">
            <img 
                src="{{ asset('uploads/products/' . $cart->product->image) }}" 
                class="img-fluid rounded" 
                alt="{{ $cart->product->name }}"
            >
        </div>

        <div style="margin-left: 36px;">
            <h6 class="mb-2">{{ $cart->product->name }}</h6>

            <div class="d-flex mb-2">
                @for ($i = 0; $i < 5; $i++)
                    <i class="fa fa-star {{ $i < ($cart->product->rating ?? 0) ? 'text-secondary' : '' }}"></i>
                @endfor
            </div>

            <div class="d-flex mb-2">
                <h5 class="fw-bold me-2">
                    ${{ number_format($cart->product->price, 2) }}
                </h5>
            </div>
        </div>
    </div>
</div>

@endforeach
</div>
</div>
</div>

        <h1 class="fw-bold mb-0">Related products</h1>
        <div class="vesitable">
    <div class="owl-carousel vegetable-carousel justify-content-center">
        
        @foreach ($products as $product)
        <div class="border border-primary rounded position-relative vesitable-item">
            <div class="vesitable-img">
                <img src="{{ asset('uploads/products/' . $product->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $product->title }}">
            </div>
            
            <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;">
                {{ $product->category->name ?? 'Organic' }}
            </div>

            <div class="p-4 pb-0 rounded-bottom">
                <h4>{{ $product->title }}</h4>
                
                <p>{{ Str::limit($product->description, 60) }}</p>

                <div class="d-flex justify-content-between flex-lg-wrap">
                    <p class="text-dark fs-5 fw-bold">{{ $product->price }} $ / kg</p>
                    
                    <a href="#" class="btn border border-secondary rounded-pill px-3 py-1 mb-4 text-primary">
                        <i class="fa fa-shopping-bag me-2 text-primary"></i> 
                        Add to cart
                    </a>
                </div>
            </div>
        </div>
        @endforeach

    </div>
</div>
</div>
</div>
@endsection