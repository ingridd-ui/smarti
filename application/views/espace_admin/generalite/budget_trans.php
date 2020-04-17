<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('budget'); ?></h3>
    </div>

    <form id="frm_record" data-targetcode="<?php echo (isset($recordID)) ? $recordID : ""; ?>" data-targetyear="<?php echo $targetyear; ?>" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($recordID)) ? $recordID : "newrecord"; ?>" />
        
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-7 controls">
                 <select class="width-100 validate[required]" name="budgetCateg" id="budgetCateg">
                    <option></option>
                    <?php
                    if (isset($idCateg)){
                        $rsbudgetCategoryList->getSelectOption("description", $idCateg, "type");    
                    }else {
                        $rsbudgetCategoryList->getSelectOption("description", NULL, "type"); 
                    }
                   ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("estimateamnt"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required]" value="<?php echo (isset($amt)) ? gl_format_number($amt) : ""; ?>" type="text" id="estimatedamount" name="estimatedamount" placeholder="<?php echo $this->lang->line("estimateamnt"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#budgetCateg").select2();
        clear_select2error();
    });
            
    function confUpdateRecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("updateRecord()");
        }
    }
    function updateRecord() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                categoryId: $("#budgetCateg").val(),
                amount:  accounting.unformat($("#estimatedamount").val()),
                targetcode :$("#frm_record").attr("data-targetcode")
            },
            url: "<?php echo base_url() . "generalite/update_budget"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        default :
                            closepopupform();
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                   notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }
 
    function confSavenewrecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("savenewrecord()");
        }
    }
    
    function savenewrecord(){
        wait();
         $.ajax({
            type: "POST",
            data: {
                idCategory: $("#budgetCateg").val(),
                amount :  accounting.unformat($("#estimatedamount").val()),
                targetyear: $("#frm_record").attr("data-targetyear")
            },
            url: "<?php echo base_url() . "generalite/savenew_budget"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        default :
                            closepopupform();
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