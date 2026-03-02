<?php 
// $language = $web_settings->web_language;
if($_SESSION["language"] == 'english'){
    $language = 'english';
    $displayLanguage = ($language === 'english') ? 'English' : 'العربية';
   
}else{
    
    $language = 'arabic';
    $displayLanguage = ($language === 'english') ? 'English' : 'العربية';
}
$this->lang->load($language,$language);
?>
<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Privacy Policy</title>
  <meta content="" name="description">
  <meta content="" name="keywords">
   <!-- Favicons -->
  <link href="<?php echo base_url();?>assets/home/assets/img/favicon.png" rel="icon">


  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Source+Sans+Pro:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo base_url();?>assets/home/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assetshome/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>assets/home/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Variables CSS Files. Uncomment your preferred color scheme -->
  <link href="<?php echo base_url();?>assets/home/assets/css/variables.css" rel="stylesheet">
  

  <!-- Template Main CSS File -->
  <link href="<?php echo base_url();?>assets/home/assets/css/main.css" rel="stylesheet">

</head>
  <style>
      
        h1, h2 {
            text-align: center;
        }
        .content {
            max-width: 1000px;
            margin: 0 auto;
        }
        .terms {
            margin-bottom: 20px;
        }
        .terms ol {
            padding-left: 20px;
        }
        .signature {
            margin-top: 20px;
        }
        
        
.whatsapp-btn {
  position: fixed;
  bottom: 80px; /* Adjust the distance from the bottom */
  right: 10px; /* Adjust the distance from the right */
  background-color: #25D366; /* WhatsApp green color */
  color: white;
  width: 50px; /* Reduced width */
  height: 50px; /* Reduced height */
  padding: 0; /* Remove extra padding */
  border-radius: 50%; /* Ensures the button is completely round */
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
  font-size: 24px; /* Adjust icon size */
  text-align: center;
  line-height: 50px; /* Vertically center the icon */
  z-index: 9999; /* Ensures the button is always on top */
  transition: all 0.3s ease-in-out;
  animation: blink-animation 1.5s infinite; /* Apply blinking animation */
  animation-play-state: running; /* Ensure the animation starts playing */
}

/* Hover effect */
.whatsapp-btn:hover {
  background-color: #128C7E; /* Darker WhatsApp green color on hover */
  transform: scale(1.1); /* Slightly enlarge on hover */
  animation-play-state: paused; /* Pause the blinking animation on hover */
}

/* Blinking Animation */
@keyframes blink-animation {
  0% {
    opacity: 1;
  }
  50% {
    opacity: 0.3; /* Fade the button out halfway */
  }
  100% {
    opacity: 1; /* Bring the button back to full opacity */
  }
}

/* Adjusting the WhatsApp icon to fit in the circle */
.whatsapp-btn i {
  font-size: 20px; /* Slightly smaller icon size */
  line-height: 1; /* Ensures the icon is vertically centered */
}

.pt-100
{
    padding-top:150px;
}


    </style>
<body>
    
    
      <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top" data-scrollto-offset="0">
    <div class="container-fluid d-flex align-items-center">

      <a href="../" class="logo d-flex align-items-center scrollto me-auto me-lg-0 px-5">
       
         <img src="<?php echo base_url();?>assets/images/logo.png" alt=""> 
    
      </a>

   

<!-- .navbar -->

     

    </div>
  </header><!-- End Header -->
  
  <section class="pt-100">
       <div class="content">
             <?php if ($language == 'english') : ?>
        <h1>Liability Waiver</h1>
        <h2>Fitness Basis Club</h2>
        <p>Dear Member,</p>
        <p>Before registering and participating in sports activities at “Fitness Basis” Club, please carefully read the following regulations and sign below. By signing, you agree to the terms outlined and acknowledge the club’s waiver of liability in the mentioned cases:</p>
        <div class="terms">
            <ol>
                <li>I confirm that I am in good health and capable of participating in physical activities. I take full responsibility for any health complications that may occur during or after the workouts.</li>
                <li>I agree that the club, its trainers, and its staff are not liable for any injuries or health issues that occur during or after the workouts.</li>
                <li>I pledge to inform the club management of any health conditions or chronic illnesses I suffer from prior to starting workouts.</li>
                <li>I acknowledge that all activities I participate in are at my own risk, and I bear full responsibility for any health risks that may arise.</li>
                <li>I commit to using sports equipment safely and as instructed by the trainers, and I accept full responsibility for any damages caused by misuse.</li>
                <li>I agree that the club is not responsible for the loss or damage of any of my personal belongings while at the club.</li>
                <li>I pledge to comply with all the club’s regulations and trainers’ guidance to ensure my safety and the safety of others.</li>
                <li>I acknowledge that the club is not obligated to provide immediate medical services and that it is my responsibility to consult a medical professional if needed.</li>
                <li>The club reserves the right to determine or change its operating hours as it deems appropriate.</li>
                <li>Lockers are available for members only during their visit to the club. Members are required not to leave their lockers open during their visit, and they must empty them after leaving. The member also agrees not to leave any belongings in the lockers or lock them when leaving the club. If this rule is violated, the club has the right to open the locker after working hours without any liability, and the member bears the cost of replacing the lock.</li>
                
                 <li>Members must not park their vehicles in front of neighboring houses or adjacent businesses. In all cases, the club is not responsible for any damage to the vehicle or the loss of any items from inside the vehicle, whether inside or outside the club premises. The member bears full responsibility for their personal belongings, and the club assumes no liability in case of loss.</li>
                <li>Members may suspend their membership if they sustain an injury within the club that prevents them from exercising for a specified period, as outlined in a medical report submitted by the member. This report must be issued by a hospital or health center accredited by the club. Members are also entitled to compensation for the remaining period of their membership contract if the medical report prohibits them from exercising entirely and indefinitely. Membership activation, suspension, renewal, or transfer will always comply with the club’s policies and regulations.</li>
                <li>The club reserves the right to close temporarily or permanently without prior notice and assumes no responsibility for such actions.</li>
                <li>Persons with disabilities may register only after their condition is evaluated by the club management based on documents issued by relevant authorities. If a companion is required to assist the member, they may be allowed entry but are not permitted to participate in any exercises. Failure to comply with this condition will result in the application of the relevant terms and conditions.</li>
                <li>Without prejudice to applicable laws and regulations, membership renewal is prohibited for individuals who violate the terms of this agreement. The club also reserves the right to cancel a member’s subscription without any compensation in the following cases:
    <ul>
        <li>If the subscription is used by someone other than the registered member.</li>
        <li>If the member engages in misconduct, disturbs other members, or violates local regulations or club policies.</li>
        <li>Promotion of any product or service within the club premises.</li>
        <li>Verbal or physical assault towards any club staff or members.</li>
        <li>Promoting or using hormonal steroids or other prohibited substances as defined by the Saudi Food and Drug Authority (SFDA).</li>
    </ul>
</li>

<li>Prohibitions Members Must Adhere To:
    <ul>
        <li>Smoking is strictly prohibited inside the club.</li>
        <li>The consumption of food and drinks inside the gym areas is not allowed.</li>
        <li>Members must wear full athletic attire, including appropriate sports shoes. Cotton t-shirts and shorts are prohibited in water areas (e.g., jacuzzi, sauna, steam). Showering before entering the jacuzzi is mandatory.</li>
        <li>Visitors and children are not allowed into the club unless expressly authorized in writing by the club. Children are not permitted to wait in the reception area without a guardian, and the club assumes no liability for their safety.</li>
        <li>Dropping weights on the floor or removing them from their designated areas is not allowed. Members must return weights and equipment to their proper places after use and treat all equipment with care. Any damages resulting from misuse will be the responsibility of the member, who will be liable for the full cost of repairs or replacements.</li>
        <li>Club trainers and staff are strictly prohibited from selling dietary supplements such as proteins or performance enhancers. Violations should be reported to management.</li>
        <li>Bags are not allowed inside gym areas. Members violating this rule may be prohibited from exercising until they place their bag in the designated area.</li>
        <li>Members are not permitted to enter staff-only areas such as offices or trainer lounges.</li>
        <li>Photography inside the club is prohibited.</li>
        <li>Members agree to have their photo, fingerprint, or other biometric identifiers collected for the purpose of activating their membership and verifying their identity upon entry.</li>
        <li>Members must adhere to the maximum weight capacity for each machine. Exceeding this capacity is not allowed.</li>
        <li>Membership transfers or suspensions are subject to specific policies and promotional terms.</li>
    </ul>
</li>

<li>Taxes and Fees: Applicable taxes, including Value Added Tax (VAT), will be applied to fees in accordance with local tax laws.</li>
         
            </ol>
        </div>
        
          <div class="mt-5">
      <h5>Member Signature:</h5>
      <p>______________________________________</p>
      <h5>Date:</h5>
      <p>______________________________________</p>
    </div>
    
     <?php else : ?>
             <h1 dir="rtl">لوائح إخلاء مسؤولية للمشتركات في نادي أساس اللياقة</h1>
      
        <p dir="rtl">عزيزتي المشتركة،</p>
        <p dir="rtl">قبل تسجيلك ومشاركتك في الأنشطة الرياضية داخل نادي “أساس اللياقة”، يُرجى قراءة اللوائح التالية بعناية والتوقيع عليها. بتوقيعك، فإنك توافقين على الشروط التالية وتقرين بإخلاء مسؤولية النادي في الحالات المذكورة:</p>
        <div class="terms" dir="rtl">
            <ol>
                <li>أقر بأنني في حالة صحية جيدة تؤهلني لممارسة الأنشطة الرياضية، وأتحمل المسؤولية الكاملة عن أي مضاعفات صحية قد تحدث أثناء أو بعد التمارين.</li>
                <li>أوافق على أن النادي ومدرباته وموظفيه غير مسؤولين عن أي إصابات أو أضرار صحية تحدث لي أثناء أو بعد التمارين.</li>
                <li>أتعهد بإبلاغ إدارة النادي عن أي مشكلات صحية أو أمراض مزمنة أعاني منها قبل بدء التمارين.</li>
                <li>أوافق على أن جميع الأنشطة التي أشارك بها في النادي هي على مسؤوليتي الشخصية، وأتحمل نتائج أي مخاطر صحية قد تحدث لي.</li>
                <li>ألتزم باستخدام المعدات الرياضية بطريقة آمنة وفقًا لتعليمات المدربات وأقر بمسؤوليتي عن أي أضرار تنتج عن سوء الاستخدام.</li>
                <li>أوافق على أن النادي غير مسؤول عن فقدان أو تلف أي من متعلقاتي الشخصية أثناء وجودي في النادي.</li>
                <li>أتعهد بالالتزام بجميع لوائح النادي وإرشادات المدربات لضمان سلامتي وسلامة الآخرين.</li>
                <li>أوافق على أن النادي غير ملزم بتوفير خدمات طبية فورية، وأنه عليّ استشارة طبيب مختص عند الحاجة.</li>
                <li> نادي أساس اللياقة لدية الحق الكامل في تحديد أو تغير أوقات العمل حسب مايراه مناسباً </li>
                <li>الخزائن متاحة للعضو فقط أثناء ساعات تواجده في المركز ويقر العضو بأنه لن يتركها مفتوحة أثناء تواجده في المركز وعليه إفراغ جميع محتوياتها بعد مغادرته كما يتعهد بعدم ترك أي من متعلقاته وعدم إغلاق الخزائن عند مغادرة المركز وفي حالة مخالفة ذلك يحق لإدارة المركز فتح القفل بالطريقة المناسبة بعد انتهاء ساعات العمل الرسمية دون تحمل أي مسؤولية نتيجة لذلك ويتحمل العضو قيمة تكاليف تغيير القفل بعد فتحه.</li>
                
                 <li>يتوجب على المشتركة عدم إيقاف مركبتها أمام منازل جيران النادي أو المحلات التجارية المجاورة، وفي جميع الأحوال فإن النادي غير مسؤول عن أي ضرر قد يصيب السيارة أو فقدان أي أغراض من داخل المركبة سواءً داخل أو خارج حرم النادي والمشتركة مسؤولة مسؤولية كاملة عن جميع مقتنياتها الشخصية والنادي لا يتحمل اي مسؤولية في حال فقدانها.</li>
                <li> يجوز للمشتركة تعليق عضويتها في حال تعرضها لإصابة داخل النادي تمنعها من ممارسة الرياضة لفترة محددة وموضحه في التقرير الطبي المقدم من قبل المشتركة والذي يجب أن يكون صادر من مستشفى أو مركز صحي معتمد لدى النادي، كما تستحق التعويض عن الفترة المتبقية من عقد العضوية في حال كان التقرير الطبي يمنعها من ممارسة الرياضة كلياً ولفترة غير محددة.
وبشكل عام فإن إجراءات تفعيل وتجميد وتنشيط والتنازل عن العضوية ستخضع دوما للقوانين واللوائح السارية ووفق سياسات وتوجيهات النادي.</li>
                <li>تحتفظ الشركة بحق إغلاق النادي الرياضي دون سابق إنذار ودون أي مسؤولية، وإغلاق المركز مؤقتًا أو بشكل دائم.</li>
                <li>يسمح لذوي الهمم بالتسجيل بعدما يتم تقييم الحالة من قبل إدارة النادي على ضوء المستندات الصادرة من الجهات المختصة بشأن حالة ذوي الهمم، وفي حال استوجبت حالته وجود مرافق من أجل مساعدة المشترك فسيتم السماح بدخوله بدون أحقيته لأداء أي تمرين، وفي حال مخالفة ذلك يتم تطبيق الشروط والأحكام المنصوص عليها.</li>
                <li> دون إخلال باللوائح والأنظمة ذات العلاقة، يمنع تجديد اشتراك كل من خالف أحكام وشروط هذه الاتفاقية. كما يحق للشركة إلغاء اشتراك المشترك دون دفع أي تعويض للمشترك في حال حدوث أي من الأحوال التالية:
    <ul>
        <li>إذا تم استخدام الاشتراك من قبل أي شخص آخر غير صاحب الاشتراك.</li>
        <li> إذا أساء المشترك السلوك أو قام بإزعاج المشتركين أو لم يلتزم بتعليمات وأنظمة الدولة أو باللوائح الداخلية للمركز.</li>
        <li>المشاركة في الترويج لأي سلعة أو منتج داخل مراكز الشركة.</li>
        <li>إذا وقع من المشترك تعدي لفظي أو بدني تجاه أي من منسوبي أو مشتركي المركز.</li>
        <li>الترويج لأي سلعة أو منتج داخل النادي.</li>
      <li>إعطاء أي من المدربين أو العاملين بالمركز أي مبالغ مالية أو هدايا عينية.</li>
     <li>تقديم أي خدمات منافسة للشركة أو خدمات ذات علاقة بالتدريب الشخصي حيث تقتصر هذه الخدمة فقط على مدربي الشركة ضمن خدمة التدريب الشخصي المعروضة في المراكز.</li>
        <li>يمنع منعا باتا تقديم أو الترويج لاستخدام المنشطات الهرمونية و/أو أي مواد غير مشروعة في المركز، على النحو المحدد في قوانين وأنظمة هيئة الغذاء والدواء (SDFA )بجميع أشكالها.</li>
    </ul>
</li>

<li>ممنوعات يجب على المشترك تجنبها:
    <ul>
        <li>يمنع التدخين منعا باتًا داخل النادي، وكذلك يمنع إدخال الأطعمة والمشروبات.</li>
        <li>تمنع مزاولة التمارين بدون اللباس الرياضي الكامل ودون ارتداء حذاء رياضي مناسب، كما يمنع استخدام الزعانف ولبس التيشيرت ولبس الشورت القطني عند استخدام المناطق المائية ( الجاكوزي، الساونا، البخار)، كما يمنع النزول إلى الجاكوزي قبل الاستحمام.</li>
        <li> يُمنع الزوار والأطفال من دخول النادي إلا بعد الحصول على موافقة كتابية صريحة من الشركة. كما لا يُسمح للأطفال بالانتظار في منطقة الصالة دون إشراف من القائمين على رعايتهم، ولا تتحمل الشركة مسؤولية سلامتهم.</li>
        <li> يمنع منعاً باتاً رمي الأوزان على الأرض في صالة الحديد أو إخراجها من الصالة، وكذلك يجب إعادة الأوزان والأدوات إلى أماكنها بعد استخدامها في صالة الحديد وصالة اللياقة والمحافظة على ممتلكات النادي، كما يجب التعامل مع كافة الأجهزة بعناية وحرص، ويعد المشترك مسؤولاً بالكامل عن أي تلف يقع لأي جهاز نتيجة سوء الاستخدام. وفي حال نتج بسبب المشترك أضرار على النادي، يلتزم المشترك ﺑﺘﻌﻮﻳﺾ النادي ﻋﻦ ﻛﺎﻣﻞ اﻟﻤﺼﺎرﻳﻒ واﻟﺘﻌﻮﻳﻀﺎت واﻟﻤﺒﺎﻟﻎ واﻟﺨﺴﺎﺋﺮ وﻏﻴﺮﻫﺎ ﻧﺘﻴﺠﺔ لأي دﻋﺎوى أو ﻣﻄﺎﻟﺒﺎت أو ﻏﻴﺮﻫﺎ ﻣﻦ ﻗﺒﻞ أي ﻃﺮف ﺿﺪ النادي ﺑﺴﺒﺐ أي أﺿﺮار أو إﺻﺎﺑﺎت أو ﻏﻴﺮﻫﺎ ﺑﺴﺒﺐ اﻟﻤﺸﺘﺮك أو ﻟﻬﺎ ﻋﻼﻗﺔ ﺑﺎﻟﻤﺸﺘﺮك. </li>
        <li> لا يسمح لمدربي أو موظفي النادي ببيع المكملات الغذائية مثل البروتينات والمنشطات مثل هرمونات البناء وغيرها، وفي هذه الحالة يجب إبلاغ إدارة النادي بوجود المخالفة.</li>
        <li>يمنع اصطحاب الزوار والأطفال إلى النادي، إلا بعد الحصول على الموافقة الكتابية من الشركة.</li>
        <li> يمنع إدخال الشنط داخل الصالات الرياضية، وفي حال مخالفة ذلك يحق لإدارة النادي منع المشترك من التمرين لحين وضع الشنطة في الأماكن المخصصة لها.</li>
        <li> يمنع دخول المشترك إلى الأماكن المخصصة للعاملين بالنادي مثل المكاتب واستراحات المدربين وأي أماكن معلن عن أنها مخصصة للعاملين فقط. </li>
        <li>يمنع التصوير داخل المركز.</li>
        <li>يوافق المشترك على أن يتم أخذ صورته وبصمتهأو أي علامة حيوية من أجل تفعيل الاشتراك الخاص به وحفظها لدى المركز لاستخدامها لغاية التحقق من بيانات المشترك عند الدخول للمركز.</li>
        <li> يقوم النادي بإرسال فاتورة الكترونية على البريد الالكتروني المسجل من قبل المشترك مبين به أي مبلغ يقوم بدفعه، وتكون هذه الوثيقة هي وسيلة الاثبات الوحيدة المعتمدة لدى الشركة ويتحمل المشترك المسؤولية في حال عدم مراجعة بريده الالكتروني.</li>
        <li> يجب على جميع الأعضاء التأكد من الحد الأقصى لوزن كل جهاز قبل الاستخدام، ولا يسمح باستخدام أي جهاز إذا كان وزن العضو يزيد على الحد الأقصى المسموح للجهاز.</li>
        <li>لا يحق للمشترك المطالبة بالأيام الغير مستخدمة في حال توفر الخدمة.</li>
        <li>لا يحق لأي مشترك الاعتراض على عدد المشتركين في المركز.</li>
        <li>التنازل عن الاشتراك او إيقافه مشروط بأحكام، يجب مراعاتها حسب السياسة المتبعة في الشركة وفي حالة وجود عرض ترويجي لا يحق للمشترك التنازل عن الاشتراك.</li>
        <li>تطبق رسوم التنازل عند وجود حالات استثنائية - للاشتراكات الغير قابلة للتنازل - حيث يمكن الاستثناء بالتنازل بشرط توفر ما يثبت بظرف المشترك معتمداَ على سبب يمنع المشترك من ممارسة الرياضة.</li>
        <li>يجب تطبيق أي ضرائب سارية، بما في ذلك على سبيل المثال لا الحصر ضريبة القيمة المضافة</li>
    </ul>
</li>

<li>VAT) )على الرسوم وفقًا لقوانين الضرائب السائدة في الولاية القضائية المعنية.</li>
         
            </ol>
        </div>
        
          <div class="mt-5" dir="rtl">
      <h5>توقيع العضو:</h5>
      <p>______________________________________</p>
      <h5>تاريخ:</h5>
      <p>______________________________________</p>
    </div>
    <?php endif; ?>
  </div>
     
    </div>
  </section>
 
<footer id="footer" class="footer mt-5">
<!-- Floating WhatsApp Button -->
<a href="https://wa.me/966500664492" class="whatsapp-btn">
  <i class="bi bi-whatsapp"></i> <!-- WhatsApp Icon -->
</a>

   

    <div class="footer-legal text-center">
      <div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">

        <div class="d-flex flex-column align-items-center align-items-lg-start">
          <div class="copyright">
            &copy; Copyright <strong><span>Fitness Basis</span></strong>. All Rights Reserved
          </div>
          
        </div>

        <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
          <!--<a href="#" class="twitter"><i class="bi bi-twitter"></i></a>-->
          <!--<a href="#" class="whatsapp"><i class="bi bi-whatsapp"></i></a>-->
          <a href="https://www.instagram.com/fitness_basis" class="instagram"><i class="bi bi-instagram"></i></a>
         
         <a href="https://www.tiktok.com/@fitness.basis?_t=8qEu4XVpxvL&_r=1" class="linkedin" target="_blank">
    <i class="bi bi-tiktok"></i>
</a>

        </div>

      </div>
    </div>

  </footer><!-- End Footer -->
  
</body>
</html>
