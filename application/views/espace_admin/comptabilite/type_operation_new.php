<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('typeop'); ?></h3>
    </div>

    <form id="frm_typeop" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-8 controls">
                <input class="validate[required,maxSize[64]]" type="text" id="typeop_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("code"); ?></label>
            <div class="col-sm-8 controls">
                <input class="validate[required,maxSize[16]]" type="text" id="typeop_code" name="code" placeholder="<?php echo $this->lang->line("code"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });

    function typeop_conf_save() {
        if ($("#frm_typeop").validationEngine("validate")) {
            confirmbox("typeop_save()");
        }
    }

    function typeop_save() {
        $.ajax({
            type: "POST",
            data: {
                libelle: $("#typeop_libelle").val(),
                code: $("#typeop_code").val(),
            },
            url: "<?php echo base_url() . "comptabilite/type_operation_save"; ?>",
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