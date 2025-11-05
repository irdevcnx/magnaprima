

<div class="footer">
<p class="footer_text">Copyright <?=date('Y')?> | Magna Prima Berhad. All rights reserved.</p>
</div>
</div>


 <script src="http://code.jquery.com/jquery-1.11.3.min.js"></script>
 <script src="js/zoom.min.js"></script>
 <script language="JavaScript" src="js/gen_validatorv31.js"></script>
<script>
var frmvalidator  = new Validator("form1");
frmvalidator.addValidation("name","req","Please enter your Name.");
frmvalidator.addValidation("email","req","Please enter your Email.");
frmvalidator.addValidation("email","email","Please enter valid Email.");
frmvalidator.addValidation("phone","numeric","Please enter valid Phone Number.");
frmvalidator.addValidation("phone","req","Please enter your Phone Number.");


function submit_contact_form_reset(){
	
	$(".name").val("");
	$(".phone").val("");
	$(".email").val("");
	
}


</script>
<script>
var frmvalidator  = new Validator("form2");
frmvalidator.addValidation("name","req","Please enter your Name.");
frmvalidator.addValidation("email","req","Please enter your Email.");
frmvalidator.addValidation("email","email","Please enter valid Email.");
frmvalidator.addValidation("phone","numeric","Please enter valid Phone Number.");
frmvalidator.addValidation("phone","req","Please enter your Phone Number.");


function submit_contact_form_reset(){
	
	$(".name").val("");
	$(".phone").val("");
	$(".email").val("");
	
}


</script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>

  <script src="js/circle-progress.js"></script>
<script src="js/examples.js"></script>


    <!-- Responsive Tabs JS -->
    
    <script src="js/jquery.responsiveTabs.js" type="text/javascript"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            var $tabs = $('#horizontalTab');
            $tabs.responsiveTabs({
                rotate: false,
                startCollapsed: 'accordion',
                collapsible: 'accordion',
                setHash: true,
               // disabled: [3,4],
                click: function(e, tab) {
                    $('.info').html('Tab <strong>' + tab.id + '</strong> clicked!');
                },
                activate: function(e, tab) {
                    $('.info').html('Tab <strong>' + tab.id + '</strong> activated!');
                },
                activateState: function(e, state) {
                    //console.log(state);
                    $('.info').html('Switched from <strong>' + state.oldState + '</strong> state to <strong>' + state.newState + '</strong> state!');
                }
            });

            $('#start-rotation').on('click', function() {
                $tabs.responsiveTabs('startRotation', 1000);
            });
            $('#stop-rotation').on('click', function() {
                $tabs.responsiveTabs('stopRotation');
            });
            $('#start-rotation').on('click', function() {
                $tabs.responsiveTabs('active');
            });
            $('#enable-tab').on('click', function() {
                $tabs.responsiveTabs('enable', 3);
            });
            $('#disable-tab').on('click', function() {
                $tabs.responsiveTabs('disable', 3);
            });
            $('.select-tab').on('click', function() {
                $tabs.responsiveTabs('activate', $(this).val());
            });

        });
    </script>
    
    </body>
</html>
    