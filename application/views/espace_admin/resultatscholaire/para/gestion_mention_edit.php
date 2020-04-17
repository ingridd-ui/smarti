<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('gestionmention'); ?></h3>
    </div>

    <form id="frm_mention" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("libelle"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $mention->libelle ?>" class="validate[required, maxSize[32]]" type="text" id="mention_libelle" name="libelle" placeholder="<?php echo $this->lang->line("libelle"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("notemini"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $mention->noteMini ?>" class="validate[required, custom[number]]" type="text" id="mention_notemini" name="notemini" placeholder="<?php echo $this->lang->line("notemini"); ?>">
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("notemax"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $mention->noteMax ?>" class="validate[required, custom[number]]" type="text" id="mention_notemax" name="notemax" placeholder="<?php echo $this->lang->line("notemax"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
    });

    function mention_conf_update() {
        if ($("#frm_mention").validationEngine("validate")) {
            confirmbox("mention_update()");
        }
    }

    function mention_update() {
        $.ajax({
            type: "POST",
            data: {
                id:'<?php echo $mention->id ?>',
                libelle: $("#mention_libelle").val(),
                notemini: $("#mention_notemini").val(),
                notemax: $("#mention_notemax").val()
            },
            url: "<?php echo base_url() . "resultatscholaire/gestion_mention_update"; ?>",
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