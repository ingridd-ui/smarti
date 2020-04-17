<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('bank'); ?></h3>
    </div>

    <form id="frm_bank_record" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($recordID)) ? $recordID : "newrecord"; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, maxSize[32]]"  type="text" id="bank_description" name="bank_description" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });
            
   
    function confSavenew_bank() {
        if ($("#frm_bank_record").validationEngine("validate")) {
            confirmbox("savenew_bank_record()");
        }
    }
    
    function bank_leaveandrefresh_fct(){
        if ($("#bank_leaveandrefresh").is(":checked")) {
            ajaxview('<?php echo base_url(); ?>resourcehumaine/bank_list');
        }
         closepopupform();
    }
    
    function savenew_bank_record(){
      
         $.ajax({
            type: "POST",
            data: {
                description: $("#bank_description").val()
            },
            url: "<?php echo base_url() . "resourcehumaine/savenew_bank"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            if ($("#bank_leaveandrefresh").is(":checked")) {
                                 ajaxview('<?php echo base_url(); ?>resourcehumaine/bank_list');
                                 closepopupform();
                            }
                            break;
                        case "fail-duplicate":
                            if ($("#bank_leaveandrefresh").is(":checked")) {
                                 ajaxview('<?php echo base_url(); ?>resourcehumaine/bank_list');
                                 closepopupform();
                            }
                            notify("<?php echo $this->lang->line('jserr_bankexist'); ?>", null, "warning");
                            break;
                        default :
                            if ($("#bank_leaveandrefresh").is(":checked")) {
                                 ajaxview('<?php echo base_url(); ?>resourcehumaine/bank_list');
                                 closepopupform();
                            }
                            notify("<?php echo $this->lang->line('jsupdfail'); ?>", null, "error");
                            break;
                    }
                } else {
                    // msgbox();
                }
            }
        });
    }
    



</script>