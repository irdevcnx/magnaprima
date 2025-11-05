<?php 
	include("header.php");
?>
<style>
@media (max-width: 480px) {

#abc {

      height: 620px !important;
}

#abcd {

     margin:10% !important;
}
}
@media (max-width: 360px) {

#abc {

      height: 610px !important;
}

}

input{
width:100%;
}
</style>
<div class="container">
 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    <div class="tile-status2" style="height:50%;top:25%;">
			<span class="name">Feedback</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				
			</div>
                    <img src="images/feedback.jpg" />
                    </div>
            </div>
            <div class="home_back">
 <a href="javascript:history.back();"><div class="tile  half bg-darkBlue">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	</a> 
		<a href="index.php" onclick="javascript:location.href='index.php'"><div class="tile half bg-blue">
                 <div class="tile-content icon">
                    <img src="images/icon-home.png">
                    <span class="link">Home</span>
                </div>
            </div>	</a>
	</div>
					
		
            <div class="tile triple" style="height: 580px;" id="abc">
		<div class="tile-status1" style="margin: 5% 10%;" id="abcd">
			
			<span class="text">
			<?php 
			echo '<p>We make it easy for you to contact us. Please fill up the form below so that we could extend our services to you.</p>';
			
			echo "<div class='feedback_outer'>";
			echo "<div class='feedback_inner'>";
			echo "<div class='feedback_title' >";
			echo "Name<div style='float:right;padding-right:30px;'></div>";
			echo "</div>";
			echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbackname'>";
			echo "</div>";
			
			echo "<div class='feedback_title'>";
			echo "E-mail<div style='float:right;padding-right:30px;'></div>";
			echo "</div>";
			echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbackemail'>";
			echo "</div>";
			
			echo "<div class='feedback_title'>";
			echo "HP<div style='float:right;padding-right:30px;'></div>";
			echo "</div>";
			echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbackhp'>";
			echo "</div>";
			
			echo "<div class='feedback_title'>";
			echo "Tel<div style='float:right;padding-right:30px;'></div>";
			echo "</div>";
			echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbacktel'>";
			echo "</div>";
			
			echo "<div class='feedback_title'>";
			echo "Subject<div style='float:right;padding-right:30px;'></div>";
			echo "</div>";
			echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbacksubject'>";
			echo "</div>";
			
			echo "<div class='feedback_title'>";
			echo "Message<div style='float:right;padding-right:30px;'></div>";
			echo "</div>";
			echo "<div class='feedback_content'>";
			echo "<textarea class='feedbackmessage' cols='50' rows='5' style='width:100%;'></textarea>";
			echo "</div>";
			
			echo "<div style='width:100%;float:left;'><br/>";
			
			echo "<input type='submit' style='float:left;width:48%' value='Submit' onClick='submit_contact_form()'></input>";
			echo "<input type='submit' style='float:left;margin-left:2%;width:48%;' value='Reset' onClick='submit_contact_form_reset()'></input>";
			
			echo "</div>";
			echo "</div>";
			echo "</div>";
			
			echo '<p>&nbsp;</p>';
			echo '<p>Alternatively, you may contact us by telephone as follows:</p>';
			echo "<div class='feedback_outer'>";
			//echo "<div class='feedback_title'>Customer Service Representative</div><div class='feedback_content'>: Ms. Jacqueline Anthonysamy</div>";
			echo "<div class='feedback_title'>Telephone</div><div class='feedback_content'>: +603 5022 5555</div>";
			//echo "<div class='feedback_title'>E-mail </div><div class='feedback_content'>: <a href='mailto:jacqueline@magnaprima.com.my'>jacqueline@magnaprima.com.my</a></div>";
			echo "</div>";
			echo '<p>*Please note that our office hours are from Monday to Friday, 8.30am to 6pm.</p>';
			?>
			
			</span>
			</div>
		</div>
       
      
		  
	
    	
</div>

<?php 
	include("footer.php");
?>



<script>
function submit_contact_form(){
	var name = $(".feedbackname").val();
	var email = $(".feedbackemail").val();
	var hp = $(".feedbackhp").val();
	var tel = $(".feedbacktel").val();
	var subject = $(".feedbacksubject").val();
	var message = $(".feedbackmessage").val();

	if(name!='' && email!='' && hp!='' && tel!='' && subject!='' && message!=''){
		
		$.post('feedback_db.php', {name:name, email:email, hp:hp, tel:tel,subject:subject, message:message}, function(data) {												
			//alert(name+email+hp+tel+subject+message);
			if(data == 1){
				alert("Thanks for responding to this form. Your responses have been submitted.");
				window.location.replace("feedback.php");
			}else if(data == 2){
				alert("Service is temporary unavailable. Please try again later.");	
			}
		});			
	}else{
		if(name==''){
			alert("Please enter your name.");
			$(".feedbackname").focus();
			return false;
		}
		if(email==''){
			alert("Please enter your Email Address.");
			$(".feedbackemail").focus();
			return false;
		}
		if(hp==''){
			alert("Please enter your HP.");
			$(".feedbackhp").focus();
			return false;
		}
		if(tel==''){
			alert("Please enter your Tel.");
			$(".feedbacktel").focus();
			return false;
		}
		if(subject==''){
			alert("Please enter your Subject.");
			$(".feedbacksubject").focus();
			return false;
		}
		if(message==''){
			alert("Please enter your Message.");
			$(".feedbackmessage").focus();
			return false;
		}
		
	}
	
	
}

function submit_contact_form_reset(){
	$(".feedbackname").val("");
	$(".feedbackemail").val("");
	$(".feedbackhp").val("");
	$(".feedbacktel").val("");
	$(".feedbacksubject").val("");
	$(".feedbackmessage").val("");
	
}	
</script>