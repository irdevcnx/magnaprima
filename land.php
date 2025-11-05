<?php 
	include("header.php");
?>
<style>
@media (max-width: 640px){
.metro .tile.double-vertical3 {
    width: 100%;
    max-width: 900px;
    height: 900px;
}
}
@media (max-width: 480px){
#abc{
	height:700px !important;
}
#abcd{
width:100% !Important;
}

}
@media (max-width: 360px){
#abc{
	height:720px !important;
}

}
@media (max-width: 320px){
#abc{
	height:760px !important;
}

}
.feedback_left{
width:32%;
float:left;
}

.feedback_right{
width:68%;
float:left;
}

input{
width:100%;
}
</style>
<div class="container">
<script language="javascript" src="Script/jquery-1.4.4.min.js"></script>
            <div class="tile double-vertical3" id="abc">
		<div class="tile-status1" style="margin:4% 10%;">
			<span class="name">Land Proposal</span>
			<span class="text">
			<p>We invite land owners interested in the outright sale of their land or for joint venture purposes to send us more details. Kindly complete the form below and our team will contact you in due time.</p>
<p>Thank you. </p>
<div class='feedback_outer'>
	<div class='feedback_inner'>
		<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Name * : </p>
			</div>
			<div class="feedback_right">
			<input type='text' class='name1' /><br/>
			</div>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Office No * : </p>
			</div>
			<div class="feedback_right">
			<input type='text' class='officeno' /> e.g: 0358822000<br/>
			</div>
			</div>
			<div class="feedback_left">
				<p>Mobile No * :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class='mobileno' /> e.g: 60123456789<br/>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Email * :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class='email' /><br/>
			</div>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Location of Land * :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class='location' /><br/>
			</div>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Proposal * :</p>
			</div>
			<div class="feedback_right">
			<select class="proposal1" id="abcd" >
					<option value="" selected="selected"></option>
					<option value="Land Sale">Land Sale</option>
					<option value="Joint Venture">Joint Venture</option>
				</select>Others : <input type='text' class='proposal2' style="width: 222px;" id="abcd"/>
			</div>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Land Size :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class="size" /><br/>
			</div>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Asking Price :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class="price" />
			</div>
			</div>
		
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Tenure :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class="tenure" />
			</div>
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Lot No :</p>
			</div>
			<div class="feedback_right">
			<input type='text' class="lot"/>
			</div>	
			</div>
			<div style="width:100%;float:left;">
			<div class="feedback_left">
			<p>Category of Land Use :</p>
			</div>
			<div class="feedback_right">
			<select class="land1" id="abcd">
					<option value="" selected="selected"></option>
					<option value="Agriculture">Agriculture</option>
					<option value="Industrial">Industrial</option>
					<option value="Residential">Residential</option>
					<option value="Commercial">Commercial</option>
				</select>
			Others :<input type='text' class="land2" id="abcd" style="    width: 222px;"/>
			</div>
			</div>
			<div style="width:100%;float:left;">	
			<div class="feedback_left">
			<p>Comment *  :</p>
			</div>
			<div class="feedback_right">
			<textarea rows="5" cols="50" class="comment" style="width: 100%;"></textarea>
			</div>	
			</div>
		<br/><br/>
		<div style='width:100%;float:left;    padding-top: 3%;'><input type='submit' style='float:left;width:49%;' value='Submit' onClick='submit_contact_form()' /><input type='submit' style='float:left;margin-left:2%;width:49%;' value='Reset' onClick='submit_contact_form_reset()' /></div>
		</div></div>
			</span>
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
	 <div class="tile half bg-darkBlue">
                    <div class="tile-content image">
                    
                    <img src="http://www.magnaprima.com.my/images/banner/career_resized.png" />
                    </div>
            </div>	
		  
	
    	
</div>

<?php 
	include("footer.php");
?>

<script>
function submit_contact_form(){
	var name1 = $(".name1").val();
	var office_no = $(".officeno").val();
	var mobile_no = $(".mobileno").val();
	var email = $(".email").val();
	var location = $(".location").val();
	var proposal1 = $(".proposal1").val();
	var proposal2 = $(".proposal2").val();
	var land_size = $(".size").val();
	var price = $(".price").val();
	var tenure = $(".tenure").val();
	var lot = $(".lot").val();
	var land1 = $(".land1").val();
	var land2 = $(".land2").val();
	var comment = $(".comment").val();

	if(name1!='' && office_no!='' && mobile_no!='' && email!='' && location!='' && (proposal1!='' || proposal2!='') && comment!=''){
		$.post('land_db.php', {name1:name1, office_no:office_no, mobile_no:mobile_no, email:email, location:location, proposal1:proposal1, proposal2:proposal2, land_size:land_size, price:price, tenure:tenure, lot:lot, land1:land1, land2:land2, comment:comment}, function(data) {												
			//alert(land_size);
			if(data == 1){
				alert("Thanks for responding to this form. Your responses have been submitted.");
				window.location.replace("land.php");
			}else if(data == 2){
				alert("Service is temporary unavailable. Please try again later.");	
			}
		});			
	}else{
		if(name1==''){
			alert("Please enter your name.");
			$(".name1").focus();
			return false;
		}
		if(office_no==''){
			alert("Please enter your office no.");
			$(".officeno").focus();
			return false;
		}
		if(mobile_no==''){
			alert("Please enter your mobile no.");
			$(".mobileno").focus();
			return false;
		}
		if(email==''){
			alert("Please enter your Email Address.");
			$(".email").focus();
			return false;
		}
		if(location==''){
			alert("Please enter your location of land.");
			$(".location").focus();
			return false;
		}
		if(proposal1=='' && proposal2==''){
			alert("Please enter your proposal.");
			$(".proposal1").focus();
			$(".proposal2").focus();
			return false;
		}
		if(comment==''){
			alert("Please enter your comment.");
			$(".comment").focus();
			return false;
		}
		
	}
	
	
}

function submit_contact_form_reset(){
	$(".name1").val("");
	$(".officeno").val("");
	$(".mobileno").val("");
	$(".email").val("");
	$(".location").val("");
	$(".proposal1").val("");
	$(".proposal2").val("");
	$(".size").val();
	$(".price").val();
	$(".tenure").val();
	$(".lot").val();
	$(".land1").val();
	$(".land2").val();
	$(".comment").val("");
}	
</script>