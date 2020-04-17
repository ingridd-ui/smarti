<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('filiere'); ?></h3>
    </div>

    <form id="frm_filiere" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("code"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $filiere->code; ?>" class="validate[required, maxSize[128]]" type="text" id="filiere_code" name="filiere_code" placeholder="<?php echo $this->lang->line("code"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $filiere->description ?>" class="validate[required,funcCall[filiere_validate_description], maxSize[128]]" type="text" id="filiere_description" name="filiere_description" placeholder="<?php echo $this->lang->line("description"); ?>">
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
                target: "<?php echo md5('filiere') ?>",
                value: $("#filiere_description").val(),
                code: '<?php echo $filiere->id ?>'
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

    function filiere_validate_description() {
        if (fielere_ajax_validate_description() == "exist") {
            return "<?php echo $this->lang->line('validate_dupplicate'); ?>";
        }
    }

    function filiete_conf_update() {
        if ($("#frm_filiere").validationEngine("validate")) {
            confirmbox("filiere_update()");
        }
    }

    function filiere_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $filiere->id ?>',
                code: $("#filiere_code").val(),
                description: $("#filiere_description").val()
            },
            url: "<?php echo base_url() . "generalite/filiere_update"; ?>",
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