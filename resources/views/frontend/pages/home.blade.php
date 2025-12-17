  @extends('frontend.master')
  @section('content')
      <style>
          body {
              padding-top: 0 !important;
              margin-top: 0 !important;
          }
      </style>

      <section class="categories extra-padding">
          <div class="container-fluid">
              <div class="row">
                  <div class="col-12">
                      <!-- Combined Box -->
                      <div class="d-flex flex-column flex-lg-row align-items-stretch position-relative"
                          style="border: 1px solid #ddd; border-radius: 10px; background: #fff;">

                          <!-- Left Category Sidebar -->
                          <div class="category-sidebar position-relative d-none d-lg-block"
                              style="width: 300px; background: #fafafa; border-right: 1px solid #ddd; max-height: 500px; overflow-y: auto; z-index: 10;">
                              <div class="category-sidebar position-relative"
                                  style="width: 300px; background: #fafafa; border-right: 1px solid #ddd; max-height: 500px; overflow-y: auto; z-index: 10;">
                                  <div class="p-3">
                                      <h5 style="font-weight:600; font-size:16px; margin-bottom:10px;">Categories</h5>
                                      <nav style="display:flex; flex-direction:column; gap:6px;">
                                          @foreach ($allCategories->take(14) as $categoryItem)
                                              <div class="nav-category position-relative">
                                                  <a href="{{ route('shop', $categoryItem->slug) }}"
                                                      class="d-flex justify-content-between align-items-center category-link"
                                                      style="text-decoration:none; color:#333; font-size:15px; padding:6px 8px; border-radius:4px;">
                                                      {{ $categoryItem->name }}
                                                  </a>

                                                  @if ($categoryItem->subcategories->count())
                                                      <!-- Hidden subcategory list -->
                                                      <div class="hover-submenu">
                                                          @foreach ($categoryItem->subcategories as $sub)
                                                              <a href="{{ url('subcategory/' . $sub->slug) }}">
                                                                  {{ $sub->name }}
                                                              </a>
                                                          @endforeach
                                                      </div>
                                                  @endif
                                              </div>
                                          @endforeach
                                      </nav>
                                  </div>
                              </div>
                          </div>

                          <!-- Right Slider -->
                          <div class="flex-grow-1 position-relative" style="z-index:1;">
                              <div id="cameraCarousel" class="carousel slide carousel-fade " data-bs-ride="carousel">
                                  <div class="carousel-inner">
                                      <div class="carousel-item active">
                                          <img src="{{ asset('/public/frontend/img/cover4.jpg') }}" alt="Camera">
                                      </div>
                                      <div class="carousel-item">
                                          <img src="{{ asset('/public/frontend/img/cover3.jpg') }}" alt="Camera">
                                      </div>
                                      <div class="carousel-item">
                                          <img src="{{ asset('/public/frontend/img/cover5.jpg') }}" alt="Camera">
                                      </div>

                                  </div>
                                  <!-- Controls -->
                                  {{-- <button class="carousel-control-prev" type="button" data-bs-target="#cameraCarousel"
                                      data-bs-slide="prev">
                                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                      <span class="visually-hidden">Previous</span>
                                  </button>
                                  <button class="carousel-control-next" type="button" data-bs-target="#cameraCarousel"
                                      data-bs-slide="next">
                                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                      <span class="visually-hidden">Next</span>
                                  </button> --}}
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </section>

      <style>
          /* Sidebar hover and scrollbar styling */
          .category-sidebar a:hover {
              background: #f2f2f2;
          }

          .category-sidebar::-webkit-scrollbar {
              width: 6px;
          }

          .category-sidebar::-webkit-scrollbar-thumb {
              background: #ccc;
              border-radius: 4px;
          }

          /* Parent container allows overlay */
          .categories .d-flex {
              overflow: visible !important;
              position: relative;
          }

          /* Category link box — smaller height and padding */
          .category-link {
              font-size: 14px !important;
              padding: 5px 8px !important;
              border-radius: 4px;
          }

          /* Subcategory box styling */
          .hover-submenu {
              display: none;
              position: absolute;
              top: 0;
              left: calc(100% - 2px);
              /* aligns exactly with sidebar edge */
              width: 250px;
              background: #fff;
              border: 1px solid #9c9a9aff;
              border-radius: 8px;
              padding: 12px 15px;
              box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
              z-index: 99999;
              max-height: 500px;
              overflow-y: auto;
          }

          /* Ensure submenu overlays carousel */
          .category-sidebar {
              position: relative;
              overflow: visible !important;
          }

          /* Subcategory links */
          .hover-submenu a {
              display: block;
              color: #555;
              font-size: 13.5px;
              padding: 5px 0;
              text-decoration: none;
          }

          .hover-submenu a:hover {
              color: #000;
              font-weight: 500;
          }

          .nav-category:hover .hover-submenu {
              display: block;
              animation: fadeIn 0.2s ease-in;
          }

          .carousel-inner img {
              width: 100%;
              height: 220px;
              /* mobile height */
              object-fit: cover;
          }

          @media (min-width: 576px) {
              .carousel-inner img {
                  height: 350px;
                  /* tablet */
              }
          }
      </style>

      <!-- Notice Bar -->
      <div class="notice-bar">
          <p class="notice-text">
              বি: দ্র: সরাসরি আমাদের অফিস থেকে পণ্য নেওয়ার জন্য নূন্যতম ৩ ঘন্টা আগে অর্ডার কনফার্ম করে আসতে হবে।
              নতুবা ততক্ষনাৎ পণ্য দেওয়া সম্ভব হবে না।
          </p>
      </div>

      <style>
          .notice-bar {
              background-color: #27ae60;
              color: #ffffff;
              text-align: center;
              padding: 12px 20px;
              font-size: 16px;
              font-weight: bold;
              box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
              overflow: hidden;
              /* hide overflow for mobile scrolling */
              display: flex;
              align-items: center;
              /* vertical center */
              justify-content: center;
          }

          .notice-bar p {
              margin: 0;
              color: #ffffff !important;
              /* force white text */
          }

          /* Mobile view: scrolling text */
          @media (max-width: 767px) {
              .notice-bar {
                  padding: 8px 10px;
                  font-size: 14px;
                  height: 30px;
                  /* single line height */
              }

              .notice-text {
                  display: inline-block;
                  white-space: nowrap;
                  /* single line */
                  color: #ffffff !important;
                  animation: scroll-left 15s linear infinite;
              }

              @keyframes scroll-left {
                  0% {
                      transform: translateX(100%);
                  }

                  /* start off-screen right */
                  100% {
                      transform: translateX(-100%);
                  }

                  /* move fully left */
              }
          }
      </style>


      <section>
          <div class="card">
              <div class="instagram" style="margin-top: 50px;">
                  <div class="col-lg-4 col-md-4">
                      <div class="section-title">
                          <h4>Top Categories</h4>
                      </div>
                  </div>
                  <div class="container-fluid text-center">
                      <div class="row justify-content-center">
                          @foreach ($category->take(12) as $data)
                              <div
                                  class="col-6 col-sm-4 col-md-3 col-lg-2 d-flex justify-content-center mb-4 top-category-item">
                                  <div class="card">
                                      <a href="{{ route('shop', $data->slug) }}">
                                          <img src="{{ $data->image }}" alt="{{ $data->name }}" class="img-fluid">
                                      </a>
                                      <div class="card-body">
                                          <a href="{{ route('shop', $data->slug) }}" title="{{ $data->name }}">
                                              {{ $data->name }}
                                          </a>
                                      </div>
                                  </div>
                              </div>
                          @endforeach
                      </div>
                  </div>
              </div>
          </div>
      </section>






      <!--Top Categories End -->

      <!-- Product Section Begin -->
      <section class="product">
          <div class="card">
              <div class="container-fluid">

                  @foreach ($category->take(12) as $cata)
                      {{-- Category Title --}}
                      <div class="row">
                          <div class="col-lg-12 col-md-12">
                              <div class="section-title">
                                  <h4>{{ $cata->name }}</h4>
                              </div>
                          </div>
                      </div>

                      @php
                          // Max 12 products = 2 rows × 6 per row
                          $products = App\Models\Product::where('status', 'active')
                              ->where('category_id', $cata->id)
                              ->take(12)
                              ->get()
                              ->chunk(6);
                      @endphp

                      {{-- Product Rows --}}
                      @foreach ($products as $row)
                          <div class="row property__gallery mt-0 mb-3">

                              @foreach ($row as $data)
                                  <div class="col-6 col-sm-4 col-md-2 col-lg-2 mb-2 d-flex justify-content-center">
                                      <div class="text-center bg-light p-1">

                                          {{-- Product Image --}}
                                          <a href="{{ route('product.details', $data->slug) }}">
                                              <img src="{{ asset($data->image) }}" alt="{{ $data->name }}"
                                                  style="width: 100%; object-fit: contain;">
                                          </a>

                                          {{-- Name --}}
                                          <a href="{{ route('product.details', $data->slug) }}"
                                              style="font-size: 12px; color:#2d3436; text-decoration:none;">
                                              <div class="mt-2">{{ $data->name }}</div>
                                          </a>

                                          {{-- Price --}}
                                          <a href="{{ route('product.details', $data->slug) }}"
                                              style="text-decoration:none;">
                                              <p class="text-primary fw-bold text-success">৳
                                                  {{ number_format($data->price, 2) }}
                                              </p>
                                          </a>

                                          {{-- Buttons --}}
                                          <div class="d-flex justify-content-center gap-2">
                                              <a href="{{ route('add.to.cart', $data->slug) }}"
                                                  style="color: white; background-color: #2387c2; padding: 5px 4px; font-size: 12px; border: 1px solid #0371b1; border-radius: 4px; text-decoration: none;">
                                                  Add to cart
                                              </a>

                                              <a href="{{ route('buynow.page', $data->slug) }}"
                                                  style="color: white; background-color: #27ae60; padding: 5px 4px; font-size: 12px; border: 1px solid #1e8449; border-radius: 4px; text-decoration: none;">
                                                  Buy Now
                                              </a>
                                          </div>

                                      </div>
                                  </div>
                              @endforeach

                          </div>
                      @endforeach

                      <hr>
                  @endforeach

              </div>
          </div>
      </section>



      {{-- clients section start --}}

      @php
          $imageList = [];
          $titleList = [];

          // collect image & title data
          foreach ($pagecontent as $item) {
              // Images
              $imgs = explode(',', $item->image);
              foreach ($imgs as $img) {
                  $imageList[] = trim($img);
              }

              // Titles (for each image)
              if (!empty($item->para_title)) {
                  $titles = explode(',', $item->para_title);
                  foreach ($titles as $t) {
                      $titleList[] = trim($t);
                  }
              }
          }

          // Ensure both arrays have the same length (fallback empty title)
          $clientData = [];
          foreach ($imageList as $i => $img) {
              $clientData[] = [
                  'img' => $img,
                  'title' => $titleList[$i] ?? '',
              ];
          }

          // Limit to 12
          $clientData = array_slice($clientData, 0, 12);
      @endphp

      @if (!empty($clientData))
          <section class="card sponsors section bg-sponsors overlay-white py-5 clients">
              <div class="container">
                  <div class="row">
                      <div class="col-12 text-center mb-4">
                          <div class="client-title">
                              <h4>Our Clients</h4>
                              <p>Importer, Wholesaler, Dealer & Order Supplier of Scientific, Medical, Surgical, Laboratory
                                  and Hospital Equipment.</p>
                          </div>
                      </div>
                  </div>

                  <div class="row justify-content-center g-3 g-md-4 wow fadeInUp" data-wow-delay="0.3s">
                      @foreach ($clientData as $client)
                          <div class="col-6 col-md-4 col-lg-2 text-center">
                              <div class="client-logo-box d-flex flex-column align-items-center justify-content-center mb-2"
                                  style="padding:10px;">
                                  <img src="{{ asset($client['img']) }}" alt="Client Logo" class="img-fluid mb-1">
                              </div>
                              @if (!empty($client['title']))
                                  <p class="client-name mb-0" style="font-size:12px; font-weight:400;">
                                      {{ $client['title'] }}
                                  </p>
                              @endif
                          </div>
                      @endforeach
                  </div>
              </div>
          </section>
      @endif


      {{-- clients section end --}}

      @php
          // Collect rows from page_content
          $supplierData = [];

          foreach ($page_content as $row) {
              $images = explode(',', $row->image);
              foreach ($images as $img) {
                  $supplierData[] = [
                      'img' => trim($img),
                      'title' => $row->para_title ?? '', // same column used by client section
                  ];
              }
          }

          // LIMIT to 12 logos
          $supplierData = array_slice($supplierData, 0, 12);
      @endphp

      @if (!empty($supplierData))
          <section class="card sponsors section bg-sponsors overlay-white py-5 suppliers">
              <div class="container">

                  <div class="row">
                      <div class="col-12 text-center mb-4">
                          <div class="client-title">
                              <h4>Our Suppliers</h4>
                              <p>We collaborate with trusted global manufacturers to ensure reliable, high-quality
                                  scientific, medical, and laboratory products for every sector we serve.</p>
                          </div>
                      </div>
                  </div>

                  <div class="row justify-content-center g-3 g-md-4 wow fadeInUp" data-wow-delay="0.3s">

                      @foreach ($supplierData as $supplier)
                          <div class="col-6 col-md-4 col-lg-2 text-center">
                              <div
                                  class="supplier-logo-box d-flex flex-column align-items-center justify-content-center mb-2">

                                  <img src="{{ asset($supplier['img']) }}" alt="Supplier Logo" class="img-fluid mb-1">

                                  @if (!empty($supplier['title']))
                                      <p class="client-name mb-0" style="font-size:12px; font-weight:400;">
                                          {{ $supplier['title'] }}
                                      </p>
                                  @endif

                              </div>
                          </div>
                      @endforeach

                  </div>

              </div>
          </section>
      @endif

      <style>
          .supplier-logo-box {
              width: 100%;
              min-height: 150px;
              /* box minimum height */
              background: #fff;
              border-radius: 8px;
              padding: 10px;
              display: flex;
              flex-direction: column;
              /* vertical layout */
              align-items: center;
              /* center image + text */
              justify-content: flex-start;
              /* content stays top */
              text-align: center;
              overflow: hidden;
              /* prevent overflow */
          }

          .supplier-logo-box img {
              max-height: 70px;
              /* control logo height */
              width: auto;
              object-fit: contain;
              margin-bottom: 6px;
          }

          .client-name {
              font-size: 12px !important;
              font-weight: 400;
              line-height: 1.2;
              /* reduce line height */
              max-height: 34px;
              /* allow exactly 2 lines */
              overflow: hidden;
              /* prevent jumping layout */
          }
      </style>

      <section>
          <div class="card">
              <h2 style="margin-bottom:20px;">Largest Lab Equipment Seller and Supplier in Bangladesh</h2>
              <p> H.S. Scientific & Chemical Co. is a leading importer, wholesaler, dealer, and order supplier of
                  scientific, medical, surgical, hospital, stationary goods, laboratory equipment, glassware, and reagent
                  chemicals in Bangladesh. We offer a comprehensive range of science-related products across multiple
                  categories, serving schools, colleges, universities, hospitals, and industries. As a trusted stockist and
                  procurement provider, we supply laboratory instruments, machinery, chemicals, meters, consumable
                  materials, glassware, safety products, and more. Our product range also includes PPE, hand gloves,
                  disposable masks, and essential hospital supplies. We ensure fast and reliable delivery — within 24 hours
                  inside Dhaka City and 48 hours outside Dhaka — at the most affordable cost.
              </p>

              <p>
                  H.S. Scientific & Chemical Co. proudly represents and supplies products from many renowned international
                  manufacturers and brands, including Adwa, AND, Brannan, Camry, Casio, James Heal, Martor, Merck, Loba,
                  Hanna, Lutron, Pyrex, Duran, PolyLab, GLab, Zeal, Sartorius, Whatman, 3M, and many more. We continue to
                  expand our partnerships to bring world-class scientific, medical, and laboratory solutions to our clients.
              </p>


          </div>
      </section>


      <style>
          .client-title h4 {
              margin-bottom: 12px;
              color: #111111;
              font-weight: 600;
              text-transform: uppercase;
              position: relative;
              display: inline-block;
          }

          .client-title h4:after {
              position: absolute;
              left: 0;
              bottom: -4px;
              height: 2px;
              width: 70px;
              background: #1d77ca;
              content: "";
          }

          .client-logo-box {
              width: 140px;
              /* equal box width */
              height: 100px;
              /* equal box height */
              background: #f1eeee;
              border: 1px solid transparent;
              border-radius: 6px;
              padding: 20px;
              display: flex;
              align-items: center;
              justify-content: center;
              transition: all 0.3s ease;
          }

          /* 🔸 Client Logo Image */
          .client-logo-box img {
              max-width: 100%;
              max-height: 60px;
              object-fit: contain;
          }

          /* 🔸 Hover Effects */
          .client-logo-box:hover {
              border: 1px solid #105da5;
              box-shadow: 0 0 8px rgba(255, 102, 0, 0.3);
              transform: translateY(-3px);
          }

          /* 🔸 Row Spacing */
          .sponsors .row {
              row-gap: 20px !important;
              /* space between rows */
          }

          /* 🔸 "See All" Link */
          .see-all-link {
              font-weight: 500;
              color: #1d77ca;
              text-decoration: none;
              transition: 0.3s;
          }

          .see-all-link:hover {
              color: #cc5200;
          }

          /* 🔸 Section Title */
          .clients .section-title h3 {
              font-weight: 600;
          }

          /* 🔸 Responsive Adjustments */
          @media (max-width: 768px) {
              .client-logo-box {
                  width: 120px;
                  height: 90px;
                  padding: 15px;
              }

              .client-logo-box img {
                  max-height: 50px;
              }
          }


          /* SUPPLIER BOX */
          .supplier-logo-box {
              width: 140px;
              height: 100px;
              background: #f1eeee;
              border: 1px solid transparent;
              border-radius: 6px;
              padding: 20px;
              display: flex;
              align-items: center;
              justify-content: center;
              transition: 0.3s;
          }

          .supplier-logo-box img {
              max-width: 100%;
              max-height: 60px;
              object-fit: contain;
          }

          .supplier-logo-box:hover {
              border: 1px solid #1d77ca;
              box-shadow: 0 0 8px rgba(255, 102, 0, 0.3);
              transform: translateY(-3px);
          }

          @media (max-width: 768px) {
              .supplier-logo-box {
                  width: 120px;
                  height: 90px;
                  padding: 15px;
              }

              .supplier-logo-box img {
                  max-height: 50px;
              }
          }


          /* FIX: Prevent image cropping from top in mobile view */
          @media (max-width: 767px) {

              /* Reset all carousel container heights */
              #cameraCarousel,
              #cameraCarousel .carousel-inner,
              #cameraCarousel .carousel-item {
                  height: auto !important;
                  min-height: auto !important;
                  max-height: none !important;
                  overflow: visible !important;
                  margin-left: -5px;
              }

              /* Fix the image cropping */
              #cameraCarousel .carousel-item img {
                  width: 100% !important;
                  height: auto !important;
                  object-fit: contain !important;
                  /* show FULL image */
                  object-position: top center !important;
                  /* SHIFT IMAGE downward */
                  display: block !important;
              }
          }
      </style>






      <!-- Instagram End -->
  @endsection
