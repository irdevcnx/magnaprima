<?php
include("header.php");
echo '<p class="title">LOCATION MAP</p>';

echo "<table style='margin-left:-3px;'>";
	echo "<tr>";
		echo "<th align='left' colspan='3'>";
			echo "Magna Prima Berhad";
		echo "</th>";
	echo "</tr>";
	echo "<tr>";
		echo "<td colspan='3'>";
			echo "Lot No. C-G-11 & C-G12, Block C<br/>Jalan Persiaran Surian, Palm Spring @ Damansara<br/>47810 Kota Damansara, Petaling Jaya<br/>";
		echo "</td>";
	echo "</tr>";
	echo "<tr>";
			echo "<td width='41px'>Tel</td><td width='6px'>:</td><td>+603 7805 5505</td>";
	echo "</tr>";
	echo "<tr>";
			echo "<td>Fax</td><td>:</td><td>+603 7803 5270</td>";
	echo "</tr>";
	echo "<tr>";
		echo "<td>";
			echo "E-mail</td><td>:</td><td><a href='mailto:enquiry@magnaprima.com.my'>enquiry@magnaprima.com.my</a>";
		echo "</td>";
	echo "</tr>";
	
echo "</table>";

?>
<p><a href='location.php' target='_blank' style='margin-top:20px;'>Click here to enlarge map</a></p>
<div id="image_holder">
	<img src="images/location_map.png" width='660' align="left" style='border:2px solid #BDBDBD;'/>
</div>


<?php 
include("footer.php");
?>