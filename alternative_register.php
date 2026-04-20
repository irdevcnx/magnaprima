
<script language="javascript" src="Script/jquery-1.4.4.min.js"></script>
<script>

function inputOver(_field,_str){
	//alert(_field);
	var re = new RegExp(_str,'i');
	if(re.test(_field.value)){
		_field.value = "";
		_field.focus();
	}
}
function inputOut(_field,_str){
	var re = / /gi;
	var re = new RegExp(_str,'i');
	if(_field.value.replace(re,"")==""||re.test(_field.value)){
		_field.value = _str;
		_field.blur();
	}
}

</script>
<style>
.register_table{font-family: Arial,Helvetica,sans-serif;font-size: 11px;margin-left:5px;color:#666;}
.register_table input{font-family: Arial,Helvetica,sans-serif;font-size: 11px;margin-left:5px;color:#666;}
.register_table select{font-family: Arial,Helvetica,sans-serif;font-size: 11px;margin-left:5px;color:#666;}
</style>

<table class='register_table' border='0' style='margin-left:-10px;' cellpadding='3'>
	<tr>
		<td>Name</td><td>:</td>
		<td><input type="text" id="nameA" class='feedbackname' name="name" value="- Enter your name -" 
		onMouseOver="inputOver(this,'- Enter your name -');" onMouseOut="inputOut(this,'- Enter your name -');" class="grayText" /></td>
		
	</tr>
	<tr>
		<td>Email</td><td>:</td>
		<td><input type="text" id="nameB" class='feedbackemail' name="email" value="- Enter your email -" 
		onMouseOver="inputOver(this,'- Enter your email -');" onMouseOut="inputOut(this,'- Enter your email -');" class="grayText" /></td>
	</tr>
	<tr>
		<td>Mobile No</td><td>:</td>
		<td><input type="text" id="nameC" class='feedbackhp' name="hp" value="- Enter your mobile no -" 
		onMouseOver="inputOver(this,'- Enter your mobile no -');" onMouseOut="inputOut(this,'- Enter your mobile no -');" class="grayText" /></td>
	</tr>
	<tr>
		<td>Location</td><td>:</td>
		<td>
		<?php 
			echo "<select class='feedbacklocation'>";
				echo "<option value=''>Select Location</option>";
				echo "<option value='Klang Valley'>Klang Valley</option>";
				//echo "<option value='Penang'>Penang</option>";
				//echo "<option value='Ipoh'>Ipoh</option>";
				echo "<option value='Overseas'>Overseas</option>";
				echo "<option value='Others'>Others</option>";
			echo "</select>";
		?>
		</td>
	</tr>
	<tr>
		<td colspan='3'><div style='width:100%;height:5px;'></div>Property Type:</td>
	</tr>
	<tr>
		<td colspan='3'>
		<?php 
		function is_odd( $int )
		{
		  return( $int & 1 );
		}
		echo "<div class='feedback_content' style='margin-top:10px;'>";
			$type = array("Bungalows","Semi-detached", 'Terraced Home',"Zero Lot Bungalow","Condominiums","Retail / Shop Offices");
			echo "<div style='border:0px solid black;float:left;width:250px;margin-left:-4px;margin-top:-10px;'>";
			
			echo "<table class='register_table'>";
			$j=1;
			for($i = 0; $i<count($type); $i++){
				
				if($j==1){
					echo "<tr>";
				}
				if($j==1){
					echo "<td>";
						echo "<input type='checkbox' class='type' name='type' value='".$type[$i]."' />";
					echo "</td>";
					echo "<td>";
						echo $type[$i];
					echo "</td>";
				}
				if($j==2){
					echo "<td>";
						echo "<input type='checkbox' class='type' name='type' value='".$type[$i]."' />";
					echo "</td>";
					echo "<td>";
						echo $type[$i];
					echo "</td>";
					
				}
				if($j==2){
					echo "</tr>";
				}
				/*
				if( is_odd($i) )
				{
				  //$width = '54';
				}
				else
				{
				 // $width = '45';
				}
	
				echo "<div style='border:1px solid black;float:left; width:".$width."%;'>";
					echo "<div style='border:1px solid black;float:left; width:10%;'>";
						echo "<input type='checkbox' class='type' name='type' value='".$type[$i]."' />";
					echo "</div>";
					echo "<div style='border:1px solid black;float:left; width:70%;'>";
						echo '&nbsp;&nbsp;'.$type[$i];
					echo "</div>";
				echo "</div>";
				*/
				if($j==1){
					$j++;
				}else{
					$j=1;
				}
			}
			echo "</table>";
			echo "</div>";
			//echo "<pre>";
			//print_r($type);
		echo "</div>";
		echo "<div style='width:30%;float:right;border:0px solid black;'>";
	
			echo "<input type='submit' style='float:left;' value='Submit' onClick='submit_contact_form()'></input>";
       		//echo "<input type='submit' style='float:left;margin-left:10px;' value='Reset' onClick='submit_contact_form_reset()'></input>";
		
       	echo "</div>";
		?>
		</td>
	</tr>

</table>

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

	if((name!=''||name!='- Enter your name -')  && (email!='' || email!='- Enter your email -') && hp!='' && loc!='' && type!=''){
		
		$.post('register_db.php', {name:name, email:email, hp:hp, loc:loc, type:type}, function(data) {												
			//alert(data);
			if(data == 1){
				alert("Thanks for responding to this form. Your responses have been submitted.");
				window.location.replace("alternative_register.php");
			}else if(data == 2){
				alert("Service is temporary unavailable. Please try again later.");	
			}
		});			
	}else{
		if(name==''|| name == '- Enter your name -'){
			alert("Please enter your name.");
			$(".feedbackname").val('');
			$(".feedbackname").focus();
			return false;
		}
		if(email=='' || email == '- Enter your email -'){
			alert("Please enter your Email Address.");
			$(".feedbackemail").val('');
			$(".feedbackemail").focus();
			return false;
		}
		if(hp=='' || hp == '- Enter your mobile no -'){
			alert("Please enter your HP.");
			$(".feedbackhp").val('');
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