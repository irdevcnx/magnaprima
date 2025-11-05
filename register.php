
<style>
.feedback_outer{
	width:100%;float:left;
	margin-bottom:10px;
	margin-top:10px;
}
.feedback_title{
	width:25%;
	float:left;
	padding-bottom:5px;
}
.feedback_content{
	width:75%;
	float:left;
	padding-bottom:5px;
}

input,select{
width:100%;
}
</style>
<?

//echo '<p>We make it easy for you to contact us. Please fill up the form below so that we could extend our services to you.</p>';

echo "<div class='feedback_outer'>";

		echo "<div class='feedback_title' >";
			echo "Name:";
		echo "</div>";
		echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbackname'>";
		echo "</div>";
		
		echo "<div class='feedback_title'>";
			echo "Email:";
		echo "</div>";
		echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbackemail'>";
		echo "</div>";
		
		echo "<div class='feedback_title'>";
			echo "Mobile No:";
		echo "</div>";
		echo "<div class='feedback_content'>";
			echo "<input type='text' class='feedbackhp'>";
		echo "</div>";
		
		echo "<div class='feedback_title'>";
			echo "Location:";
		echo "</div>";
		echo "<div class='feedback_content'>";
			echo "<select class='feedbacklocation'>";
				echo "<option value=''>Select Location</option>";
				echo "<option value='Klang Valley'>Klang Valley</option>";
				//echo "<option value='Penang'>Penang</option>";
				//echo "<option value='Ipoh'>Ipoh</option>";
				echo "<option value='Overseas'>Overseas</option>";
				echo "<option value='Others'>Others</option>";
			echo "</select>";
		echo "</div>";
		
		
		
		echo "<div class='feedback_title' style='margin-top:10px;'>";
			echo "Property Type:";
		echo "</div>";
		echo "<div class='feedback_content' style='margin-top:10px;'>";
			$type = array("Bungalows","Retail","Semi-detached", 'Soho','Terraced Home', 'Factory',"Townhouses","Zero Lot Bungalow","Condominium","Courtyard Villa","Shop Offices","Service Apartment","Office");
			echo "<div style='border:0px solid black;float:left;width:100%;margin-left:-3px;'>";
			for($i = 0; $i<count($type); $i++){
				echo "<div style='border:0px solid black;float:left; width:50%;'>";
					echo "<div style='border:0px solid black;float:left; width:10%;padding:1%;'>";
						echo "<input type='checkbox' class='type' name='type' value='".$type[$i]."' />";
					echo "</div>";
					echo "<div style='border:0px solid black;float:left; width:86%;padding:1% 3%;'>";
						echo ''.$type[$i];
					echo "</div>";
				echo "</div>";
			}
			echo "</div>";
			//echo "<pre>";
			//print_r($type);
		echo "</div>";
		
		echo "<div style='width:100%;float:left;'>";
		
			echo "<input type='submit' style='float:left;width:48%;' value='Submit' onClick='submit_contact_form()'></input>";
       		echo "<input type='submit' style='float:left;width:48%;margin-left:2%;' value='Reset' onClick='submit_contact_form_reset()'></input>";
		
       	echo "</div>";
		
echo "</div>";


?>

<script>
function submit_contact_form(){
	var name = $(".feedbackname").val();
	var email = $(".feedbackemail").val();
	var hp = $(".feedbackhp").val();
	var loc = $(".feedbacklocation").val();

	var type = new Array();
	$(".type:checked").each(function(i) {
		if($(this).val()!=''){
			type.push($(this).val());
		}
	});

	if(name!='' && email!='' && hp!='' && loc!='' && type!=''){
		
		$.post('register_db.php', {name:name, email:email, hp:hp, loc:loc, type:type}, function(data) {												
			//alert(data);
			if(data == 1){
				alert("Thanks for responding to this form. Your responses have been submitted.");
				//window.location.replace("register.php");
				("<meta http-equiv='refresh' content='1'>"); 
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
		if(loc==''){
			alert("Please select location.");
			$(".feedbacklocation").focus();
			return false;
		}
		if(type==''){
			alert("Please select property type.");
			return false;
		}
		
	}
	
	
}

function submit_contact_form_reset(){
	$(".feedbackname").val("");
	$(".feedbackemail").val("");
	$(".feedbackhp").val("");
	$(".feedbacklocation").val("");
	$(".type").attr('checked', false);
}	
</script>