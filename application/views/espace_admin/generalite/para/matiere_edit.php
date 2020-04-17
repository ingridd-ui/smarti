<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('matiere'); ?></h3>
    </div>

    <form id="frm_matiere" role="form" action="#" class="form-horizontal">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line("code"); ?></label>
                <div class="col-md-8 controls">
                    <input value="<?php echo $matiere->code ?>" class="validate[required,funcCall[matiere_validate_code], maxSize[16]]" type="text" id="matiere_code" name="matiere_code" placeholder="<?php echo $this->lang->line("code"); ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line("description"); ?></label>
                <div class="col-md-8 controls">
                    <input value="<?php echo $matiere->description ?>" class="validate[required, maxSize[64]]" type="text" id="matiere_description" name="matiere_description" placeholder="<?php echo $this->lang->line("description"); ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                <div class="col-md-8 controls">
                    <select id="matiere_edit_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description", $matiere->idFiliere); ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                <div class="col-md-8 controls">
                    <select id="matiere__edit_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="width-100">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description", $matiere->idNiveau); ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line('periode'); ?></label>
                <div class="col-md-8 controls">
                    <select id="matiere_edit_periode" name="periode" placeholder="<?php echo $this->lang->line("periode"); ?>" class="width-100">
                        <option></option>
                        <?php $rsperiode->getSelectOption("description", $matiere->idPeriode); ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $this->lang->line("ue"); ?></label>
                <div class="col-md-8 controls">
                    <select id="matiere_ue" class="width-100 validate[required]" placeholder="<?php echo $this->lang->line('ue'); ?>">
                        <option></option>
                        <?php $rsue->getSelectOption("description", $matiere->idUe); ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $this->lang->line("coef"); ?></label>
                <div class="col-md-8 controls">
                    <input value="<?php echo $matiere->coefficient ?>" class="validate[required,number]" type="text" id="matiere_coef" name="matiere_coef" placeholder="<?php echo $this->lang->line("coef"); ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $this->lang->line("vh"); ?></label>
                <div class="col-md-8 controls">
                    <input value="<?php echo $matiere->vh ?>" class="validate[required,number]" type="text" id="matiere_vh" name="matiere_vh" placeholder="<?php echo $this->lang->line("vh"); ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3 control-label"><?php echo $this->lang->line("credit"); ?></label>
                <div class="col-md-8 controls">
                    <input value="<?php echo $matiere->credit ?>" class="validate[required,number]" type="text" id="matiere_credit" name="matiere_credit" placeholder="<?php echo $this->lang->line("vh"); ?>">
                </div>
            </div>
        </div>
    </form>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#frm_matiere select").select2({allowClear: true});
        clear_select2error();
    });

    function matiere_ajax_validate_code() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('matiere') ?>",
                value: $("#matiere_code").val(),
                code: "<?php echo $matiere->id ?>"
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

    function matiere_validate_code() {
        if (matiere_ajax_validate_code() == "exist") {
            return "<?php echo $this->lang->line('validate_dupplicate'); ?>";
        }
    }

    function matiere_conf_update() {
        if ($("#frm_matiere").validationEngine("validate")) {
            confirmbox("matiere_update()");
        }
    }

    function matiere_update() {
        $.ajax({
            type: "POST",
            data: {
                id: '<?php echo $matiere->id; ?>',
                code: $("#matiere_code").val(),
                description: $("#matiere_description").val(),
                ue: $("#matiere_ue").val(),
                coef: $("#matiere_coef").val(),
                vh: $("#matiere_vh").val(),
                credit: $("#matiere_credit").val(),
                periode: $("#matiere_edit_periode").val(),
                filiere: $("#matiere_edit_filiere").val(),
                niveau: $("#matiere__edit_niveau").val(),
            },
            url: "<?php echo base_url() . "generalite/matiere_update"; ?>",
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