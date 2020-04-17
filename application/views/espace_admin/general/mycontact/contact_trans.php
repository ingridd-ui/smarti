<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-user"></i> 
            </span><?php echo $this->lang->line('managecontact'); ?></h3>
    </div>

    <form id="frm_record" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($record)) ? $record->id : "newrecord"; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("nompren"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[64]]" value="<?php echo (isset($record)) ? $record->nompren : ""; ?>" type="text" id="contact_nompren" name="contact_nompren" placeholder="<?php echo $this->lang->line("nompren"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("tel"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[32]]" value="<?php echo (isset($record)) ? $record->tel : ""; ?>" type="text" id="contact_tel" name="contact_tel" placeholder="<?php echo $this->lang->line("tel"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("email"); ?></label>
            <div class="col-sm-7 controls">
                 <input class="validate[custom[email], maxSize[64]]" value="<?php echo (isset($record)) ? $record->email : ""; ?>" type="text" id="contact_email" name="contact_email" placeholder="<?php echo $this->lang->line("email"); ?>">
               </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });
            
    function confUpdateRecord_contact() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("updateRecord_contact()");
        }
    }
    function updateRecord_contact() {
        $.ajax({
            type: "POST",
            data: {
                code: $("#recordID").val(),
                nompren: $("#contact_nompren").val(),
                tel :$("#contact_tel").val(),
                email: $("#contact_email").val()
            },
            url: "<?php echo base_url() . "general/update_contact"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                          
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            if($("#contanct_new_leaveandrefresh").is(":checked")){
                                closepopupform();
                                ajaxview('<?php echo base_url(); ?>general/mycontacts');
                            }else{
                                 clear_contact_field();
                            }
                           
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                   notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                }
            }
        });
    }

    
    function confSavenewrecord_contact() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("savenewrecord_contact()");
        }
    }
    
    function clear_contact_field(){
       $("#contact_nompren").val("");
       $("#contact_tel").val("");
       $("#contact_email").val("");
    }
    
    function savenewrecord_contact(){
      
         $.ajax({
            type: "POST",
            data: {
                nompren: $("#contact_nompren").val(),
                tel :$("#contact_tel").val(),
                email: $("#contact_email").val()
            },
            url: "<?php echo base_url() . "general/savenew_contact"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            if($("#contanct_new_leaveandrefresh").is(":checked")){
                                closepopupform();
                                ajaxview('<?php echo base_url(); ?>general/mycontacts');
                            }else{
                                 clear_contact_field();
                            }
                           
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    // msgbox();
                }
            }
        });
    }
    



</script>