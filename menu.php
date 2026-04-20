<?php 
include("link.php");
?>
<div id="menu_bg" >
	<div id="new_menu_main" align="left" style='border:0px solid black; '>
		<?php if($mobile_browser == true){
			$width='980';
			$last_menu = 'margin-left:-150px;';
		}else{
			$width='1000';
			$last_menu = 'margin-left:-270px;';
		}?>
		<table border='0' width='<?echo $width;?>' style='position:absolute;z-index:9999'>
			<tr>
				<td>
					<li class="new_menuFirst underline_effect linkc">
						<?php 
						
						echo "<a style='color:white;text-decoration:none;' href='$co_link"."index.php'>HOME</a>";
						?>
					</li>	
				</td>
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>	
					
					<li class="new_menu underline_effect">ABOUT US
		            	<div class='submenu'>
		           			<table border='0' class='submenu-table' cellpadding='11'>
		           				<tr>
		           					
		           					<th style='background:#0B610B;'>Company Background</th>
		           					<th style='background:#0B610B;'>Corporate Structure</th>
		           					<th style='background:#0B610B;'>Board of Directors</th>
		           					<th style='background:#0B610B;'>Achievements</th>
								<th style='background:#0B610B;'>CSR</th>
		           				</tr>
		           				<tr>
		           				
		           					<td valign="top">
		           						<div class='inner_submenu'>
			           						<?php 
			           						echo "<div class='border_submenu'>&#8226; <a href='$co_link"."background.php' class='sub_link'>Company Background</a></div>";
		           							?>
			           					</div>
		           					</td>
		           					<td valign="top">	
		           						<div class='inner_submenu'>
		           							<?php 
			           						echo "<div class='border_submenu'>&#8226; <a href='$co_link"."corporate-structure.php' class='sub_link'>Corporate Structure</a></div>";
		           							?>
			           					</div>
		           					</td>	
		           					<td valign="top">
		           						<div class='inner_submenu'>
		           							<?php 
			           						echo "<div class='border_submenu'>&#8226; <a href='$co_link"."bod.php' class='sub_link'>Board of Directors</a></div>";
		           							?>
			           					</div>
		           					</td>
		           					<td valign="top">	
		           						<div class='inner_submenu'>
		           							<?php 
			           						echo "<div class='border_submenu'>&#8226; <a href='$co_link"."achievements.php' class='sub_link'>Achievements</a></div>";
		           							?>
			           					</div>
		           					</td>
<td valign="top">	
		           						<div class='inner_submenu'>
		           							<?php 
					echo "<div class='border_submenu'>&#8226; <a href='$co_link"."pdf/CSR write up - kuantan.pdf' target='_blank' class='sub_link'>Relief for Victims</a></div>";
echo "<div class='border_submenu'>&#8226; <a href='$co_link"."pdf/A Visit to the Kids Centre_december_CSR.pdf' target='_blank' class='sub_link'>Fun with Kids</a></div>";
					?>
			           					</div>
		           					</td>
		           				</tr>
		           			</table>
		            	</div>
		            </li>
				</td>
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>
					
		            <li class="new_menu underline_effect">INVESTOR RELATIONS
		            	<div class='submenu'>
		            		<table border='0' class='submenu-table' cellpadding='11'>
		           				<tr>
		           					<th style='background:#0B610B;'>Corporate Governance</th>
		           					<th style='background:#0B610B;'>Financial Information</th>
		           					<th style='background:#0B610B;'>Information/Tools</th>
		           					<th style='background:#0B610B;'>Announcements</th>
		           					<th style='background:#0B610B;'>Information Request</th>
		           				</tr>
		           				<tr>
		           				<td>
		           						<div class='inner_submenu_ir'>
			           						<?php 
			           						
			           						echo "<div class='border_submenu'>&#8226; <a href='pdf/Terms-of-Reference-audit-committee.pdf' target='_blank' class='sub_link'>Audit Committee</a></div>";
			           						
			           						echo "<div class='border_submenu'>&#8226; <a href='pdf/terms-of-reference-nomination-committee.pdf' target='_blank' class='sub_link'>Nomination Committee</a></div>";
			           						?>		
		           						</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu_ir'>
			           						<?php 
			           						
			           						echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."annual-report.php' class='sub_link'>Annual Reports</a></div>";
			           						
			           						echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."qtr-report.php' class='sub_link'>Quarterly Reports</a></div>";
			           						?>		
		           						</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu_ir'>
		           						<?php 
			           						echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."interactivechart.php' class='sub_link'>Stock Chart</a></div>";
			           						echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."analyst_report.php' class='sub_link'>Analyst Reports</a></div>";
			           						echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."shareholding.php' class='sub_link'>Shareholdings</a></div>";
		           						?>
			           					</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu_ir'>
		           						<?php 
			           						echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."announcement.php' class='sub_link'>Announcements</a></div>";
		           						?>
			           					</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu_ir'>
		           						<?php
		           							echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."contact.php' class='sub_link'>IR Contact</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$ir_link"."email.php' class='sub_link'>Email Alert Subscription</a></div>";
		           						?>
		           						</div>
		           					</td>
		           				</tr>
		           			</table>
		            	</div>
		            </li>
				</td>
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>
		             <li class="new_menu underline_effect linkc">
           		 	<?php 
           		 	
           		 	echo "<a href='$co_link"."property.php' style='color:white; text-decoration:none;' >PROPERTIES</a>";
           		 	?>
           		 	</li>
				</td>
				<td><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>
		            <li class="new_menu underline_effect">CONSTRUCTION
		            	<div class='submenu'>
		            		<table border='0' class='submenu-table' cellpadding='11'>
		           				<tr>
		           					<th style='background:#0B610B;'>About US</th>
		           					<th style='background:#0B610B;'>Residential & Commercial Developement</th>
		           					<th style='background:#0B610B;'>Civil Engineering</th>
		           				</tr>
		           				<tr>
		           					<td>
		           						<div class='inner_submenu_construction'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."about_us.php' class='sub_link'>About US</a></div>";
		           							?>
		           						</div>	
		           					</td>
		           					<td>
		           						<div class='inner_submenu_construction'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_the_avare.php' class='sub_link'>The Avare</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_magna_ville.php' class='sub_link'>Magna Ville</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_prima_u1.php' class='sub_link'>Prima U1</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_boulevard_business_park.php' class='sub_link'>Boulevard Business Park</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_metro_prima.php' class='sub_link'>Metro Prima</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_one_sierra.php' class='sub_link'>One Sierra</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_alam_d16.php' class='sub_link'>Alam D'16</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."construction_seri_jalil.php' class='sub_link'>Seri Jalil</a></div>";
		           						 	?>
		           						</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu_construction'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."leisure_developement.php' class='sub_link'>Leisure Dev</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."infrastructure_dev.php' class='sub_link'>Infrastructure Dev</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."quarrying_work.php' class='sub_link'>Quarrying Works</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."earth_work.php' class='sub_link'>Earth Works</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."dredging_work.php' class='sub_link'>Dredging Works</a></div>";
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."dam_construction.php' class='sub_link'>Dam Construction</a></div>";
		           							?>
		           						</div>
		           					</td>
		           				</tr>
		           			</table>
		            	</div>
		            </li>
				</td>
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>
		            <li class="new_menu underline_effect">OTHER SERVICES
		            	<div class='submenu'>
		            		<table border='0' class='submenu-table' cellpadding='11'>
		           				<tr>
		           					<th style='background:#0B610B;'>Property Management</th>
		           					<th style='background:#0B610B;'>Trading</th>
		           				</tr>
		           				<tr>
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."property_management.php' class='sub_link'>Property Management</a></div>";
		           						 	?>
		           						</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."trading.php' class='sub_link'>Trading</a></div>";
		           						    ?>
		           						</div>
		           					</td>
		           				</tr>			
		           			</table>
		            	</div>
		            </li>
				</td>
				
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				
				<td>
		            <li class="new_menu underline_effect">MEDIA ROOM
		            	<div class='submenu'>
		            		<table border='0' class='submenu-table' cellpadding='11'>
		           				<tr>
		           					<th style='background:#0B610B;'>News Clippings</th>
		           					<th style='background:#0B610B;'>Press Kit</th>
		           				</tr>
		           				<tr>
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."news_clipping.php' class='sub_link'>News Clippings</a></div>";
		           						    ?>
		           						</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."press_kit.php' class='sub_link'>Press Kit</a></div>";
		           							?>
		           						</div>
		           					</td>
		           				</tr>			
		           			</table>
		            	</div>
		            </li>
				</td>
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>
				 	
           		 	<li class="new_menu underline_effect linkc">
           		 	<?php 
           		 	
           		 	echo "<a href='$co_link"."career.php' style='color:white; text-decoration:none;' >CAREER</a>";
           		 	?>
           		 	</li>
				</td>
				<td ><img class='width_divider' src="images/divider_10.png" width="4" height="43" /></td>
				<td>
		            <li class="new_menu underline_effect">
		            	CONTACT US
		            	<div class='submenu' style='<?php echo $last_menu;?>'>
		            		<div style='width:350px;border:0px solid white;'></div>
		            		<table border='0' class='submenu-table' cellpadding='11' >
		           				<tr>
		           					<th style='background:#0B610B;'>Location Map</th>
		           					<th style='background:#0B610B;'>Feedback</th>
		           					<th style='background:#0B610B;'>Land Proposals</th>
		           				</tr>
		           				<tr>
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='http://ir.chartnexus.com/magnaprima/onenew.php?id=66842&type=Announcement' class='sub_link'>Location Map</a></div>";
		           							?>
		           						</div>
		           					</td>
		           					<!-- <td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							//echo "<div class='border_submenu'>&#8226; <a href='$corp_link"."location_map.php' class='sub_link'>Location Map</a></div>";
		           							?>
		           						</div>
		           					</td> -->
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."feedback.php' class='sub_link'>Feedback</a></div>";
		           							?>
		           						</div>
		           					</td>
		           					<td>
		           						<div class='inner_submenu'>
		           							<?php 
		           							echo "<div class='border_submenu'>&#8226; <a href='$co_link"."land.php' class='sub_link'>Land Proposals</a></div>";
		           							?>
		           						</div>
		           					</td>
		           				</tr>		
		           			</table>
		            	</div>
		            </li>
				</td>
				
			</tr>
			
		</table>
	
	
        	
            
           
            
            
         
           
           
            
    </div>
</div>


<script>

$(document).ready(function () { 
    
    $('.underline_effect').hover(
    	
        function () {

        	
            	$('.submenu', this).stop(true, true).slideDown(700);
		  
 
        }, 
        function () {
            //hide its submenu
            $('.submenu', this).stop(true, true).slideUp(50);         
        }
    );
     
});
</script>
