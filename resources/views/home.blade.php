<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://unpkg.com/feather-icons"></script>
<script src="./js/script.js"></script>
<style>

  :root{
    --primary: #C90707;
    --bg: #C7FBFF;
  }

  *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    outline: none;
    border: none;
    text-decoration: none;
  }

  body{
    font-family: 'Poppins', sans-serif;
    background-color: var(--bg);
    color: #fff;
  }

  html{
    scroll-behavior: smooth;
  }

  /* Navbar */
  .navbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.7rem 7%;
    background-color: rgba(1, 1, 1, 0.8);
    border-bottom: 1px solid #513c28;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 9999;
  }

  .navbar .navbar-logo{
    font-size: 2rem;
    font-weight: 700;
    color: #fff;
    /* font-style: italic; */
  }

  .navbar .navbar-logo span{
    color: var(--primary);
  }

  .navbar .navbar-nav a{
    color: #fff;
    display: inline-block;
    font-size: 1.4rem;
    margin-right: 30px;
  }

  .navbar .navbar-nav a:hover{
    color: var(--primary);
  }

  .navbar .navbar-nav a::after{
    content: '';
    display: block;
    padding-bottom: 0.5rem;
    border-bottom: 0.1rem solid var(--primary);
    transform: scaleX(0);
    transition: 0.2s linear;
  }

  .navbar .navbar-nav a:hover::after{
    transform: scaleX(0.5);
  }

  .navbar .navbar-extra a{
    color: #fff;
    margin: 0 0.5rem;
  }

  .navbar .navbar-extra a:hover{
    color: var(--primary);
  }

  #hamburger-menu{
    display: none;
  }

  /* Slideshow Section */
  * {
    box-sizing: border-box
  }
  body {
    font-family: Verdana, sans-serif; margin:0
  }
  .mySlides {
    display: none
  }
  img {
    vertical-align: middle;
  }

  /* Slideshow container */
  .slideshow-container {
    max-width: 1000px;
    position: relative;
    margin: auto;
  }

  /* Next & previous buttons */
  .prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -22px;
    color: white;
    font-weight: bold;
    font-size: 18px;
    transition: 0.6s ease;
    border-radius: 0 3px 3px 0;
    user-select: none;
  }

  /* Position the "next button" to the right */
  .next {
    right: 0;
    border-radius: 3px 0 0 3px;
  }

  /* On hover, add a black background color with a little bit see-through */
  .prev:hover, .next:hover {
    background-color: rgba(0,0,0,0.8);
  }

  /* Caption text */
  .text {
    color: #f2f2f2;
    font-size: 15px;
    padding: 8px 12px;
    position: absolute;
    bottom: 8px;
    width: 100%;
    text-align: center;
  }

  /* Number text (1/3 etc) */
  .numbertext {
    color: #f2f2f2;
    font-size: 12px;
    padding: 8px 12px;
    position: absolute;
    top: 0;
  }

  /* The dots/bullets/indicators */
  .dot {
    cursor: pointer;
    height: 15px;
    width: 15px;
    margin: 0 2px;
    background-color: #bbb;
    border-radius: 50%;
    display: inline-block;
    transition: background-color 0.6s ease;
  }

  .active, .dot:hover {
    background-color: #717171;
  }

  /* Fading animation */
  .fade {
    animation-name: fade;
    animation-duration: 1.5s;
  }

  @keyframes fade {
    from {opacity: .4} 
    to {opacity: 1}
  }

  /* On smaller screens, decrease text size */
  @media only screen and (max-width: 300px) {
    .prev, .next,.text {font-size: 11px}
  }

  /* Footer */
  footer{
    background-color: rgba(1, 1, 1, 0.8);
    text-align: center;
    padding: 1rem 0 3rem;
    margin-top: 3rem;
  }

  footer .social{
    padding: 1rem 0;
  }

  footer .social a{
    color: #fff;
    margin: 1rem;
  }

  footer .social a:hover,
  footer .links a:hover{
    color: var(--bg);
  }

  footer .links{
    margin-bottom: 1.4rem;
  }

  footer .links a{
    color: #fff;
    padding: 0.7rem 1rem;
  }

  footer .credit{
    font-size: 0.8rem;
  }

  footer .credit a {
    color: var(--bg);
    font-weight: 700;
  }

  /* Media Queries */

  /* Laptop */
  @media (max-width: 1366px) {
    html{
      font-size: 75%;
    }
  }

  /* Tablet */
  @media (max-width: 768px) {
    html{
      font-size: 62.5%;
    }

    #hamburger-menu{
      display: inline-block;
    }

    .navbar .navbar-nav{
      position: absolute;
      top: 100%;
      right: -100%;
      background-color: #fff;
      width: 30rem;
      height: 100vh;
      transition: 0.3s;
    }

    .navbar .navbar-nav.active {
      right: 0;
    }

    .navbar .navbar-nav a{
      color: #000000;
      display: block;
      margin: 1.5rem;
      padding: 0.5rem;
      font-size: 2rem;
    }

    .navbar .navbar-nav a::after{
      transform-origin: 0 0;
    }

    .navbar .navbar-nav a:hover::after{
      transform: scaleX(0.2);
    }
  }

  /* Mobile Phone */
  @media (max-width: 450px) {
    html{
      font-size: 55%;
    }
  }

  /* Button */
  .btn {
    font-family: "Roboto", sans-serif;
    font-size: 10px;
    font-weight: bold;
    background: #1E90FF;
    width: 70px;
    padding: 10px;
    text-align: center;
    text-decoration: none;
    text-transform: uppercase;
    color: #fff;
    border-radius: 5px;
    cursor: pointer;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    -webkit-transition-duration: 0.3s;
    transition-duration: 0.3s;
    -webkit-transition-property: box-shadow, transform;
    transition-property: box-shadow, transform;
  }

  .btn:hover, .btn:focus, btn:active{
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    -webkit-transform: scale(1.1);
    transform: scale(1.1);
  }

  /* Category Section */
  div.gallery {
    border: 1px solid #ccc;
    margin-left: 25px;
    margin-right: 10px;
    margin-bottom: 20px;
  }

  div.gallery:hover {
    border: 1px solid #777;
  }

  div.gallery img {
    width: 100%;
    height: auto;
  }

  div.desc {
    padding: 15px;
    text-align: center;
    color: #000000;
    background-color: #F7E1BC;
    font-size: 20px;
  }

  * {
    box-sizing: border-box;
  }

  .responsive {
    padding: 0 6px;
    float: left;
    width: 24.99999%;
  }

  @media only screen and (max-width: 700px) {
    .responsive {
      width: 49.99999%;
      margin: 6px 0;
    }
  }

  @media only screen and (max-width: 500px) {
    .responsive {
      width: 100%;
    }
  }

  .clearfix:after {
    content: "";
    display: table;
    clear: both;
  }

  .category{
    font-size: 30px;
    font-weight: 700;
    color: #000000;
  }

  /* Promo Section */
  .card {
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
    max-width: 250px;
    margin-left: 25px;
    text-align: center;
    font-family: arial;
    background-color: #ffffff;
    color: black;
    height: 500px;
  }

  .price {
    color: black;
    font-size: 18px;
  }

  .card button {
    border: none;
    outline: 0;
    padding: 12px;
    margin-bottom: 5px;
    color: white;
    background-color: #000;
    text-align: center;
    cursor: pointer;
    width: 100%;
    font-size: 18px;
  }

  .card button:hover {
    opacity: 0.7;
  }

  .strike {
    text-decoration: line-through
  }

  /* Float four columns side by side */
  .column {
    float: left;
    width: 25%;
    padding: 0 10px;
  }

  /* Remove extra left and right margins, due to padding in columns */
  .row {margin: 0 -5px;}

  /* Clear floats after the columns */
  .row:after {
    content: "";
    display: table;
    clear: both;
  }

  /* Style the counter cards */
  .card {
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2); /* this adds the "card" effect */
    padding: 16px;
    text-align: center;
    background-color: #f1f1f1;
  }

  /* Responsive columns - one column layout (vertical) on small screens */
  @media screen and (max-width: 600px) {
    .column {
      width: 100%;
      display: block;
      margin-bottom: 20px;
    }
  }

  .promo {
    background-color: rgba(1, 1, 1, 0.8);
  }

  /* marquee */
  #gfg {
    color: red;
    font-size: 35px;;
  }

  .judul {
    font-size: 20px;
    color: black;
  }

</style>
</head>
<body>
  <!-- Navbar start -->
  <nav class="navbar">
    <div class="d-flex justify-content-start">
      <a href="#" class="navbar-logo"><img src="https://cdn.discordapp.com/attachments/1022867386057101423/1120368429887660154/Logo.png" style="width: 30px;" alt="">Shopedia<span>Plus</span>.</a>
    </div>
      
    <div class="navbar-nav">
      <a href="#home">Home</a>
      <a href="#produk">Produk</a>
      <a href="#aboutus">About Us</a>
    </div>

    <div class="navbar-extra">
      <a href="#" id="search"> <i data-feather="search"></i> </a>
      <a href="#" id="shopping-cart"> <i data-feather="shopping-cart"></i> </a>
      <a href="#" id="user"> <i data-feather="user"></i> </a>
      <a href="#" id="hamburger-menu"> <i data-feather="menu"></i> </a>
    </div>

    <!-- <a href="#" class="btn">Login</a> -->
  </nav>
  <!-- Navbar end -->
  
  <br><br><br><br><br><br><br>
  <div class="judul">
  <center><h2>Cari <b>Kebutuhan</b> Anda Disini!</h2></center>
  </div>
  <br>
    <div class="slideshow-container">
      <div class="mySlides fade">
        <div class="numbertext">1 / 4</div>
        <img src="promo1.webp" style="width:100%">
      </div>

      <div class="mySlides fade">
        <div class="numbertext">2 / 4</div>
        <img src="promo2.webp" style="width:100%">
      </div>

      <div class="mySlides fade">
        <div class="numbertext">3 / 4</div>
        <img src="promo3.webp" style="width:100%">
      </div>

      <div class="mySlides fade">
        <div class="numbertext">4 / 4</div>
        <img src="promo4.webp" style="width:100%">
      </div>

      <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
      <a class="next" onclick="plusSlides(1)">&#10095;</a>
    </div>
    <br>

    <div style="text-align:center">
      <span class="dot" onclick="currentSlide(1)"></span> 
      <span class="dot" onclick="currentSlide(2)"></span> 
      <span class="dot" onclick="currentSlide(3)"></span>
      <span class="dot" onclick="currentSlide(4)"></span> 
    </div>

    <script>
      let slideIndex = 1;
      showSlides(slideIndex);

      function plusSlides(n) {
        showSlides(slideIndex += n);
      }

      function currentSlide(n) {
        showSlides(slideIndex = n);
      }

      function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        if (n > slides.length) {slideIndex = 1}    
        if (n < 1) {slideIndex = slides.length}
        for (i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";  
        }
        for (i = 0; i < dots.length; i++) {
          dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex-1].style.display = "block";  
        dots[slideIndex-1].className += " active";
      }

      /* Slide Otomatis
      let slideIndex = 0;
      showSlides();

      function showSlides() {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        for (i = 0; i < slides.length; i++) {
          slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {slideIndex = 1}
        slides[slideIndex-1].style.display = "block";
        setTimeout(showSlides, 2000); // Change image every 2 seconds
      }
      */

      //Toggle class active
      const navbarNav = document.querySelector('.navbar-nav');
      
      // when the hamburger menu is clicked
      document.querySelector('#hamburger-menu').onclick = () =>{
        navbarNav.classList.toggle('active');
      };

      //Klik di luar sidebar untuk menghilangkan nav
      const hamburger = document.querySelector('#hamburger-menu');

      document.addEventListener('click', function(e){
        if(!hamburger.contains(e.target) && !navbarNav.contains(e.target)){
          navbarNav.classList.remove('active');
        }
      })
    </script>

    <script>
      feather.replace();
    </script>
    <script src="./js/script.js"></script>

<br><br><br>
  <center><h2 class="category">Kategori</h2></center>
  <br><br>
  
      
    <div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_5terre.jpg">
      <img src="laptop.jpg" alt="Cinque Terre">
    </a>
    <div class="desc">Laptop</div>
  </div>
</div>

<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_forest.jpg">
      <img src="smartphone.jpg" alt="Forest">
    </a>
    <div class="desc">Smartphone</div>
  </div>
</div>

<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_lights.jpg">
      <img src="kosmetik.jpg" alt="Northern Lights">
    </a>
    <div class="desc">Kosmetik</div>
  </div>
</div>

<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_mountains.jpg">
      <img src="rumahtangga.jpg" alt="Mountains">
    </a>
    <div class="desc">Rumah Tangga</div>
  </div>
</div>
<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_mountains.jpg">
      <img src="elektronik.jpg" alt="Mountains">
    </a>
    <div class="desc">Elektronik</div>
  </div>
</div>
<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_mountains.jpg">
      <img src="konsol.jpg" alt="Mountains">
    </a>
    <div class="desc">Konsol</div>
  </div>
</div>
<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_mountains.jpg">
      <img src="mainan.png" alt="Mountains">
    </a>
    <div class="desc">Mainan</div>
  </div>
</div>
<div class="responsive">
  <div class="gallery">
    <a target="_blank" href="img_mountains.jpg">
      <img src="partkom.jpg" alt="Mountains">
    </a>
    <div class="desc">Part Komputer</div>
  </div>
</div>


<div class="clearfix"></div>
<br><br><br>

<div class="promo">
  <br>
  <marquee behavior="alternate" direction="right" id="gfg">PROMO!!!    PROMO!!!    PROMO!!!</marquee>
  <br><br>
<div class="row">
  <div class="column">
    <div class="card">
      <img src="https://officepro.id/image/cache/data/journal2/Catalogue/Image/Products/Technology/APPLE/XS%20MAX%20256GB-800x800.jpg" alt="" style="width:100%"><br>
      <h1>Iphone Xs 256 GB</h1><br>
      <p class="price"><span class="strike">Rp. 5.799.000</span></p><br>
      <h1>Rp. 5.000.000</h1><br>
      <p><button>Add to Cart</button></p>
    </div>
  </div>
  <div class="column">
    <div class="card">
      <img src="https://www.rajasusu.com/wp-content/uploads/2019/04/Bebelac-3-Madu-800-Gr.jpg" alt="" style="width:100%"><br>
      <h1>Bebelac 3 Madu 800 Gram</h1><br>
      <p class="price"><span class="strike">Rp. 125.000</span></p><br>
      <h1>Rp. 100.000</h1><br>
      <p><button>Add to Cart</button></p>
    </div>
  </div>
  <div class="column">
    <div class="card">
      <img src="https://images.tokopedia.net/img/cache/900/VqbcmM/2022/5/11/a1c05344-ad51-4fd3-8a0f-0e0f93582dca.jpg" alt="" style="width:100%"><br>
      <h1>Sony Playstation 5 PS5 Console Disc Edition - Console</h1><br>
      <p class="price"><span class="strike">Rp. 9.699.000</span></p><br>
      <h1>Rp. 8.799.000</h1><br>
      <p><button>Add to Cart</button></p>
    </div>
  </div>
  <div class="column">
    <div class="card">
      <img src="https://img.ws.mms.shopee.co.id/28e6b296a82e066eebffeff84ddfbf84" alt="" style="width:100%"><br>
      <h1>Lenovo Gaming 3 Ryzen 5 5600H RTX3050 512GB</h1><br>
      <p class="price"><span class="strike">Rp. 14.999.000</span></p><br>
      <h1>Rp. 13.699.000</h1><br>
      <p><button>Add to Cart</button></p>
    </div>
  </div>
</div>
<br><br><br>
</div>
</body>
<!-- Footer start -->
<footer>
      <div class="social">
        <a href="#"><i data-feather="instagram"></i></a>
        <a href="#"><i data-feather="twitter"></i></a>
        <a href="#"><i data-feather="facebook"></i></a>
      </div>

      <div class="links">
        <a href="#home">Home</a>
        <a href="#about">Tentang Kami</a>
        <a href="#contact">Kontak</a>
      </div>

      <div class="credit">
        <div class="row">
        
        <p><img src="https://cdn.discordapp.com/attachments/1022867386057101423/1120368429887660154/Logo.png" style="width: 30px;" alt=""><a href="">Shopedia</a>. | &copy; 2023.</p>
        </div>
      </div>
    </footer>
    <script>
      feather.replace();
    </script>
    <!-- Footer end -->
</html> 