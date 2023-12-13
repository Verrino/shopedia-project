<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
</head>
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
</style>

<body>
    <!-- Navbar start -->
  <nav class="navbar">
    <div class="d-flex justify-content-start">
      <a href="#" class="navbar-logo"><img src="https://cdn.discordapp.com/attachments/1022867386057101423/1120368429887660154/Logo.png" style="width: 30px;" alt="">ShopediaPlus.</a>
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
  <script>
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
</body>
</html>
