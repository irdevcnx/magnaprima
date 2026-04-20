<? require_once '../s/dbconn.php'; ?>
<? require_once '../s/emailvalidator.php'; ?>
<script>
function inputOver(_field,_str){
	var re = new RegExp(_str,'i');
	if(re.test(_field.value)){
		_field.className = "blackText";
		_field.value = "";
		_field.focus();
	}
}

function inputOut(_field,_str){
	var re = / /gi;
	var re = new RegExp(_str,'i');
	if(_field.value.replace(re,"")==""||re.test(_field.value)){
		_field.className = "grayText";
		_field.value = _str;
		_field.blur();
	}
}

function checkNameEmpty(_field){
	if (_field.value=="- Enter your name -" || _field.value=="" ){
		alert('Please enter your name');
		return false;
	}
	return v2.exec();
}

</script>
<style type="text/css">
<!--
.grayText{color:#666;font-family: Arial,Helvetica,sans-serif;font-size: 11px;}
.blackText{color:#000000;font-family: Arial,Helvetica,sans-serif;font-size: 11px;}
-->
</style>


<form name="myform2" id="myform2" action="../s/mailProcess.php" onsubmit="return checkNameEmpty(document.myform2.nameA)" method="post" >
    <input id="source" name="source" value="<?=$companyID?>" type="hidden"/>
	<?
	foreach ($companyItem as $i => $value) {
		echo "<input id=\"".$i	."\" name=\"".$i ."\" value=\"".$companyItem[$i]."\"  type=\"hidden\"/>\n";
}
?>
    <table border="0" cellspacing="0" cellpadding="0" width="160" align="right" style="font-family: Arial,Helvetica,sans-serif;font-size: 11px;margin-left:5px;">
      <tr>
        <td align="left" colspan="2" id="t_name1"><input type="text" id="nameA" name="name" style="width:155px; margin-bottom:3px; " value="- Enter your name -" 
		onMouseOver="inputOver(this,'- Enter your name -');" onMouseOut="inputOut(this,'- Enter your name -');" class="grayText" /></td>

      </tr>
      <tr>
        <td align="left" colspan="2"><select name="iid" style="width:160px; margin-bottom:3px; "  class="grayText">
		<? 
		include("../s/emailAlertSelectList.php");
		?>
        </select>        </td>

      </tr>
      <tr>
        <td  colspan="2" align="left" id="t_email1"><input type="text" name="email1" style="width:155px; "  value="- Enter your email -" 
		onMouseOver="inputOver(this,'- Enter your email -');" onMouseOut="inputOut(this,'- Enter your email -');" class="grayText" /></td>
        
      </tr>
      <tr><td align="right" valign="middle" style="padding-top:3px;"><input name="image" type="image" src="images/email_submit.png" width="48" height="11" class="more"/>&nbsp;&nbsp;&nbsp;<img src="images/submit_arrow.png" width="5" height="9" border="0"  /></td></tr>
    </table>
    
  </form>

 
 <script language="JavaScript">


// form fields description structure
var a_fields2 = {
	'email1':{'l':'Email','r':true,'f':'email','t':'t_email1'}
},

o_config2 = {
	'to_disable' : ['Submit', 'Reset'],
	'alert' : 1
}

// validator constructor call
var v2 = new validator('myform2', a_fields2, o_config2);
 </script>
