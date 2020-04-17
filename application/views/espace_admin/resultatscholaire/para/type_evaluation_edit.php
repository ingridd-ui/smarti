<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('type_evaluation'); ?></h3>
    </div>

    <form id="frm_type_evaluation" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("code"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $type_evaluation->code ?>" class="validate[maxSize[8]]" type="text" id="type_evaluation_code" name="code" placeholder="<?php echo $this->lang->line("code"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $type_evaluation->libelle ?>" class="validate[required,maxSize[64]]" type="text" id="type_evaluation_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("pourcentage"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $type_evaluation->pourcentage ?>" class="validate[required,custom[number]]" type="text" id="type_evaluation_pourcentage" name="pourcentage" placeholder="<?php echo $this->lang->line("pourcentage"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });


    function type_evaluation_conf_update() {
        if ($("#frm_type_evaluation").validationEngine("validate")) {
            confirmbox("type_evaluation_update()");
        }
    }

    function type_evaluation_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $type_evaluation->id ?>',
                code: $("#type_evaluation_code").val(),
                libelle: $("#type_evaluation_libelle").val(),
                pourcentage: $("#type_evaluation_pourcentage").val()
            },
            url: "<?php echo base_url() . "resultatscholaire/type_evaluation_update"; ?>",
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