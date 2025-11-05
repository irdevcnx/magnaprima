<?php
include("header.php");
?>
<style>
.annual-report-bottom{
	width:160px;
	height:200px;
	border:0px solid black;
	float:left;
}
.pre-annual-report_img{
	width:80px;
	height:110px;
	border:2px solid #BDBDBD;
}

.metro .tile .brand, .metro .tile .tile-status1 {
    position: absolute;
    /* bottom: 0; */
    /* left: 0; */
    /* right: 0; */
    /* min-height: 29px; */
    margin: 10% 20%;
    width: 60%;
}
</style>
<div class="container">

			<div class="tile double-horizontal bg-lightBlue">
			<div class="tile-content image">
			<img alt="" src="images/information request.png">
			<div class="tile-status2">
			<span class="name">Information Request</span>
			<br/>
			<img alt="" src="images/line.png" style="height: 3px; width: 50%;">
				<br/>	<br/>
			<span class="text">
			<a href="contact.php" class="home_link" id="link_active">IR Contact ></a>
			<br/><br/>
			<a href="email.php" class="home_link"  >Email Alert Subscription ></a>
			
			</span>
			</div>
			</div>

			</div>
			  <a href="javascript:history.back();"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-back.png">
                       <span class="link">Back</span>
                </div>
            </div>	
            </a>
            
           <a href="<?=$corp_link?>index.php"><div class="tile  half">
                    <div class="tile-content icon">
                    <img src="images/icon-home.png">
                       <span class="link">Home</span>
                </div>
            </div>	</a>
            
             
            
           <div class="tile triple bg-darkBlue">
            <div class="tile-status1">
			
			<span class="name">IR Contact</span>
			<span class="text">
			<?php 
			echo "The Investor Relations department strives to provide investors with comprehensive, accurate and transparent information. We welcome to you to contact us for any investor-related enquiries and/or to provide any feedback.
			<br/>
			For investor enquiries, please contact:<br/>";
			echo "<table style='margin-left:-7px;width:99%;background:none;margin-left:-2px;' border='0' cellpadding='1'>";
			echo "<tr>";
			echo "<td colspan='3'>Ms. Jacqueline Anthonysamy</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td colspan='3'>Corporate Communications Manager</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td colspan='3'>
				<div style='margin-top:10px;font-weight:900;'>Magna Prima Berhad</div>
				Lot No.C-G11 & C-G12, Block C<br/>
				Jalan Persiaran Surian, Palm Spring @ Damansara<br/>
				47810 Kota Damansara, Petaling Jaya<br/>
			  </td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td width='41'>Tel</td><td width='6px'>:</td><td>+603 7805 5505</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td width='41'>Fax</td><td>:</td><td>+603 7803 5270</td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td width='41'>Email</td><td>:</td><td><a href='mailto:jacqueline@magnaprima.com.my'>jacqueline@magnaprima.com.my</a></td>";
			echo "</tr>";
			echo "</table>";
				
			?>
			
			</span>
			</div>
            </div>
            
            
            
</div>


<?php
include("footer.php");
?>

