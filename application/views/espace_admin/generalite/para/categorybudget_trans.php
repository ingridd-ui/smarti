<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('categoriebudget'); ?></h3>
    </div>

    <form id="frm_record" role="form" action="#" class="form-horizontal">
        <input type="hidden" name="recordID" id="recordID" value="<?php echo (isset($recordID)) ? $recordID : "newrecord"; ?>" />
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required,funcCall[validatedescription], maxSize[64]]" data-oldvalue="<?php echo (isset($description)) ? $description : ""; ?>" value="<?php echo (isset($description)) ? $description : ""; ?>" type="text" id="paradescription" name="paradescription" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("type"); ?></label>
            <div class="col-sm-7 controls">
                <select placeholder="<?php echo $this->lang->line("type"); ?>" class="width-100 validate[required]" name="niveau" id="type">
                    <option value=""></option>
                    <option <?php echo (isset($type) && $type == -1) ? "selected='selected'" : ''; ?> value="-1"><?php echo $this->lang->line("expense"); ?></option>
                    <option <?php echo (isset($type) && $type == 1) ? "selected='selected'" : ''; ?> value="1"><?php echo $this->lang->line("income"); ?></option>
                </select>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#type").select2();
        clear_select2error();
    });

    function confUpdateRecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("updateRecord()");
        }
    }
    function updateRecord() {
        $.ajax({
            type: "POST",
            data: {
                code: $("#recordID").val(),
                description: $("#paradescription").val(),
                type: $("#type").val()

            },
            url: "<?php echo base_url() . "generalite/update_categoryBudget"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            var md = $("#category_rec_datatable").attr("currentEdit");
                            $("#" + md).attr("data-desc", $("#paradescription").val());
                            $("#" + md).attr("data-type", $("#type").val());

                            $("#" + md).parent().parent().find("td:eq(1)").text($("#paradescription").val());
                            $("#" + md).parent().parent().find("td:eq(2)").text($("#type option:selected").text());
                            closepopupform();
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jserrorcategexist'); ?>", null, "warning");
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

    function ajax_validatedescription() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('type_budget') ?>",
                value: $("#paradescription").val(),
                code: $("#recordID").val()
            },
            url: "<?php echo base_url() . 'generalite/validateDescription'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }

    function validatedescription() {
        if (ajax_validatedescription() == "exist") {
            return "<?php echo $this->lang->line('jserrorcategexist'); ?>";
        }
    }

    function confSavenewrecord() {
        if ($("#frm_record").validationEngine("validate")) {
            confirmbox("savenewrecord()");
        }
    }

    function savenewrecord() {

        $.ajax({
            type: "POST",
            data: {
                description: $("#paradescription").val(),
                type: $("#type").val()
            },
            url: "<?php echo base_url() . "generalite/savenew_budgetCateggory"; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            closepopupform();
                            break;
                        case "fail-duplicate":
                            closepopupform();
                            notify("<?php echo $this->lang->line('jserrclasseexist'); ?>", null, "warning");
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