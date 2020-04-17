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
                <input value="<?php echo $typeop->libelle ?>" class="validate[required, maxSize[64]]" type="text" id="typeop_libelle" name="typeop_libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("code"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $typeop->code ?>" class="validate[required,maxSize[16]]" type="text" id="typeop_code" name="code" placeholder="<?php echo $this->lang->line("code"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });

    function typeop_conf_update() {
        if ($("#frm_typeop").validationEngine("validate")) {
            confirmbox("typeop_update()");
        }
    }

    function typeop_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $typeop->id ?>',
                libelle: $("#typeop_libelle").val(),
                code: $("#typeop_code").val(),
            },
            url: "<?php echo base_url() . "comptabilite/type_operation_update"; ?>",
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