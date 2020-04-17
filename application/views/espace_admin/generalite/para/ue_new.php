<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('unite_enseignement'); ?></h3>
    </div>

    <form id="frm_ue" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("code"); ?></label>
            <div class="col-sm-8 controls">
                <input class="validate[required,funcCall[ue_validate_description], maxSize[32]]" type="text" id="ue_code" name="ue_code" placeholder="<?php echo $this->lang->line("code"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-8 controls">
                <input class="validate[required, maxSize[128]]" type="text" id="ue_description" name="ue_description" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });

    function fielere_ajax_validate_description() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('ue') ?>",
                value: $("#ue_description").val()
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

    function ue_validate_description() {
        if (fielere_ajax_validate_description() == "exist") {
            return "<?php echo $this->lang->line('validate_dupplicate'); ?>";
        }
    }

    function ue_conf_save() {
        if ($("#frm_ue").validationEngine("validate")) {
            confirmbox("ue_save()");
        }
    }

    function ue_save() {
        $.ajax({
            type: "POST",
            data: {
                description: $("#ue_description").val(),
                code: $("#ue_code").val(),
            },
            url: "<?php echo base_url() . "generalite/ue_save"; ?>",
            success: function (data) {
                result = isjson(data);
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




</script>