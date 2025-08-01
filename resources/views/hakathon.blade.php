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
    <img src="./src/images/tr1.png" width="800" height="435px" alt="">
  </div>

 
  <main >

<section class="sec-hackthon">
 <div class="container-hackthoon">
     <div class="item"><img src="./src/images/71ff803fbe504006b29e71bbe69779f6.gif" alt=""></div>
     <div class="item" style="font-size: 1.7rem; font-weight: bold;text-align: center">هاكثونات صحية</div>
     <div class="item"><p>🏥 خبر صحي: هاكاثون "الصحة 4.0" يطرح حلولاً ذكية لمرضى السكري في الرياض
         <br>  (الرياض - 3 نوفمبر 2024) بمشاركة 30 فريقاً طبياً، أعلن "هاكاثون الصحة الرقمية"
         <br> عن ابتكار جهاز قابل للبلع يراقب مستويات السكر ويُرسل البيانات للطبيب مباشرة.
          <br> الدكتورة منى القحطاني، رئيسة اللجنة المنظمة،
           <br> أكدت أن الابتكار سيختصر زيارات المرضى بنسبة 70%.
            <br> المتسابقون استخدموا تقنيات إنترنت الأشياء والذكاء الاصطناعي في تطوير الحلول. </p></div>
   </div>


   <div class="container-hackthoon" >
     <div class="item"><img src="./src/images/tecnology.gif" alt=""></div>
     <div class="item" style="font-size: 1.7rem; font-weight: bold;text-align: center">هاكثونات تقنية</div>
     <div class="item" ><p>🌍 خبر اجتماعي: هاكاثون "يداً بيد" في القاهرة يحارب العزلة الاجتماعية<br>
         (القاهرة - 22 ديسمبر 2024)<br>
         <br>
         تحت شعار "التقنية لجيل أكثر تواصلاً"، أطلق شباب مصريون منصة "رابط" لربط كبار السن مع متطوعين عبر ذكاء اصطناعي يتعرف على لهجات محلية<br>
         المنظمة الدولية للأسرة أشادت بالمبادرة التي ستُطبّق في 5 دول عربية بدعم من "قمة العطاء الرقمي"<br></p>
     </div>
   </div>


   <div class="container-hackthoon">
     <div class="item"><img src="./src/images/other spic.jpeg" alt=""></div>
     <div class="item" style="font-size: 1.7rem; font-weight: bold;text-align: center">اخرى</div>
     <div class="item"><p>🚀 خبر عاجل: هاكاثون "سوبر كودرز" يختتم في دبي بمشاريع ثورية في الذكاء الاصطناعي<br>
         (دبي - 15 أكتوبر 2024)<br>
         <br>
         اختتمت مسابقة "سوبر كودرز" التقنية في "برج خليفة تيك" بمشاركة 500 مبرمج من 40 دولة.<br>
         الفريق الفائز طور نظاماً يحول الأفكار إلى تطبيقات جوالة خلال دقائق باستخدام الذكاء الاصطناعي، وفاز بجائزة مليون درهم.<br>
         وزير الذكاء الاصطناعي أشاد بالمشاريع قائلاً: "هذه الحلول ستغير طريقة تطوير البرمجيات عالمياً".<br></p>
     </div>
   </div>
</section>



</main>
































 <!-- Footer Section -->
 @include('footer')


<script src="{{ asset('src/js/main.js') }}"></script>


</body>
</html>
