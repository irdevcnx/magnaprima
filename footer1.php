</body>
<script type="text/javascript" src="js/jquery-1.8.0.min.js"></script>
<script type="text/javascript" src="js/script.js"></script>


<script type="text/javascript" src="fancybox/source/jquery.fancybox.js?v=2.1.3"></script>
<script type="text/javascript">
	
	$(document).ready(function() {
		$(".fancybox").fancybox({
		});	
	});
</script>
<link rel="stylesheet" type="text/css" href="fancybox/source/jquery.fancybox.css?v=2.1.2" media="screen" />

  <script src="slick/slick.js" type="text/javascript" charset="utf-8"></script>
  <script type="text/javascript">
    $(document).on('ready', function() {
    	$('.autoplay').slick({
    			dots: false,
    			arrows: false,
    		  slidesToShow: 1,
    		  slidesToScroll: 1,
    		  autoplay: true,
    		  autoplaySpeed:5000,
    		  listWidth:'100%'
    		});
    	$('.responsive').slick({
    		  dots: false,
    		  infinite:true,
    		  speed: 300,
    		  slidesToShow: 3,
    		  slidesToScroll: 4,
    		  responsive: [
    		    {
    		      breakpoint: 1024,
    		      settings: {
    		        slidesToShow: 2,
    		        slidesToScroll: 2,
    		        infinite: true,
    		        dots: true
    		      }
    		    },
    		    {
    		      breakpoint: 600,
    		      settings: {
    		        slidesToShow: 2,
    		        slidesToScroll: 2
    		      }
    		    },
    		    {
    		      breakpoint: 480,
    		      settings: {
    		        slidesToShow: 1,
    		        slidesToScroll: 1
    		      }
    		    }
    		    // You can unslick at a given breakpoint now by adding:
    		    // settings: "unslick"
    		    // instead of a settings object
    		  ]
    		});
    						
    });
  </script>
  
  <?php
if($_SERVER['HTTP_HOST'] == "www.magnaprima.com.my" || $_SERVER['HTTP_HOST'] == "magnaprima.com.my")
{
include 'web_analytic_tracking_code.php';

}?>