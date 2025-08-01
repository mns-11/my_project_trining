<!doctype html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <link href="{{ asset('src/css/output.css') }}" rel="stylesheet">
  <link href="{{ asset('src/css/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('src/css/swiper.min.css') }}" rel="stylesheet">
  <link href="{{ asset('src/css/main.css') }}" rel="stylesheet">
  <link href="{{ asset('src/css/style.css') }}" rel="stylesheet">

  <!-- روابط خارجية تبقى كما هي -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>


  

</head>
<body>
  
@include('header')


<div class="w-[790px] h-[500px] relative left-[45%] top-[-160px]" >
    <img src="./src/images/tr1.png" width="800" height="435px" alt="" >
  </div>



  <div class="container-contact">
  <div class="item">
    <img src="src/images/_e4cd35b3-7f08-4849-a399-101767e11af9.jpeg" alt="">
    <p>
    علاقات عامة :منصور باسلمة
  التخصص:IT 
  <br>
  للتواصل:000000000 
  </p>
  
  </div>
  <div class="item">
  <img src="src/images/_a0c1f752-6125-4cfe-9036-b58bd86cc949.jpeg" alt="">
  <p style="margin:">
  الامين العام :ريم باسلوم
  التخصص:دكتوره
  <br>
  للتواصل:000000000 
  </p>
  </div>
  <div class="item">
  <img src="src/images/_8a3e94d6-bbf1-48a2-aeb2-3de6f091a933.jpeg" alt="">
  <p>
  الرئيس :سمية زيدان
  التخصص:ممرضه
  <br>
  للتواصل:000000000 

  </p>

  </div>
</div>





 <!-- Footer Section -->
 @include('footer')


<script src="{{ asset('src/js/main.js') }}"></script>



</body>
</html>