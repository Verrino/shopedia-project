@extends('layout.master')
@section('title' , 'Halaman Home')
<style>
  .hero-section {
    background: url(https://img.freepik.com/free-photo/laptop-near-smartphone-tags-tablet-packet_23-2147961975.jpg?w=900&t=st=1702804568~exp=1702805168~hmac=8a904b1226634e57c3e43a53250202c9a8d2b05026cb7ad68a815d70dfc4ea31) no-repeat center;
    background-size: cover;
    width: 100%;
    height: 90vh;
  }

  .hero-section::before {
    background-color: rgba(0, 0, 0, 0.6);
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    bottom: 10vh;
    left: 0;
  }

  .hero-section .container {
    height: 100vh;
    z-index: 1;
    position: relative;
  }

  .hero-section h1 {
    font-size: 2.5rem;
  }

  .hero-section h2 {
    font-size: 2.2rem;
  }

  /* Card Category */
  #kategori h2 {
    font-size: 42px;
    font-weight: 600;
  }

  .card-kategori h5 {
    color: #fff;
    font-size: 36px;
    font-weight: 600;
  }

  .card-kategori button {
    background-color: #009978;
    color: #fff;
    border: none;
    width: 150px;
    height: 45px;
    font-size: 18px;
    font-weight: 300;
  }

  .card-kategori .overlay {
    background-color: rgba(0, 0, 0, 0);
    opacity: 0;
    transition: all ease-in-out .3s;
  }

  .card-kategori .overlay:hover {
    background-color: rgba(0, 0, 0, 0.6);
    opacity: 1;
  }

  .category-slider {
  background-color: #080C42;
  padding: 3em 2em;
  }

  .category-title {
    color: #fff;
    margin-left: 20px;
    margin-right: 50px;
  }

  .category-title h2 {
    font-size: 50px;
    padding-left: 0.2em;
  }

  .category-title h1 {
    font-size: 30px;
    padding-left: 0.2em;
  }

</style>

@section('content')

  <!-- Hero Section -->
  <section class="hero-section">
      <div class="container d-flex align-items-center justify-content-center fs-1 text-white flex-column">
        <h1>Provide your needs</h1>
        <h2>Find Your Product</h2>

      </div>
  </section>
  <!-- End Hero Section -->

  <!-- Kategori Section -->
  <section id="kategori">
    <!-- <div class="container position-relative">
      <div class="row">
        <div class="col-9">
          <h2>Categories</h2>
        </div>
        <div class="container position-relative mt-3 mb-3">
          <div class="row">
            <div class="col-12 d-flex justify-content-start overflow-hidden">
              <div class="card-kategori me-3 position-relative">
                <img src="https://img.freepik.com/free-photo/phone-screen-with-abstract-marble-aesthetic_53876-145553.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="">
                <div class="overlay position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100">
                  <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                    <h5>
                      Smartphone
                    </h5>
                    <button>Lihat Semua</button>
                  </div>
                </div>
              </div>
              <div class="card-kategori me-3 position-relative">
                <img src="https://img.freepik.com/premium-psd/laptop-screen-mockup-psd-desk-retro-home-office-zone_53876-109298.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="">
                <div class="overlay position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100">
                  <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                    <h5>
                      Laptop
                    </h5>
                    <button>Lihat Semua</button>
                  </div>
                </div>
              </div>
              <div class="card-kategori me-3 position-relative">
                <img src="https://img.freepik.com/free-photo/closeup-rubber-duck_53876-32073.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="">
                <div class="overlay position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100">
                  <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                    <h5>
                      Toys
                    </h5>
                    <button>Lihat Semua</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#row" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#row" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div> -->

    <div class="category-slider">
      <div id="carouselExampleControls" class="carousel carousel-dark" data-bs-ride="carousel">
        <div class="container position-relative">
          <div class="row">
            <div class="col-md-4">
              <div class="category-title">
                <h2 class="fw-bold display-6">Category</h2><br>
                <h1>All Categories are Here</h1><hr style="height:30px">
              </div>
            </div>
            <div class="col-md-7">
              <div class="carousel-inner">
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
                <div class="carousel-item active">
                  <div class="card-kategori me-3 position-relative">
                    <img src="https://img.freepik.com/free-photo/phone-screen-with-abstract-marble-aesthetic_53876-145553.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="">
                    <div class="overlay position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100">
                      <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                        <h5>Smartphone</h5>
                        <button>Lihat Semua</button>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="carousel-item active">
                <div class="card-kategori me-3 position-relative">
                  <img src="https://img.freepik.com/premium-psd/laptop-screen-mockup-psd-desk-retro-home-office-zone_53876-109298.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="">
                  <div class="overlay position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100">
                    <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                      <h5>Laptop</h5>
                      <button>Lihat Semua</button>
                    </div>
                  </div>
                </div>
                </div>
                <div class="carousel-item active">
                <div class="card-kategori me-3 position-relative">
                  <img src="https://img.freepik.com/free-photo/closeup-rubber-duck_53876-32073.jpg?size=626&ext=jpg&uid=R131304995&ga=GA1.1.137370369.1698152034" alt="">
                  <div class="overlay position-absolute top-0 bottom-0 start-0 end-0 w-100 h-100">
                    <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                      <h5>Toys</h5>
                      <button>Lihat Semua</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      $(document).ready(function () {
        var multipleCardCarousel = document.querySelector(
        "#carouselExampleControls"
        );
        if (window.matchMedia("(min-width: 576px)").matches) {
          var carousel = new bootstrap.Carousel(multipleCardCarousel, {
          interval: false,
          wrap: false
        });
        var carouselWidth = $(".carousel-inner")[0].scrollWidth;
        var cardWidth = $(".carousel-item").width();
        var scrollPosition = 0;
        $("#carouselExampleControls .carousel-control-next").on("click", function () {
          if (scrollPosition < carouselWidth - cardWidth * 3) {
            scrollPosition += cardWidth;
            $("#carouselExampleControls .carousel-inner").animate(
              { scrollLeft: scrollPosition },
              600
            );
          }
        });
        $("#carouselExampleControls .carousel-control-prev").on("click", function () {
          if (scrollPosition > 1) {
            scrollPosition -= cardWidth;
            $("#carouselExampleControls .carousel-inner").animate(
              { scrollLeft: scrollPosition },
              600
            );
          }
        });
        } else {
          $(multipleCardCarousel).addClass("slide");
        }
      });
    </script>
  </section>
  <!-- End Kategori Section -->

@endsection()
