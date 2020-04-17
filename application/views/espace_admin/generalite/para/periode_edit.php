<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('periode'); ?></h3>
    </div>

    <form id="frm_periode" role="form" action="#" class="form-horizontal">
        <div class="form-group">
            <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
            <div class="col-md-8 controls">
                <select  id="lst_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                    <option></option>
                    <?php $rsNiveau->getSelectOption("description", $periode->idNiveau); ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("description"); ?></label>
            <div class="col-sm-8 controls">
                <input value="<?php echo $periode->description ?>" class="validate[required,funcCall[periode_validate_description], maxSize[32]]" type="text" id="periode_description" name="periode_description" placeholder="<?php echo $this->lang->line("description"); ?>">
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $('#frm_periode select').select2();
        clear_select2error();
    });

    function periode_ajax_validate_description() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('periode') ?>",
                value: $("#periode_description").val(),
                code: '<?php echo $periode->id ?>'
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

    function periode_validate_description() {
        if (periode_ajax_validate_description() == "exist") {
            return "<?php echo $this->lang->line('validate_dupplicate'); ?>";
        }
    }

    function periode_conf_update() {
        if ($("#frm_periode").validationEngine("validate")) {
            confirmbox("periode_update()");
        }
    }

    function periode_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $periode->id ?>',
                description: $("#periode_description").val(),
                niveau: $("#lst_niveau").val(),
            },
            url: "<?php echo base_url() . "generalite/periode_update"; ?>",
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