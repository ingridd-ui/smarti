<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('classe'); ?></h3>
    </div>

    <form id="frm_classe" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $classe->libelle; ?>" class="validate[required, maxSize[16]]" type="text" id="classe_libelle" name="classe_libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $classe->description ?>" class="validate[required, maxSize[128]]" type="text" id="classe_description" name="classe_description" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });

    function classe_conf_update() {
        if ($("#frm_classe").validationEngine("validate")) {
            confirmbox("classe_update()");
        }
    }

    function classe_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $classe->id ?>',
                libelle: $("#classe_libelle").val(),
                description: $("#classe_description").val()
            },
            url: "<?php echo base_url() . "comptabilite/classe_update"; ?>",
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